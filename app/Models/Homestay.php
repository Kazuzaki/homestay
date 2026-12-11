<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homestay extends Model
{
    protected $fillable = [
        'name', 'description', 'address', 'city', 'district',
        'latitude', 'longitude', 'total_rooms', 'rating_average',
        'total_reviews', 'is_featured', 'status'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'rating_average' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function images()
    {
        return $this->hasMany(HomestayImage::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'homestay_tags');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function availableRooms($checkIn, $checkOut)
    {
        return $this->rooms()->whereDoesntHave('bookings', function($query) use ($checkIn, $checkOut) {
            $query->where('booking_status', '!=', 'cancelled')
                  ->where(function($q) use ($checkIn, $checkOut) {
                      $q->whereBetween('check_in', [$checkIn, $checkOut])
                        ->orWhereBetween('check_out', [$checkIn, $checkOut])
                        ->orWhere(function($q) use ($checkIn, $checkOut) {
                            $q->where('check_in', '<=', $checkIn)
                              ->where('check_out', '>=', $checkOut);
                        });
                  });
        });
    }

    public function updateRating()
    {
        $this->rating_average = $this->reviews()->avg('rating');
        $this->total_reviews = $this->reviews()->count();
        $this->save();
    }
}
