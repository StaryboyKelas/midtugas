<div class="sidebar-wrapper" id="sidebar">
    <a href="<?php echo e(session('role') === 'admin' ? route('admin.dashboard') : route('kasir.dashboard')); ?>" class="sidebar-brand">
        <i class="bi bi-shop"></i><span>TokoKu</span>
    </a>

    <div class="flex-grow-1 overflow-y-auto">
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu <?php echo e(ucfirst(session('role'))); ?></div>
            <ul class="sidebar-menu-list">
                <?php if(session('role') === 'admin'): ?>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('admin.kategori.index')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('admin.kategori.*') ? 'active' : ''); ?>"><i class="bi bi-tags-fill"></i><span>Kategori Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('admin.barang.index')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('admin.barang.*') ? 'active' : ''); ?>"><i class="bi bi-box-seam-fill"></i><span>Data Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('admin.kasir.index')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('admin.kasir.*') ? 'active' : ''); ?>"><i class="bi bi-people-fill"></i><span>Data Kasir</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('admin.transaksi.history')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('admin.transaksi.*') ? 'active' : ''); ?>"><i class="bi bi-receipt"></i><span>Semua Transaksi</span></a></li>
                <?php else: ?>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('kasir.dashboard')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('kasir.dashboard') ? 'active' : ''); ?>"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('kasir.barang.index')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('kasir.barang.*') ? 'active' : ''); ?>"><i class="bi bi-box-seam-fill"></i><span>Lihat Barang</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('kasir.transaksi.index')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('kasir.transaksi.index') || request()->routeIs('kasir.transaksi.add') || request()->routeIs('kasir.transaksi.update') ? 'active' : ''); ?>"><i class="bi bi-cart-check-fill"></i><span>Transaksi</span></a></li>
                    <li class="sidebar-menu-item"><a href="<?php echo e(route('kasir.transaksi.history')); ?>" class="sidebar-menu-link <?php echo e(request()->routeIs('kasir.transaksi.history') || request()->routeIs('kasir.transaksi.show') ? 'active' : ''); ?>"><i class="bi bi-receipt"></i><span>Riwayat Transaksi</span></a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="sidebar-profile">
        <img src="<?php echo e(asset('assets/images/avatar.png')); ?>" alt="Foto profil" class="sidebar-profile-img">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name"><?php echo e(session('nama')); ?></div>
            <div class="sidebar-profile-email text-capitalize"><?php echo e(session('role')); ?></div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\midtugas\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>