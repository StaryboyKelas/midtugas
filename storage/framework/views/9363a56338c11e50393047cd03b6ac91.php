<?php $__env->startSection('title', $aksi . ' Kategori'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0"><div class="mb-4"><h3 class="fw-bold mb-1"><?php echo e($aksi); ?> Kategori</h3><p class="text-muted mb-0">Isi nama kategori barang.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="<?php echo e($aksi === 'Tambah' ? route('admin.kategori.store') : route('admin.kategori.update', $kategori)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php if($aksi === 'Edit'): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="nama_kategori" class="form-control <?php $__errorArgs = ['nama_kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('nama_kategori', $kategori->nama_kategori)); ?>" required><?php $__errorArgs = ['nama_kategori'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        <a href="<?php echo e(route('admin.kategori.index')); ?>" class="btn btn-light">Batal</a><button class="btn btn-primary">Simpan</button>
    </form>
</div></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\midtugas\resources\views/kategori/form.blade.php ENDPATH**/ ?>