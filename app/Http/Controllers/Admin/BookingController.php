<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomAvailability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room.homestay', 'room.roomType']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('booking_status')) {
            $query->where('booking_status', $request->booking_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('check_in_from')) {
            $query->where('check_in', '>=', $request->check_in_from);
        }

        if ($request->filled('check_in_to')) {
            $query->where('check_in', '<=', $request->check_in_to);
        }

        $bookings = $query->latest()->paginate(20)->appends($request->all());

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with([
            'user',
            'room.homestay',
            'room.roomType',
            'payments',
            'review'
        ])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->booking_status;
        $newStatus = $request->status;

        DB::beginTransaction();
        try {
            $booking->update(['booking_status' => $newStatus]);

            if ($newStatus == 'cancelled' || $newStatus == 'checked_out') {
                RoomAvailability::markAvailable(
                    $booking->room_id,
                    $booking->check_in,
                    $booking->check_out
                );
                
                $room = Room::lockForUpdate()->find($booking->room_id);
                if ($room) {
                    $room->increment('quantity');
                    
                    Log::info('✅ [UPDATE STATUS] Room quantity restored', [
                        'booking_id' => $booking->id,
                        'old_status' => $oldStatus,
                        'new_status' => $newStatus,
                        'room_id' => $room->id,
                        'new_quantity' => $room->quantity
                    ]);

                    if ($room->status === 'occupied' && $room->quantity > 0) {
                        $room->update(['status' => 'available']);
                    }
                }
                
            } elseif ($newStatus == 'confirmed') {
                RoomAvailability::markUnavailable(
                    $booking->room_id,
                    $booking->check_in,
                    $booking->check_out
                );
            }

            DB::commit();

            return back()->with('success', 'Cập nhật trạng thái thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ [UPDATE STATUS] Error', [
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function checkIn($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->booking_status !== 'confirmed') {
            return back()->with('error', 'Chỉ có thể check-in đơn đã xác nhận');
        }

        $booking->update(['booking_status' => 'checked_in']);

        return back()->with('success', 'Check-in thành công!');
    }

    public function checkOut($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->booking_status !== 'checked_in') {
            return back()->with('error', 'Chỉ có thể check-out đơn đang ở');
        }

        DB::beginTransaction();
        try {
            $booking->update(['booking_status' => 'checked_out']);

            RoomAvailability::markAvailable(
                $booking->room_id,
                $booking->check_in,
                $booking->check_out
            );

            $room = Room::lockForUpdate()->find($booking->room_id);
            
            if ($room) {
                $oldQuantity = $room->quantity;
                $room->increment('quantity');
                
                Log::info('✅ [ADMIN CHECKOUT] Room quantity restored', [
                    'booking_id' => $booking->id,
                    'booking_code' => $booking->booking_code,
                    'room_id' => $room->id,
                    'room_number' => $room->room_number,
                    'old_quantity' => $oldQuantity,
                    'new_quantity' => $room->quantity
                ]);

                if ($room->status === 'occupied' && $room->quantity > 0) {
                    $room->update(['status' => 'available']);
                    Log::info('✅ [ADMIN CHECKOUT] Room status changed to available', [
                        'room_id' => $room->id
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Check-out thành công! Phòng đã được hoàn trả.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('❌ [ADMIN CHECKOUT] Error', [
                'booking_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function confirm($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->booking_status !== 'pending') {
            return back()->with('error', 'Chỉ có thể xác nhận booking đang chờ');
        }

        DB::beginTransaction();
        try {
            $booking->update(['booking_status' => 'confirmed']);

            RoomAvailability::markUnavailable(
                $booking->room_id,
                $booking->check_in,
                $booking->check_out
            );

            DB::commit();
            return back()->with('success', 'Đã xác nhận đặt phòng');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ [CONFIRM] Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'Có lỗi: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);

        if (in_array($booking->booking_status, ['checked_in', 'checked_out'])) {
            return back()->with('error', 'Không thể hủy booking đã check-in');
        }

        DB::beginTransaction();
        try {
            $booking->update(['booking_status' => 'cancelled']);

            RoomAvailability::markAvailable(
                $booking->room_id,
                $booking->check_in,
                $booking->check_out
            );

            $room = Room::lockForUpdate()->find($booking->room_id);
            
            if ($room) {
                $oldQuantity = $room->quantity;
                $room->increment('quantity');
                
                Log::info('✅ [ADMIN CANCEL] Room quantity restored', [
                    'booking_id' => $booking->id,
                    'booking_code' => $booking->booking_code,
                    'room_id' => $room->id,
                    'old_quantity' => $oldQuantity,
                    'new_quantity' => $room->quantity
                ]);

                if ($room->status === 'occupied' && $room->quantity > 0) {
                    $room->update(['status' => 'available']);
                    Log::info('✅ [ADMIN CANCEL] Room status changed to available', [
                        'room_id' => $room->id
                    ]);
                }
            }

            // ⭐ 5. Update payment status if already paid
            if (in_array($booking->payment_status, ['deposit_paid', 'fully_paid'])) {
                $booking->update(['payment_status' => 'refunded']);
            }

            DB::commit();
            return back()->with('success', 'Đã hủy đặt phòng. Phòng đã được hoàn trả.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('❌ [ADMIN CANCEL] Error', [
                'booking_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Có lỗi: ' . $e->getMessage());
        }
    }
}