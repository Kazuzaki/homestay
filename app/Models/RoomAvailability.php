<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RoomAvailability extends Model
{
    protected $fillable = [
        'room_id', 'date', 'is_available'
    ];

    protected $casts = [
        'date' => 'date',
        'is_available' => 'boolean',
    ];

    public $timestamps = false;

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public static function markUnavailable($roomId, $checkIn, $checkOut)
    {
        $startDate = Carbon::parse($checkIn);
        $endDate = Carbon::parse($checkOut);

        while ($startDate->lt($endDate)) {
            self::updateOrCreate(
                [
                    'room_id' => $roomId,
                    'date' => $startDate->format('Y-m-d')
                ],
                [
                    'is_available' => false
                ]
            );
            $startDate->addDay();
        }
    }

    public static function markAvailable($roomId, $checkIn, $checkOut)
    {
        $startDate = Carbon::parse($checkIn);
        $endDate = Carbon::parse($checkOut);

        while ($startDate->lt($endDate)) {
            self::updateOrCreate(
                [
                    'room_id' => $roomId,
                    'date' => $startDate->format('Y-m-d')
                ],
                [
                    'is_available' => true
                ]
            );
            $startDate->addDay();
        }
    }

    public static function isRoomAvailable($roomId, $checkIn, $checkOut)
    {
        $startDate = Carbon::parse($checkIn);
        $endDate = Carbon::parse($checkOut);

        $unavailableDates = self::where('room_id', $roomId)
            ->where('is_available', false)
            ->whereBetween('date', [$startDate, $endDate])
            ->count();

        return $unavailableDates === 0;
    }

    public static function getAvailableDates($roomId, $startDate, $endDate)
    {
        return self::where('room_id', $roomId)
            ->where('is_available', true)
            ->whereBetween('date', [$startDate, $endDate])
            ->pluck('date')
            ->toArray();
    }
}