{{-- Layout utama portal Admin (sidebar hijau tua, offcanvas mobile, dan topbar) --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Eco Systema')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/sass/app.scss', 'resources/css/custom.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="portal-body">
    @php
        $pendingInspected = \App\Models\WasteSubmission::where('status', 'inspected')->count();
    @endphp

    <!-- Desktop Sidebar -->
    <aside class="sidebar-admin d-none d-lg-flex flex-column">
        @include('layouts.partials.admin-sidebar-content', ['pendingInspected' => $pendingInspected])
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-white" tabindex="-1" id="adminOffcanvas" style="background: linear-gradient(180deg, #0F291E 0%, #0F172A 100%); width: 224px;">
        <div class="offcanvas-header border-bottom border-white border-opacity-10 py-2">
            <span class="fw-bold small">Eco Systema Admin</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            @include('layouts.partials.admin-sidebar-content', ['pendingInspected' => $pendingInspected])
        </div>
    </div>

    <!-- Main Admin Wrapper -->
    <div class="admin-main d-flex flex-column">
        <!-- Topbar Admin -->
        <header class="sticky-top bg-white border-bottom px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas">
                    <i class="bi bi-list"></i>
                </button>
                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0" style="font-size:0.74rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-success fw-medium">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@yield('breadcrumb', 'Dashboard')</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <form action="{{ route('admin.submissions.index') }}" method="GET" class="d-none d-md-flex">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" style="font-size:0.74rem; width: 185px;" placeholder="Cari kode setoran...">
                    </div>
                </form>
                <a href="{{ route('admin.submissions.index', ['status' => 'inspected']) }}" class="text-muted position-relative text-decoration-none" title="Setoran menunggu verifikasi">
                    <i class="bi bi-bell" style="font-size:0.95rem;"></i>
                    @if($pendingInspected > 0)
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle"></span>
                    @endif
                </a>
                <div class="d-flex align-items-center gap-2 border-start ps-2 ps-sm-3">
                    <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:0.72rem;background:linear-gradient(135deg,#6366F1,#0EA5E9);">
                        A
                    </div>
                    <div class="d-none d-sm-block lh-1">
                        <div class="fw-semibold" style="font-size:0.74rem;">Admin Eco Systema</div>
                        <span class="badge rounded-pill badge-indigo mt-1" style="font-size:0.58rem;">Administrator</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-3 p-lg-4 flex-grow-1">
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
    </div>

    @stack('scripts')
</body>
</html>
