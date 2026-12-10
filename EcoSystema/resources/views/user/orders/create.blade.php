{{-- Halaman checkout pesanan produk marketplace --}}
@extends('layouts.user')

@section('title', 'Checkout Produk — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Checkout"
    title="Konfirmasi"
    highlight="Pesanan"
    subtitle="Selesaikan pembelian produk preloved menggunakan Eco Wallet, Transfer, atau COD.">
    <x-slot:actions>
        <a href="{{ route('user.marketplace.show', $product) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Produk
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3">
                <form action="{{ route('user.orders.store', $product) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="orderQty" class="form-label fw-bold small">Jumlah Beli (Maks. {{ $product->stock }})</label>
                        <input type="number" name="quantity" id="orderQty" min="1" max="{{ $product->stock }}" value="{{ old('quantity', 1) }}" class="form-control @error('quantity') is-invalid @enderror" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Metode Pembayaran</label>
                        <div class="d-flex flex-column gap-2">
                            <label class="card border rounded-3 p-2 px-3" style="cursor:pointer;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <input type="radio" name="payment_method" value="wallet" class="form-check-input me-2" {{ old('payment_method', 'wallet') === 'wallet' ? 'checked' : '' }} required>
                                        <span class="fw-bold">Eco Wallet (Saldo IDR)</span>
                                        <small class="d-block text-muted ms-4">Otomatis lunas &amp; diteruskan ke penjual</small>
                                    </div>
                                    <span class="badge bg-success-subtle text-success">Saldo: Rp {{ number_format($wallet->balance, 0, ',', '.') }}</span>
                                </div>
                            </label>
                            <label class="card border rounded-3 p-2 px-3" style="cursor:pointer;">
                                <div>
                                    <input type="radio" name="payment_method" value="transfer" class="form-check-input me-2" {{ old('payment_method') === 'transfer' ? 'checked' : '' }}>
                                    <span class="fw-bold">Transfer Bank</span>
                                    <small class="d-block text-muted ms-4">Menunggu konfirmasi pembayaran Admin</small>
                                </div>
                            </label>
                            <label class="card border rounded-3 p-2 px-3" style="cursor:pointer;">
                                <div>
                                    <input type="radio" name="payment_method" value="cod" class="form-check-input me-2" {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
                                    <span class="fw-bold">Bayar di Tempat (COD)</span>
                                    <small class="d-block text-muted ms-4">Bayar tunai saat barang diterima</small>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Alamat Pengiriman Lengkap</label>
                        <textarea name="shipping_address" rows="3" class="form-control @error('shipping_address') is-invalid @enderror" placeholder="Jalan, RT/RW, Kecamatan, Kota, No. HP penerima..." required>{{ old('shipping_address') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-coral w-100 rounded-pill fw-bold">
                        <i class="bi bi-check2-circle me-1"></i> Buat Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <h2 class="h6 fw-bold mb-3">Ringkasan Produk</h2>
            <div class="d-flex gap-3 align-items-center mb-3 pb-3 border-bottom">
                @if($product->primaryImage)
                    <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" style="width:72px;height:72px;">
                @else
                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center" style="width:72px;height:72px;">
                        <i class="bi bi-image text-muted"></i>
                    </div>
                @endif
                <div>
                    <div class="fw-bold">{{ $product->name }}</div>
                    <small class="text-muted">Penjual: {{ $product->seller?->name }}</small>
                    <div class="fw-semibold text-success">Rp {{ number_format($product->price, 0, ',', '.') }} / unit</div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Pembayaran</span>
                <span class="h4 fw-bold text-success mb-0" id="checkoutTotalPreview">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const qtyInput = document.getElementById('orderQty');
        const totalEl = document.getElementById('checkoutTotalPreview');
        const unitPrice = {{ (float) $product->price }};
        qtyInput?.addEventListener('input', () => {
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            totalEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(qty * unitPrice);
        });
    });
</script>
@endpush
