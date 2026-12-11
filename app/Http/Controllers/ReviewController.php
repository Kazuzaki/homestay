<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        Log::info('📝 REVIEW STORE START', [
            'user_id' => auth()->id(),
            'request' => $request->all()
        ]);

        try {
            $validated = $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'required|string|min:10|max:1000',
            ]);

            Log::info('✅ Validation passed');

            $booking = Booking::where('id', $request->booking_id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

            Log::info('✅ Booking found', [
                'booking_id' => $booking->id,
                'booking_status' => $booking->booking_status
            ]);

            if ($booking->booking_status !== 'checked_out') {
                Log::warning('❌ Invalid booking status', [
                    'status' => $booking->booking_status
                ]);
                return back()->with('error', 'Chỉ có thể đánh giá sau khi hoàn thành (checked_out)');
            }

            if ($booking->review) {
                Log::warning('❌ Already reviewed', [
                    'review_id' => $booking->review->id
                ]);
                return back()->with('error', 'Bạn đã đánh giá booking này rồi');
            }

            Log::info('✅ Can create review');

            DB::beginTransaction();

            $review = Review::create([
                'user_id' => auth()->id(),
                'homestay_id' => $booking->room->homestay_id,
                'booking_id' => $booking->id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            Log::info('✅ Review created', [
                'review_id' => $review->id,
                'rating' => $review->rating
            ]);

            $homestay = $booking->room->homestay;
            $avgRating = $homestay->reviews()->avg('rating');
            $homestay->update(['rating' => round($avgRating, 1)]);

            Log::info('✅ Homestay rating updated', [
                'homestay_id' => $homestay->id,
                'new_rating' => $avgRating
            ]);

            DB::commit();

            return redirect()
                ->route('bookings.index')
                ->with('success', '✅ Cảm ơn bạn đã đánh giá! Review của bạn đã được gửi.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ Validation Error', [
                'errors' => $e->errors()
            ]);
            return back()
                ->withInput()
                ->withErrors($e->errors());

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('❌ REVIEW ERROR', [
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

    public function index()
    {
        $reviews = Review::with(['user', 'homestay', 'booking'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('reviews.index', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Review::where('user_id', auth()->id())->findOrFail($id);

        DB::beginTransaction();
        try {
            $homestay = $review->homestay;
            $review->delete();

            $avgRating = $homestay->reviews()->avg('rating');
            $homestay->update(['rating' => $avgRating ? round($avgRating, 1) : 0]);

            DB::commit();

            return back()->with('success', 'Đã xóa đánh giá thành công');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}