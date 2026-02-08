<!-- resources/views/layouts/app.blade.php - Bagian Sidebar -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo" style="margin-left:-15px;">
                <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo" width="55" />
            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">MyInventory</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Menu Utama</span>
        </li>
        
        <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Manajemen Data</span>
        </li>
        
        <!-- Kategori -->
        <li class="menu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
            <a href="{{ route('kategori.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-folder"></i>
                <div>Kategori</div>
            </a>
        </li>

        <!-- Sub Kategori -->
        <li class="menu-item {{ request()->routeIs('sub-kategori.*') ? 'active' : '' }}">
            <a href="{{ route('sub-kategori.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-layer"></i>
                <div>Sub Kategori</div>
            </a>
        </li>

        <!-- Inventaris -->
        <li class="menu-item {{ request()->routeIs('inventaris.*') ? 'active' : '' }}">
            <a href="{{ route('inventaris.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-box"></i>
                <div>Inventaris</div>
            </a>
        </li>
        
        <!-- Lokasi -->
        <li class="menu-item {{ request()->routeIs('lokasi.*') ? 'active' : '' }}">
            <a href="{{ route('lokasi.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-map"></i>
                <div>Lokasi</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase mt-4">
            <span class="menu-header-text">Manajemen Peminjaman</span>
        </li>
        
        <!-- Data Peminjam -->
        <li class="menu-item {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
            <a href="{{ route('peminjam.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div>Data Peminjam</div>
            </a>
        </li>

        <!-- Transaksi Stok -->
        <li class="menu-item {{ request()->routeIs('transaksi-stok.*') ? 'active' : '' }}">
            <a href="{{ route('transaksi-stok.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-transfer"></i>
                <div>Transaksi Stok</div>
            </a>
        </li>

        <!-- Peminjaman -->
        <li class="menu-item {{ request()->routeIs('peminjaman.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>
                <div>Peminjaman</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('peminjaman.index') ? 'active' : '' }}">
                    <a href="{{ route('peminjaman.index') }}" class="menu-link">
                        <div>Daftar Peminjaman</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}">
                    <a href="{{ route('peminjaman.create') }}" class="menu-link">
                        <div>Peminjaman Baru</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>