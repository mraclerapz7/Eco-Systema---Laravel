{{-- Layout utama portal User (navbar atas dengan menu fitur dan chip Eco Coins) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Pengguna — Eco Systema')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/css/custom.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="portal-body d-flex flex-column min-vh-100 pb-5 pb-lg-0">
    @php
        $authUser = auth()->user();
        $coins = $authUser->wallet?->eco_coins ?? 0;
    @endphp

    <!-- Floating Pill Navbar (User) -->
    <div class="fixed-top pt-2 px-3">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-pill container-lg px-3 py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white me-2" href="{{ route('user.dashboard') }}">
                <span class="rounded-circle bg-success bg-opacity-25 border border-success d-inline-flex align-items-center justify-content-center" style="width:26px;height:26px;">
                    <i class="bi bi-leaf text-success" style="font-size: 0.78rem;"></i>
                </span>
                <span>Eco Systema</span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <span class="coin-chip">
                    <i class="bi bi-coin"></i> {{ number_format($coins, 0, ',', '.') }}
                </span>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="userNavbar">
                <ul class="navbar-nav mx-auto my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('user.submissions.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Setor Sampah
                        </a>
                        <ul class="dropdown-menu rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.submissions.create') }}"><i class="bi bi-plus-circle me-2 text-success"></i>Setor Baru</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.submissions.index') }}"><i class="bi bi-clock-history me-2 text-success"></i>Riwayat Setoran</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('user.map', 'user.reports.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Eco Map
                        </a>
                        <ul class="dropdown-menu rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.map') }}"><i class="bi bi-geo-alt me-2 text-sky"></i>Peta Lokasi</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.reports.create') }}"><i class="bi bi-flag me-2 text-coral"></i>Lapor Sampah</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.reports.index') }}"><i class="bi bi-list-check me-2 text-indigo"></i>Laporan Saya</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('user.wallet*', 'user.withdrawals.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Wallet
                        </a>
                        <ul class="dropdown-menu rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.wallet') }}"><i class="bi bi-wallet2 me-2 text-amber"></i>Saldo &amp; Riwayat</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.withdrawals.index') }}"><i class="bi bi-cash-coin me-2 text-teal"></i>Withdraw</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('user.marketplace.*', 'user.orders.*', 'user.products.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Marketplace
                        </a>
                        <ul class="dropdown-menu rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.marketplace.index') }}"><i class="bi bi-shop me-2 text-coral"></i>Jelajahi Produk</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.orders.index') }}"><i class="bi bi-bag-check me-2 text-indigo"></i>Pesanan Saya</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.products.index') }}"><i class="bi bi-box-seam me-2 text-sky"></i>Produk Saya</a></li>
                        </ul>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 ms-lg-2">
                    <a href="{{ route('user.wallet') }}" class="coin-chip text-decoration-none d-none d-lg-inline-flex">
                        <i class="bi bi-coin"></i>
                        <span>{{ number_format($coins, 0, ',', '.') }} Coins</span>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light rounded-pill dropdown-toggle d-flex align-items-center gap-1 px-2 py-1" style="font-size:0.74rem;" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <span class="text-truncate" style="max-width: 110px;">{{ $authUser->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('user.profile') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item rounded-3 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <main class="container-xl px-3 px-lg-4 flex-grow-1" style="padding-top: 4.5rem; padding-bottom: 2.5rem;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bottom Navigation Mobile -->
    <nav class="fixed-bottom bg-white border-top d-flex d-lg-none justify-content-around py-1 shadow-lg" style="font-size:0.65rem;">
        <a href="{{ route('user.dashboard') }}" class="text-decoration-none text-center py-1 {{ request()->routeIs('user.dashboard') ? 'text-success fw-bold' : 'text-muted' }}">
            <i class="bi bi-house d-block fs-6"></i>Home
        </a>
        <a href="{{ route('user.submissions.create') }}" class="text-decoration-none text-center py-1 {{ request()->routeIs('user.submissions.*') ? 'text-teal fw-bold' : 'text-muted' }}">
            <i class="bi bi-recycle d-block fs-6"></i>Setor
        </a>
        <a href="{{ route('user.map') }}" class="text-decoration-none text-center py-1 {{ request()->routeIs('user.map') ? 'text-sky fw-bold' : 'text-muted' }}">
            <i class="bi bi-geo-alt d-block fs-6"></i>Map
        </a>
        <a href="{{ route('user.wallet') }}" class="text-decoration-none text-center py-1 {{ request()->routeIs('user.wallet*') ? 'text-amber fw-bold' : 'text-muted' }}">
            <i class="bi bi-wallet2 d-block fs-6"></i>Wallet
        </a>
        <a href="{{ route('user.marketplace.index') }}" class="text-decoration-none text-center py-1 {{ request()->routeIs('user.marketplace.*') ? 'text-coral fw-bold' : 'text-muted' }}">
            <i class="bi bi-shop d-block fs-6"></i>Market
        </a>
    </nav>

    @stack('scripts')
</body>
</html>
