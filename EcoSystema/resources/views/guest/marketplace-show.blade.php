{{-- Halaman publik detail produk marketplace --}}
@extends('layouts.guest')

@section('title', $product->name . ' — Eco Marketplace')

@section('content')
<div class="container" style="padding-top: 7rem; padding-bottom: 4rem;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('guest.marketplace.index') }}" class="text-success text-decoration-none">Marketplace</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                @php $firstImg = $product->images->first(); @endphp
                @if($firstImg)
                    <img id="mainProductImg" src="{{ asset($firstImg->image_path) }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="height: 400px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                @endif
            </div>
            @if($product->images->count() > 1)
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @foreach($product->images as $img)
                        <img src="{{ asset($img->image_path) }}" alt="Thumbnail" class="rounded-3 border object-fit-cover" style="width:76px;height:76px;cursor:pointer;" onclick="document.getElementById('mainProductImg').src=this.src;">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="d-flex gap-2 mb-2">
                    <span class="badge badge-coral rounded-pill text-uppercase">{{ str_replace('_', ' ', $product->category) }}</span>
                    <span class="badge bg-light text-dark border rounded-pill">{{ str_replace('_', ' ', $product->item_condition) }}</span>
                </div>
                <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>
                <div class="h2 fw-bold text-success mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                <div class="p-3 bg-light rounded-3 mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Penjual</span>
                        <span class="fw-semibold">{{ $product->seller?->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Stok Tersedia</span>
                        <span class="fw-semibold">{{ $product->stock }} unit</span>
                    </div>
                </div>

                <h2 class="h6 fw-bold">Deskripsi Produk</h2>
                <p class="text-muted mb-4" style="white-space: pre-line;">{{ $product->description }}</p>

                <div class="mt-auto">
                    @auth
                        @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.marketplace.show', $product) }}" class="btn btn-coral btn-lg w-100 rounded-pill fw-bold">
                                Buka di Portal Pembeli <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-coral btn-lg w-100 rounded-pill fw-bold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Membeli Produk Ini
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
