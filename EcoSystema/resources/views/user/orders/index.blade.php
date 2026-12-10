{{-- Halaman riwayat pesanan pembelian produk oleh user --}}
@extends('layouts.user')

@section('title', 'Pesanan Saya — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Eco Marketplace"
    title="Pesanan"
    highlight="Saya"
    subtitle="Pantau status pembayaran dan pengiriman pesanan marketplace Anda.">
    <x-slot:actions>
        <a href="{{ route('user.marketplace.index') }}" class="btn btn-sm btn-coral rounded-pill px-3">
            <i class="bi bi-shop me-1"></i> Belanja Lagi
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode Order</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Catatan Resi / Tracking</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">#{{ $order->order_code }}</td>
                        <td>
                            <div class="fw-semibold">{{ $order->product?->name }}</div>
                            <small class="text-muted">Penjual: {{ $order->product?->seller?->name }}</small>
                        </td>
                        <td>{{ $order->quantity }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="text-uppercase small">{{ $order->payment_method }}</td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td class="small text-muted">{{ $order->tracking_note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada pesanan marketplace.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
