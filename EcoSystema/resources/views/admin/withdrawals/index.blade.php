{{-- Halaman manajemen persetujuan penarikan saldo (withdraw) dan export laporan --}}
@extends('layouts.admin')

@section('title', 'Manajemen Withdraw — Admin Eco Systema')
@section('breadcrumb', 'Withdraw')

@section('content')
<x-page-header
    eyebrow="Finance &amp; Payout"
    title="Permintaan"
    highlight="Withdraw"
    subtitle="Setujui, tolak (refund otomatis), atau tandai lunas permintaan penarikan saldo pengguna.">
    <x-slot:actions>
        <a href="{{ route('admin.withdrawals.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('admin.withdrawals.pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <x-stat-card label="Total Pending" :value="'Rp ' . number_format($summary['pending'], 0, ',', '.')" icon="bi-hourglass-split" accent="amber" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Siap Dibayar (Approved)" :value="'Rp ' . number_format($summary['approved'], 0, ',', '.')" icon="bi-check2-circle" accent="sky" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Total Sudah Dibayar (Paid)" :value="'Rp ' . number_format($summary['paid'], 0, ',', '.')" icon="bi-cash-stack" accent="emerald" />
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link rounded-pill {{ !request('status') ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.withdrawals.index') }}">Semua</a>
            </li>
            @foreach(['pending', 'approved', 'paid', 'rejected'] as $st)
                <li class="nav-item">
                    <a class="nav-link rounded-pill {{ request('status') === $st ? 'active bg-success' : 'text-dark' }}" href="{{ route('admin.withdrawals.index', ['status' => $st]) }}">{{ ucfirst($st) }}</a>
                </li>
            @endforeach
        </ul>
        <form method="GET" action="{{ route('admin.withdrawals.index') }}" class="d-flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama / no rekening...">
            <button type="submit" class="btn btn-sm btn-gradient px-3">Cari</button>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Tanggal</th>
                    <th>Pengguna</th>
                    <th>Metode &amp; Tujuan</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $wd)
                    <tr>
                        <td class="small text-muted">{{ $wd->created_at?->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-bold">{{ $wd->user?->name }}</div>
                            <small class="text-muted">{{ $wd->user?->email }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $wd->method }}</div>
                            <small class="text-muted">{{ $wd->account_name }} ({{ $wd->account_number }})</small>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($wd->amount, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$wd->status" /></td>
                        <td class="text-end">
                            @if($wd->status === 'pending')
                                <button type="button" class="btn btn-sm btn-gradient rounded-pill" data-bs-toggle="modal" data-bs-target="#wdModal{{ $wd->id }}">Proses</button>
                            @elseif($wd->status === 'approved')
                                <button type="button" class="btn btn-sm btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#wdPaidModal{{ $wd->id }}">Tandai Paid</button>
                            @else
                                <span class="small text-muted">{{ $wd->processor?->name ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada pengajuan withdraw.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($withdrawals->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $withdrawals->links() }}
        </div>
    @endif
</div>

@foreach($withdrawals as $wd)
    @if($wd->status === 'pending')
        <div class="modal fade" id="wdModal{{ $wd->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Proses Withdraw #{{ $wd->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.withdrawals.process', $wd) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p class="small text-muted">
                                Pengguna: <strong>{{ $wd->user?->name }}</strong> • Nominal: <strong>Rp {{ number_format($wd->amount, 0, ',', '.') }}</strong> ({{ $wd->method }} - {{ $wd->account_number }}).
                            </p>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Keputusan</label>
                                <select name="status" class="form-select" required>
                                    <option value="approved">Approve (Siap Ditransfer)</option>
                                    <option value="rejected">Reject (Saldo Dikembalikan Otomatis)</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Catatan Admin (Opsional)</label>
                                <textarea name="admin_notes" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3">Simpan Keputusan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @elseif($wd->status === 'approved')
        <x-modal-confirm
            :id="'wdPaidModal' . $wd->id"
            title="Konfirmasi Transfer Selesai (Paid)"
            :message="'Tandai pencairan dana Rp ' . number_format($wd->amount, 0, ',', '.') . ' ke ' . $wd->account_name . ' telah berhasil ditransfer?'"
            :action="route('admin.withdrawals.process', $wd)"
            confirmText="Ya, Tandai Sudah Dibayar"
            confirmClass="btn-success">
            <input type="hidden" name="status" value="paid">
            <div>
                <label class="form-label small fw-bold">Catatan / Nomor Referensi Transfer</label>
                <input type="text" name="admin_notes" class="form-control" placeholder="Contoh: TRF-BCA-12345">
            </div>
        </x-modal-confirm>
    @endif
@endforeach
@endsection
