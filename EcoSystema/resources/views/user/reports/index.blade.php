{{-- Halaman daftar riwayat laporan sampah yang dikirim oleh user --}}
@extends('layouts.user')

@section('title', 'Laporan Sampah Saya — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Laporan Lingkungan"
    title="Laporan Sampah"
    highlight="Saya"
    subtitle="Pantau status tindak lanjut laporan lokasi sampah yang Anda kirimkan.">
    <x-slot:actions>
        <a href="{{ route('user.reports.create') }}" class="btn btn-sm btn-coral rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Buat Laporan Baru
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('user.reports.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari judul laporan...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending', 'verified', 'assigned', 'resolved', 'rejected'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Filter</button>
                <a href="{{ route('user.reports.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul &amp; Alamat</th>
                    <th>Kategori</th>
                    <th>Petugas Ditugaskan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $rep)
                    <tr>
                        <td class="small text-muted">{{ $rep->created_at?->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $rep->title }}</div>
                            <small class="text-muted">{{ $rep->address }}</small>
                        </td>
                        <td>{{ $rep->category?->name }}</td>
                        <td>{{ $rep->assignedStaff?->name ?? '-' }}</td>
                        <td><x-status-badge :status="$rep->status" /></td>
                        <td class="small text-muted">{{ $rep->admin_notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Anda belum pernah mengirim laporan sampah.</td>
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
