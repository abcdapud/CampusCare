<?php $__env->startSection('title', 'Tugas Saya'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <form class="d-flex gap-2 mb-3" method="GET">
        <select name="status" class="form-select w-auto"><option value="">Semua penugasan</option>
            <?php $__currentLoopData = ['Aktif', 'Selesai', 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') == $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i></button>
    </form>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Ditugaskan</th><th>Laporan</th><th>Lokasi</th><th>Prioritas</th><th>Status Laporan</th><th>Penugasan</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-nowrap"><?php echo e($t->tanggal_penugasan->format('d/m/Y')); ?></td>
                <td><?php echo e($t->report->judul_laporan); ?></td>
                <td><?php echo e($t->report->facility->room->building->nama_gedung); ?> / <?php echo e($t->report->facility->room->nama_ruangan); ?></td>
                <td><?php if($t->report->prioritas): ?><span class="badge text-bg-<?php echo e($t->report->prioritasColor()); ?>"><?php echo e($t->report->prioritas); ?></span><?php endif; ?></td>
                <td><?php echo $__env->make('partials.status', ['report' => $t->report], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td><span class="badge text-bg-<?php echo e(['Aktif' => 'primary', 'Selesai' => 'success', 'Dibatalkan' => 'secondary'][$t->status_penugasan] ?? 'secondary'); ?>"><?php echo e($t->status_penugasan); ?></span></td>
                <td class="text-end"><a href="<?php echo e(route('petugas.tugas.show', $t)); ?>" class="btn btn-sm btn-outline-primary">Buka</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada tugas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/petugas/tasks/index.blade.php ENDPATH**/ ?>