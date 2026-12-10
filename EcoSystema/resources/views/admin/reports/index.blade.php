{{-- Halaman daftar laporan penumpukan sampah warga beserta penugasan staff --}}
@extends('layouts.admin')

@section('title', 'Laporan Sampah — Admin Eco Systema')
@section('breadcrumb', 'Laporan Sampah')

@section('content')
<x-page-header
    eyebrow="Pengawasan Lingkungan"
    title="Laporan"
    highlight="Sampah"
    subtitle="Verifikasi laporan warga, tampilkan di Eco Map, dan tugaskan petugas untuk penanganan." />

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="nav nav-pills gap-1">
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.reports.index') }}">Semua</a>
                </li>
                @foreach(['pending', 'verified', 'assigned', 'resolved', 'rejected'] as $st)
                    <li class="nav-item">
                        <a class="nav-link rounded-pill {{ request('status') === $st ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.reports.index', ['status' => $st]) }}">{{ ucfirst($st) }}</a>
                    </li>
                @endforeach
            </ul>
            <form method="GET" action="{{ route('admin.reports.index') }}" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari judul laporan...">
                <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
            </form>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul &amp; Pelapor</th>
                    <th>Kategori</th>
                    <th>Staff Ditugaskan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $rep)
                    <tr>
                        <td class="small text-muted">{{ $rep->created_at?->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $rep->title }}</div>
                            <small class="text-muted">Pelapor: {{ $rep->user?->name }} • {{ Str::limit($rep->address, 45) }}</small>
                        </td>
                        <td>{{ $rep->category?->name }}</td>
                        <td>{{ $rep->assignedStaff?->name ?? '-' }}</td>
                        <td><x-status-badge :status="$rep->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reports.show', $rep) }}" class="btn btn-sm btn-gradient rounded-pill px-3">Tindak Lanjuti</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada laporan sampah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
