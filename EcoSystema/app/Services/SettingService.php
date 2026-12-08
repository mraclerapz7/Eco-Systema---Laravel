<?php

namespace App\Services;

use App\Models\SystemSetting;

class SettingService
{
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = SystemSetting::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    public function getCoinRate(): float
    {
        return (float) $this->get('coin_rate', 100);
    }

    public function getMinWithdraw(): float
    {
        return (float) $this->get('min_withdraw', 25000);
    }

    public function updateMany(array $values, int $adminId): void
    {
        foreach ($values as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value, 'updated_by' => $adminId]
            );
        }
    }
}
