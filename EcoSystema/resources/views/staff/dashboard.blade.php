{{-- Halaman dashboard petugas: statistik titik pengumpulan, antrean inspeksi, dan grafik kategori --}}
@extends('layouts.staff')

@section('title', 'Dashboard Petugas — Eco Systema')

@section('content')
<div class="hero-ecosys rounded-4 p-3 p-md-4 mb-3 shadow-sm">
    <div class="row align-items-center gy-2">
        <div class="col-lg-8">
            <span class="badge rounded-pill bg-light text-success px-2 py-1 mb-2 fw-semibold" style="font-size:0.7rem;">
                <i class="bi bi-geo-alt-fill me-1"></i>{{ $staff->collectionPoint?->name ?? 'Belum Ditugaskan' }}
            </span>
            <h1 class="h4 fw-bold mb-1">Selamat Bertugas, {{ $staff->name }}!</h1>
            <p class="text-white-50 small mb-0">
                Terima fisik setoran di titik pengumpulan, lakukan penimbangan berat aktual, dan unggah bukti foto pemeriksaan.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('staff.submissions.index') }}" class="btn btn-sm rounded-pill px-3 fw-bold text-dark" style="background-color: var(--eco-lime);">
                <i class="bi bi-clipboard-check me-1"></i> Proses Antrean ({{ $pendingInspection }})
            </a>
        </div>
    </div>
</div>

<!-- 4 Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3">
        <x-stat-card
            label="Total Kg Ditangani"
            :value="number_format($totalKgHandled, 2, ',', '.') . ' kg'"
            icon="bi-box-seam"
            hint="Di titik pengumpulan Anda"
            accent="teal" />
    </div>
    <div class="col-sm-6 col-lg-3">
        <x-stat-card
            label="Perlu Diperiksa"
            :value="$pendingInspection"
            icon="bi-hourglass-split"
            hint="Pending & Received"
            accent="amber" />
    </div>
    <div class="col-sm-6 col-lg-3">
        <x-stat-card
            label="Selesai Diperiksa"
            :value="$completedCount"
            icon="bi-check2-circle"
            hint="Inspected & Approved"
            accent="sky" />
    </div>
    <div class="col-sm-6 col-lg-3">
        <x-stat-card
            label="Setoran Hari Ini"
            :value="$todayCount"
            icon="bi-calendar-check"
            hint="Pengajuan masuk hari ini"
            accent="indigo" />
    </div>
</div>

<div class="row g-3 mb-3">
    <!-- Antrean Terbaru -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Antrean Pengajuan Terbaru</h2>
                <a href="{{ route('staff.submissions.index') }}" class="small text-success text-decoration-none fw-semibold">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted">
                        <tr>
                            <th>Kode</th>
                            <th>Penyetor</th>
                            <th>Kategori</th>
                            <th>Est. Berat</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSubmissions as $sub)
                            <tr>
                                <td class="fw-bold">#{{ $sub->code }}</td>
                                <td>{{ $sub->user?->name }}</td>
                                <td>{{ $sub->category?->name }}</td>
                                <td>{{ number_format($sub->estimated_weight, 2, ',', '.') }} kg</td>
                                <td><x-status-badge :status="$sub->status" /></td>
                                <td class="text-end">
                                    <a href="{{ route('staff.submissions.show', $sub) }}" class="btn btn-sm btn-gradient rounded-pill px-3">Proses</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada antrean pengajuan saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Berat Sampah per Kategori (kg)</h2>
            </div>
            <div class="card-body p-3">
                <div style="height: 220px;">
                    <canvas id="staffCategoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pemeriksaan Terakhir Saya -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Pemeriksaan Terakhir Anda</h2>
        <a href="{{ route('staff.history') }}" class="small text-success text-decoration-none fw-semibold">Riwayat Lengkap</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Waktu Periksa</th>
                    <th>Kode</th>
                    <th>Penyetor</th>
                    <th>Kategori</th>
                    <th>Berat Aktual</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentInspections as $insp)
                    <tr>
                        <td class="small text-muted">{{ $insp->inspected_at?->format('d M Y H:i') }}</td>
                        <td class="fw-bold"><a href="{{ route('staff.submissions.show', $insp) }}" class="text-decoration-none text-dark">#{{ $insp->code }}</a></td>
                        <td>{{ $insp->user?->name }}</td>
                        <td>{{ $insp->category?->name }}</td>
                        <td class="fw-bold text-success">{{ $insp->actual_weight ? number_format($insp->actual_weight, 2, ',', '.') . ' kg' : '-' }}</td>
                        <td><x-status-badge :status="$insp->status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada pemeriksaan yang dilakukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/charts.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.renderBarChart(
            'staffCategoryChart',
            @json($chartLabels),
            @json($chartData),
            'Total Kg',
            '#6366F1'
        );
    });
</script>
@endpush
