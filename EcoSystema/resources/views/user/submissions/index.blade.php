{{-- Halaman riwayat pengajuan setor sampah user beserta filter dan export Excel --}}
@extends('layouts.user')

@section('title', 'Riwayat Setoran Saya — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Riwayat Setoran"
    title="Setoran Sampah"
    highlight="Saya"
    subtitle="Pantau status pemeriksaan Staff dan persetujuan Admin untuk setiap setoran Anda.">
    <x-slot:actions>
        <a href="{{ route('user.submissions.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('user.submissions.create') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Setor Baru
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filter -->
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('user.submissions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari Kode</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="SUB-...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'received', 'inspected', 'approved', 'rejected', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Filter</button>
                <a href="{{ route('user.submissions.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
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
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'dir' => ($sort === 'created_at' && $dir === 'desc') ? 'asc' : 'desc']) }}" class="text-decoration-none text-dark">
                            Tanggal <i class="bi bi-arrow-down-up"></i>
                        </a>
                    </th>
                    <th>Kategori &amp; Lokasi</th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'estimated_weight', 'dir' => ($sort === 'estimated_weight' && $dir === 'desc') ? 'asc' : 'desc']) }}" class="text-decoration-none text-dark">
                            Estimasi <i class="bi bi-arrow-down-up"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'actual_weight', 'dir' => ($sort === 'actual_weight' && $dir === 'desc') ? 'asc' : 'desc']) }}" class="text-decoration-none text-dark">
                            Aktual <i class="bi bi-arrow-down-up"></i>
                        </a>
                    </th>
                    <th>
                        <a href="{{ request()->fullUrlWithQuery(['sort' => 'coins_earned', 'dir' => ($sort === 'coins_earned' && $dir === 'desc') ? 'asc' : 'desc']) }}" class="text-decoration-none text-dark">
                            Eco Coins <i class="bi bi-arrow-down-up"></i>
                        </a>
                    </th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                    <tr>
                        <td class="fw-bold">#{{ $sub->code }}</td>
                        <td class="small text-muted">{{ $sub->created_at?->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $sub->category?->name }}</div>
                            <small class="text-muted">{{ $sub->collectionPoint?->name }}</small>
                        </td>
                        <td>{{ number_format($sub->estimated_weight, 2, ',', '.') }} kg</td>
                        <td>
                            @if($sub->actual_weight)
                                <strong class="text-success">{{ number_format($sub->actual_weight, 2, ',', '.') }} kg</strong>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-bold text-success">{{ number_format($sub->coins_earned, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$sub->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('user.submissions.show', $sub) }}" class="btn btn-sm btn-outline-success rounded-pill">Detail</a>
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
