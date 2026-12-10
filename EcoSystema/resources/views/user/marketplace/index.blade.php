{{-- Halaman katalog Eco Marketplace untuk pengguna --}}
@extends('layouts.user')

@section('title', 'Eco Marketplace — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Ekonomi Sirkular"
    title="Eco"
    highlight="Marketplace"
    subtitle="Beli produk preloved terkurasi atau jual barang layak pakai milik Anda.">
    <x-slot:actions>
        <a href="{{ route('user.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-bag-check me-1"></i> Pesanan Saya
        </a>
        <a href="{{ route('user.products.create') }}" class="btn btn-sm btn-coral rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Jual Produk
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('user.marketplace.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari produk preloved...">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(['elektronik' => 'Elektronik', 'fashion' => 'Fashion', 'furniture' => 'Furniture', 'buku' => 'Buku', 'rumah_tangga' => 'Rumah Tangga', 'kerajinan' => 'Kerajinan'] as $val => $lbl)
                        <option value="{{ $val }}" {{ request('category') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="condition" class="form-select form-select-sm">
                    <option value="">Semua Kondisi</option>
                    <option value="like_new" {{ request('condition') === 'like_new' ? 'selected' : '' }}>Like New</option>
                    <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Good</option>
                    <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <select name="sort" class="form-select form-select-sm">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Termurah</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Termahal</option>
                </select>
                <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($products as $product)
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card h-100 overflow-hidden">
                @if($product->primaryImage)
                    <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="card-img-top object-fit-cover" style="height: 165px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 165px;">
                        <i class="bi bi-image fs-2 text-muted"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge badge-coral rounded-pill text-uppercase" style="font-size: 0.64rem;">{{ str_replace('_', ' ', $product->category) }}</span>
                        <small class="text-muted">Stok: {{ $product->stock }}</small>
                    </div>
                    <h3 class="h6 fw-bold mb-1 text-truncate">{{ $product->name }}</h3>
                    <small class="text-muted mb-2">{{ $product->seller?->name }}</small>
                    <div class="fw-bold text-success fs-5 mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <a href="{{ route('user.marketplace.show', $product) }}" class="btn btn-outline-success btn-sm rounded-pill mt-auto">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center py-5">Produk tidak ditemukan.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
