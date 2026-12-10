{{-- Halaman detail profil pengguna, riwayat transaksi wallet, setoran, dan pesanan --}}
@extends('layouts.admin')

@section('title', 'Detail Pengguna — Admin Eco Systema')
@section('breadcrumb', 'Detail Pengguna')

@section('content')
<x-page-header
    eyebrow="Profil Anggota"
    :title="$user->name"
    :subtitle="$user->email . ' • Telepon: ' . ($user->phone ?? '-')">
    <x-slot:actions>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Kembali</a>
        <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm {{ $user->status === 'active' ? 'btn-danger' : 'btn-success' }} rounded-pill px-3">
                {{ $user->status === 'active' ? 'Suspend Akun' : 'Aktifkan Kembali' }}
            </button>
        </form>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <x-stat-card label="Eco Coins" :value="number_format($user->wallet?->eco_coins ?? 0, 0, ',', '.')" icon="bi-coin" accent="amber" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Saldo IDR" :value="'Rp ' . number_format($user->wallet?->balance ?? 0, 0, ',', '.')" icon="bi-wallet2" accent="sky" />
    </div>
    <div class="col-md-4">
        <x-stat-card label="Total Setoran" :value="$user->submissions->count()" icon="bi-recycle" accent="coral" />
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="h6 fw-bold mb-0">Riwayat Setoran Terakhir</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th>Berat</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->submissions->take(10) as $sub)
                            <tr>
                                <td class="fw-semibold">#{{ $sub->code }}</td>
                                <td>{{ $sub->category?->name }}</td>
                                <td>{{ $sub->actual_weight ?? $sub->estimated_weight }} kg</td>
                                <td><x-status-badge :status="$sub->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-3 text-muted small">Belum ada setoran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h2 class="h6 fw-bold mb-0">Mutasi Dompet Terakhir</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Tipe</th>
                            <th>Keterangan</th>
                            <th class="text-end">Coins / IDR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->wallet?->transactions->take(10) ?? [] as $tx)
                            <tr>
                                <td><span class="badge bg-light text-dark border text-uppercase">{{ $tx->type }}</span></td>
                                <td class="small">{{ Str::limit($tx->description, 40) }}</td>
                                <td class="text-end small fw-bold">
                                    {{ $tx->coins_amount != 0 ? number_format($tx->coins_amount, 0, ',', '.') . ' C' : 'Rp ' . number_format($tx->balance_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-3 text-muted small">Belum ada mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
