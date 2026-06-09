

<?php $__env->startSection('page_title', 'Galería'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="<?php echo e(route('admin.gallery.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Nueva imagen</a>
</div>

<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="<?php echo e(asset($item->image)); ?>" class="card-img-top object-fit-cover" style="height: 220px;" alt="<?php echo e($item->title); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo e($item->title); ?></h5>
                    <p class="text-muted mb-3"><?php echo e($item->category); ?></p>
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('admin.gallery.edit', $item)); ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                        <form action="<?php echo e(route('admin.gallery.destroy', $item)); ?>" method="POST">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar imagen?')">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center text-secondary">No hay imágenes en la galería.</div>
    <?php endif; ?>
</div>
<div class="mt-4"><?php echo e($items->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/admin/gallery/index.blade.php ENDPATH**/ ?>