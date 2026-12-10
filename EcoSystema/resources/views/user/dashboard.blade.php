{{-- Halaman dashboard user: ringkasan dompet, grafik kontribusi, setoran terbaru, dan rekomendasi produk --}}
@extends('layouts.user')

@section('title', 'Dashboard Pengguna — Eco Systema')

@section('content')
<!-- Welcome Card -->
<div class="hero-ecosys rounded-4 p-3 p-md-4 mb-3 shadow-sm">
    <div class="row align-items-center gy-2">
        <div class="col-lg-8">
            <span class="badge rounded-pill bg-success bg-opacity-25 text-white border border-success border-opacity-50 px-2 py-1 mb-2" style="font-size:0.68rem;">
                Portal Anggota Eco Systema
            </span>
            <h1 class="h4 fw-bold mb-1">Halo, {{ $user->name }}!</h1>
            <p class="text-white-50 small mb-0">
                Terus kumpulkan sampah terpilah dan tukarkan Eco Coins menjadi saldo rupiah (1 Coin = Rp {{ number_format($coinRate, 0, ',', '.') }}).
            </p>
        </div>
        <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
            <a href="{{ route('user.submissions.create') }}" class="btn btn-sm rounded-pill px-3 fw-bold text-dark" style="background-color: var(--eco-lime);">
                <i class="bi bi-plus-circle me-1"></i> Setor Sampah
            </a>
            <a href="{{ route('user.withdrawals.create') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                <i class="bi bi-cash-coin me-1"></i> Withdraw
            </a>
        </div>
    </div>
</div>

<!-- 3 Stat Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <x-stat-card
            label="Eco Coins"
            :value="number_format($wallet->eco_coins, 0, ',', '.') . ' Coins'"
            icon="bi-coin"
            hint="Siap dikonversi ke saldo rupiah"
            accent="amber" />
    </div>
    <div class="col-md-4">
        <x-stat-card
            label="Saldo IDR"
            :value="'Rp ' . number_format($wallet->balance, 0, ',', '.')"
            icon="bi-wallet2"
            hint="Untuk belanja marketplace atau withdraw"
            accent="sky" />
    </div>
    <div class="col-md-4">
        <x-stat-card
            label="Total Sampah Disetor"
            :value="number_format($totalWeight, 2, ',', '.') . ' kg'"
            icon="bi-recycle"
            hint="Berdasarkan berat aktual terverifikasi"
            accent="coral" />
    </div>
</div>

<!-- Chart & Nearest Points -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Kontribusi Sampah Bulanan (kg)</h2>
                <a href="{{ route('user.submissions.index') }}" class="small text-success text-decoration-none fw-semibold">Lihat Semua</a>
            </div>
            <div class="card-body p-3">
                <div style="height: 220px;">
                    <canvas id="userMonthlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Titik Pengumpulan Aktif</h2>
                <a href="{{ route('user.map') }}" class="small text-success text-decoration-none fw-semibold">Eco Map</a>
            </div>
            <div class="list-group list-group-flush">
                @foreach($nearestPoints as $point)
                    <div class="list-group-item py-2 px-3">
                        <div class="fw-semibold text-dark">{{ $point->name }}</div>
                        <div class="small text-muted mb-2">{{ Str::limit($point->address, 60) }}</div>
                        <a href="{{ route('user.submissions.create', ['point' => $point->id]) }}" class="btn btn-sm btn-outline-success rounded-pill">
                            Setor di sini
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Recent Submissions -->
<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-header bg-white border-bottom py-2 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Setoran Sampah Terakhir</h2>
        <a href="{{ route('user.submissions.index') }}" class="small text-success text-decoration-none fw-semibold">Riwayat Lengkap</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Est. / Aktual</th>
                    <th>Eco Coins</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSubmissions as $sub)
                    <tr>
                        <td class="fw-semibold">#{{ $sub->code }}</td>
                        <td>{{ $sub->category?->name }}</td>
                        <td>{{ $sub->collectionPoint?->name }}</td>
                        <td>
                            {{ number_format($sub->estimated_weight, 2, ',', '.') }} kg
                            @if($sub->actual_weight)
                                / <strong class="text-success">{{ number_format($sub->actual_weight, 2, ',', '.') }} kg</strong>
                            @endif
                        </td>
                        <td class="fw-bold text-success">{{ number_format($sub->coins_earned, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$sub->status" /></td>
                        <td class="text-end">
                            <a href="{{ route('user.submissions.show', $sub) }}" class="btn btn-sm btn-light rounded-pill">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada setoran sampah. Yuk buat pengajuan pertama Anda!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Recommended Products -->
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h6 fw-bold mb-0">Rekomendasi Eco Marketplace</h2>
    <a href="{{ route('user.marketplace.index') }}" class="btn btn-sm btn-coral rounded-pill px-3">Lihat Semua</a>
</div>
<div class="row g-3">
    @forelse($recommendedProducts as $product)
        <div class="col-6 col-lg-3">
            <div class="card stat-card h-100 overflow-hidden">
                @if($product->primaryImage)
                    <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="card-img-top object-fit-cover" style="height: 150px;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                        <i class="bi bi-image fs-2 text-muted"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column p-3">
                    <div class="fw-bold small mb-1 text-truncate">{{ $product->name }}</div>
                    <div class="fw-bold text-success mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <a href="{{ route('user.marketplace.show', $product) }}" class="btn btn-sm btn-outline-success rounded-pill mt-auto">Lihat</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border small text-center">Belum ada produk rekomendasi.</div>
        </div>
    @endforelse
</div>
@endsection

@push('scripts')
@vite(['resources/js/charts.js'])
<script type="module">
    document.addEventListener('DOMContentLoaded', () => {
        window.renderBarChart(
            'userMonthlyChart',
            @json($monthlyLabels),
            @json($monthlyData),
            'Berat Disetujui (kg)',
            '#0EA5E9'
        );
    });
</script>
@endpush
