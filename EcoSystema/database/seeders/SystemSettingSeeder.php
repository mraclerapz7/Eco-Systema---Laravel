<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        SystemSetting::updateOrCreate(
            ['key' => 'coin_rate'],
            ['value' => '100', 'updated_by' => $admin?->id]
        );

        SystemSetting::updateOrCreate(
            ['key' => 'min_withdraw'],
            ['value' => '25000', 'updated_by' => $admin?->id]
        );
    }
}
