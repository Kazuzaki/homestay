<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; 
use App\Services\VNPayService;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    protected VNPayService $vnPayService;

    public function __construct(VNPayService $vnPayService)
    {
        $this->vnPayService = $vnPayService;
    }

   public function index(Request $request)
{
    $query = Booking::with(['room.homestay.images', 'room.roomType', 'review'])
        ->where('user_id', auth()->id());

    if ($request->filled('status')) {
        $query->where('booking_status', $request->status);
    }

    $bookings = $query->latest()->paginate(10);

    $counts = [
        'all' => Booking::where('user_id', auth()->id())->count(),
        'pending' => Booking::where('user_id', auth()->id())->where('booking_status', 'pending')->count(),
        'confirmed' => Booking::where('user_id', auth()->id())->where('booking_status', 'confirmed')->count(),
        'checked_in' => Booking::where('user_id', auth()->id())->where('booking_status', 'checked_in')->count(),
        'checked_out' => Booking::where('user_id', auth()->id())->where('booking_status', 'checked_out')->count(),
        'cancelled' => Booking::where('user_id', auth()->id())->where('booking_status', 'cancelled')->count(),
    ];

    return view('bookings.index', compact('bookings', 'counts'));
}
    public function create(Request $request)
    {
        if (!$request->filled('room_id')) {
            return redirect()->route('homestays.index')
                ->with('error', 'Vui lòng chọn phòng để đặt');
        }

        $room = Room::with(['homestay.images', 'roomType'])
            ->findOrFail($request->room_id);

        return view('bookings.create', compact('room'));
    }

    public function store(Request $request)
    {
        Log::info('🔍 BOOKING STORE START', [
            'user_id' => auth()->id(),
            'request_data' => $request->all()
        ]);

        try {
            $validated = $request->validate([
                'room_id' => 'required|exists:rooms,id',
                'check_in' => 'required|date|after_or_equal:today',
                'check_out' => 'required|date|after:check_in',
                'guests' => 'required|integer|min:1',
                'terms' => 'required|accepted',
                'total_price' => 'required|numeric|min:0', 
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'customer_email' => 'required|email',
                'payment_type' => 'required|in:50_percent,100_percent',
            ]);

            Log::info('✅ Validation passed');

            DB::beginTransaction();
            
            $room = Room::lockForUpdate()->findOrFail($request->room_id);
            
            if ($request->guests > $room->max_guests) {
                Log::warning('❌ Too many guests', [
                    'requested_guests' => $request->guests,
                    'max_guests' => $room->max_guests
                ]);
                DB::rollBack();
                return back()
                    ->withInput()
                    ->with('error', "Phòng này chỉ cho phép tối đa {$room->max_guests} khách. Vui lòng chọn phòng khác hoặc giảm số lượng khách.");
            }
            
            if ($room->quantity <= 0) {
                DB::rollBack();
                return back()->with('error', 'Phòng này đã hết. Vui lòng chọn phòng khác.');
            }

            if (!$room->isAvailable($request->check_in, $request->check_out)) {
                DB::rollBack();
                return back()->with('error', 'Phòng không còn trống trong khoảng thời gian này');
            }


            $checkIn = new \DateTime($request->check_in);
            $checkOut = new \DateTime($request->check_out);
            $nights = $checkOut->diff($checkIn)->days;
            
            $weekdayPrice = $room->price_per_night ?? $room->base_price;
            $weekendPrice = $room->vip_price ?? $weekdayPrice;
            
            $weekdayNights = 0;
            $weekendNights = 0;
            $currentDate = clone $checkIn;
            
            for ($i = 0; $i < $nights; $i++) {
                $dayOfWeek = (int)$currentDate->format('w');
                if ($dayOfWeek === 0 || $dayOfWeek === 6) {
                    $weekendNights++;
                } else {
                    $weekdayNights++;
                }
                $currentDate->modify('+1 day');
            }
            
            $calculatedTotal = ($weekdayNights * $weekdayPrice) + ($weekendNights * $weekendPrice);
            
            Log::info('💰 Price calculation', [
                'weekday_nights' => $weekdayNights,
                'weekend_nights' => $weekendNights,
                'calculated_total' => $calculatedTotal,
                'request_total' => $request->total_price
            ]);

            if (abs($calculatedTotal - $request->total_price) > 1) {
                Log::warning('❌ Price mismatch');
                DB::rollBack();
                return back()->with('error', 'Giá không hợp lệ. Vui lòng thử lại.');
            }

            Log::info('✅ Price verified');
            
            $depositAmount = $request->payment_type === '50_percent'
                ? $request->total_price * 0.5
                : $request->total_price;

            Log::info('💳 Deposit amount', [
                'payment_type' => $request->payment_type,
                'deposit_amount' => $depositAmount
            ]);

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'room_id' => $request->room_id,
                'booking_code' => 'BK' . strtoupper(Str::random(8)),
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'guests' => $request->guests,
                'total_price' => $request->total_price,
                'deposit_amount' => $depositAmount,
                'payment_method' => 'vnpay',                   
                'payment_type' => $request->payment_type,                
                'payment_status' => 'pending',
                'booking_status' => 'pending',
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'notes' => $request->notes,
            ]);

            Log::info('✅ Booking created', ['booking_id' => $booking->id, 'booking_code' => $booking->booking_code]);

            $room->decrement('quantity');
            
            Log::info('✅ Room quantity decremented', [
                'room_id' => $room->id,
                'old_quantity' => $room->quantity + 1,
                'new_quantity' => $room->quantity
            ]);

            if ($room->quantity <= 0) {
                $room->update(['status' => 'occupied']);
                Log::info('✅ Room status changed to occupied', ['room_id' => $room->id]);
            }
            
            DB::commit();
            Log::info('✅ Transaction committed');

            Log::info('🔄 Creating VNPay URL...');
            $vnpayUrl = $this->vnPayService->createPaymentAndRedirect($booking);
            
            Log::info('✅ VNPay URL created', ['url' => $vnpayUrl]);
            
            Log::info('🚀 Redirecting to VNPay...');
            return redirect()->away($vnpayUrl);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ Validation Error', [
                'errors' => $e->errors()
            ]);
            throw $e;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('❌ BOOKING ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $booking = Booking::with([
            'room.homestay.images',
            'room.roomType',
            'payments',
            'review'
        ])->where('user_id', auth()->id())
          ->findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    public function checkout($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        if ($booking->booking_status !== 'checked_in') {
            return back()->with('error', 'Chỉ có thể checkout khi đang ở trạng thái checked_in');
        }

        DB::beginTransaction();
        try {
            $booking->update(['booking_status' => 'checked_out']);

            $room = Room::lockForUpdate()->find($booking->room_id);
            
            if ($room) {
                $room->increment('quantity');
                
                Log::info('✅ Room quantity restored after checkout', [
                    'booking_id' => $booking->id,
                    'room_id' => $room->id,
                    'old_quantity' => $room->quantity - 1,
                    'new_quantity' => $room->quantity
                ]);

                if ($room->status === 'occupied' && $room->quantity > 0) {
                    $room->update(['status' => 'available']);
                    Log::info('✅ Room status changed to available', ['room_id' => $room->id]);
                }
            }

            DB::commit();

            return redirect()->route('bookings.show', $id)
                ->with('success', 'Check-out thành công! Cảm ơn bạn đã sử dụng dịch vụ.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Checkout Error', [
                'booking_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        if (!in_array($booking->booking_status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Không thể hủy đặt phòng này');
        }

        DB::beginTransaction();
        try {
            $room = Room::lockForUpdate()->find($booking->room_id);
            
            if ($room) {
                $room->increment('quantity');
                
                Log::info('✅ Room quantity restored after cancellation', [
                    'booking_id' => $booking->id,
                    'room_id' => $room->id,
                    'old_quantity' => $room->quantity - 1,
                    'new_quantity' => $room->quantity
                ]);

                if ($room->status === 'occupied' && $room->quantity > 0) {
                    $room->update(['status' => 'available']);
                    Log::info('✅ Room status changed to available', ['room_id' => $room->id]);
                }
            }

            $booking->update(['booking_status' => 'cancelled']);

            if (in_array($booking->payment_status, ['deposit_paid', 'fully_paid'])) {
                $booking->update(['payment_status' => 'refunded']);
            }

            DB::commit();

            return redirect()->route('bookings.index')
                ->with('success', 'Đã hủy đặt phòng thành công. Số lượng phòng đã được hoàn trả.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Cancel Error', [
                'booking_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function showQR($id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);

        return view('bookings.qr', compact('booking'));
    }

    public function payment($id)
    {
        $booking = Booking::with(['room.homestay'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($booking->payment_status == 'fully_paid') {
            return redirect()->route('bookings.show', $id)
                ->with('info', 'Đơn hàng này đã được thanh toán đầy đủ');
        }

        return view('payments.create', compact('booking'));
    }
}