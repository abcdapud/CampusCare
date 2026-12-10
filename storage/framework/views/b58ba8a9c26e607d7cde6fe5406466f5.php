<?php $__env->startSection('title', 'Data Fasilitas'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="room_id" class="form-select w-auto">
                <option value="">Semua ruangan</option>
                <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($r->id); ?>" <?php if(request('room_id') == $r->id): echo 'selected'; endif; ?>><?php echo e($r->building->kode_gedung); ?> - <?php echo e($r->nama_ruangan); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="kondisi" class="form-select w-auto">
                <option value="">Semua kondisi</option>
                <?php $__currentLoopData = \App\Models\Facility::KONDISI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('kondisi') == $k): echo 'selected'; endif; ?>><?php echo e($k); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control w-auto" placeholder="Cari fasilitas">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="<?php echo e(route('admin.facilities.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Fasilitas</a>
    </div>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Fasilitas</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($f->nama_fasilitas); ?></td>
                <td><?php echo e($f->kategori); ?></td>
                <td><?php echo e($f->room->building->nama_gedung); ?> / <?php echo e($f->room->nama_ruangan); ?></td>
                <td><span class="badge text-bg-<?php echo e(['Baik' => 'success', 'Rusak' => 'danger', 'Dalam Perbaikan' => 'warning'][$f->kondisi] ?? 'secondary'); ?>"><?php echo e($f->kondisi); ?></span></td>
                <td class="text-end">
                    <a href="<?php echo e(route('admin.facilities.edit', $f)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <?php echo $__env->make('partials.delete', ['action' => route('admin.facilities.destroy', $f)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data fasilitas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/admin/facilities/index.blade.php ENDPATH**/ ?>