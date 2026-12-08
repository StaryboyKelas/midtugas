<?php $__env->startSection('title', 'Riwayat Transaksi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Riwayat Transaksi</h3>
                <p class="text-muted mb-0">Daftar transaksi yang pernah kamu proses.</p>
            </div>
            <a href="<?php echo e(route('kasir.transaksi.index')); ?>" class="btn btn-primary"><i
                    class="bi bi-plus-lg me-1"></i>Transaksi Baru</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaksi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3"><?php echo e($loop->iteration); ?></td>
                                <td class="fw-semibold"><?php echo e($transaksi->kode_transaksi); ?></td>
                                <td><?php echo e($transaksi->created_at->format('d/m/Y H:i')); ?></td>
                                <td>Rp<?php echo e(number_format($transaksi->total, 0, ',', '.')); ?></td>
                                <td class="text-end pe-3"><a href="<?php echo e(route('kasir.transaksi.show', $transaksi)); ?>"
                                        class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i> Lihat Struk</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\midtugas\resources\views/transaksi/riwayat.blade.php ENDPATH**/ ?>