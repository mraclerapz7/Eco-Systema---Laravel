{{-- Halaman formulir tambah produk jualan baru oleh user --}}
@extends('layouts.user')

@section('title', 'Jual Produk Baru — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Penjual Marketplace"
    title="Tambah"
    highlight="Produk"
    subtitle="Unggah barang preloved atau kerajinan daur ulang Anda untuk dimoderasi Admin.">
    <x-slot:actions>
        <a href="{{ route('user.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Produk Saya
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('user.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kategori</label>
                    <select name="category" class="form-select" required>
                        @foreach(['elektronik' => 'Elektronik', 'fashion' => 'Fashion', 'furniture' => 'Furniture', 'buku' => 'Buku', 'rumah_tangga' => 'Rumah Tangga', 'kerajinan' => 'Kerajinan'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('category') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Kondisi Barang</label>
                    <select name="item_condition" class="form-select" required>
                        <option value="like_new" {{ old('item_condition') === 'like_new' ? 'selected' : '' }}>Like New</option>
                        <option value="good" {{ old('item_condition', 'good') === 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ old('item_condition') === 'fair' ? 'selected' : '' }}>Fair</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Harga (Rp)</label>
                    <input type="number" step="500" min="1000" name="price" value="{{ old('price') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Stok (Unit)</label>
                    <input type="number" min="1" name="stock" value="{{ old('stock', 1) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Foto Produk (Bisa lebih dari 1)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold small">Deskripsi Produk</label>
                    <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan kondisi barang, ukuran, kelengkapan..." required>{{ old('description') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-coral rounded-pill px-4 fw-bold mt-3">
                <i class="bi bi-cloud-upload me-1"></i> Simpan &amp; Ajukan Moderasi
            </button>
        </form>
    </div>
</div>
@endsection
