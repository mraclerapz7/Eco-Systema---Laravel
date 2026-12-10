<?php

namespace App\Services;

use App\Models\SystemSetting;

class SettingService
{
    // Mengambil nilai pengaturan berdasarkan key dengan nilai default opsional
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = SystemSetting::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    // Mengambil kurs konversi 1 Eco Coin ke Rupiah (default Rp 100)
    public function getCoinRate(): float
    {
        return (float) $this->get('coin_rate', 100);
    }

    // Mengambil batas nominal minimal penarikan saldo (default Rp 25.000)
    public function getMinWithdraw(): float
    {
        return (float) $this->get('min_withdraw', 25000);
    }

    // Menyimpan atau memperbarui banyak key pengaturan sekaligus beserta ID admin pengubah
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
