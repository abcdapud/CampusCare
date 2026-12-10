<?php $__env->startSection('title', 'Dashboard Petugas'); ?>
<?php $__env->startSection('content'); ?>
<div class="mb-3"><h5 class="mb-0">Halo, <?php echo e($staff->nama_petugas); ?></h5>
    <small class="text-muted">Keahlian: <?php echo e($staff->keahlian); ?> - <?php echo e($staff->status_aktif ? 'Aktif' : 'Nonaktif'); ?></small></div>
<div class="row g-3">
    <?php echo $__env->make('dashboard._card', ['label' => 'Tugas Aktif', 'value' => $aktif, 'icon' => 'bi-list-task', 'color' => 'warning'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Tugas Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<div class="card mt-3"><div class="card-body">
    <h6 class="fw-bold">Tugas yang Perlu Dikerjakan</h6>
    <?php $__empty_1 = true; $__currentLoopData = $tugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('petugas.tugas.show', $t)); ?>" class="d-flex justify-content-between text-decoration-none text-body border-bottom py-2">
            <span><?php echo e($t->report->judul_laporan); ?><br><small class="text-muted"><?php echo e($t->report->facility->room->building->nama_gedung); ?> / <?php echo e($t->report->facility->room->nama_ruangan); ?></small></span>
            <?php echo $__env->make('partials.status', ['report' => $t->report], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="text-muted">Tidak ada tugas aktif.</div> <?php endif; ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/dashboard/petugas.blade.php ENDPATH**/ ?>