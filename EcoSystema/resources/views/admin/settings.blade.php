{{-- Halaman pengaturan sistem (kurs Eco Coins, minimal withdraw) dan profil Admin --}}
@extends('layouts.admin')

@section('title', 'Pengaturan Sistem — Admin Eco Systema')
@section('breadcrumb', 'Pengaturan')

@section('content')
<x-page-header
    eyebrow="Konfigurasi Sistem"
    title="Pengaturan"
    highlight="Eco Systema"
    subtitle="Atur kurs konversi Eco Coins ke Rupiah, minimal withdraw, serta profil akun Administrator." />

<div class="row g-3">
    <!-- System Settings -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-sliders text-success me-2"></i>Tarif &amp; Batas Transaksi</h2>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="coinRateInput" class="form-label fw-bold small">Nilai Tukar 1 Eco Coin ke Rupiah (`coin_rate`)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="1" min="1" name="coin_rate" id="coinRateInput" value="{{ old('coin_rate', $coinRate) }}" class="form-control" required>
                        </div>
                        <div class="small text-success fw-semibold mt-1" id="coinRatePreview">
                            100 Eco Coins = Rp {{ number_format($coinRate * 100, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Minimal Penarikan Dana (`min_withdraw`)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="1000" min="1000" name="min_withdraw" value="{{ old('min_withdraw', $minWithdraw) }}" class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient rounded-pill px-4 fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Admin Profile -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-person-gear text-success me-2"></i>Profil Administrator</h2>
            </div>
            <div class="card-body p-3">
                <form action="{{ route('admin.settings.profile') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Admin</label>
                        <input type="text" name="name" value="{{ old('name', $admin->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Email (Read-Only)</label>
                        <input type="email" value="{{ $admin->email }}" class="form-control bg-light" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">No. Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="form-control">
                    </div>

                    <hr>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Sandi Saat Ini</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Sandi Baru</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Konfirmasi</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-outline-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-person-check me-1"></i> Perbarui Profil Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('coinRateInput');
        const preview = document.getElementById('coinRatePreview');
        input?.addEventListener('input', () => {
            const val = parseFloat(input.value) || 0;
            preview.textContent = '100 Eco Coins = Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val * 100));
        });
    });
</script>
@endpush
