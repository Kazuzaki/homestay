<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\Homestay;

class RoomBulkSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Room::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach (Homestay::all() as $homestay) {
            Room::create([
                'homestay_id' => $homestay->id,
                'room_type_id' => 1,
                'room_name' => 'Standard',
                'price_per_night' => rand(400000, 700000),
                'max_guests' => 2,
                'description' => 'Phòng tiêu chuẩn, đầy đủ tiện nghi.',
                'amenities' => 'Wifi, Điều hòa, TV',
                'status' => 'available',
            ]);

            Room::create([
                'homestay_id' => $homestay->id,
                'room_type_id' => 2,
                'room_name' => 'Deluxe',
                'price_per_night' => rand(700000, 1000000),
                'max_guests' => 3,
                'description' => 'Phòng Deluxe có ban công.',
                'amenities' => 'Wifi, Ban công, Minibar',
                'status' => 'available',
            ]);
        }
    }
}
