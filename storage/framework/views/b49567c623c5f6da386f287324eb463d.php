<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - CampusCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; color: #17233d; }
        a { transition: color .15s ease, background-color .15s ease; }
        :focus-visible { outline: 3px solid rgba(59,108,246,.45); outline-offset: 2px; }
        .navbar { min-height: 64px; }
        main { max-width: 1680px; margin-inline: auto; width: 100%; }
        .card { transition: box-shadow .18s ease, transform .18s ease; }
        .card:hover { box-shadow: 0 8px 24px rgba(20,30,60,.07); }
        .form-control:focus, .form-select:focus { border-color: #7896f7; box-shadow: 0 0 0 .2rem rgba(59,108,246,.13); }
        .table thead th { color: #65718a; font-size: .78rem; text-transform: uppercase; letter-spacing: .035em; white-space: nowrap; }
        .sidebar { box-shadow: 4px 0 20px rgba(12,24,50,.08); }
        .sidebar { width: 230px; min-height: 100vh; background: #1e2a4a; }
        .sidebar .nav-link { color: #c5cde3; border-radius: .5rem; padding: .6rem .9rem; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08); color: #fff; }
        .sidebar .nav-link.active { background: #3b6cf6; color: #fff; }
        .sidebar .nav-heading { color: #7f8bb0; font-size: .7rem; letter-spacing: .08em; text-transform: uppercase; padding: .9rem .9rem .3rem; }
        .card { border: 0; box-shadow: 0 1px 3px rgba(20,30,60,.08); border-radius: .75rem; }
        .stat-icon { width: 46px; height: 46px; border-radius: .75rem; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .content-wrap { min-width: 0; }
        .sidebar .nav-link { font-size: .92rem; }
        .table-responsive { border-radius: .65rem; }
        .form-control, .form-select { min-height: 42px; }
        .btn { border-radius: .55rem; }
        @media (max-width: 767.98px) {
            .sidebar { width: min(82vw, 280px); min-height: 100vh; }
            main { overflow-x: hidden; }
            .card-body { padding: 1rem; }
            h1, h2, h3, h4, h5 { overflow-wrap: anywhere; }
        }
    </style>
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<?php
    $role = auth()->user()->role;
    $menus = match ($role) {
        'admin' => [
            ['Dashboard', 'bi-speedometer2', 'dashboard', 'dashboard'],
            ['h', 'Master Data'],
            ['Gedung', 'bi-building', 'admin.buildings.index', 'admin.buildings.*'],
            ['Ruangan', 'bi-door-open', 'admin.rooms.index', 'admin.rooms.*'],
            ['Fasilitas', 'bi-tools', 'admin.facilities.index', 'admin.facilities.*'],
            ['Mahasiswa', 'bi-mortarboard', 'admin.mahasiswa.index', 'admin.mahasiswa.*'],
            ['Petugas', 'bi-person-gear', 'admin.staff.index', 'admin.staff.*'],
            ['h', 'Sistem'],
            ['Akun Admin', 'bi-person-lock', 'admin.users.index', 'admin.users.*'],
            ['Laporan Kerusakan', 'bi-clipboard2-pulse', 'laporan.index', 'laporan.*'],
        ],
        'mahasiswa' => [
            ['Dashboard', 'bi-speedometer2', 'dashboard', 'dashboard'],
            ['Buat Laporan', 'bi-plus-circle', 'mhs.laporan.create', 'mhs.laporan.create'],
            ['Laporan Saya', 'bi-clipboard2-pulse', 'mhs.laporan.index', 'mhs.laporan.index|mhs.laporan.show'],
            ['Gedung & Fasilitas', 'bi-buildings', 'mhs.fasilitas', 'mhs.fasilitas'],
            ['Profil', 'bi-person-circle', 'mhs.profil', 'mhs.profil'],
        ],
        'petugas' => [
            ['Dashboard', 'bi-speedometer2', 'dashboard', 'dashboard'],
            ['Tugas Saya', 'bi-list-task', 'petugas.tugas.index', 'petugas.tugas.*'],
        ],
        default => [],
    };
?>
<div class="d-flex">
    <nav class="offcanvas-md offcanvas-start sidebar text-white flex-shrink-0" tabindex="-1" id="sidebar">
        <div class="p-3 w-100">
            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <a href="<?php echo e(route('dashboard')); ?>" class="text-white text-decoration-none fs-5 fw-bold">
                    <i class="bi bi-buildings-fill me-1"></i> CampusCare
                </a>
                <button type="button" class="btn-close btn-close-white d-md-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
            </div>
            <ul class="nav flex-column gap-1">
                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($m[0] === 'h'): ?>
                        <li class="nav-heading"><?php echo e($m[1]); ?></li>
                    <?php else: ?>
                        <?php ($active = collect(explode('|', $m[3]))->contains(fn ($p) => request()->routeIs($p))); ?>
                        <li><a class="nav-link <?php echo e($active ? 'active' : ''); ?>" href="<?php echo e(route($m[2])); ?>"><i class="bi <?php echo e($m[1]); ?> me-2"></i><?php echo e($m[0]); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </nav>

    <div class="flex-grow-1 content-wrap">
        <header class="navbar bg-white border-bottom px-3 px-md-4 sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar"><i class="bi bi-list"></i></button>
                <span class="fw-semibold"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end lh-sm d-none d-sm-block">
                    <div class="fw-semibold small"><?php echo e(auth()->user()->name); ?></div>
                    <div class="text-muted small"><?php echo e(auth()->user()->roleLabel()); ?></div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </header>

        <main class="p-3 p-md-4">
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<?php else: ?>
    <?php echo $__env->yieldContent('content'); ?>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/layouts/app.blade.php ENDPATH**/ ?>