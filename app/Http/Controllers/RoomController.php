<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function getDetails($id)
    {
        $room = Room::with(['roomType', 'homestay'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'room' => [
                'id' => $room->id,
                'name' => $room->room_name ?? ($room->roomType->name . ' - ' . $room->room_number),
                'type' => $room->roomType->name ?? 'N/A',
                'type_description' => $room->roomType->description ?? '',
                'price_per_night' => $room->price_per_night ?? $room->base_price,
                'vip_price' => $room->vip_price,
                'room_size' => $room->room_size,
                'max_guests' => $room->max_guests,
                'quantity' => $room->quantity ?? 1,
                'description' => $room->description,
                'amenities' => $room->amenities ? explode(',', $room->amenities) : [],
                'status' => $room->status,
                'homestay_name' => $room->homestay->name,
            ]
        ]);
    }
}