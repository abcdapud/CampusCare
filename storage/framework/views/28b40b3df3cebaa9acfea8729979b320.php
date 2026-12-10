<?php $__env->startSection('title', 'Masuk ke CampusCare'); ?>
<?php $__env->startSection('content'); ?>
<div class="min-vh-100 d-flex align-items-center justify-content-center p-3" style="background:radial-gradient(circle at 15% 15%,#294a85 0,#17294b 42%,#101b32 100%)">
    <div class="card overflow-hidden" style="width:100%;max-width:460px;border-radius:1.25rem">
        <div class="p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3" style="width:64px;height:64px;background:#eaf0ff;color:#3159bd;font-size:1.8rem">
                    <i class="bi bi-buildings-fill"></i>
                </div>
                <h3 class="fw-bold mb-1">CampusCare</h3>
                <p class="text-secondary mb-0">Campus Facility Management System</p>
                <span class="badge rounded-pill text-bg-light border mt-3">TMJ 3C · Semester Ganjil 2026/2027</span>
            </div>
            <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">NIM atau Email</label>
                    <input type="text" name="identity" value="<?php echo e(old('identity')); ?>" class="form-control form-control-lg" placeholder="Masukkan NIM / email admin atau petugas" autocomplete="username" required autofocus>
                    <?php $__errorArgs = ['identity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label text-secondary" for="remember">Ingat saya</label>
                </div>
                <button class="btn btn-primary btn-lg w-100 fw-semibold">Masuk <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
            <div class="text-center mt-4 small text-secondary">
                Mahasiswa TMJ 3C masuk menggunakan NIM. Admin dan petugas menggunakan email.
            </div>
        </div>
        <div class="px-4 py-3 text-center small border-top bg-light text-secondary">© <?php echo e(date('Y')); ?> CampusCare · Politeknik Negeri Jakarta</div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/auth/login.blade.php ENDPATH**/ ?>