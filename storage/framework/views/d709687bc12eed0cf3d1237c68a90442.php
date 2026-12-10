<?php $__env->startSection('title', 'Akun Admin'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Cari nama / email">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Akun</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($u->name); ?></td><td><?php echo e($u->email); ?></td><td><span class="badge text-bg-primary"><?php echo e($u->roleLabel()); ?></span></td>
                <td class="text-end">
                    <a href="<?php echo e(route('admin.users.edit', $u)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <?php if($u->id !== auth()->id()): ?> <?php echo $__env->make('partials.delete', ['action' => route('admin.users.destroy', $u)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

    <small class="text-muted">Akun mahasiswa dan petugas dikelola lewat menu Mahasiswa dan Petugas.</small>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/admin/users/index.blade.php ENDPATH**/ ?>