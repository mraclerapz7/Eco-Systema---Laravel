{{-- Halaman dashboard Admin: ringkasan statistik, antrean verifikasi, top lokasi, dan 3 grafik --}}
@extends('layouts.admin')

@section('title', 'Admin Dashboard — Eco Systema')
@section('breadcrumb', 'Dashboard')

@section('content')
<x-page-header
    eyebrow="Overview Ekosistem"
    title="Dashboard"
    highlight="Admin"
    subtitle="Ringkasan statistik operasional bank sampah, moderasi marketplace, dan pencairan dana." />

<!-- 6 Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Total Pengguna" :value="$stats['users']" icon="bi-people" accent="indigo" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Total Staff Aktif" :value="$stats['staff']" icon="bi-person-badge" accent="sky" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Total Kg Terkelola" :value="number_format($stats['total_kg'], 2, ',', '.') . ' kg'" icon="bi-recycle" accent="emerald" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Transaksi Marketplace" :value="$stats['total_transactions']" icon="bi-receipt" accent="coral" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Total Laporan Sampah" :value="$stats['total_reports']" icon="bi-flag" accent="amber" />
    </div>
    <div class="col-sm-6 col-xl-4">
        <x-stat-card label="Menunggu Verifikasi" :value="$stats['pending_verifications']" icon="bi-hourglass-split" accent="danger" hint="Setoran status inspected" />
    </div>
</div>

<!-- Needs Attention & Top Points -->
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-bell-fill text-warning me-2"></i>Perlu Tindak Lanjut Admin</h2>
            </div>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                    <div>
                        <div class="fw-semibold">Verifikasi Setoran (Inspected)</div>
                        <small class="text-muted">Setoran sudah ditimbang Staff, siap diberi koin</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill badge-indigo">{{ $attention['submissions'] }}</span>
                        <a href="{{ route('admin.submissions.index', ['status' => 'inspected']) }}" class="btn btn-sm btn-outline-primary rounded-pill">Review</a>
                    </div>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                    <div>
                        <div class="fw-semibold">Pengajuan Withdraw Pending</div>
                        <small class="text-muted">Permintaan penarikan dana pengguna</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill badge-amber">{{ $attention['withdrawals'] }}</span>
                        <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning rounded-pill">Review</a>
                    </div>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                    <div>
                        <div class="fw-semibold">Moderasi Produk Marketplace</div>
                        <small class="text-muted">Produk baru menunggu persetujuan tayang</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill badge-coral">{{ $attention['products'] }}</span>
                        <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-danger rounded-pill">Review</a>
                    </div>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                    <div>
                        <div class="fw-semibold">Laporan Sampah Baru</div>
                        <small class="text-muted">Laporan warga menunggu verifikasi/penugasan</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-pill badge-sky">{{ $attention['reports'] }}</span>
                        <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-info rounded-pill">Review</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Ranking Titik Pengumpulan (Kg Disetujui)</h2>
                <a href="{{ route('admin.collection-points.index') }}" class="small text-success text-decoration-none fw-semibold">Kelola Lokasi</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($topPoints as $idx => $point)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-success-subtle text-success fw-bold d-inline-flex align-items-center justify-content-center" style="width:26px;height:26px;font-size:0.72rem;">{{ $idx + 1 }}</span>
                            <div>
                                <div class="fw-semibold">{{ $point->name }}</div>
                                <small class="text-muted">{{ Str::limit($point->address, 50) }}</small>
                            </div>
                        </div>
                        <span class="fw-bold text-success text-nowrap">{{ number_format($point->total_kg ?? 0, 2, ',', '.') }} kg</span>
                    </div>
                @empty
                    <div class="p-3 text-center text-muted small">Belum ada data titik pengumpulan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- 3 Charts -->
<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Berat Sampah Bulanan (kg)</h2>
            </div>
            <div class="card-body p-3">
                <div style="height: 215px;">
                    <canvas id="adminMonthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Komposisi Kategori (kg)</h2>
            </div>
            <div class="card-body p-3">
                <div style="height: 215px;">
                    <canvas id="adminCategoryDoughnut"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Aktivitas 7 Hari</h2>
            </div>
            <div class="card-body p-3">
                <div style="height: 215px;">
                    <canvas id="adminWeeklyLine"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Submissions -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Setoran Terbaru</h2>
        <a href="{{ route('admin.submissions.index') }}" class="small text-success text-decoration-none fw-semibold">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode</th>
                    <th>Pengguna</th>
                    <th>Kategori &amp; Titik</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentSubmissions as $sub)
                    <tr>
                        <td class="fw-bold">#{{ $sub->code }}</td>
                        <td>{{ $sub->user?->name }}</td>
                        <td class="small">
                            <div class="fw-semibold">{{ $sub->category?->name }}</div>
                            <span class="text-muted">{{ $sub->collectionPoint?->name }}</span>
                        </td>
                        <td>{{ $sub->actual_weight ? number_format($sub->actual_weight, 2, ',', '.') . ' kg' : number_format($sub->estimated_weight, 2, ',', '.') . ' kg (est)' }}</td>
                        <td><x-status-badge :status="$sub->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('admin.submissions.show', $sub) }}" class="btn btn-sm btn-outline-success rounded-pill">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
@vite(['resources/js/charts.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.renderBarChart('adminMonthlyChart', @json($monthlyLabels), @json($monthlyKg), 'Kg Disetujui', '#0EA5E9');
        window.renderDoughnutChart('adminCategoryDoughnut', @json($catLabels), @json($catData));
        window.renderLineChart('adminWeeklyLine', @json($weeklyLabels), @json($weeklyCounts), 'Pengajuan', '#6366F1');
    });
</script>
@endpush
