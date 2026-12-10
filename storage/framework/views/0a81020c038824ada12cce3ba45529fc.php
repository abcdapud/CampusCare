
<form method="POST" action="<?php echo e($action); ?>" class="d-inline" onsubmit="return confirm('<?php echo e($message ?? 'Yakin ingin menghapus data ini?'); ?>')">
    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
</form>
<?php /**PATH D:\Pemrograman web\CampusCare_UAS\UAS_Dava_Albani_2507421026\CampusCare\resources\views/partials/delete.blade.php ENDPATH**/ ?>