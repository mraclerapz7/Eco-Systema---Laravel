<?php

namespace App\Services;

use App\Models\EcoTransaction;
use App\Models\EcoWallet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WalletService
{
    public function __construct(
        protected SettingService $settings
    ) {}

    public function convertCoins(User $user, float $coins): EcoTransaction
    {
        $coinRate = $this->settings->getCoinRate();

        return DB::transaction(function () use ($user, $coins, $coinRate) {
            $wallet = EcoWallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();

            if ($coins <= 0 || $wallet->eco_coins < $coins) {
                throw ValidationException::withMessages([
                    'coins' => 'Jumlah Eco Coins tidak mencukupi untuk dikonversi.',
                ]);
            }

            $rupiah = round($coins * $coinRate, 2);

            // Golden rule: update wallet ONLY via ledger insert (trigger T2 updates eco_wallets)
            return EcoTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'convert',
                'coins_amount' => -$coins,
                'balance_amount' => $rupiah,
                'description' => 'Konversi ' . number_format($coins, 0, ',', '.') . ' Eco Coins ke Saldo Rp ' . number_format($rupiah, 0, ',', '.'),
                'created_at' => now(),
            ]);
        });
    }

    public function creditLedger(
        int $userId,
        string $type,
        float $coinsAmount,
        float $balanceAmount,
        string $description,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): EcoTransaction {
        $wallet = EcoWallet::where('user_id', $userId)->lockForUpdate()->first();

        if (! $wallet) {
            $wallet = EcoWallet::create([
                'user_id' => $userId,
                'eco_coins' => 0,
                'balance' => 0,
            ]);
        }

        return EcoTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => $type,
            'coins_amount' => $coinsAmount,
            'balance_amount' => $balanceAmount,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
