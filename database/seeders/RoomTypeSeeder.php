<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;
use Illuminate\Support\Facades\DB;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        RoomType::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        RoomType::insert([
            ['id' => 1, 'name' => 'Standard'],
            ['id' => 2, 'name' => 'Deluxe'],
            ['id' => 3, 'name' => 'VIP'],
        ]);
    }
}
