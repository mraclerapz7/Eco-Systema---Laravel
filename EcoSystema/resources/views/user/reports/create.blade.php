{{-- Halaman formulir laporan penumpukan sampah dengan pemilih koordinat peta --}}
@extends('layouts.user')

@section('title', 'Lapor Penumpukan Sampah — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Laporan Lingkungan"
    title="Lapor Titik"
    highlight="Sampah"
    subtitle="Klik peta untuk menandai titik koordinat lokasi penumpukan sampah yang perlu ditangani.">
    <x-slot:actions>
        <a href="{{ route('user.reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-list-check me-1"></i> Laporan Saya
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3">
                <form action="{{ route('user.reports.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul Laporan</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Misal: Tumpukan Sampah Plastik Pinggir Jalan" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Kategori Sampah Dominan</label>
                        <select name="waste_category_id" class="form-select @error('waste_category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (int) old('waste_category_id') === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Alamat / Patokan Lokasi</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Jl. Raya Pajajaran No. ..." required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Latitude</label>
                            <input type="text" id="reportLat" name="latitude" value="{{ old('latitude', '-6.5971000') }}" class="form-control @error('latitude') is-invalid @enderror" required readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Longitude</label>
                            <input type="text" id="reportLng" name="longitude" value="{{ old('longitude', '106.8060000') }}" class="form-control @error('longitude') is-invalid @enderror" required readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi Kondisi</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan perkiraan volume dan kondisi sekitar..." required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Foto Lokasi (Opsional, maks 2MB)</label>
                        <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                    </div>

                    <button type="submit" class="btn btn-coral w-100 rounded-pill fw-bold">
                        <i class="bi bi-send me-1"></i> Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="fw-bold small mb-2 text-success"><i class="bi bi-cursor-fill me-1"></i>Klik di mana saja pada peta untuk mengisi koordinat otomatis</div>
            <div id="reportPickerMap" style="height: 460px; width: 100%;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/map.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.initEcoMap('reportPickerMap', [], [], {
            picker: true,
            latInput: 'reportLat',
            lngInput: 'reportLng',
        });
    });
</script>
@endpush
