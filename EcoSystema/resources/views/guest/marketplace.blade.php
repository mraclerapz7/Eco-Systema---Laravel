{{-- Halaman publik katalog produk daur ulang dan preloved --}}
@extends('layouts.guest')

@section('title', 'Marketplace Publik — Eco Systema')

@section('content')
<div class="container" style="padding-top: 7rem; padding-bottom: 4rem;">
    <x-page-header
        eyebrow="Ekonomi Sirkular"
        title="Eco"
        highlight="Marketplace"
        subtitle="Jelajahi produk preloved dan kerajinan daur ulang berkualitas dari anggota komunitas Eco Systema.">
        <x-slot:actions>
            <a href="{{ route('login') }}" class="btn btn-coral rounded-pill px-4 fw-semibold">
                <i class="bi bi-bag-check me-1"></i> Login untuk Membeli / Berjualan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('guest.marketplace.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama produk...">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach(['elektronik' => 'Elektronik', 'fashion' => 'Fashion', 'furniture' => 'Furniture', 'buku' => 'Buku', 'rumah_tangga' => 'Rumah Tangga', 'kerajinan' => 'Kerajinan'] as $val => $lbl)
                            <option value="{{ $val }}" {{ request('category') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="condition" class="form-select">
                        <option value="">Semua Kondisi</option>
                        <option value="like_new" {{ request('condition') === 'like_new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <select name="sort" class="form-select">
                        <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                    <button type="submit" class="btn btn-gradient">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-sm-6 col-lg-3">
                <div class="product-3d-stage js-tilt-3d" data-max-tilt="10">
                    <div class="product-3d-tilt">
                        <div class="product-3d-flip">
                            <!-- Front Face -->
                            <div class="product-3d-face product-3d-front d-flex flex-column">
                                <div class="product-3d-glare"></div>
                                <div class="position-relative overflow-hidden" style="height: 185px;">
                                    @if($product->primaryImage)
                                        <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover product-img-zoom">
                                    @else
                                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                            <i class="bi bi-image fs-1 text-muted"></i>
                                        </div>
                                    @endif
                                    <span class="position-absolute top-0 start-0 m-2 badge badge-coral bg-white rounded-pill text-uppercase shadow-sm" style="font-size: 0.65rem;">
                                        {{ str_replace('_', ' ', $product->category) }}
                                    </span>
                                    <button type="button" class="position-absolute top-0 end-0 m-2 product-flip-btn js-flip-card" title="Putar Kartu 3D">
                                        <i class="bi bi-arrow-repeat me-1"></i>3D Info
                                    </button>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1 product-3d-pop">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted text-truncate">{{ $product->seller?->name }}</small>
                                        <span class="badge badge-sky rounded-pill" style="font-size:0.64rem;">Stok: {{ $product->stock }}</span>
                                    </div>
                                    <h3 class="h6 fw-bold mb-1 text-truncate">{{ $product->name }}</h3>
                                    <div class="fw-bold text-success fs-5 mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                    <a href="{{ route('guest.marketplace.show', $product) }}" class="btn btn-outline-success btn-sm rounded-pill mt-auto fw-semibold">
                                        Detail Produk <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Back Face -->
                            <div class="product-3d-face product-3d-back p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge rounded-pill bg-warning text-dark fw-bold" style="font-size:0.64rem;">
                                            {{ str_replace('_', ' ', $product->category) }}
                                        </span>
                                        <button type="button" class="product-flip-btn js-flip-card">
                                            <i class="bi bi-arrow-return-left me-1"></i>Depan
                                        </button>
                                    </div>
                                    <h3 class="h6 fw-bold text-white mb-2">{{ $product->name }}</h3>
                                    <p class="small text-white-50 mb-3" style="font-size:0.75rem;">
                                        {{ Str::limit($product->description, 110) }}
                                    </p>
                                    <div class="p-2 rounded-3 mb-2" style="background: rgba(255,255,255,0.1); font-size:0.72rem;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="text-white-50">Penjual</span>
                                            <span class="fw-semibold">{{ $product->seller?->name ?? '-' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-white-50">Kondisi / Stok</span>
                                            <span class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $product->item_condition) }} • {{ $product->stock }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="fw-bold mb-2" style="color: #FDE047; font-size:1.05rem;">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    <a href="{{ route('guest.marketplace.show', $product) }}" class="btn btn-coral btn-sm w-100 rounded-pill fw-bold">
                                        Buka Halaman Produk <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                    Belum ada produk yang sesuai filter Anda.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
