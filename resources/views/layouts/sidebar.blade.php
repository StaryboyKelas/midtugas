<div class="sidebar-wrapper" id="sidebar">
    <a href="{{ session('role') === 'admin' ? route('admin.dashboard') : route('kasir.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-shop"></i><span>TokoKu</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu {{ ucfirst(session('role')) }}</div>
            <ul class="sidebar-menu-list">
                @if (session('role') === 'admin')
                    <li class="sidebar-menu-item"><a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('admin.kategori.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"><i class="bi bi-tags-fill"></i><span>Kategori Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('admin.barang.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i><span>Data Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('admin.kasir.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.kasir.*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span>Data Kasir</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('admin.transaksi.history') }}" class="sidebar-menu-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}"><i class="bi bi-receipt"></i><span>Semua Transaksi</span></a></li>
                @else
                    <li class="sidebar-menu-item"><a href="{{ route('kasir.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('kasir.barang.index') }}" class="sidebar-menu-link {{ request()->routeIs('kasir.barang.*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i><span>Lihat Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('kasir.transaksi.index') }}" class="sidebar-menu-link {{ request()->routeIs('kasir.transaksi.index') || request()->routeIs('kasir.transaksi.add') || request()->routeIs('kasir.transaksi.update') ? 'active' : '' }}"><i class="bi bi-cart-check-fill"></i><span>Transaksi</span></a></li>
                    <li class="sidebar-menu-item"><a href="{{ route('kasir.transaksi.history') }}" class="sidebar-menu-link {{ request()->routeIs('kasir.transaksi.history') || request()->routeIs('kasir.transaksi.show') ? 'active' : '' }}"><i class="bi bi-receipt"></i><span>Riwayat Transaksi</span></a></li>
                @endif
            </ul>
        </div>
    </div>

    <div class="sidebar-profile">
        <img src="{{ asset('assets/images/avatar.png') }}" alt="Foto profil" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ session('nama') }}</div>
            <div class="sidebar-profile-email text-capitalize">{{ session('role') }}</div>
        </div>
    </div>
</div>
