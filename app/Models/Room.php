<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Room extends Model
{
    protected $fillable = [
        'homestay_id',
        'room_type_id',
        'room_name',
        'room_number',
        'price_per_night',
        'vip_price',
        'quantity',
        'room_size',
        'max_guests',
        'description',
        'amenities',
        'status'
    ];

    protected $casts = [
        'price_per_night' => 'decimal:2',
        'vip_price' => 'decimal:2',
        'room_size' => 'decimal:2',
    ];

    public function homestay()
    {
        return $this->belongsTo(Homestay::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    } 

    public function availabilities()
    {
        return $this->hasMany(RoomAvailability::class);
    }

    /**
 
     * @param string $checkIn - Ngày check-in (Y-m-d)
     * @param string $checkOut - Ngày check-out (Y-m-d)
     * @return bool - true nếu còn phòng trống, false nếu đã hết
     */
    public function isAvailable($checkIn, $checkOut)
    {
        $bookedRooms = $this->bookings()
            ->whereNotIn('booking_status', ['cancelled'])
            ->where(function($query) use ($checkIn, $checkOut) {
                $query->where(function($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('check_in', [$checkIn, $checkOut]);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('check_out', [$checkIn, $checkOut]);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<=', $checkIn)
                      ->where('check_out', '>=', $checkOut);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '>=', $checkIn)
                      ->where('check_out', '<=', $checkOut);
                });
            })
            ->count();

        return $bookedRooms < $this->quantity;
    }

    /**
     * LẤY SỐ LƯỢNG PHÒNG CÒN TRỐNG
     * 
     * @param string $checkIn
     * @param string $checkOut
     * @return int 
     */
    public function getAvailableCount($checkIn, $checkOut)
    {
        $bookedRooms = $this->bookings()
            ->whereNotIn('booking_status', ['cancelled'])
            ->where(function($query) use ($checkIn, $checkOut) {
                $query->where(function($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('check_in', [$checkIn, $checkOut]);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->whereBetween('check_out', [$checkIn, $checkOut]);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<=', $checkIn)
                      ->where('check_out', '>=', $checkOut);
                })
                ->orWhere(function($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '>=', $checkIn)
                      ->where('check_out', '<=', $checkOut);
                });
            })
            ->count();

        // Trả về số phòng còn trống (tối thiểu là 0)
        return max(0, $this->quantity - $bookedRooms);
    }

    /**
     * Kiểm tra xem có thể đặt được số lượng phòng yêu cầu không
     * 
     * @param string $checkIn
     * @param string $checkOut
     * @param int 
     * @return bool
     */
    public function canBook($checkIn, $checkOut, $requestedQuantity = 1)
    {
        $availableCount = $this->getAvailableCount($checkIn, $checkOut);
        return $availableCount >= $requestedQuantity;
    }

    /**
     * Lấy giá phòng theo loại (thường/VIP)
     * 
     * @param bool 
     * @return float
     */
    public function getPrice($isVip = false)
    {
        return $isVip && $this->vip_price ? $this->vip_price : $this->price_per_night;
    }

    /**
     * Lấy giá phòng theo ngày cụ thể
     * 
     * @param string
     * @return float
     */
    public function getPriceByDate($checkIn)
    {
        $date = Carbon::parse($checkIn);
        $isWeekend = $date->isWeekend();
        return $this->getPrice($isWeekend);
    }

    /**
     * Tính tổng giá cho khoảng thời gian
     * 
     * @param string $checkIn
     * @param string $checkOut
     * @return float
     */
    public function calculateTotalPrice($checkIn, $checkOut)
    {
        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);
        $totalPrice = 0;

        $currentDate = $checkInDate->copy();
        
        while ($currentDate->lt($checkOutDate)) {
            $isWeekend = $currentDate->isWeekend();
            $totalPrice += $this->getPrice($isWeekend);
            $currentDate->addDay();
        }

        return $totalPrice;
    }

    /**
     * Scope: Lọc phòng còn trống
     */
    public function scopeAvailable($query, $checkIn, $checkOut)
    {
        return $query->where('status', 'available')
                     ->where(function($q) use ($checkIn, $checkOut) {
                         $q->whereRaw('quantity > (
                             SELECT COUNT(*) 
                             FROM bookings 
                             WHERE bookings.room_id = rooms.id 
                             AND booking_status NOT IN ("cancelled")
                             AND (
                                 (check_in BETWEEN ? AND ?)
                                 OR (check_out BETWEEN ? AND ?)
                                 OR (check_in <= ? AND check_out >= ?)
                                 OR (check_in >= ? AND check_out <= ?)
                             )
                         )', [
                             $checkIn, $checkOut,   
                             $checkIn, $checkOut,    
                             $checkIn, $checkOut,   
                             $checkIn, $checkOut     
                         ]);
                     });
    }

    /**
     * Scope: Lọc theo số lượng khách
     */
    public function scopeForGuests($query, $guestCount)
    {
        return $query->where('max_guests', '>=', $guestCount);
    }

    /**
     * Scope: Lọc theo khoảng giá
     */
    public function scopePriceBetween($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price_per_night', [$minPrice, $maxPrice]);
    }

    /**
     * Accessor: Trạng thái phòng
     */
    public function getStatusLabelAttribute()
    {
        $labels = [
            'available' => 'Sẵn sàng',
            'occupied' => 'Đang ở',
            'maintenance' => 'Bảo trì',
            'unavailable' => 'Không khả dụng'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Accessor: Danh sách tiện nghi
     */
    public function getAmenitiesListAttribute()
    {
        if (!$this->amenities) {
            return [];
        }

        return array_map('trim', explode(',', $this->amenities));
    }
}