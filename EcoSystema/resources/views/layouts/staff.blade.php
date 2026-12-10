{{-- Layout utama portal Staff (navbar 4 menu dan badge lokasi titik tugas) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Staff — Eco Systema')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/css/custom.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="portal-body d-flex flex-column min-vh-100">
    @php
        $staff = auth()->user();
    @endphp

    <!-- Floating Pill Navbar (Staff: 4 Menu Sederhana Tanpa Dropdown) -->
    <div class="fixed-top pt-2 px-3">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-pill container-lg px-3 py-1">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white me-2" href="{{ route('staff.dashboard') }}">
                <span class="rounded-circle bg-success bg-opacity-25 border border-success d-inline-flex align-items-center justify-content-center" style="width:26px;height:26px;">
                    <i class="bi bi-leaf text-success" style="font-size: 0.78rem;"></i>
                </span>
                <span>Eco Systema</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#staffNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="staffNavbar">
                <ul class="navbar-nav mx-auto my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" href="{{ route('staff.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.submissions.*') ? 'active' : '' }}" href="{{ route('staff.submissions.index') }}">Pengajuan Sampah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.history') ? 'active' : '' }}" href="{{ route('staff.history') }}">Riwayat Pemeriksaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('staff.profile') ? 'active' : '' }}" href="{{ route('staff.profile') }}">Profil</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 ms-lg-2">
                    <span class="badge rounded-pill badge-sky bg-white px-2 py-1 fw-semibold text-truncate" style="font-size:0.69rem; max-width: 165px;" title="{{ $staff->collectionPoint?->name ?? 'Belum Ada Titik' }}">
                        <i class="bi bi-geo-alt-fill text-sky me-1"></i>
                        {{ $staff->collectionPoint?->name ?? 'Belum Ada Titik' }}
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light rounded-pill dropdown-toggle d-flex align-items-center gap-1 px-2 py-1" style="font-size:0.74rem;" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-badge"></i>
                            <span class="text-truncate" style="max-width: 110px;">{{ $staff->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end rounded-4 border-0 shadow p-2">
                            <li><a class="dropdown-item rounded-3" href="{{ route('staff.profile') }}"><i class="bi bi-person me-2"></i>Profil Petugas</a></li>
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

    @stack('scripts')
</body>
</html>
