<?php

namespace App\Observers;

use App\Models\EcoWallet;
use App\Models\User;

class UserObserver
{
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
