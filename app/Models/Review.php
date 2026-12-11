<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'booking_id', 'user_id', 'homestay_id', 'rating', 'comment'
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($review) {
            $review->homestay->updateRating();
        });

        static::updated(function ($review) {
            $review->homestay->updateRating();
        });

        static::deleted(function ($review) {
            $review->homestay->updateRating();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }

    public static function canReview($bookingId, $userId)
    {
        $booking = Booking::find($bookingId);
        
        if (!$booking) {
            return false;
        }

        if ($booking->user_id != $userId) {
            return false;
        }

        if ($booking->booking_status != 'checked_out') {
            return false;
        }

        if (self::where('booking_id', $bookingId)->exists()) {
            return false;
        }

        return true;
    }
}
        