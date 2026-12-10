{{-- Halaman manajemen akun pengguna (anggota) beserta saldo wallet dan export Excel --}}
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
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-sm btn-coral rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#importUsersModal">
                <i class="bi bi-file-earmark-arrow-up me-1"></i> Import Excel
            </button>
            <a href="{{ route('admin.users.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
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

<div class="modal fade" id="importUsersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Import Pengguna dari Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-light border rounded-3 small mb-3">
                        <div class="fw-semibold mb-1">Format kolom header yang didukung:</div>
                        <code>nama</code>, <code>email</code>, <code>telepon</code> (opsional), <code>password</code> (opsional, default: <code>password</code>), <code>status</code> (<code>active</code> / <code>suspended</code>).
                        <div class="mt-2">
                            <a href="{{ route('admin.users.template') }}" class="text-success fw-semibold text-decoration-none">
                                <i class="bi bi-download me-1"></i> Unduh Template Excel
                            </a>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Pilih File Excel / CSV</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">Maksimal 5 MB (.xlsx, .xls, .csv). Akun otomatis dibuat dengan role user dan Eco Wallet.</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-coral rounded-pill px-3">
                        <i class="bi bi-upload me-1"></i> Import Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
