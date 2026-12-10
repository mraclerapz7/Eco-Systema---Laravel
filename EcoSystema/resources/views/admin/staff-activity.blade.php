{{-- Halaman monitoring aktivitas inspeksi dan kecepatan kerja petugas (Staff) --}}
@extends('layouts.admin')

@section('title', 'Aktivitas Staff — Admin Eco Systema')
@section('breadcrumb', 'Aktivitas Staff')

@section('content')
<x-page-header
    eyebrow="Monitoring Kinerja"
    title="Aktivitas"
    highlight="Staff"
    subtitle="Pantau kecepatan pemeriksaan petugas dan antrean penimbangan di seluruh titik pengumpulan." />

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <x-stat-card label="Diperiksa Hari Ini" :value="$inspectedToday" icon="bi-clipboard-check" accent="teal" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Menunggu Pemeriksaan" :value="$waitingInspection" icon="bi-hourglass-split" accent="amber" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Rata-rata Durasi Periksa" :value="$avgMinutes . ' menit'" icon="bi-stopwatch" accent="indigo" />
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Jumlah Pemeriksaan per Staff</h2>
            </div>
            <div class="card-body p-3">
                <div style="height: 210px;">
                    <canvas id="staffActivityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0">Filter Riwayat Pemeriksaan</h2>
            </div>
            <div class="card-body p-3">
                <form method="GET" action="{{ route('admin.staff-activity') }}" class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Pilih Staff</label>
                        <select name="staff_id" class="form-select form-select-sm">
                            <option value="">Semua Staff</option>
                            @foreach($staffList as $st)
                                <option value="{{ $st->id }}" {{ (int) request('staff_id') === $st->id ? 'selected' : '' }}>{{ $st->name }} ({{ $st->inspected_submissions_count }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Kode Setoran</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="SUB-...">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-gradient w-100">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Waktu Periksa</th>
                    <th>Staff Pemeriksa</th>
                    <th>Kode &amp; Penyetor</th>
                    <th>Lokasi &amp; Kategori</th>
                    <th>Berat Aktual</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $act)
                    <tr>
                        <td class="small text-muted">{{ $act->inspected_at?->format('d M Y H:i') }}</td>
                        <td class="fw-bold">{{ $act->inspector?->name }}</td>
                        <td>
                            <a href="{{ route('admin.submissions.show', $act) }}" class="fw-bold text-success text-decoration-none">#{{ $act->code }}</a>
                            <div class="small text-muted">{{ $act->user?->name }}</div>
                        </td>
                        <td class="small">
                            <div>{{ $act->collectionPoint?->name }}</div>
                            <span class="text-muted">{{ $act->category?->name }}</span>
                        </td>
                        <td class="fw-bold">{{ number_format($act->actual_weight, 2, ',', '.') }} kg</td>
                        <td><x-status-badge :status="$act->status" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada aktivitas pemeriksaan Staff.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($activities->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $activities->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
@vite(['resources/js/charts.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.renderBarChart('staffActivityChart', @json($chartLabels), @json($chartData), 'Setoran Diperiksa', '#10B981');
    });
</script>
@endpush
