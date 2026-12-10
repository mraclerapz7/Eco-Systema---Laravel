{{-- Layout utama halaman publik (navbar pill mengambang dan footer) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Eco Systema — Sustainable Environment & Circular Economy')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/css/custom.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="scroll-progress-bar" id="guestScrollProgress"></div>
    <!-- Floating Pill Navbar (Guest) -->
    <div class="fixed-top pt-3 px-3">
        <nav id="guestPillNav" class="navbar navbar-expand-lg navbar-dark navbar-pill container-lg px-3 py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white me-2" href="{{ route('home') }}">
                <span class="rounded-circle bg-success bg-opacity-25 border border-success d-inline-flex align-items-center justify-content-center" style="width:28px;height:28px;">
                    <i class="bi bi-leaf text-success" style="font-size: 0.85rem;"></i>
                </span>
                <span>Eco Systema</span>
            </a>

            <div class="d-flex align-items-center gap-2 ms-auto order-lg-last">
                @auth
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'staff' => route('staff.dashboard'),
                            default => route('user.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold text-nowrap" style="font-size:0.78rem;">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-2 text-nowrap" style="font-size:0.76rem;" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium text-nowrap" style="font-size:0.78rem;">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-coral rounded-pill px-3 fw-semibold text-nowrap" style="font-size:0.78rem;">
                        Register <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endauth

                <button class="navbar-toggler border-0 ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#guestNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="guestNav">
                <ul class="navbar-nav mx-auto my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#about-us">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.map') ? 'active' : '' }}" href="{{ route('guest.map') }}">Waste Map</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.categories') ? 'active' : '' }}" href="{{ route('guest.categories') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('guest.marketplace.*') ? 'active' : '' }}" href="{{ route('guest.marketplace.index') }}">Marketplace</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-light py-5 mt-auto" style="background: linear-gradient(135deg, #0F172A 0%, #0B2B1A 100%) !important;">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 d-flex align-items-center gap-2">
                    <span class="rounded-3 text-white fw-bold d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;background:linear-gradient(135deg,#10B981,#0EA5E9);">E</span>
                    <div>
                        <div class="fw-bold">Eco Systema</div>
                        <div class="small text-white-50">Sustainable Environment &amp; Circular Economy Platform</div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end small text-white-50">
                    &copy; {{ date('Y') }} Eco Systema. Semua hak cipta dilindungi.
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nav = document.getElementById('guestPillNav');
            const bar = document.getElementById('guestScrollProgress');
            const onScroll = () => {
                const y = window.scrollY || window.pageYOffset;
                if (nav) nav.classList.toggle('is-scrolled', y > 36);
                if (bar) {
                    const docH = document.documentElement.scrollHeight - window.innerHeight;
                    const pct = docH > 0 ? Math.min(100, (y / docH) * 100) : 0;
                    bar.style.width = pct.toFixed(1) + '%';
                }
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        });
    </script>
</body>
</html>
