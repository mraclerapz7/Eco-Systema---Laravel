<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CollectionPointSeeder::class,
            WasteCategorySeeder::class,
            UserSeeder::class,
            SystemSettingSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}
