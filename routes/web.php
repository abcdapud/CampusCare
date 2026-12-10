<?php

use App\Http\Controllers\Admin\BuildingController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Koordinator\ReportController as ReportManagementController;
use App\Http\Controllers\Mahasiswa\InfoController;
use App\Http\Controllers\Mahasiswa\ReportController as MahasiswaReport;
use App\Http\Controllers\Petugas\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('buildings', BuildingController::class)->except('show')->parameters(['buildings' => 'building']);
        Route::resource('rooms', RoomController::class)->except('show')->parameters(['rooms' => 'room']);
        Route::resource('facilities', FacilityController::class)->except('show')->parameters(['facilities' => 'facility']);
        Route::resource('mahasiswa', MahasiswaController::class)->except('show')->parameters(['mahasiswa' => 'mahasiswa']);
        Route::resource('staff', StaffController::class)->except('show')->parameters(['staff' => 'staff']);
        Route::resource('users', UserController::class)->except('show')->parameters(['users' => 'user']);
    });

    Route::middleware('role:admin')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [ReportManagementController::class, 'index'])->name('index');
        Route::get('/{report}', [ReportManagementController::class, 'show'])->name('show');
        Route::post('/{report}/verifikasi', [ReportManagementController::class, 'verify'])->name('verify');
        Route::post('/{report}/tolak', [ReportManagementController::class, 'reject'])->name('reject');
        Route::post('/{report}/tugaskan', [ReportManagementController::class, 'assign'])->name('assign');
        Route::post('/{report}/selesai', [ReportManagementController::class, 'approve'])->name('approve');
        Route::post('/{report}/kembalikan', [ReportManagementController::class, 'sendBack'])->name('sendback');
    });

    Route::prefix('mahasiswa')->name('mhs.')->middleware('role:mahasiswa')->group(function () {
        Route::get('/profil', [InfoController::class, 'profil'])->name('profil');
        Route::get('/fasilitas', [InfoController::class, 'fasilitas'])->name('fasilitas');
        Route::resource('laporan', MahasiswaReport::class)->only(['index', 'create', 'store', 'show'])->parameters(['laporan' => 'report']);
    });

    Route::prefix('petugas')->name('petugas.')->middleware('role:petugas')->group(function () {
        Route::resource('tugas', TaskController::class)->only(['index', 'show'])->parameters(['tugas' => 'assignment']);
        Route::post('/tugas/{assignment}/mulai', [TaskController::class, 'start'])->name('tugas.start');
        Route::post('/tugas/{assignment}/kirim', [TaskController::class, 'submit'])->name('tugas.submit');
    });
});
