<?php $__env->startSection('title', 'Dashboard Mahasiswa'); ?>
<?php $__env->startSection('content'); ?>
<div class="mb-3"><h5 class="mb-0">Halo, <?php echo e($mahasiswa->nama); ?></h5><small class="text-muted"><?php echo e($mahasiswa->nim); ?> · <?php echo e($mahasiswa->program_studi); ?> · <?php echo e($mahasiswa->kelas); ?></small></div>
<div class="row g-3">
    <?php echo $__env->make('dashboard._card', ['label' => 'Total Laporan', 'value' => $total, 'icon' => 'bi-clipboard2', 'color' => 'primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Sedang Berjalan', 'value' => $berjalan, 'icon' => 'bi-hourglass-split', 'color' => 'warning'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Ditolak', 'value' => $ditolak, 'icon' => 'bi-x-circle', 'color' => 'danger'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<div class="card mt-3"><div class="card-body">
    <div class="d-flex justify-content-between mb-2"><h6 class="fw-bold">Laporan Terbaru</h6>
        <a href="<?php echo e(route('mhs.laporan.create')); ?>" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan</a></div>
    <?php $__empty_1 = true; $__currentLoopData = $terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('mhs.laporan.show', $r)); ?>" class="d-flex justify-content-between text-decoration-none text-body border-bottom py-2">
            <span><?php echo e($r->judul_laporan); ?><br><small class="text-muted"><?php echo e($r->facility->room->building->nama_gedung); ?> / <?php echo e($r->facility->nama_fasilitas); ?></small></span>
            <?php echo $__env->make('partials.status', ['report' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <div class="text-muted">Anda belum membuat laporan.</div> <?php endif; ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/dashboard/mahasiswa.blade.php ENDPATH**/ ?>