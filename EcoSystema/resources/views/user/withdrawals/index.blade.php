{{-- Halaman riwayat pengajuan penarikan saldo user --}}
@extends('layouts.user')

@section('title', 'Riwayat Withdraw — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Penarikan Dana"
    title="Riwayat"
    highlight="Withdraw"
    subtitle="Ajukan penarikan saldo Eco Wallet ke rekening bank atau e-wallet Anda.">
    <x-slot:actions>
        <a href="{{ route('user.wallet') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-wallet2 me-1"></i> Eco Wallet
        </a>
        <a href="{{ route('user.withdrawals.create') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Ajukan Withdraw
        </a>
    </x-slot:actions>
</x-page-header>

<div class="alert alert-light border rounded-4 d-flex flex-wrap justify-content-between align-items-center mb-3">
    <div>
        <span class="small text-muted">Saldo Tersedia untuk Penarikan:</span>
        <span class="fw-bold text-success fs-5 ms-2">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</span>
    </div>
    <span class="small text-muted">Minimal withdraw: <strong>Rp {{ number_format($minWithdraw, 0, ',', '.') }}</strong></span>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Tanggal</th>
                    <th>Metode &amp; Rekening</th>
                    <th>Nominal</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse($withdrawals as $wd)
                    <tr>
                        <td class="small text-muted">{{ $wd->created_at?->format('d M Y H:i') }}</td>
                        <td>
                            <div class="fw-bold">{{ $wd->method }}</div>
                            <small class="text-muted">{{ $wd->account_name }} — {{ $wd->account_number }}</small>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($wd->amount, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$wd->status" /></td>
                        <td class="small text-muted">{{ $wd->admin_notes ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada pengajuan withdraw.</td>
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
@endsection
