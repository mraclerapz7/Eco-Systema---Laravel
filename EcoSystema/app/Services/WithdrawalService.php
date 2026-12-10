<?php

namespace App\Services;

use App\Models\EcoWallet;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WithdrawalService
{
    public function __construct(
        protected SettingService $settings,
        protected WalletService $walletService
    ) {}

    // Mengajukan withdraw dan langsung menahan saldo user lewat ledger agar tidak dipakai ganda
    public function requestWithdrawal(User $user, array $data): WithdrawalRequest
    {
        $minWithdraw = $this->settings->getMinWithdraw();

        return DB::transaction(function () use ($user, $data, $minWithdraw) {
            $wallet = EcoWallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();
            $amount = (float) $data['amount'];

            if ($amount < $minWithdraw) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal penarikan minimal Rp ' . number_format($minWithdraw, 0, ',', '.'),
                ]);
            }

            if ($wallet->balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Saldo tidak mencukupi untuk penarikan ini.',
                ]);
            }

            $withdrawal = WithdrawalRequest::create([
                'user_id' => $user->id,
                'amount' => $amount,
                'method' => $data['method'],
                'account_name' => $data['account_name'],
                'account_number' => $data['account_number'],
                'status' => 'pending',
            ]);

            // Potong saldo lewat ledger (trigger T2 & T3 memastikan saldo tidak minus)
            $this->walletService->creditLedger(
                userId: $user->id,
                type: 'withdraw',
                coinsAmount: 0,
                balanceAmount: -$amount,
                description: 'Pengajuan withdraw via ' . $data['method'] . ' (' . $data['account_number'] . ')',
                referenceType: 'withdrawal',
                referenceId: $withdrawal->id
            );

            return $withdrawal;
        });
    }

    // Memproses status withdraw oleh admin (pending -> approved/rejected, approved -> paid)
    public function processByAdmin(WithdrawalRequest $withdrawal, User $admin, string $targetStatus, ?string $notes = null): WithdrawalRequest
    {
        return DB::transaction(function () use ($withdrawal, $admin, $targetStatus, $notes) {
            $locked = WithdrawalRequest::where('id', $withdrawal->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, ['paid', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Permintaan withdraw yang sudah paid atau rejected tidak dapat diubah.',
                ]);
            }

            if ($locked->status === 'pending' && ! in_array($targetStatus, ['approved', 'rejected'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Dari status pending hanya dapat diubah menjadi approved atau rejected.',
                ]);
            }

            if ($locked->status === 'approved' && $targetStatus !== 'paid') {
                throw ValidationException::withMessages([
                    'status' => 'Dari status approved hanya dapat diubah menjadi paid.',
                ]);
            }

            // Kembalikan saldo ke wallet user lewat ledger refund jika pengajuan ditolak
            if ($targetStatus === 'rejected') {
                $this->walletService->creditLedger(
                    userId: $locked->user_id,
                    type: 'refund',
                    coinsAmount: 0,
                    balanceAmount: (float) $locked->amount,
                    description: 'Pengembalian dana withdraw #' . $locked->id . ' (ditolak)',
                    referenceType: 'withdrawal',
                    referenceId: $locked->id
                );
            }

            $locked->update([
                'status' => $targetStatus,
                'admin_notes' => $notes ?? $locked->admin_notes,
                'processed_by' => $admin->id,
            ]);

            return $locked;
        });
    }
}
