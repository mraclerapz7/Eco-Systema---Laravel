<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Plastik', 'icon' => 'bi-cup-straw', 'coins_per_kg' => 50.00, 'is_active' => true],
            ['name' => 'Kaca', 'icon' => 'bi-bottle', 'coins_per_kg' => 30.00, 'is_active' => true],
            ['name' => 'Kertas', 'icon' => 'bi-file-earmark-text', 'coins_per_kg' => 25.00, 'is_active' => true],
            ['name' => 'Kardus', 'icon' => 'bi-box-seam', 'coins_per_kg' => 35.00, 'is_active' => true],
            ['name' => 'Logam', 'icon' => 'bi-nut', 'coins_per_kg' => 85.00, 'is_active' => true],
            ['name' => 'Elektronik', 'icon' => 'bi-cpu', 'coins_per_kg' => 150.00, 'is_active' => true],
            ['name' => 'Lainnya', 'icon' => 'bi-recycle', 'coins_per_kg' => 20.00, 'is_active' => true],
        ];

        foreach ($categories as $category) {
            WasteCategory::create($category);
        }
    }
}
