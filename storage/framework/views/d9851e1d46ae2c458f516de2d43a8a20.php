<?php $__env->startSection('title', 'Kategori Barang'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div><h3 class="fw-bold mb-1">Kategori Barang</h3><p class="text-muted mb-0">Kelola kategori untuk mengelompokkan barang toko.</p></div>
        <a href="<?php echo e(route('admin.kategori.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive">
        <table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th class="ps-3">No.</th><th>Nama Kategori</th><th>Jumlah Barang</th><th class="text-end pe-3">Aksi</th></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td class="ps-3"><?php echo e($loop->iteration); ?></td><td class="fw-semibold"><?php echo e($kategori->nama_kategori); ?></td><td><?php echo e($kategori->barangs_count); ?> barang</td><td class="text-end pe-3">
                <a href="<?php echo e(route('admin.kategori.edit', $kategori)); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                <form action="<?php echo e(route('admin.kategori.destroy', $kategori)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form>
            </td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
        <?php endif; ?>
        </tbody></table>
    </div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\midtugas\resources\views/kategori/index.blade.php ENDPATH**/ ?>