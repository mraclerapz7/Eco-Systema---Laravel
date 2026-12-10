{{-- Halaman beranda publik: hero section, statistik dampak, kategori, dan produk unggulan --}}
@extends('layouts.guest')

@section('title', 'Eco Systema — Turn Your Waste Into Rewards')

@section('content')
<!-- Hero Section dengan Foto Latar & Efek Parallax -->
<section class="hero-photo-section" style="padding-top: 8.5rem; padding-bottom: 5.5rem;">
    <div class="hero-parallax-bg"
         data-parallax="0.35"
         style="background-image: url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1920&q=85');">
    </div>
    <div class="hero-photo-overlay"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <span class="badge rounded-pill bg-success bg-opacity-25 text-white border border-light border-opacity-25 px-3 py-2 mb-3 hero-animate-1">
                    <i class="bi bi-stars text-warning me-1"></i> Sustainable Environment &amp; Circular Economy
                </span>
                <h1 class="display-4 fw-bold lh-sm mb-3 hero-animate-2">
                    Turn Your Waste Into <span style="color: var(--eco-lime);">Rewards.</span>
                </h1>
                <p class="lead text-white-50 mb-4 hero-animate-3" style="max-width: 580px;">
                    Eco Systema menghubungkan warga, petugas bank sampah, dan pasar produk preloved dalam satu ekosistem sirkular yang transparan. Setor sampah terpilah, kumpulkan Eco Coins, dan ubah menjadi saldo rupiah.
                </p>
                <div class="d-flex flex-wrap gap-3 align-items-center hero-animate-4">
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'staff' ? route('staff.dashboard') : route('user.submissions.create')) }}" class="btn btn-lg rounded-pill px-4 fw-bold text-dark shadow-sm" style="background-color: var(--eco-lime);">
                            Buka Portal Saya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lg rounded-pill px-4 fw-bold text-dark shadow-sm" style="background-color: var(--eco-lime);">
                            Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @endauth
                    <a href="{{ route('guest.map') }}" class="btn btn-lg btn-outline-light rounded-pill px-4 fw-semibold">
                        <i class="bi bi-geo-alt me-1"></i> Lihat Peta Bank Sampah
                    </a>
                    <a href="#simulasi-koin" class="btn btn-link text-white text-decoration-none fw-semibold px-2">
                        <i class="bi bi-calculator me-1 text-warning"></i> Hitung Reward <i class="bi bi-chevron-down small"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-5 hero-3d-stage hero-animate-3">
                <div class="card border-0 rounded-4 p-4 hero-glass-card" id="heroTiltCard">
                    <div class="d-flex align-items-center justify-content-between mb-3 hero-3d-depth">
                        <span class="eyebrow eyebrow-glass">Dampak Ekosistem Nyata</span>
                        <span class="coin-chip"><i class="bi bi-coin"></i> 1 Coin = Rp 100</span>
                    </div>
                    <div class="row g-3 hero-3d-depth">
                        <div class="col-6">
                            <div class="p-3 rounded-4 liquid-tile liquid-tile-emerald">
                                <div class="small text-white-50">Sampah Terkelola</div>
                                <div class="h4 fw-bold mb-0" style="color: #6EE7B7;">
                                    <span class="js-counter" data-target="{{ $totalWeightKg }}" data-decimals="1">0</span> kg
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4 liquid-tile liquid-tile-indigo">
                                <div class="small text-white-50">Pengguna Aktif</div>
                                <div class="h4 fw-bold mb-0" style="color: #C7D2FE;">
                                    <span class="js-counter" data-target="{{ $totalUsers }}" data-decimals="0">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded-4 liquid-tile liquid-tile-sky d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="small text-white-50">Titik Pengumpulan Aktif</div>
                                    <div class="h5 fw-bold mb-0" style="color: #7DD3FC;">
                                        <span class="js-counter" data-target="{{ $totalPoints }}" data-decimals="0">0</span> Lokasi di Kota Bogor
                                    </div>
                                </div>
                                <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;background:rgba(125,211,252,0.18);border:1px solid rgba(125,211,252,0.35);">
                                    <i class="bi bi-geo-alt-fill fs-5" style="color: #7DD3FC;"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Us -->
