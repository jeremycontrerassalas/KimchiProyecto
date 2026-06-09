

<?php $__env->startSection('page_title', 'Configuración general'); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" class="card border-0 shadow-sm">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nombre empresa</label>
                <input type="text" name="company_name" class="form-control" value="<?php echo e(old('company_name', $setting->company_name ?? config('kimchi.company_name'))); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Logo</label>
                <input type="text" name="logo" class="form-control" value="<?php echo e(old('logo', $setting->logo ?? config('kimchi.logo'))); ?>" placeholder="assets/images/logo.svg">
            </div>
            <div class="col-md-6">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control" value="<?php echo e(old('whatsapp', $setting->whatsapp ?? config('kimchi.whatsapp'))); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo</label>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $setting->email ?? config('kimchi.email'))); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="address" class="form-control" value="<?php echo e(old('address', $setting->address ?? config('kimchi.address'))); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Facebook</label>
                <input type="url" name="facebook" class="form-control" value="<?php echo e(old('facebook', $setting->facebook ?? config('kimchi.facebook'))); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Instagram</label>
                <input type="url" name="instagram" class="form-control" value="<?php echo e(old('instagram', $setting->instagram ?? config('kimchi.instagram'))); ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Horarios</label>
                <input type="text" name="opening_hours" class="form-control" value="<?php echo e(old('opening_hours', $setting->opening_hours ?? config('kimchi.opening_hours'))); ?>" required>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary" type="submit">Guardar configuración</button>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/admin/settings/edit.blade.php ENDPATH**/ ?>