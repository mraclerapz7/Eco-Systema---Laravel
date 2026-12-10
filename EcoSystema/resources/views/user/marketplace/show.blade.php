{{-- Halaman detail produk marketplace beserta tombol beli/checkout --}}
@extends('layouts.user')

@section('title', $product->name . ' — Eco Marketplace')

@section('content')
<div class="mb-3">
    <a href="{{ route('user.marketplace.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Marketplace
    </a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            @php $firstImg = $product->images->first(); @endphp
            @if($firstImg)
                <img id="userMainProdImg" src="{{ asset($firstImg->image_path) }}" alt="{{ $product->name }}" class="w-100 object-fit-cover" style="height: 350px;">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                    <i class="bi bi-image fs-1 text-muted"></i>
                </div>
            @endif
        </div>
        @if($product->images->count() > 1)
            <div class="d-flex gap-2 mt-2 flex-wrap">
                @foreach($product->images as $img)
                    <img src="{{ asset($img->image_path) }}" alt="Thumbnail" class="rounded-3 border object-fit-cover" style="width:64px;height:64px;cursor:pointer;" onclick="document.getElementById('userMainProdImg').src=this.src;">
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 h-100">
            <div class="d-flex gap-2 mb-2">
                <span class="badge badge-coral rounded-pill text-uppercase">{{ str_replace('_', ' ', $product->category) }}</span>
                <span class="badge bg-light text-dark border rounded-pill">{{ str_replace('_', ' ', $product->item_condition) }}</span>
                <x-status-badge :status="$product->status" />
            </div>
            <h1 class="h4 fw-bold mb-1">{{ $product->name }}</h1>
            <div class="h4 fw-bold text-success mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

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

            <h2 class="h6 fw-bold">Deskripsi</h2>
            <p class="text-muted mb-3" style="white-space: pre-line;">{{ $product->description }}</p>

            <div class="mt-auto">
                @if((int) $product->seller_id === (int) auth()->id())
                    <a href="{{ route('user.products.edit', $product) }}" class="btn btn-outline-success w-100 rounded-pill fw-bold">
                        <i class="bi bi-pencil me-1"></i> Kelola Produk Saya
                    </a>
                @elseif($product->status === 'active' && $product->stock > 0)
                    <a href="{{ route('user.orders.create', $product) }}" class="btn btn-coral w-100 rounded-pill fw-bold">
                        <i class="bi bi-bag-check me-1"></i> Beli Sekarang
                    </a>
                @else
                    <button type="button" class="btn btn-secondary w-100 rounded-pill" disabled>Stok Habis / Tidak Aktif</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
