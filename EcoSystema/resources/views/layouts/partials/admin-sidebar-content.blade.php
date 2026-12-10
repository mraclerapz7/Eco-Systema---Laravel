{{-- Konten menu navigasi sidebar Admin (dipakai ulang di desktop dan mobile offcanvas) --}}
<!-- Brand Header -->
<div class="px-3 border-bottom border-white border-opacity-10 d-flex align-items-center gap-2" style="padding-top:0.7rem; padding-bottom:0.7rem;">
    <div class="rounded-3 text-white fw-bold d-flex align-items-center justify-content-center shadow-sm" style="width:28px;height:28px;font-size:0.8rem;background:linear-gradient(135deg,#10B981,#0EA5E9);">
        E
    </div>
    <div>
        <div class="fw-bold lh-1" style="font-size:0.84rem;">Eco Systema</div>
        <small class="text-info text-uppercase" style="font-size:0.58rem; letter-spacing:0.06em;">Admin Portal</small>
    </div>
</div>

<!-- Grouped Navigation -->
<div class="p-2 flex-grow-1 d-flex flex-column gap-2">
    <div>
        <div class="sidebar-heading">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 text-info"></i><span>Dashboard</span>
        </a>
    </div>

    <div>
        <div class="sidebar-heading">Operations</div>
        <a href="{{ route('admin.submissions.index') }}" class="nav-link justify-content-between {{ request()->routeIs('admin.submissions.*') ? 'active' : '' }}">
            <span class="d-flex align-items-center gap-2"><i class="bi bi-check2-square text-warning"></i><span>Verifikasi Setoran</span></span>
            @if(($pendingInspected ?? 0) > 0)
                <span class="badge rounded-pill text-bg-warning text-dark" style="font-size:0.64rem;">{{ $pendingInspected }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-flag text-warning"></i><span>Laporan Sampah</span>
        </a>
        <a href="{{ route('admin.staff-activity') }}" class="nav-link {{ request()->routeIs('admin.staff-activity') ? 'active' : '' }}">
            <i class="bi bi-activity text-info"></i><span>Aktivitas Staff</span>
        </a>
    </div>

    <div>
        <div class="sidebar-heading">Master Data</div>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people" style="color:#A5B4FC;"></i><span>Pengguna</span>
        </a>
        <a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge" style="color:#A5B4FC;"></i><span>Staff</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags" style="color:#5EEAD4;"></i><span>Kategori Sampah</span>
        </a>
        <a href="{{ route('admin.collection-points.index') }}" class="nav-link {{ request()->routeIs('admin.collection-points.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt" style="color:#5EEAD4;"></i><span>Lokasi Pengumpulan</span>
        </a>
    </div>

    <div>
        <div class="sidebar-heading">Finance</div>
        <a href="{{ route('admin.withdrawals.index') }}" class="nav-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2 text-warning"></i><span>Withdraw</span>
        </a>
    </div>

    <div>
        <div class="sidebar-heading">Marketplace</div>
        <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam" style="color:#FB923C;"></i><span>Produk</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt" style="color:#FB923C;"></i><span>Transaksi</span>
        </a>
    </div>

    <div class="mt-auto pt-2 border-top border-white border-opacity-10">
        <div class="sidebar-heading">System</div>
        <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i><span>Pengaturan</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i><span>Logout</span>
            </button>
        </form>
    </div>
</div>
