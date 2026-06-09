<?php ($isEdit = isset($category) && $category); ?>

<form method="POST" action="<?php echo e($action); ?>" class="card border-0 shadow-sm">
    <?php echo csrf_field(); ?>
    <?php if(isset($method)): ?>
        <?php echo method_field($method); ?>
    <?php endif; ?>
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" value="<?php echo e(old('name', $category->name ?? '')); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="description" rows="4" class="form-control"><?php echo e(old('description', $category->description ?? '')); ?></textarea>
        </div>
        <div class="form-check form-switch mb-4">
            <input type="hidden" name="status" value="0">
            <input class="form-check-input" type="checkbox" name="status" value="1" <?php if(old('status', $category->status ?? true)): echo 'checked'; endif; ?>>
            <label class="form-check-label">Estado activo</label>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit"><?php echo e($isEdit ? 'Actualizar' : 'Guardar'); ?></button>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
<?php /**PATH D:\Kimchi\resources\views/admin/categories/_form.blade.php ENDPATH**/ ?>