{{-- Halaman publik peta lokasi bank sampah dan titik laporan sampah --}}
@extends('layouts.guest')

@section('title', 'Waste Map — Eco Systema')

@section('content')
<div class="container" style="padding-top: 7rem; padding-bottom: 4rem;">
    <x-page-header
        eyebrow="Eco Map Publik"
        title="Peta Lokasi Bank Sampah &"
        highlight="Titik Laporan"
        subtitle="Temukan titik pengumpulan sampah terdekat (pin hijau) serta laporan kondisi sampah di sekitar Anda (pin oranye).">
        <x-slot:actions>
            <a href="{{ route('login') }}" class="btn btn-gradient rounded-pill px-4">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Setor / Lapor
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('guest.map') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Cari Lokasi / Alamat</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Contoh: Bogor Tengah, Pajajaran...">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Filter Kategori Laporan</label>
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (int)$categoryId === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-gradient flex-grow-1">Terapkan</button>
                    <a href="{{ route('guest.map') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-2">
                <div id="guestWasteMap" style="height: 500px; width: 100%;"></div>
            </div>
            <div class="d-flex gap-4 mt-2 small text-muted px-2">
                <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#10B981;"></span> Titik Pengumpulan Aktif ({{ $points->count() }})</span>
                <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#F97316;"></span> Laporan Sampah Terverifikasi ({{ $reports->count() }})</span>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0">Daftar Titik Pengumpulan</h2>
                </div>
                <div class="list-group list-group-flush" style="max-height: 460px; overflow-y: auto;">
                    @forelse($points as $point)
                        <div class="list-group-item p-3">
                            <div class="fw-bold text-dark mb-1">{{ $point->name }}</div>
                            <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1 text-success"></i>{{ $point->address }}</div>
                            <div class="small text-muted mb-2"><i class="bi bi-clock me-1"></i>{{ $point->operating_hours ?? '-' }}</div>
                            <div class="d-flex gap-2">
                                <a href="https://www.google.com/maps/dir/?api=1&destination={{ $point->latitude }},{{ $point->longitude }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success rounded-pill">
                                    Get Directions
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-sm btn-success rounded-pill">
                                    Setor Sampah
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">Tidak ada titik pengumpulan yang cocok.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/map.js'])
@php
    $mappedReports = $reports->map(fn ($r) => [
        'id' => $r->id,
        'title' => $r->title,
        'address' => $r->address,
        'latitude' => $r->latitude,
        'longitude' => $r->longitude,
        'category_name' => $r->category?->name,
    ])->values();
@endphp
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        const points = @json($points);
        const reports = @json($mappedReports);
        window.initEcoMap('guestWasteMap', points, reports);
    });
</script>
@endpush
