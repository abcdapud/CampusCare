<?php $__env->startSection('title', 'Laporan Kerusakan'); ?>
<?php $__env->startSection('content'); ?>
<div class="card"><div class="card-body">
    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>
            <?php $__currentLoopData = \App\Models\Report::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') == $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="col-md-2"><select name="prioritas" class="form-select"><option value="">Semua prioritas</option>
            <?php $__currentLoopData = \App\Models\Report::PRIORITAS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('prioritas') == $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="col-md-3"><select name="building_id" class="form-select"><option value="">Semua gedung</option>
            <?php $__currentLoopData = $buildings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($b->id); ?>" <?php if(request('building_id') == $b->id): echo 'selected'; endif; ?>><?php echo e($b->nama_gedung); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div class="col-md-3"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Judul / nama / NIM"></div>
        <div class="col-md-1"><button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i></button></div>
    </form>
    <div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Tanggal</th><th>Laporan</th><th>Lokasi</th><th>Pelapor</th><th>Prioritas</th><th>Status</th><th>Petugas</th><th></th></tr></thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-nowrap"><?php echo e($r->tanggal_laporan->format('d/m/Y')); ?></td>
                <td><?php echo e($r->judul_laporan); ?></td>
                <td><?php echo e($r->facility->room->building->kode_gedung); ?> / <?php echo e($r->facility->room->nama_ruangan); ?><br><small class="text-muted"><?php echo e($r->facility->nama_fasilitas); ?></small></td>
                <td><?php echo e($r->mahasiswa->nama); ?></td>
                <td><?php if($r->prioritas): ?><span class="badge text-bg-<?php echo e($r->prioritasColor()); ?>"><?php echo e($r->prioritas); ?></span><?php else: ?> - <?php endif; ?></td>
                <td><?php echo $__env->make('partials.status', ['report' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                <td><?php echo e($r->activeAssignment?->staff?->nama_petugas ?? '-'); ?></td>
                <td class="text-end"><a href="<?php echo e(route('laporan.show', $r)); ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada laporan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table></div>
    <?php echo e($items->links()); ?>

</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/reports/index.blade.php ENDPATH**/ ?>