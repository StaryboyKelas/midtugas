<?php $__env->startSection('title', 'Transaksi Penjualan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Transaksi Penjualan</h3>
        <p class="text-muted mb-0">Pilih barang, masukkan ke keranjang, lalu selesaikan pembayaran.</p>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0">Daftar Barang</h5></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Barang</th><th>Harga</th><th>Stok</th><th style="min-width:150px">Jumlah</th></tr></thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3"><div class="fw-semibold"><?php echo e($barang->nama_barang); ?></div><small class="text-muted"><?php echo e($barang->kode_barang); ?> · <?php echo e($barang->kategori->nama_kategori); ?></small></td>
                                <td>Rp<?php echo e(number_format($barang->harga, 0, ',', '.')); ?></td>
                                <td><?php echo e($barang->stok); ?></td>
                                <td>
                                    <form action="<?php echo e(route('kasir.transaksi.add', $barang)); ?>" method="POST" class="d-flex gap-1">
                                        <?php echo csrf_field(); ?>
                                        <input type="number" name="jumlah" value="1" min="1" max="<?php echo e($barang->stok); ?>" class="form-control form-control-sm" style="width:65px" required>
                                        <button class="btn btn-sm btn-primary" title="Tambah ke keranjang"><i class="bi bi-cart-plus"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada barang dengan stok tersedia.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Keranjang</h5><span class="badge bg-primary"><?php echo e($cartItems->count()); ?> jenis barang</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light"><tr><th class="ps-3">Barang</th><th>Jumlah</th><th class="text-end pe-3">Subtotal</th></tr></thead>
                        <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-3"><div class="fw-semibold"><?php echo e($item['barang']->nama_barang); ?></div><small class="text-muted">Rp<?php echo e(number_format($item['barang']->harga, 0, ',', '.')); ?></small></td>
                                <td>
                                    <form action="<?php echo e(route('kasir.transaksi.update', $item['barang'])); ?>" method="POST" class="d-flex gap-1">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="number" name="jumlah" value="<?php echo e($item['jumlah']); ?>" min="1" max="<?php echo e($item['barang']->stok); ?>" class="form-control form-control-sm" style="width:65px" required>
                                        <button class="btn btn-sm btn-outline-primary" title="Ubah jumlah"><i class="bi bi-check2"></i></button>
                                    </form>
                                    <form action="<?php echo e(route('kasir.transaksi.remove', $item['barang'])); ?>" method="POST" class="mt-1">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button class="btn btn-link btn-sm text-danger p-0">Hapus</button>
                                    </form>
                                </td>
                                <td class="text-end pe-3">Rp<?php echo e(number_format($item['subtotal'], 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">Keranjang masih kosong.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top">
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-3"><span>Total</span><span>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span></div>
                    <?php if($cartItems->isNotEmpty()): ?>
                        <form action="<?php echo e(route('kasir.transaksi.checkout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <label class="form-label">Uang Dibayarkan</label>
                            <input type="number" name="bayar" min="<?php echo e((int) $total); ?>" step="1" class="form-control <?php $__errorArgs = ['bayar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Masukkan nominal pembayaran" required>
                            <?php $__errorArgs = ['bayar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <button class="btn btn-success w-100 mt-3" onclick="return confirm('Selesaikan transaksi ini?')"><i class="bi bi-cash-coin me-1"></i>Bayar & Simpan Transaksi</button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100" disabled>Belum ada barang</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\midtugas\resources\views/transaksi/index.blade.php ENDPATH**/ ?>