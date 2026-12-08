<?php

namespace Database\Seeders;

use App\Models\WasteCollectionPoint;
use Illuminate\Database\Seeder;

class CollectionPointSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            [
                'name' => 'Bank Sampah Baranangsiang',
                'address' => 'Jl. Pajajaran No. 45, Baranangsiang, Kota Bogor',
                'latitude' => -6.6018000,
                'longitude' => 106.8095000,
                'phone' => '0251-8312450',
                'operating_hours' => '08:00 - 17:00 WIB',
                'is_active' => true,
            ],
            [
                'name' => 'EcoHub Pajajaran Indah',
                'address' => 'Jl. Raya Pajajaran No. 112, Bantarjati, Kota Bogor',
                'latitude' => -6.5789000,
                'longitude' => 106.8072000,
                'phone' => '0251-8345910',
                'operating_hours' => '07:30 - 16:30 WIB',
                'is_active' => true,
            ],
            [
                'name' => 'Drop Point Cibinong Hijau',
                'address' => 'Jl. Tegar Beriman No. 88, Cibinong, Kab. Bogor',
                'latitude' => -6.4826000,
                'longitude' => 106.8351000,
                'phone' => '021-87914420',
                'operating_hours' => '08:00 - 18:00 WIB',
                'is_active' => true,
            ],
        ];

        foreach ($points as $point) {
            WasteCollectionPoint::create($point);
        }
    }
}
