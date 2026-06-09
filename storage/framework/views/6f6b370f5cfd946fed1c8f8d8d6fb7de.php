

<?php $__env->startSection('meta_title', '403 Acceso denegado'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5">
    <div class="container text-center">
        <div class="card border-0 shadow-sm py-5">
            <div class="card-body">
                <h1 class="display-1 mb-3">403</h1>
                <h2 class="mb-3">Acceso denegado</h2>
                <p class="lead text-muted mb-4">No tienes permisos para acceder a esta sección.</p>
                <a href="<?php echo e(route('home')); ?>" class="btn btn-primary">Volver al inicio</a>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/errors/403.blade.php ENDPATH**/ ?>