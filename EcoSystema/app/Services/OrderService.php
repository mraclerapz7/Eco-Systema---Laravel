<?php

namespace App\Services;

use App\Models\EcoWallet;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    // Membuat pesanan baru, mengunci stok, dan memproses pembayaran wallet pembeli ke penjual
    public function placeOrder(User $buyer, Product $product, array $data): Order
    {
        if ($product->seller_id === $buyer->id) {
            throw ValidationException::withMessages([
                'product' => 'Penjual tidak boleh membeli produknya sendiri.',
            ]);
        }

        return DB::transaction(function () use ($buyer, $product, $data) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();
            $qty = (int) $data['quantity'];

            if ($lockedProduct->status !== 'active') {
                throw ValidationException::withMessages([
                    'product' => 'Produk sedang tidak aktif untuk dibeli.',
                ]);
            }

            if ($lockedProduct->stock < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak mencukupi.',
                ]);
            }

            $totalPrice = round((float) $lockedProduct->price * $qty, 2);
            $paymentMethod = $data['payment_method'];
            $status = $paymentMethod === 'wallet' ? 'paid' : 'pending';

            // Insert order memicu trigger T4 (cek stok), T5 (kurangi stok), dan T7 (sold_out jika stok 0)
            $order = Order::create([
                'order_code' => 'ORD-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
                'buyer_id' => $buyer->id,
                'product_id' => $lockedProduct->id,
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'payment_method' => $paymentMethod,
                'status' => $status,
                'shipping_address' => $data['shipping_address'],
            ]);

            // Jika bayar pakai Eco Wallet, potong saldo pembeli dan teruskan ke saldo penjual
            if ($paymentMethod === 'wallet') {
                $buyerWallet = EcoWallet::where('user_id', $buyer->id)->lockForUpdate()->firstOrFail();
                if ($buyerWallet->balance < $totalPrice) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Saldo Eco Wallet tidak mencukupi.',
                    ]);
                }

                $this->walletService->creditLedger(
                    userId: $buyer->id,
                    type: 'purchase',
                    coinsAmount: 0,
                    balanceAmount: -$totalPrice,
                    description: 'Pembelian ' . $lockedProduct->name . ' (#' . $order->order_code . ')',
                    referenceType: 'order',
                    referenceId: $order->id
                );

                $this->walletService->creditLedger(
                    userId: $lockedProduct->seller_id,
                    type: 'sale_income',
                    coinsAmount: 0,
                    balanceAmount: $totalPrice,
                    description: 'Penjualan ' . $lockedProduct->name . ' (#' . $order->order_code . ')',
                    referenceType: 'order',
                    referenceId: $order->id
                );
            }

            return $order;
        });
    }

    // Memperbarui status pesanan oleh admin dan melakukan refund dua arah jika dibatalkan
    public function updateStatusByAdmin(Order $order, string $newStatus, ?string $trackingNote = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $trackingNote) {
            $locked = Order::with('product')->where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, ['completed', 'cancelled'], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Order yang sudah completed atau cancelled tidak dapat diubah.',
                ]);
            }

            // Validasi alur perpindahan status pesanan yang diperbolehkan
            $allowed = match ($locked->status) {
                'pending' => ['paid', 'cancelled'],
                'paid' => ['shipped', 'cancelled'],
                'shipped' => ['completed', 'cancelled'],
                default => [],
            };

            if (! in_array($newStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perpindahan status order tidak valid.',
                ]);
            }

            $wasPaid = in_array($locked->status, ['paid', 'shipped'], true) && $locked->payment_method === 'wallet';

            // Mengubah status ke cancelled memicu trigger T6 (kembalikan stok) & T7 (aktifkan produk kembali)
            $locked->update([
                'status' => $newStatus,
                'tracking_note' => $trackingNote ?? $locked->tracking_note,
            ]);

            // Jika pesanan sebelumnya dibayar via wallet dan dibatalkan, kembalikan dana pembeli & tarik dari penjual
            if ($newStatus === 'cancelled' && $wasPaid) {
                $totalPrice = (float) $locked->total_price;

                $this->walletService->creditLedger(
                    userId: $locked->buyer_id,
                    type: 'refund',
                    coinsAmount: 0,
                    balanceAmount: $totalPrice,
                    description: 'Pengembalian dana order #' . $locked->order_code,
                    referenceType: 'order',
                    referenceId: $locked->id
                );

                $this->walletService->creditLedger(
                    userId: $locked->product->seller_id,
                    type: 'refund',
                    coinsAmount: 0,
                    balanceAmount: -$totalPrice,
                    description: 'Pembatalan penjualan order #' . $locked->order_code,
                    referenceType: 'order',
                    referenceId: $locked->id
                );
            }

            return $locked;
        });
    }
}
