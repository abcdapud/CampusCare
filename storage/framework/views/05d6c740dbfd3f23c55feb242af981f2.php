<div class="card mb-3"><div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
        <h5 class="fw-bold"><?php echo e($report->judul_laporan); ?></h5>
        <div><?php if($report->prioritas): ?><span class="badge text-bg-<?php echo e($report->prioritasColor()); ?>">Prioritas <?php echo e($report->prioritas); ?></span><?php endif; ?>
            <?php echo $__env->make('partials.status', ['report' => $report], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    </div>
    <p class="mb-3"><?php echo e($report->deskripsi); ?></p>
    <dl class="row mb-0 small">
        <dt class="col-sm-3">Pelapor</dt><dd class="col-sm-9"><?php echo e($report->mahasiswa->nama); ?> (<?php echo e($report->mahasiswa->nim); ?>)</dd>
        <dt class="col-sm-3">Tanggal</dt><dd class="col-sm-9"><?php echo e($report->tanggal_laporan->format('d F Y')); ?></dd>
        <dt class="col-sm-3">Gedung</dt><dd class="col-sm-9"><?php echo e($report->facility->room->building->nama_gedung); ?></dd>
        <dt class="col-sm-3">Ruangan</dt><dd class="col-sm-9"><?php echo e($report->facility->room->nama_ruangan); ?> (lantai <?php echo e($report->facility->room->lantai); ?>)</dd>
        <dt class="col-sm-3">Fasilitas</dt><dd class="col-sm-9"><?php echo e($report->facility->nama_fasilitas); ?> - <?php echo e($report->facility->kategori); ?></dd>
        <?php if($report->alasan_penolakan): ?><dt class="col-sm-3 text-danger">Alasan ditolak</dt><dd class="col-sm-9"><?php echo e($report->alasan_penolakan); ?></dd><?php endif; ?>
    </dl>
    <?php if($report->foto_kerusakan): ?>
        <div class="mt-3"><div class="small text-muted mb-1">Foto kerusakan</div>
            <a href="<?php echo e(asset('storage/'.$report->foto_kerusakan)); ?>" target="_blank"><img src="<?php echo e(asset('storage/'.$report->foto_kerusakan)); ?>" class="img-thumbnail" style="max-height:220px" alt="Foto kerusakan"></a></div>
    <?php endif; ?>
</div></div>

<?php if($report->assignments->isNotEmpty()): ?>
<div class="card mb-3"><div class="card-body">
    <h6 class="fw-bold">Riwayat Penugasan</h6>
    <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Petugas</th><th>Status</th><th>Catatan</th></tr></thead>
        <tbody><?php $__currentLoopData = $report->assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($a->tanggal_penugasan->format('d/m/Y')); ?></td><td><?php echo e($a->staff->nama_petugas); ?></td>
                <td><span class="badge text-bg-<?php echo e(['Aktif' => 'primary', 'Selesai' => 'success', 'Dibatalkan' => 'secondary'][$a->status_penugasan] ?? 'secondary'); ?>"><?php echo e($a->status_penugasan); ?></span></td>
                <td><?php echo e($a->catatan_perbaikan ?? $a->catatan_penugasan ?? '-'); ?>

                    <?php if($a->foto_perbaikan): ?><br><a href="<?php echo e(asset('storage/'.$a->foto_perbaikan)); ?>" target="_blank">Foto perbaikan</a><?php endif; ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
    </table></div>
</div></div>
<?php endif; ?>

<div class="card"><div class="card-body">
    <h6 class="fw-bold mb-3">Riwayat Penanganan</h6>
    <ul class="list-unstyled mb-0">
    <?php $__currentLoopData = $report->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="d-flex gap-3 pb-3">
            <div class="text-primary"><i class="bi bi-record-circle"></i></div>
            <div>
                <div><?php if($h->status_sebelumnya): ?><span class="text-muted"><?php echo e($h->status_sebelumnya); ?> &rarr;</span> <?php endif; ?><strong><?php echo e($h->status_baru); ?></strong></div>
                <?php if($h->catatan): ?><div class="small"><?php echo e($h->catatan); ?></div><?php endif; ?>
                <div class="small text-muted"><?php echo e($h->tanggal_perubahan->format('d/m/Y H:i')); ?> oleh <?php echo e($h->user?->name ?? 'sistem'); ?></div>
            </div>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div></div>
<?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/reports/_detail.blade.php ENDPATH**/ ?>