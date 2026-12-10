{{-- Halaman formulir pengajuan penarikan saldo Eco Wallet --}}
@extends('layouts.user')

@section('title', 'Ajukan Withdraw — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Penarikan Dana"
    title="Ajukan"
    highlight="Withdraw"
    subtitle="Saldo akan ditahan saat pengajuan dikirim dan diproses manual oleh Admin.">
    <x-slot:actions>
        <a href="{{ route('user.withdrawals.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Riwayat Withdraw
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
                <div class="p-3 rounded-4 bg-success-subtle d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="small text-muted">Saldo IDR Tersedia</div>
                        <div class="h5 fw-bold text-success mb-0">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Minimal Penarikan</div>
                        <div class="fw-bold">Rp {{ number_format($minWithdraw, 0, ',', '.') }}</div>
                    </div>
                </div>

                <form action="{{ route('user.withdrawals.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nominal Penarikan (Rp)</label>
                        <input type="number" step="1000" min="{{ $minWithdraw }}" max="{{ floor($wallet->balance) }}" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" placeholder="Minimal {{ number_format($minWithdraw, 0, ',', '.') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Metode Pembayaran (Bank / E-Wallet)</label>
                        <select name="method" class="form-select @error('method') is-invalid @enderror" required>
                            <option value="">-- Pilih Metode --</option>
                            @foreach(['BCA', 'BRI', 'BNI', 'Mandiri', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $m)
                                <option value="{{ $m }}" {{ old('method') === $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Pemilik Rekening / Akun</label>
                            <input type="text" name="account_name" value="{{ old('account_name', auth()->user()->name) }}" class="form-control @error('account_name') is-invalid @enderror" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nomor Rekening / No. HP E-Wallet</label>
                            <input type="text" name="account_number" value="{{ old('account_number') }}" class="form-control @error('account_number') is-invalid @enderror" placeholder="Contoh: 08123456789" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient w-100 rounded-pill fw-bold" {{ $wallet->balance < $minWithdraw ? 'disabled' : '' }}>
                        <i class="bi bi-send-check me-1"></i> Kirim Pengajuan Withdraw
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
