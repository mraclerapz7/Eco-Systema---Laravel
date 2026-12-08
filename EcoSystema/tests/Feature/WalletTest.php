<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WithdrawalRequest;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SystemSetting::updateOrCreate(['key' => 'coin_rate'], ['value' => '100']);
        SystemSetting::updateOrCreate(['key' => 'min_withdraw'], ['value' => '25000']);
    }

    public function test_user_can_convert_coins_to_idr_balance_and_request_withdrawal(): void
    {
        $user = User::create([
            'name' => 'Wallet User',
            'email' => 'wallet@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Seed 500 coins via ledger
        app(WalletService::class)->creditLedger($user->id, 'earn', 500, 0, 'Test reward');
        $this->assertEquals(500.0, (float) $user->wallet->fresh()->eco_coins);

        // Convert 400 coins -> 40.000 IDR
        $this->actingAs($user)->post(route('user.wallet.convert'), [
            'coins' => 400,
        ])->assertRedirect();

        $wallet = $user->wallet->fresh();
        $this->assertEquals(100.0, (float) $wallet->eco_coins);
        $this->assertEquals(40000.0, (float) $wallet->balance);

        // Withdraw 30.000 IDR -> balance held immediately (remaining 10.000)
        $this->actingAs($user)->post(route('user.withdrawals.store'), [
            'amount' => 30000,
            'method' => 'BCA',
            'account_name' => 'Wallet User',
            'account_number' => '1234567890',
        ])->assertRedirect(route('user.withdrawals.index'));

        $this->assertEquals(10000.0, (float) $wallet->fresh()->balance);

        $withdrawal = WithdrawalRequest::firstOrFail();
        $this->assertEquals('pending', $withdrawal->status);

        // Over-limit withdrawal fails validation
        $this->actingAs($user)->post(route('user.withdrawals.store'), [
            'amount' => 30000,
            'method' => 'BCA',
            'account_name' => 'Wallet User',
            'account_number' => '1234567890',
        ])->assertSessionHasErrors('amount');

        // Admin rejects withdrawal -> balance refunded to 40.000 via refund ledger
        $this->actingAs($admin)->post(route('admin.withdrawals.process', $withdrawal), [
            'status' => 'rejected',
            'admin_notes' => 'Nomor rekening salah',
        ])->assertRedirect();

        $this->assertEquals('rejected', $withdrawal->fresh()->status);
        $this->assertEquals(40000.0, (float) $wallet->fresh()->balance);
        $this->assertDatabaseHas('eco_transactions', [
            'wallet_id' => $wallet->id,
            'type' => 'refund',
            'balance_amount' => 30000.00,
        ]);
    }
}
