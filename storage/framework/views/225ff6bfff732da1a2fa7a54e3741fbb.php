<?php $__env->startSection('title', 'Buat Laporan Kerusakan'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $tree = $buildings->map(fn ($b) => [
        'id' => $b->id, 'nama' => $b->nama_gedung,
        'rooms' => $b->rooms->map(fn ($r) => [
            'id' => $r->id, 'nama' => $r->nama_ruangan.' (Lt. '.$r->lantai.')',
        ])->values(),
    ])->values();
?>
<div class="card"><div class="card-body">
    <form method="POST" action="<?php echo e(route('mhs.laporan.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">1. Gedung</label>
                <select id="building" class="form-select"><option value="">-- Pilih gedung --</option></select></div>
            <div class="col-md-4"><label class="form-label">2. Ruangan</label>
                <select id="room" name="room_id" class="form-select" required disabled><option value="">-- Pilih ruangan --</option></select></div>
            <div class="col-md-6"><label class="form-label">3. Fasilitas yang rusak</label>
                <input type="text" name="nama_fasilitas" class="form-control" value="<?php echo e(old('nama_fasilitas')); ?>" placeholder="Contoh: AC, lampu, kursi, proyektor" required></div>
            <div class="col-md-6"><label class="form-label">Kategori fasilitas</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih kategori --</option>
                    <?php $__currentLoopData = \App\Models\Facility::KATEGORI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kategori); ?>" <?php if(old('kategori') === $kategori): echo 'selected'; endif; ?>><?php echo e($kategori); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select></div>
            <div class="col-12"><label class="form-label">Judul Laporan</label>
                <input name="judul_laporan" class="form-control" value="<?php echo e(old('judul_laporan')); ?>" required></div>
            <div class="col-12"><label class="form-label">Deskripsi Kerusakan</label>
                <textarea name="deskripsi" rows="4" class="form-control" required><?php echo e(old('deskripsi')); ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Foto Kerusakan <small class="text-muted">(maks 2 MB)</small></label>
                <input type="file" name="foto_kerusakan" accept="image/*" class="form-control"></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Kirim Laporan</button>
            <a href="<?php echo e(route('mhs.laporan.index')); ?>" class="btn btn-light">Batal</a></div>
    </form>
</div></div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
    const tree = <?php echo json_encode($tree, 15, 512) ?>;
    const oldRoom = <?php echo json_encode(old('room_id'), 15, 512) ?>;
    const b = document.getElementById('building'), r = document.getElementById('room');

    const fill = (el, items, placeholder) => {
        el.innerHTML = '<option value="">' + placeholder + '</option>';
        items.forEach(i => el.add(new Option(i.nama, i.id)));
        el.disabled = items.length === 0;
    };
    fill(b, tree, '-- Pilih gedung --');
    b.disabled = false;

    b.addEventListener('change', () => {
        const g = tree.find(x => x.id == b.value);
        fill(r, g ? g.rooms : [], '-- Pilih ruangan --');
    });
    if (oldRoom) {
        const g = tree.find(x => x.rooms.some(room => room.id == oldRoom));
        if (g) {
            b.value = g.id;
            fill(r, g.rooms, '-- Pilih ruangan --');
            r.value = oldRoom;
        }
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/mahasiswa/reports/create.blade.php ENDPATH**/ ?>