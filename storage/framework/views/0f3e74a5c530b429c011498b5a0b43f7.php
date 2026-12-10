<?php $__env->startSection('title', 'Laporan Saya'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <select name="status" class="form-select w-auto"><option value="">Semua status</option>
                <?php $__currentLoopData = \App\Models\Report::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') == $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control w-auto" placeholder="Cari judul">
            <button class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="<?php echo e(route('mhs.laporan.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan</a>
    </div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Tanggal</th><th>Judul</th><th>Lokasi</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-nowrap"><?php echo e($r->tanggal_laporan->format('d/m/Y')); ?></td>
                <td><?php echo e($r->judul_laporan); ?></td>
                <td><?php echo e($r->facility->room->building->kode_gedung); ?> / <?php echo e($r->facility->room->nama_ruangan); ?><br><small class="text-muted"><?php echo e($r->facility->nama_fasilitas); ?></small></td>
                <td><?php echo $__env->make('partials.status', ['report' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td class="text-end"><a href="<?php echo e(route('mhs.laporan.show', $r)); ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada laporan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/mahasiswa/reports/index.blade.php ENDPATH**/ ?>