<section id="about-us" class="py-5 bg-white">
    <div class="container py-4">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6 reveal-up">
                <div class="eyebrow eyebrow-indigo mb-2">Tentang Kami</div>
                <h2 class="h1 fw-bold mb-3">Mendorong Ekonomi Sirkular dari <span class="text-highlight">Lingkungan Terdekat</span></h2>
                <p class="text-muted mb-3">
                    Eco Systema dibangun untuk memastikan setiap kilogram sampah daur ulang tercatat jujur, diperiksa langsung oleh Staff di titik pengumpulan, dan divalidasi oleh Admin sebelum Eco Coins masuk ke dompet pengguna.
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="d-flex gap-2 p-2 rounded-3 interactive-card">
                            <i class="bi bi-shield-check text-indigo fs-4"></i>
                            <div>
                                <div class="fw-bold">Verifikasi Berlapis</div>
                                <small class="text-muted">Penimbangan fisik oleh Staff &amp; audit Admin.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex gap-2 p-2 rounded-3 interactive-card">
                            <i class="bi bi-wallet2 text-amber fs-4"></i>
                            <div>
                                <div class="fw-bold">Eco Wallet Transparan</div>
                                <small class="text-muted">Konversi koin ke IDR &amp; tarik dana mudah.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal-up" data-delay="120">
                <div class="p-4 p-md-5 rounded-4 bg-light border">
                    <h3 class="h5 fw-bold mb-3">Layanan Utama Eco Systema</h3>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3 bg-white p-3 rounded-3 shadow-sm interactive-card">
                            <span class="rounded-3 bg-success-subtle text-success p-2"><i class="bi bi-recycle fs-5"></i></span>
                            <div>
                                <div class="fw-bold">Setor Sampah Terjadwal</div>
                                <small class="text-muted">Ajukan setoran online, bawa sampah ke Bank Sampah terdekat, dapatkan Eco Coins.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 bg-white p-3 rounded-3 shadow-sm interactive-card">
                            <span class="rounded-3 badge-sky p-2"><i class="bi bi-geo-alt fs-5"></i></span>
                            <div>
                                <div class="fw-bold">Eco Map &amp; Laporan Lingkungan</div>
                                <small class="text-muted">Temukan titik bank sampah terdekat dan laporkan titik penumpukan sampah liar.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 bg-white p-3 rounded-3 shadow-sm interactive-card">
                            <span class="rounded-3 badge-coral p-2"><i class="bi bi-shop fs-5"></i></span>
                            <div>
                                <div class="fw-bold">Eco Marketplace Preloved</div>
                                <small class="text-muted">Jual dan beli barang layak pakai menggunakan saldo Eco Wallet, transfer, atau COD.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Waste Categories + Interactive Reward Simulator -->
