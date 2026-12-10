<?php $__env->startSection('title', 'Detail Tugas'); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('petugas.tugas.index')); ?>" class="btn btn-sm btn-light mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="alert alert-info small">Ditugaskan oleh <strong><?php echo e($assignment->coordinator->name); ?></strong> pada <?php echo e($assignment->tanggal_penugasan->format('d F Y')); ?>.
            <?php if($assignment->catatan_penugasan): ?><br>Catatan: <?php echo e($assignment->catatan_penugasan); ?><?php endif; ?></div>
        <?php echo $__env->make('reports._detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <div class="col-lg-5">
        <?php if($assignment->status_penugasan !== 'Aktif'): ?>
            <div class="alert alert-secondary">Penugasan ini berstatus <strong><?php echo e($assignment->status_penugasan); ?></strong>.</div>
        <?php elseif($report->status === 'Ditugaskan'): ?>
            <div class="card"><div class="card-body">
                <h6 class="fw-bold">Mulai Pengerjaan</h6>
                <p class="small text-muted">Tekan tombol ini saat Anda mulai memperbaiki.</p>
                <form method="POST" action="<?php echo e(route('petugas.tugas.start', $assignment)); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-warning w-100"><i class="bi bi-play-fill"></i> Mulai Kerjakan</button></form>
            </div></div>
        <?php elseif($report->status === 'Diproses'): ?>
            <div class="card"><div class="card-body">
                <h6 class="fw-bold">Kirim Hasil Pengerjaan</h6>
                <form method="POST" action="<?php echo e(route('petugas.tugas.submit', $assignment)); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                    <label class="form-label">Catatan tindakan perbaikan</label>
                    <textarea name="catatan_perbaikan" rows="3" class="form-control mb-2" required><?php echo e(old('catatan_perbaikan')); ?></textarea>
                    <label class="form-label">Foto hasil perbaikan <small class="text-muted">(opsional, maks 2 MB)</small></label>
                    <input type="file" name="foto_perbaikan" accept="image/*" class="form-control mb-3">
                    <button class="btn btn-success w-100">Kirim untuk Diperiksa</button>
                </form>
            </div></div>
        <?php elseif($report->status === 'Menunggu Pemeriksaan'): ?>
            <div class="alert alert-warning">Hasil pengerjaan sudah dikirim dan menunggu pemeriksaan Admin.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/petugas/tasks/show.blade.php ENDPATH**/ ?>