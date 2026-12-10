{{-- Halaman monitoring transaksi pesanan marketplace dan export laporan Excel/PDF --}}
@extends('layouts.admin')

@section('title', 'Transaksi Marketplace — Admin Eco Systema')
@section('breadcrumb', 'Transaksi Marketplace')

@section('content')
<x-page-header
    eyebrow="Eco Marketplace"
    title="Transaksi"
    highlight="Pesanan"
    subtitle="Pantau seluruh order marketplace dan perbarui status pengiriman atau pembatalan.">
    <x-slot:actions>
        <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('admin.orders.pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.orders.index') }}">Semua</a>
            </li>
            @foreach(['pending', 'paid', 'shipped', 'completed', 'cancelled'] as $st)
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ request('status') === $st ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.orders.index', ['status' => $st]) }}">{{ ucfirst($st) }}</a>
                </li>
            @endforeach
        </ul>
        <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode order...">
            <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode Order</th>
                    <th>Pembeli</th>
                    <th>Produk &amp; Penjual</th>
                    <th>Total &amp; Metode</th>
                    <th>Status</th>
                    <th>Resi / Tracking</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">#{{ $order->order_code }}</td>
                        <td>{{ $order->buyer?->name }}</td>
                        <td class="small">
                            <div class="fw-bold">{{ $order->product?->name }} ({{ $order->quantity }}×)</div>
                            <span class="text-muted">Penjual: {{ $order->product?->seller?->name }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                            <small class="text-uppercase text-muted">{{ $order->payment_method }}</small>
                        </td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td class="small text-muted">{{ $order->tracking_note ?? '-' }}</td>
                        <td class="text-end">
                            @if(!in_array($order->status, ['completed', 'cancelled']))
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#orderStatusModal{{ $order->id }}">
                                    Ubah Status
                                </button>
                            @else
                                <span class="small text-muted">Final</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi marketplace.</td>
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

@foreach($orders as $order)
    @if(!in_array($order->status, ['completed', 'cancelled']))
        <div class="modal fade" id="orderStatusModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Update Order #{{ $order->order_code }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Status Baru</label>
                                <select name="status" class="form-select" required>
                                    @if($order->status === 'pending')
                                        <option value="paid">Paid (Lunas)</option>
                                        <option value="cancelled">Cancelled (Batalkan &amp; Pulihkan Stok)</option>
                                    @elseif($order->status === 'paid')
                                        <option value="shipped">Shipped (Dikirim)</option>
                                        <option value="cancelled">Cancelled (Batalkan, Refund &amp; Pulihkan Stok)</option>
                                    @elseif($order->status === 'shipped')
                                        <option value="completed">Completed (Selesai)</option>
                                        <option value="cancelled">Cancelled (Batalkan, Refund &amp; Pulihkan Stok)</option>
                                    @endif
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Catatan Tracking / Resi</label>
                                <input type="text" name="tracking_note" value="{{ $order->tracking_note }}" class="form-control" placeholder="Contoh: JNE-883920192">
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection
