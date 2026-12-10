<?php

namespace App\Observers;

use App\Models\EcoWallet;
use App\Models\User;

class UserObserver
{
    // Otomatis membuatkan dompet EcoWallet bersaldo 0 saat akun role user dibuat
    public function created(User $user): void
    {
        if ($user->role === 'user') {
            EcoWallet::firstOrCreate(
                ['user_id' => $user->id],
                ['eco_coins' => 0, 'balance' => 0]
            );
        }
    }
}
