<?php $__env->startSection('title', 'Data Ruangan'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="building_id" class="form-select w-auto">
                <option value="">Semua gedung</option>
                <?php $__currentLoopData = $buildings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->id); ?>" <?php if(request('building_id') == $b->id): echo 'selected'; endif; ?>><?php echo e($b->nama_gedung); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control w-auto" placeholder="Cari ruangan">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="<?php echo e(route('admin.rooms.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Ruangan</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Kode</th><th>Ruangan</th><th>Gedung</th><th>Lantai</th><th>Fasilitas</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><span class="badge text-bg-light border"><?php echo e($r->kode_ruangan); ?></span></td>
                <td><?php echo e($r->nama_ruangan); ?></td><td><?php echo e($r->building->nama_gedung); ?></td><td><?php echo e($r->lantai); ?></td><td><?php echo e($r->facilities_count); ?></td>
                <td class="text-end">
                    <a href="<?php echo e(route('admin.rooms.edit', $r)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <?php echo $__env->make('partials.delete', ['action' => route('admin.rooms.destroy', $r)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data ruangan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/admin/rooms/index.blade.php ENDPATH**/ ?>