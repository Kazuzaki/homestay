<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Homestay;
use App\Models\HomestayImage;

class HomestayBulkSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        HomestayImage::truncate();
        Homestay::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $cities = [
            ['Hà Nội', 'Tây Hồ'],
            ['Đà Lạt', 'Phường 3'],
            ['Đà Nẵng', 'Sơn Trà'],
            ['Nha Trang', 'Vĩnh Hải'],
            ['Sapa', 'Cát Cát'],
        ];

        for ($i = 1; $i <= 30; $i++) {
            [$city, $district] = $cities[array_rand($cities)];

            $homestay = Homestay::create([
                'name' => "Homestay Nghỉ Dưỡng #$i",
                'description' => 'Homestay thiết kế hiện đại, không gian rộng rãi, đầy đủ tiện nghi, phù hợp nghỉ dưỡng và du lịch.',
                'address' => "$i Đường Du Lịch",
                'city' => $city,
                'district' => $district,
                'rating_average' => rand(40, 50) / 10,
                'total_reviews' => rand(10, 300),
                'is_featured' => rand(0, 1),
                'status' => 'active',
            ]);

            HomestayImage::create([
                'homestay_id' => $homestay->id,
                'image_url' => 'homestays/main.jpg',
                'is_primary' => 1,
            ]);
        }
    }
}
