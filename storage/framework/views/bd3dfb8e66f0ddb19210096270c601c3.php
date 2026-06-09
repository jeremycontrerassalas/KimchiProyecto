

<?php $__env->startSection('page_title', 'Nueva imagen'); ?>

<?php $__env->startSection('content'); ?>
    <?php ($action = route('admin.gallery.store')); ?>
    <?php echo $__env->make('admin.gallery._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/admin/gallery/create.blade.php ENDPATH**/ ?>