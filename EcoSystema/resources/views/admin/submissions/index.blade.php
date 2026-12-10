{{-- Halaman daftar verifikasi setoran sampah beserta filter, export Excel, dan PDF --}}
@extends('layouts.admin')

@section('title', 'Verifikasi Setoran — Admin Eco Systema')
@section('breadcrumb', 'Verifikasi Setoran')

@section('content')
<x-page-header
    eyebrow="Persetujuan Akhir"
    title="Verifikasi"
    highlight="Setoran Sampah"
    subtitle="Hanya setoran berstatus Inspected yang dapat disetujui Admin untuk menerbitkan Eco Coins.">
    <x-slot:actions>
        <a href="{{ route('admin.submissions.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('admin.submissions.pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Status Tabs & Filters -->
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <ul class="nav nav-pills gap-1 mb-2">
            <li class="nav-item">
                <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.submissions.index') }}">Semua</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill {{ request('status') === 'inspected' ? 'active bg-warning text-dark' : 'text-dark' }}" href="{{ route('admin.submissions.index', ['status' => 'inspected']) }}">
                    Perlu Verifikasi ({{ $inspectedCount }})
                </a>
            </li>
            @foreach(['pending', 'received', 'approved', 'rejected', 'cancelled'] as $st)
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ request('status') === $st ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.submissions.index', ['status' => $st]) }}">
                        {{ ucfirst($st) }}
                    </a>
                </li>
            @endforeach
        </ul>

        <form method="GET" action="{{ route('admin.submissions.index') }}" class="row g-2 align-items-end">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode / penyetor...">
            </div>
            <div class="col-md-3">
                <select name="collection_point_id" class="form-select form-select-sm">
                    <option value="">Semua Titik Pengumpulan</option>
                    @foreach($points as $pt)
                        <option value="{{ $pt->id }}" {{ (int) request('collection_point_id') === $pt->id ? 'selected' : '' }}>{{ $pt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="waste_category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (int) request('waste_category_id') === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm" title="Dari tanggal">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Filter</button>
                <a href="{{ route('admin.submissions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode</th>
                    <th>Penyetor</th>
                    <th>Lokasi &amp; Staff</th>
                    <th>Kategori</th>
                    <th>Est. vs Aktual</th>
                    <th>Koin</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    @php
                        $diffPct = ($sub->actual_weight && $sub->estimated_weight > 0)
                            ? abs(($sub->actual_weight - $sub->estimated_weight) / $sub->estimated_weight) * 100
                            : 0;
                    @endphp
                    <tr>
                        <td class="fw-bold">#{{ $sub->code }}</td>
                        <td>{{ $sub->user?->name }}</td>
                        <td class="small">
                            <div class="fw-semibold">{{ $sub->collectionPoint?->name }}</div>
                            <span class="text-muted">Staff: {{ $sub->inspector?->name ?? '-' }}</span>
                        </td>
                        <td>{{ $sub->category?->name }}</td>
                        <td>
                            {{ number_format($sub->estimated_weight, 2, ',', '.') }} kg
                            → <strong>{{ $sub->actual_weight ? number_format($sub->actual_weight, 2, ',', '.') . ' kg' : '-' }}</strong>
                            @if($diffPct > 30)
                                <span class="badge text-bg-warning text-dark ms-1" title="Selisih lebih dari 30%">! {{ round($diffPct) }}%</span>
                            @endif
                        </td>
                        <td class="fw-bold text-success">{{ number_format($sub->coins_earned, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$sub->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('admin.submissions.show', $sub) }}" class="btn btn-sm {{ $sub->status === 'inspected' ? 'btn-gradient' : 'btn-outline-success' }} rounded-pill px-3">
                                {{ $sub->status === 'inspected' ? 'Verifikasi' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Tidak ada data setoran sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($submissions->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $submissions->links() }}
        </div>
    @endif
</div>
@endsection
