{{-- Halaman edit produk jualan milik user --}}
@extends('layouts.user')

@section('title', 'Edit Produk — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Penjual Marketplace"
    title="Edit"
    highlight="Produk"
    :subtitle="'Memperbarui: ' . $product->name">
    <x-slot:actions>
        <a href="{{ route('user.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('user.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kategori</label>
                    <select name="category" class="form-select" required>
                        @foreach(['elektronik' => 'Elektronik', 'fashion' => 'Fashion', 'furniture' => 'Furniture', 'buku' => 'Buku', 'rumah_tangga' => 'Rumah Tangga', 'kerajinan' => 'Kerajinan'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('category', $product->category) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kondisi Barang</label>
                    <select name="item_condition" class="form-select" required>
                        <option value="like_new" {{ old('item_condition', $product->item_condition) === 'like_new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ old('item_condition', $product->item_condition) === 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ old('item_condition', $product->item_condition) === 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Harga (Rp)</label>
                    <input type="number" step="500" min="1000" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Stok (Unit)</label>
                    <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Tambah Foto Baru (Opsional)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold small">Deskripsi Produk</label>
                    <textarea name="description" rows="4" class="form-control" required>{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            @if($product->images->isNotEmpty())
                <div class="mt-3">
                    <div class="small fw-bold mb-2">Foto Saat Ini</div>
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($product->images as $img)
                            <img src="{{ asset($img->image_path) }}" alt="Product" class="rounded-3 border object-fit-cover" style="width:76px;height:76px;">
                        @endforeach
                    </div>
                </div>
            @endif

            <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-bold mt-3">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
