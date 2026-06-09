<?php ($isEdit = isset($gallery) && $gallery); ?>

<form method="POST" action="<?php echo e($action); ?>" enctype="multipart/form-data" class="card border-0 shadow-sm">
    <?php echo csrf_field(); ?>
    <?php if(isset($method)): ?>
        <?php echo method_field($method); ?>
    <?php endif; ?>
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-control" value="<?php echo e(old('title', $gallery->title ?? '')); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <input type="text" name="category" class="form-control" value="<?php echo e(old('category', $gallery->category ?? '')); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen</label>
            <div class="admin-dropzone">
                <div class="dropzone-content">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <div>
                        <strong>Arrastra o selecciona una imagen</strong>
                        <p class="text-muted">JPG, PNG, WEBP hasta 5MB.</p>
                    </div>
                </div>
                <input type="file" name="image" class="form-control dropzone-input" accept="image/jpeg,image/png,image/webp" <?php if(! $isEdit): echo 'required'; endif; ?>>
            </div>
            <?php if(! empty($gallery?->image)): ?>
                <div class="dropzone-preview mt-3">
                    <img src="<?php echo e(asset($gallery->image)); ?>" alt="Preview" class="img-fluid rounded-3">
                    <p class="text-muted small mt-2">Imagen actual cargada.</p>
                </div>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit"><?php echo e($isEdit ? 'Actualizar' : 'Guardar'); ?></button>
            <a href="<?php echo e(route('admin.gallery.index')); ?>" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</form>
<?php /**PATH D:\Kimchi\resources\views/admin/gallery/_form.blade.php ENDPATH**/ ?>