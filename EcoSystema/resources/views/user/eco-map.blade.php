{{-- Halaman Eco Map user untuk mencari bank sampah terdekat dan melihat laporan sampah --}}
@extends('layouts.user')

@section('title', 'Eco Map — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Peta Interaktif"
    title="Eco"
    highlight="Map"
    subtitle="Temukan bank sampah terdekat untuk menyetor sampah atau laporkan titik penumpukan sampah.">
    <x-slot:actions>
        <a href="{{ route('user.reports.create') }}" class="btn btn-sm btn-coral rounded-pill px-3">
            <i class="bi bi-flag me-1"></i> Lapor Sampah
        </a>
        <a href="{{ route('user.submissions.create') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Setor Sampah
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('user.map') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari bank sampah atau lokasi laporan...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-sm">
                    <option value="">Semua Kategori Laporan</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (int)$categoryId === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Cari</button>
                <a href="{{ route('user.map') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-2 mb-3">
    <div id="userEcoMap" style="height: 460px; width: 100%;"></div>
</div>

<div class="d-flex gap-4 small text-muted px-2">
    <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#10B981;"></span> Titik Pengumpulan Aktif (Klik pin untuk langsung setor)</span>
    <span><span class="d-inline-block rounded-circle me-1" style="width:12px;height:12px;background:#F97316;"></span> Laporan Sampah Terverifikasi</span>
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
        window.initEcoMap('userEcoMap', points, reports, {
            depositUrl: "{{ route('user.submissions.create') }}"
        });
    });
</script>
@endpush
