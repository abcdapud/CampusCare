<?php $__env->startSection('title', 'Detail Laporan #'.$report->id); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e($backRoute); ?>" class="btn btn-sm btn-light mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<?php ($isAdmin = auth()->user()->hasRole('admin')); ?>
<div class="row g-3">
    <div class="col-lg-<?php echo e($isAdmin ? 7 : 12); ?>"><?php echo $__env->make('reports._detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>

    <?php if($isAdmin): ?>
    <div class="col-lg-5">
        <?php if($report->status === 'Menunggu'): ?>
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold">Verifikasi Laporan</h6>
                <form method="POST" action="<?php echo e(route('laporan.verify', $report)); ?>"><?php echo csrf_field(); ?>
                    <label class="form-label">Prioritas</label>
                    <select name="prioritas" class="form-select mb-2" required>
                        <?php $__currentLoopData = \App\Models\Report::PRIORITAS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if($p === 'Sedang'): echo 'selected'; endif; ?>><?php echo e($p); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                    <button class="btn btn-success w-100">Setujui &amp; Verifikasi</button>
                </form>
            </div></div>
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold text-danger">Tolak Laporan</h6>
                <form method="POST" action="<?php echo e(route('laporan.reject', $report)); ?>"><?php echo csrf_field(); ?>
                    <textarea name="alasan_penolakan" class="form-control mb-2" rows="2" placeholder="Alasan penolakan (wajib)" required></textarea>
                    <button class="btn btn-outline-danger w-100">Tolak</button>
                </form>
            </div></div>
        <?php endif; ?>

        <?php if(in_array($report->status, ['Diverifikasi', 'Ditugaskan', 'Diproses']) && $rekomendasi): ?>
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold"><?php echo e($report->status === 'Diverifikasi' ? 'Tugaskan Petugas' : 'Penugasan Ulang'); ?></h6>
                <?php if($report->activeAssignment): ?>
                    <div class="alert alert-info py-2 small">Saat ini: <strong><?php echo e($report->activeAssignment->staff->nama_petugas); ?></strong></div>
                <?php endif; ?>
                <div class="small text-muted mb-2">Kategori fasilitas: <strong><?php echo e($report->facility->kategori); ?></strong>. Rekomendasi berdasarkan kecocokan keahlian dan beban tugas.</div>
                <form method="POST" action="<?php echo e(route('laporan.assign', $report)); ?>"><?php echo csrf_field(); ?>
                    <?php $__empty_1 = true; $__currentLoopData = $rekomendasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <label class="d-flex align-items-center gap-2 border rounded p-2 mb-2" style="cursor:pointer">
                            <input type="radio" name="staff_id" value="<?php echo e($s->id); ?>" class="form-check-input mt-0" <?php if($i === 0): echo 'checked'; endif; ?> required>
                            <span class="flex-grow-1"><?php echo e($s->nama_petugas); ?>

                                <?php if($i === 0): ?><span class="badge text-bg-success">Rekomendasi</span><?php endif; ?><br>
                                <small class="text-muted"><?php echo e($s->keahlian); ?><?php if($s->cocok): ?> (cocok)<?php endif; ?> - <?php echo e($s->tugas_aktif); ?> tugas aktif</small></span>
                            <span class="badge text-bg-light border">Skor <?php echo e($s->skor); ?></span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-muted">Tidak ada petugas aktif.</div>
                    <?php endif; ?>
                    <textarea name="catatan_penugasan" class="form-control mb-2" rows="2" placeholder="Catatan penugasan (opsional)"></textarea>
                    <button class="btn btn-primary w-100" <?php if($rekomendasi->isEmpty()): echo 'disabled'; endif; ?>>Simpan Penugasan</button>
                </form>
            </div></div>
        <?php endif; ?>

        <?php if($report->status === 'Menunggu Pemeriksaan'): ?>
            <div class="card mb-3"><div class="card-body">
                <h6 class="fw-bold">Periksa Hasil Pengerjaan</h6>
                <?php if($report->activeAssignment): ?>
                    <div class="small mb-2"><strong>Catatan petugas:</strong> <?php echo e($report->activeAssignment->catatan_perbaikan); ?></div>
                    <?php if($report->activeAssignment->foto_perbaikan): ?>
                        <a href="<?php echo e(asset('storage/'.$report->activeAssignment->foto_perbaikan)); ?>" target="_blank"><img src="<?php echo e(asset('storage/'.$report->activeAssignment->foto_perbaikan)); ?>" class="img-thumbnail mb-2" style="max-height:180px" alt="Foto perbaikan"></a>
                    <?php endif; ?>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('laporan.approve', $report)); ?>" class="mb-3"><?php echo csrf_field(); ?>
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                    <button class="btn btn-success w-100">Setujui &amp; Selesaikan</button>
                </form>
                <form method="POST" action="<?php echo e(route('laporan.sendback', $report)); ?>"><?php echo csrf_field(); ?>
                    <textarea name="catatan" class="form-control mb-2" rows="2" placeholder="Alasan dikembalikan (wajib)" required></textarea>
                    <button class="btn btn-outline-warning w-100">Kembalikan ke Petugas</button>
                </form>
            </div></div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/reports/show.blade.php ENDPATH**/ ?>