{{-- Halaman publik daftar kategori sampah dan tarif Eco Coins per kg --}}
@extends('layouts.guest')

@section('title', 'Kategori Sampah — Eco Systema')

@section('content')
<div class="container" style="padding-top: 7rem; padding-bottom: 4rem;">
    <x-page-header
        eyebrow="Panduan Pemilahan"
        title="Kategori &amp; Tarif"
        highlight="Eco Coins"
        subtitle="Pastikan sampah dalam kondisi bersih dan terpilah sesuai kategori berikut sebelum disetor ke titik pengumpulan.">
        <x-slot:actions>
            <a href="{{ route('register') }}" class="btn btn-gradient rounded-pill px-4">
                Mulai Setor Sampah <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </x-slot:actions>
    </x-page-header>

    @php
        $catThemes = ['bg-success-subtle text-success', 'badge-sky', 'badge-amber', 'badge-indigo', 'badge-coral', 'badge-teal', 'badge-violet'];
    @endphp
    <div class="row g-4">
        @forelse($categories as $idx => $category)
            @php $theme = $catThemes[$idx % count($catThemes)]; @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card stat-card h-100 interactive-card">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="rounded-4 {{ $theme }} d-inline-flex align-items-center justify-content-center" style="width:56px;height:56px;">
                                <i class="bi {{ $category->icon ?: 'bi-recycle' }} fs-3"></i>
                            </span>
                            <div>
                                <h2 class="h5 fw-bold mb-1">{{ $category->name }}</h2>
                                <span class="badge {{ $theme }} rounded-pill">Aktif Diterima</span>
                            </div>
                        </div>
                        <div class="p-3 rounded-3 bg-light d-flex align-items-center justify-content-between">
                            <span class="small text-muted fw-semibold">Reward per Kilogram</span>
                            <span class="fw-bold text-amber fs-5">{{ number_format($category->coins_per_kg, 0, ',', '.') }} Coins/kg</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center">Belum ada kategori sampah aktif.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
