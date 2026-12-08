@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Admin Eco Systema')
@section('breadcrumb', 'Pengguna')

@section('content')
<x-page-header
    eyebrow="Master Data"
    title="Manajemen"
    highlight="Pengguna"
    subtitle="Kelola anggota Eco Systema, saldo Eco Wallet, serta status aktivasi akun.">
    <x-slot:actions>
        <a href="{{ route('admin.users.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-gradient flex-grow-1">Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>Telepon</th>
                    <th>Setoran</th>
                    <th>Eco Coins</th>
                    <th>Saldo IDR</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $u->name }}</div>
                            <small class="text-muted">{{ $u->email }}</small>
                        </td>
                        <td class="small">{{ $u->phone ?? '-' }}</td>
                        <td>{{ $u->submissions_count }}×</td>
                        <td class="fw-bold text-success">{{ number_format($u->wallet?->eco_coins ?? 0, 0, ',', '.') }}</td>
                        <td class="fw-semibold">Rp {{ number_format($u->wallet?->balance ?? 0, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$u->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-outline-success rounded-pill">Detail</a>
                            <form action="{{ route('admin.users.toggle', $u) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $u->status === 'active' ? 'btn-outline-danger' : 'btn-outline-primary' }} rounded-pill">
                                    {{ $u->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Tidak ada pengguna ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
