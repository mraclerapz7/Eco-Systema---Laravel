<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_product_is_hidden_from_public_and_seller_cannot_buy_own_product(): void
    {
        $seller = User::create([
            'name' => 'Seller',
            'email' => 'seller@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $pending = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Pending Chair',
            'category' => 'furniture',
            'description' => 'Wood chair',
            'price' => 150000,
            'item_condition' => 'good',
            'stock' => 2,
            'status' => 'pending',
        ]);

        $this->get(route('guest.marketplace.index'))->assertDontSee('Pending Chair');
        $this->get(route('guest.marketplace.show', $pending))->assertNotFound();

        $pending->update(['status' => 'active']);
        $this->actingAs($seller)->post(route('user.orders.store', $pending), [
            'quantity' => 1,
            'payment_method' => 'cod',
            'shipping_address' => 'Bogor',
        ])->assertSessionHasErrors('product');
    }

    public function test_wallet_checkout_updates_balances_stock_sold_out_and_cancel_restores_all(): void
    {
        $seller = User::create([
            'name' => 'Seller',
            'email' => 'seller@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $buyer = User::create([
            'name' => 'Buyer',
            'email' => 'buyer@test.com',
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

        app(WalletService::class)->creditLedger($buyer->id, 'convert', 0, 100000, 'Initial balance');

        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Tas Daur Ulang',
            'category' => 'fashion',
            'description' => 'Handmade recycled bag',
            'price' => 45000,
            'item_condition' => 'like_new',
            'stock' => 1,
            'status' => 'active',
        ]);

        // Cannot exceed stock
        $this->actingAs($buyer)->post(route('user.orders.store', $product), [
            'quantity' => 2,
            'payment_method' => 'wallet',
            'shipping_address' => 'Jl. Sudirman Bogor',
        ])->assertSessionHasErrors('quantity');

        // Buy 1 unit -> stock hits 0 -> sold_out via trigger T5 & T7; buyer -45k, seller +45k
        $this->actingAs($buyer)->post(route('user.orders.store', $product), [
            'quantity' => 1,
            'payment_method' => 'wallet',
            'shipping_address' => 'Jl. Sudirman Bogor',
        ])->assertRedirect(route('user.orders.index'));

        $product->refresh();
        $this->assertEquals(0, $product->stock);
        $this->assertEquals('sold_out', $product->status);
        $this->assertEquals(55000.0, (float) $buyer->wallet->fresh()->balance);
        $this->assertEquals(45000.0, (float) $seller->wallet->fresh()->balance);

        $order = Order::firstOrFail();
        $this->assertEquals('paid', $order->status);

        // Admin cancels order -> trigger T6 restores stock (1) & T7 restores active; buyer +45k, seller -45k
        $this->actingAs($admin)->post(route('admin.orders.status', $order), [
            'status' => 'cancelled',
            'tracking_note' => 'Dibatalkan atas permintaan pembeli',
        ])->assertRedirect();

        $product->refresh();
        $this->assertEquals(1, $product->stock);
        $this->assertEquals('active', $product->status);
        $this->assertEquals(100000.0, (float) $buyer->wallet->fresh()->balance);
        $this->assertEquals(0.0, (float) $seller->wallet->fresh()->balance);
    }
}
