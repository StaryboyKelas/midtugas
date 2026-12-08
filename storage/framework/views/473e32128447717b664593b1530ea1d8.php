<header class="navbar-custom">
    <div class="navbar-left">
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
            id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
            <i class="bi bi-chevron-bar-left"></i>
        </button>
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
            <i class="bi bi-list"></i>
        </button>
        <div class="d-none d-sm-block fw-semibold">TokoKu</div>
    </div>

    <div class="navbar-actions">
        <div class="dropdown">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="<?php echo e(asset('assets/images/avatar.png')); ?>" alt="Foto profil" class="navbar-profile-img">
                <span class="navbar-profile-name d-none d-md-inline"><?php echo e(session('nama')); ?></span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                <li class="dropdown-header"><?php echo e(session('email')); ?></li>
                <li><span class="dropdown-item-text text-capitalize">Role: <?php echo e(session('role')); ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
<?php /**PATH C:\laragon\www\midtugas\resources\views/layouts/header.blade.php ENDPATH**/ ?>