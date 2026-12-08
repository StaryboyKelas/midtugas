<?php $__env->startSection('title', 'Data Barang'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><h3 class="fw-bold mb-1">Data Barang</h3><p class="text-muted mb-0">Daftar barang dan stok yang tersedia di toko.</p></div>
        <?php if($bisaKelola): ?><a href="<?php echo e(route('admin.barang.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a><?php endif; ?>
    </div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th class="ps-3">No.</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><?php if($bisaKelola): ?><th class="text-end pe-3">Aksi</th><?php endif; ?></tr></thead><tbody>
        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr><td class="ps-3"><?php echo e($loop->iteration); ?></td><td><?php echo e($barang->kode_barang); ?></td><td class="fw-semibold"><?php echo e($barang->nama_barang); ?></td><td><?php echo e($barang->kategori->nama_kategori); ?></td><td>Rp <?php echo e(number_format($barang->harga, 0, ',', '.')); ?></td><td><span class="badge <?php echo e($barang->stok > 0 ? 'bg-success' : 'bg-danger'); ?>"><?php echo e($barang->stok); ?></span></td>
            <?php if($bisaKelola): ?><td class="text-end pe-3"><a href="<?php echo e(route('admin.barang.edit', $barang)); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a><form action="<?php echo e(route('admin.barang.destroy', $barang)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></form></td><?php endif; ?>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="<?php echo e($bisaKelola ? 7 : 6); ?>" class="text-center text-muted py-4">Belum ada data barang.</td></tr><?php endif; ?>
        </tbody></table></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\midtugas\resources\views/barang/index.blade.php ENDPATH**/ ?>