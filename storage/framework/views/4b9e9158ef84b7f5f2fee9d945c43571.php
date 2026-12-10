<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('content'); ?>
<div class="mb-3">
    <h5 class="mb-1">Selamat datang, <?php echo e(auth()->user()->name); ?></h5>
    <p class="text-muted mb-0">Ringkasan pengelolaan fasilitas dan laporan kerusakan kampus.</p>
</div>
<div class="row g-3">
    <?php echo $__env->make('dashboard._card', ['label' => 'Total Laporan', 'value' => $totalLaporan, 'icon' => 'bi-clipboard2-pulse', 'color' => 'primary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Belum Selesai', 'value' => $belumSelesai, 'icon' => 'bi-hourglass-split', 'color' => 'warning'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('dashboard._card', ['label' => 'Selesai', 'value' => $selesai, 'icon' => 'bi-check2-circle', 'color' => 'success'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>
<div class="row g-3 mt-1">
    <div class="col-12 col-lg-5">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Distribusi Status Laporan</h6>
            <div style="height:260px"><canvas id="statusChart" aria-label="Grafik distribusi status laporan"></canvas></div>
        </div></div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Laporan Berdasarkan Gedung</h6>
            <div style="height:260px"><canvas id="buildingChart" aria-label="Grafik laporan berdasarkan gedung"></canvas></div>
        </div></div>
    </div>
</div>
<div class="row g-3 mt-1">
    <div class="col-12 col-xl-7">
        <div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Laporan Terbaru</h6>
                <a href="<?php echo e(route('laporan.index')); ?>" class="btn btn-sm btn-outline-primary">Lihat semua</a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('laporan.show', $item)); ?>" class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom text-decoration-none text-body">
                    <span class="min-w-0"><?php echo e($item->judul_laporan); ?><br><small class="text-muted"><?php echo e($item->facility->room->kode_ruangan); ?> · <?php echo e($item->facility->nama_fasilitas); ?></small></span>
                    <?php echo $__env->make('partials.status', ['report' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0">Belum ada laporan masuk.</p>
            <?php endif; ?>
        </div></div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card h-100"><div class="card-body">
            <h6 class="fw-bold mb-3">Data Master</h6>
            <div class="row g-2">
                <?php $__currentLoopData = $jumlah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6"><div class="border rounded p-3 h-100"><div class="text-muted small"><?php echo e($label); ?></div><div class="fs-4 fw-semibold"><?php echo e($n); ?></div></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div></div>
    </div>
</div>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusLabels = <?php echo json_encode($status->keys()->values(), 15, 512) ?>;
    const statusValues = <?php echo json_encode($status->values()->values(), 15, 512) ?>;
    const buildingLabels = <?php echo json_encode($perGedung->pluck('nama_gedung'), 15, 512) ?>;
    const buildingValues = <?php echo json_encode($perGedung->pluck('total'), 15, 512) ?>;
    const statusCanvas = document.getElementById('statusChart');
    const buildingCanvas = document.getElementById('buildingChart');
    if (statusCanvas) new Chart(statusCanvas, {
        type: 'doughnut',
        data: { labels: statusLabels, datasets: [{ data: statusValues, borderWidth: 2, hoverOffset: 7 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
    });
    if (buildingCanvas) new Chart(buildingCanvas, {
        type: 'bar',
        data: { labels: buildingLabels, datasets: [{ label: 'Jumlah laporan', data: buildingValues, borderRadius: 7 }] },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>