<section id="simulasi-koin" class="py-5">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3 reveal-up">
            <div>
                <div class="eyebrow eyebrow-amber mb-2">Tarif &amp; Simulasi Interaktif</div>
                <h2 class="h2 fw-bold mb-1">Kategori <span class="text-highlight">Sampah</span></h2>
                <p class="text-muted small mb-0">Klik salah satu kategori di bawah lalu geser berat sampah untuk melihat simulasi Eco Coins.</p>
            </div>
            <a href="{{ route('guest.categories') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                Lihat Semua Kategori <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @php
            $catPalettes = [
                ['bg' => 'bg-success-subtle text-success', 'pill' => 'bg-success text-white'],
                ['bg' => 'badge-sky', 'pill' => 'text-bg-info text-white'],
                ['bg' => 'badge-amber', 'pill' => 'text-bg-warning text-dark'],
                ['bg' => 'badge-indigo', 'pill' => 'text-bg-primary'],
                ['bg' => 'badge-coral', 'pill' => 'btn-coral'],
                ['bg' => 'badge-teal', 'pill' => 'bg-success text-white'],
                ['bg' => 'badge-violet', 'pill' => 'text-bg-dark'],
            ];
        @endphp
        <div class="row g-3 mb-4">
            @foreach($categories as $idx => $category)
                @php $pal = $catPalettes[$idx % count($catPalettes)]; @endphp
                <div class="col-6 col-md-4 col-lg-3 reveal-up" data-delay="{{ ($idx % 4) * 70 }}">
                    <div class="card stat-card h-100 interactive-card category-pick-card js-tilt-3d {{ $idx === 0 ? 'is-selected' : '' }}"
                         data-max-tilt="7"
                         data-cat-name="{{ $category->name }}"
                         data-cat-rate="{{ $category->coins_per_kg }}">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle {{ $pal['bg'] }} d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;">
                                <i class="bi {{ $category->icon ?: 'bi-recycle' }} fs-4"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-2">{{ $category->name }}</h3>
                            <div class="badge rounded-pill {{ $pal['pill'] }} px-3 py-2">
                                {{ number_format($category->coins_per_kg, 0, ',', '.') }} Eco Coins / kg
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($categories->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 reveal-up">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark">
                                <i class="bi bi-sliders text-amber me-1"></i>
                                Simulasi Setoran: <span id="simCatName" class="text-indigo">{{ $categories->first()->name }}</span>
                            </span>
                            <span class="badge rounded-pill badge-sky fw-bold px-3 py-1" id="simWeightBadge">10 kg</span>
                        </div>
                        <input type="range" class="form-range" id="simWeightRange" min="1" max="50" step="1" value="10">
                        <div class="d-flex justify-content-between small text-muted">
                            <span>1 kg</span>
                            <span>25 kg</span>
                            <span>50 kg</span>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-3 rounded-4 bg-light d-flex align-items-center justify-content-between gap-3">
                            <div>
                                <div class="small text-muted">Estimasi Perolehan</div>
                                <div class="h4 fw-bold text-amber mb-0" id="simCoinsResult">0 Coins</div>
                                <div class="small text-muted">Setara <strong class="text-success" id="simIdrResult">Rp 0</strong></div>
                            </div>
                            <a href="{{ route('register') }}" class="btn btn-coral rounded-pill px-3 fw-semibold text-nowrap">
                                Setor Sekarang <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- How It Works (Interactive Step Highlight) -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5 reveal-up">
            <div class="eyebrow mb-2">Cara Kerja</div>
            <h2 class="h2 fw-bold">4 Langkah Mudah Jadi <span class="text-highlight">Agen Perubahan</span></h2>
            <p class="text-muted small mb-0">Arahkan kursor atau klik langkah di bawah untuk melihat detail alur penyetoran.</p>
        </div>

        <div class="row g-4">
            @foreach([
                ['01', 'Ajukan Setoran', 'Pilih titik pengumpulan, kategori sampah, dan estimasi berat lewat portal Anda.', 'bi-clipboard-check', 'bg-success-subtle text-success', 'text-success'],
                ['02', 'Serahkan & Timbang', 'Datang ke lokasi bank sampah. Staff menerima & menimbang berat aktual.', 'bi-box-seam', 'badge-sky', 'text-sky'],
                ['03', 'Validasi Admin', 'Admin memverifikasi bukti foto & berat aktual lalu menerbitkan Eco Coins.', 'bi-patch-check', 'badge-indigo', 'text-indigo'],
                ['04', 'Tukar & Belanja', 'Konversi koin ke saldo IDR, tarik dana, atau belanja produk preloved di marketplace.', 'bi-wallet2', 'badge-coral', 'text-coral'],
            ] as $stepIdx => [$num, $stepTitle, $stepDesc, $stepIcon, $badgeCls, $iconCls])
                <div class="col-md-6 col-lg-3 reveal-up" data-delay="{{ $stepIdx * 80 }}">
                    <div class="card stat-card h-100 bg-light step-card {{ $stepIdx === 0 ? 'is-active' : '' }}" data-step="{{ $num }}">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge rounded-pill {{ $badgeCls }} fw-bold px-3 py-2">Langkah {{ $num }}</span>
                                <i class="bi {{ $stepIcon }} fs-3 {{ $iconCls }}"></i>
                            </div>
                            <h3 class="h6 fw-bold mb-2">{{ $stepTitle }}</h3>
                            <p class="small text-muted mb-0">{{ $stepDesc }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Marketplace Preview -->
<section class="py-5">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3 reveal-up">
            <div>
                <div class="eyebrow eyebrow-coral mb-2">Barang Preloved • 3D Showcase</div>
                <h2 class="h2 fw-bold mb-1">Eco <span class="text-highlight">Marketplace</span></h2>
                <p class="text-muted small mb-0">Arahkan kursor untuk efek 3D tilt &amp; klik <strong>3D Info</strong> untuk memutar kartu produk.</p>
            </div>
            <a href="{{ route('guest.marketplace.index') }}" class="btn btn-coral rounded-pill px-4 fw-semibold">
                Jelajahi Marketplace <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse($products as $pIdx => $product)
                <div class="col-sm-6 col-lg-3 reveal-up" data-delay="{{ $pIdx * 80 }}">
                    <div class="product-3d-stage js-tilt-3d" data-max-tilt="10">
                        <div class="product-3d-tilt">
                            <div class="product-3d-flip">
                                <!-- Front Face -->
                                <div class="product-3d-face product-3d-front d-flex flex-column">
                                    <div class="product-3d-glare"></div>
                                    <div class="position-relative overflow-hidden" style="height: 185px;">
                                        @if($product->primaryImage)
                                            <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover product-img-zoom">
                                        @else
                                            <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image fs-1 text-muted"></i>
                                            </div>
                                        @endif
                                        <span class="position-absolute top-0 start-0 m-2 badge badge-coral bg-white rounded-pill text-uppercase shadow-sm" style="font-size:0.65rem;">
                                            {{ str_replace('_', ' ', $product->category) }}
                                        </span>
                                        <button type="button" class="position-absolute top-0 end-0 m-2 product-flip-btn js-flip-card" title="Putar Kartu 3D">
                                            <i class="bi bi-arrow-repeat me-1"></i>3D Info
                                        </button>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1 product-3d-pop">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-muted text-capitalize">{{ str_replace('_', ' ', $product->item_condition) }}</small>
                                            <span class="badge badge-sky rounded-pill" style="font-size:0.64rem;">Stok: {{ $product->stock }}</span>
                                        </div>
                                        <h3 class="h6 fw-bold mb-1 text-truncate">{{ $product->name }}</h3>
                                        <div class="fw-bold text-success fs-5 mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                        <a href="{{ route('guest.marketplace.show', $product) }}" class="btn btn-outline-success btn-sm rounded-pill mt-auto fw-semibold">
                                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Back Face (3D Flipped) -->
                                <div class="product-3d-face product-3d-back p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge rounded-pill bg-warning text-dark fw-bold" style="font-size:0.64rem;">
                                                {{ str_replace('_', ' ', $product->category) }}
                                            </span>
                                            <button type="button" class="product-flip-btn js-flip-card">
                                                <i class="bi bi-arrow-return-left me-1"></i>Depan
                                            </button>
                                        </div>
                                        <h3 class="h6 fw-bold text-white mb-2">{{ $product->name }}</h3>
                                        <p class="small text-white-50 mb-3" style="font-size:0.75rem;">
                                            {{ Str::limit($product->description, 110) }}
                                        </p>
                                        <div class="p-2 rounded-3 mb-2" style="background: rgba(255,255,255,0.1); font-size:0.72rem;">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-white-50">Penjual</span>
                                                <span class="fw-semibold">{{ $product->seller?->name ?? '-' }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span class="text-white-50">Kondisi / Stok</span>
                                                <span class="fw-semibold text-capitalize">{{ str_replace('_', ' ', $product->item_condition) }} • {{ $product->stock }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold mb-2" style="color: #FDE047; font-size:1.05rem;">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </div>
                                        <a href="{{ route('guest.marketplace.show', $product) }}" class="btn btn-coral btn-sm w-100 rounded-pill fw-bold">
                                            Buka Halaman Produk <i class="bi bi-box-arrow-up-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada produk marketplace aktif saat ini.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA dengan Foto Latar & Efek Parallax -->
<section class="py-5">
    <div class="container">
        <div class="cta-parallax-section rounded-4 p-4 p-md-5 text-center shadow reveal-up">
            <div class="cta-parallax-bg"
                 data-parallax="0.22"
                 style="background-image: url('https://images.unsplash.com/photo-1626402398871-81be8fc0fa60?auto=format&fit=crop&w=1600&q=85');">
            </div>
            <div class="cta-parallax-overlay"></div>
            <div class="position-relative py-2" style="z-index: 2;">
                <h2 class="h2 fw-bold mb-2">Siap Mengubah Sampah Jadi Nilai Ekonomi?</h2>
                <p class="text-white-50 mb-4 mx-auto" style="max-width: 560px;">
                    Daftar gratis sebagai anggota Eco Systema dan mulai setor sampah pertamamu hari ini.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-lg rounded-pill px-4 fw-bold text-dark shadow-sm" style="background-color: var(--eco-lime);">
                        Daftar Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-lg btn-outline-light rounded-pill px-4">
                        Masuk Akun
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Floating Back to Top -->
<button type="button"
        id="guestBackToTop"
        class="btn btn-success rounded-circle shadow position-fixed d-none align-items-center justify-content-center"
        style="bottom: 1.5rem; right: 1.5rem; width: 42px; height: 42px; z-index: 1040;"
        aria-label="Kembali ke atas">
    <i class="bi bi-arrow-up"></i>
</button>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 1. Efek Parallax saat Scroll (Hero & CTA Banner)
        const parallaxItems = document.querySelectorAll('[data-parallax]');
        let ticking = false;

        function updateParallax() {
            if (prefersReduced) return;
            const winH = window.innerHeight;
            parallaxItems.forEach((el) => {
                const parent = el.parentElement;
                if (!parent) return;
                const rect = parent.getBoundingClientRect();
                if (rect.bottom < -100 || rect.top > winH + 100) return;

                const speed = parseFloat(el.dataset.parallax) || 0.25;
                const centerOffset = (rect.top + rect.height / 2) - winH / 2;
                const shift = -centerOffset * speed * 0.45;
                el.style.transform = `translate3d(0, ${shift.toFixed(1)}px, 0) scale(1.08)`;
            });
            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
        updateParallax();

        // 2. Scroll Reveal (IntersectionObserver)
        const revealEls = document.querySelectorAll('.reveal-up');
        if ('IntersectionObserver' in window && !prefersReduced) {
            const revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const delay = parseInt(entry.target.dataset.delay || '0', 10);
                    setTimeout(() => entry.target.classList.add('is-visible'), delay);
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.12 });
            revealEls.forEach((el) => revealObserver.observe(el));
        } else {
            revealEls.forEach((el) => el.classList.add('is-visible'));
        }

        // 3. Animasi Counter Angka Statistik di Hero
        const counters = document.querySelectorAll('.js-counter');
        function animateCounter(el) {
            const target = parseFloat(el.dataset.target || '0');
            const decimals = parseInt(el.dataset.decimals || '0', 10);
            const duration = 900;
            const start = performance.now();

            function step(now) {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = target * eased;
                el.textContent = new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                }).format(val);
                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            }
            requestAnimationFrame(step);
        }

        if ('IntersectionObserver' in window && !prefersReduced) {
            const counterObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    animateCounter(entry.target);
                    obs.unobserve(entry.target);
                });
            }, { threshold: 0.3 });
            counters.forEach((c) => counterObserver.observe(c));
        } else {
            counters.forEach((c) => animateCounter(c));
        }

        // 4. Subtle 3D Hover Tilt & Liquid Specular Sheen pada Hero Glass Card
        const tiltCard = document.getElementById('heroTiltCard');
        if (tiltCard && !prefersReduced) {
            tiltCard.addEventListener('mousemove', (e) => {
                const rect = tiltCard.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width;
                const py = (e.clientY - rect.top) / rect.height;
                const x = px - 0.5;
                const y = py - 0.5;
                tiltCard.style.transform = `perspective(900px) rotateX(${(-y * 5).toFixed(2)}deg) rotateY(${(x * 5).toFixed(2)}deg)`;
                tiltCard.style.setProperty('--hx', `${(px * 100).toFixed(1)}%`);
                tiltCard.style.setProperty('--hy', `${(py * 100).toFixed(1)}%`);
            });
            tiltCard.addEventListener('mouseleave', () => {
                tiltCard.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg)';
                tiltCard.style.setProperty('--hx', '25%');
                tiltCard.style.setProperty('--hy', '20%');
            });
        }

        // 5. Simulasi Interaktif Kategori & Berat Sampah
        const catCards = document.querySelectorAll('.category-pick-card');
        const simRange = document.getElementById('simWeightRange');
        const simCatName = document.getElementById('simCatName');
        const simWeightBadge = document.getElementById('simWeightBadge');
        const simCoinsResult = document.getElementById('simCoinsResult');
        const simIdrResult = document.getElementById('simIdrResult');

        let activeRate = parseFloat(document.querySelector('.category-pick-card.is-selected')?.dataset.catRate || '0');

        function updateSimulator() {
            if (!simRange || !simCoinsResult || !simIdrResult) return;
            const weight = parseInt(simRange.value || '1', 10);
            const coins = Math.round(weight * activeRate);
            const idr = coins * 100;
            simWeightBadge.textContent = weight + ' kg';
            simCoinsResult.textContent = new Intl.NumberFormat('id-ID').format(coins) + ' Coins';
            simIdrResult.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(idr);
        }

        catCards.forEach((card) => {
            card.addEventListener('click', () => {
                catCards.forEach((c) => c.classList.remove('is-selected'));
                card.classList.add('is-selected');
                activeRate = parseFloat(card.dataset.catRate || '0');
                if (simCatName) simCatName.textContent = card.dataset.catName || '';
                updateSimulator();
            });
        });

        simRange?.addEventListener('input', updateSimulator);
        updateSimulator();

        // 6. Interaksi Step Cards (Cara Kerja)
        const stepCards = document.querySelectorAll('.step-card');
        stepCards.forEach((card) => {
            card.addEventListener('click', () => {
                stepCards.forEach((c) => c.classList.remove('is-active'));
                card.classList.add('is-active');
            });
        });

        // 7. Tombol Back To Top
        const backBtn = document.getElementById('guestBackToTop');
        if (backBtn) {
            window.addEventListener('scroll', () => {
                const show = (window.scrollY || window.pageYOffset) > 420;
                backBtn.classList.toggle('d-none', !show);
                backBtn.classList.toggle('d-inline-flex', show);
            }, { passive: true });
            backBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });
</script>
@endpush
