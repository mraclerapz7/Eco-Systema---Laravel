{{-- Halaman daftar produk jualan milik user dan status moderasinya --}}
@extends('layouts.user')

@section('title', 'Produk Saya — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Penjual Preloved"
    title="Produk"
    highlight="Saya"
    subtitle="Kelola barang preloved Anda. Produk baru akan ditinjau Admin sebelum tayang di marketplace.">
    <x-slot:actions>
        <a href="{{ route('user.products.create') }}" class="btn btn-sm btn-coral rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk Baru
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Produk</th>
                    <th>Kategori &amp; Kondisi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status Moderasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($prod->primaryImage)
                                    <img src="{{ asset($prod->primaryImage->image_path) }}" alt="{{ $prod->name }}" class="rounded-3 object-fit-cover" style="width:48px;height:48px;">
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $prod->name }}</div>
                                    @if($prod->rejection_reason)
                                        <small class="text-danger">Alasan tolak: {{ $prod->rejection_reason }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            <div>{{ str_replace('_', ' ', ucfirst($prod->category)) }}</div>
                            <span class="text-muted">{{ str_replace('_', ' ', $prod->item_condition) }}</span>
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                        <td>{{ $prod->stock }}</td>
                        <td><x-status-badge :status="$prod->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('user.products.edit', $prod) }}" class="btn btn-sm btn-outline-success rounded-pill">Edit</a>
                            @if($prod->orders->isEmpty())
                                <form action="{{ route('user.products.destroy', $prod) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Anda belum menjual produk apa pun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
