{{-- Halaman Eco Wallet: saldo koin, konversi Eco Coins ke Rupiah, dan mutasi ledger --}}
@extends('layouts.user')

@section('title', 'Eco Wallet — Eco Systema')

@section('content')
<x-page-header
    eyebrow="Dompet Digital"
    title="Eco"
    highlight="Wallet"
    subtitle="Kelola perolehan Eco Coins, konversi ke Saldo IDR, dan pantau mutasi ledger secara transparan.">
    <x-slot:actions>
        <a href="{{ route('user.wallet.export', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('user.withdrawals.create') }}" class="btn btn-sm btn-gradient rounded-pill px-3">
            <i class="bi bi-cash-coin me-1"></i> Tarik Dana (Withdraw)
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-3 mb-3">
    <!-- Balance Card -->
    <div class="col-lg-6">
        <div class="hero-ecosys rounded-4 p-3 p-md-4 h-100 shadow-sm d-flex flex-column justify-content-between">
            <div>
                <div class="small text-white-50 text-uppercase fw-semibold mb-1">Eco Wallet Anda</div>
                <div class="d-flex flex-wrap gap-4 align-items-baseline mt-2">
                    <div>
                        <div class="small text-white-50">Eco Coins</div>
                        <div class="h3 fw-bold mb-0" style="color: #FDE047;">{{ number_format($wallet->eco_coins, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <div class="small text-white-50">Saldo Rupiah</div>
                        <div class="h3 fw-bold mb-0" style="color: #7DD3FC;">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center small text-white-50">
                <span>Kurs Saat Ini: <strong class="text-white">1 Coin = Rp {{ number_format($coinRate, 0, ',', '.') }}</strong></span>
                <span>Min. Withdraw: <strong class="text-white">Rp {{ number_format($minWithdraw, 0, ',', '.') }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Convert Coins Card -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-3">
                <h2 class="h6 fw-bold mb-1">Konversi Eco Coins ke IDR</h2>
                <p class="small text-muted mb-3">Tukar koin hasil setor sampah Anda menjadi saldo rupiah yang dapat dibelanjakan atau ditarik.</p>

                <form action="{{ route('user.wallet.convert') }}" method="POST">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-sm-7">
                            <label for="convertCoinsInput" class="form-label small fw-bold">Jumlah Eco Coins</label>
                            <div class="input-group input-group-sm">
                                <input type="number" step="1" min="1" max="{{ floor($wallet->eco_coins) }}" name="coins" id="convertCoinsInput" class="form-control @error('coins') is-invalid @enderror" placeholder="Misal: 100" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('convertCoinsInput').value={{ floor($wallet->eco_coins) }};document.getElementById('convertCoinsInput').dispatchEvent(new Event('input'));">Max</button>
                            </div>
                        </div>
                        <div class="col-sm-5">
                            <div class="p-2 px-3 rounded-3 bg-light text-end">
                                <div class="small text-muted">Estimasi IDR</div>
                                <div class="fw-bold text-success" id="convertIdrPreview">Rp 0</div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-4 mt-3 fw-bold" {{ $wallet->eco_coins < 1 ? 'disabled' : '' }}>
                        <i class="bi bi-arrow-repeat me-1"></i> Konversi Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Ledger History -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 fw-bold mb-0">Riwayat Mutasi Dompet</h2>
        <form method="GET" action="{{ route('user.wallet') }}" class="d-flex gap-2">
            <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                @foreach(['earn' => 'Earn', 'convert' => 'Convert', 'withdraw' => 'Withdraw', 'purchase' => 'Purchase', 'sale_income' => 'Sale Income', 'refund' => 'Refund'] as $tKey => $tLabel)
                    <option value="{{ $tKey }}" {{ request('type') === $tKey ? 'selected' : '' }}>{{ $tLabel }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Waktu</th>
                    <th>Tipe</th>
                    <th>Keterangan</th>
                    <th class="text-end">Perubahan Coins</th>
                    <th class="text-end">Perubahan Saldo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td class="small text-muted">{{ $tx->created_at?->format('d M Y H:i') }}</td>
                        <td><span class="badge bg-light text-dark border text-uppercase">{{ $tx->type }}</span></td>
                        <td class="small">{{ $tx->description }}</td>
                        <td class="text-end fw-bold {{ $tx->coins_amount >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $tx->coins_amount != 0 ? (($tx->coins_amount > 0 ? '+' : '') . number_format($tx->coins_amount, 0, ',', '.')) : '-' }}
                        </td>
                        <td class="text-end fw-bold {{ $tx->balance_amount >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $tx->balance_amount != 0 ? (($tx->balance_amount > 0 ? '+Rp ' : '-Rp ') . number_format(abs($tx->balance_amount), 0, ',', '.')) : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada mutasi transaksi dompet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
        <div class="card-footer bg-white border-top py-3">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('convertCoinsInput');
        const preview = document.getElementById('convertIdrPreview');
        const rate = {{ (float) $coinRate }};
        input?.addEventListener('input', () => {
            const coins = parseFloat(input.value) || 0;
            preview.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(coins * rate));
        });
    });
</script>
@endpush
