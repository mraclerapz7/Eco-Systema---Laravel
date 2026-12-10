{{-- Halaman riwayat pemeriksaan setoran sampah oleh petugas beserta tingkat persetujuan --}}
@extends('layouts.staff')

@section('title', 'Riwayat Pemeriksaan — Portal Staff')

@section('content')
<x-page-header
    eyebrow="Rekam Kerja Petugas"
    title="Riwayat"
    highlight="Pemeriksaan"
    subtitle="Seluruh setoran sampah yang telah Anda periksa dan timbang.">
    <x-slot:actions>
        <a href="{{ route('staff.history.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <x-stat-card label="Total Pemeriksaan" :value="$totalCount" icon="bi-clipboard-check" accent="indigo" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Total Kg Tertimbang" :value="number_format($totalKg, 2, ',', '.') . ' kg'" icon="bi-speedometer" accent="teal" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Tingkat Persetujuan Admin" :value="$approvalRate . '%'" icon="bi-patch-check" accent="amber" />
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('staff.history') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode setoran...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="inspected" {{ request('status') === 'inspected' ? 'selected' : '' }}>Inspected</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Filter</button>
                <a href="{{ route('staff.history') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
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
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inspections as $item)
                    <tr>
                        <td class="small text-muted">{{ $item->inspected_at?->format('d M Y H:i') }}</td>
                        <td class="fw-bold">#{{ $item->code }}</td>
                        <td>{{ $item->user?->name }}</td>
                        <td>{{ $item->category?->name }}</td>
                        <td class="fw-bold text-success">{{ $item->actual_weight ? number_format($item->actual_weight, 2, ',', '.') . ' kg' : '-' }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('staff.submissions.show', $item) }}" class="btn btn-sm btn-outline-success rounded-pill">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada riwayat pemeriksaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inspections->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $inspections->links() }}
        </div>
    @endif
</div>
@endsection
