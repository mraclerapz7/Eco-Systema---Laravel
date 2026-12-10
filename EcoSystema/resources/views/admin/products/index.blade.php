{{-- Halaman moderasi produk jualan user sebelum tayang di marketplace --}}
@extends('layouts.admin')

@section('title', 'Moderasi Produk — Admin Eco Systema')
@section('breadcrumb', 'Produk Marketplace')

@section('content')
<x-page-header
    eyebrow="Eco Marketplace"
    title="Moderasi"
    highlight="Produk"
    subtitle="Tinjau dan setujui produk preloved dari pengguna sebelum tampil di katalog publik.">
    <x-slot:actions>
        <a href="{{ route('admin.products.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.products.index') }}">Semua</a>
            </li>
            @foreach(['pending', 'active', 'rejected', 'sold_out'] as $st)
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ request('status') === $st ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.products.index', ['status' => $st]) }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</a>
                </li>
            @endforeach
        </ul>
        <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama produk...">
            <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Produk</th>
                    <th>Penjual</th>
                    <th>Kategori &amp; Kondisi</th>
                    <th>Harga &amp; Stok</th>
                    <th>Status</th>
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
                                        <small class="text-danger">{{ $prod->rejection_reason }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $prod->seller?->name }}</td>
                        <td class="small">
                            <span class="badge badge-coral rounded-pill">{{ str_replace('_', ' ', $prod->category) }}</span>
                            <span class="text-muted ms-1">{{ str_replace('_', ' ', $prod->item_condition) }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-success">Rp {{ number_format($prod->price, 0, ',', '.') }}</div>
                            <small class="text-muted">Stok: {{ $prod->stock }}</small>
                        </td>
                        <td><x-status-badge :status="$prod->status" /></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-coral rounded-pill" data-bs-toggle="modal" data-bs-target="#modProductModal{{ $prod->id }}">
                                Moderasi
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada produk marketplace.</td>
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

@foreach($products as $prod)
    <div class="modal fade" id="modProductModal{{ $prod->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Moderasi: {{ $prod->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.products.moderate', $prod) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p class="small text-muted">{{ Str::limit($prod->description, 150) }}</p>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keputusan Moderasi</label>
                            <select name="status" class="form-select" required>
                                <option value="active" {{ $prod->status === 'active' ? 'selected' : '' }}>Approve (Aktifkan Produk)</option>
                                <option value="rejected" {{ $prod->status === 'rejected' ? 'selected' : '' }}>Reject (Tolak Produk)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Alasan Penolakan (Wajib jika Reject)</label>
                            <textarea name="rejection_reason" rows="2" class="form-control" placeholder="Isi alasan jika memilih Reject...">{{ $prod->rejection_reason }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-coral rounded-pill px-3">Simpan Moderasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
