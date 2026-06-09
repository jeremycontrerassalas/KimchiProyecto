

<?php $__env->startSection('meta_title', 'Mi Cuenta | ' . site_setting('company_name', config('kimchi.company_name'))); ?>
<?php $__env->startSection('meta_description', 'Accede a tu cuenta de Kimchi y revisa pedidos, favoritos y datos personales.'); ?>

<?php $__env->startSection('content'); ?>
<div class="account-page container-fluid px-4 py-5">
    <section class="account-hero-header rounded-4 bg-white shadow-sm mb-5">
        <div class="row g-4 align-items-center p-4">
            <div class="col-auto">
                <div class="hero-avatar rounded-circle overflow-hidden shadow-sm">
                    <img src="<?php echo e($user->profile_photo ? asset($user->profile_photo) : site_logo()); ?>" alt="Foto de perfil" class="img-fluid">
                </div>
            </div>
            <div class="col">
                <div class="hero-copy">
                    <p class="text-muted mb-1">Hola <?php echo e(explode(' ', $user->name)[0]); ?> 👋</p>
                    <h1 class="hero-heading mb-2">Bienvenido a tu dashboard</h1>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 hero-badges">
                        <span class="badge bg-light text-dark">Premium</span>
                        <span class="badge bg-light text-dark">Activo</span>
                    </div>
                    <p class="hero-meta mb-1">Miembro desde <?php echo e($user->created_at->format('F Y')); ?></p>
                    <p class="hero-meta mb-0"><?php echo e($user->email); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="account-stats-row row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-item rounded-4 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon bg-primary text-white rounded-3"><i class="fa-solid fa-box-check"></i></span>
                    <span class="text-uppercase text-muted small">Pedidos</span>
                </div>
                <h3 class="stat-value"><?php echo e($stats['orders']); ?></h3>
                <p class="stat-text mb-0">Pedidos realizados</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-item rounded-4 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon bg-orange text-white rounded-3"><i class="fa-solid fa-heart"></i></span>
                    <span class="text-uppercase text-muted small">Favoritos</span>
                </div>
                <h3 class="stat-value"><?php echo e($stats['favorites']); ?></h3>
                <p class="stat-text mb-0">Productos guardados</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-item rounded-4 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon bg-info text-white rounded-3"><i class="fa-solid fa-wallet"></i></span>
                    <span class="text-uppercase text-muted small">Total</span>
                </div>
                <h3 class="stat-value">$<?php echo e(number_format($stats['spent'], 2)); ?></h3>
                <p class="stat-text mb-0">Total gastado</p>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-item rounded-4 shadow-sm bg-white p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="stat-icon bg-dark text-white rounded-3"><i class="fa-solid fa-clock"></i></span>
                    <span class="text-uppercase text-muted small">Último</span>
                </div>
                <h3 class="stat-value"><?php echo e($stats['last_order']); ?></h3>
                <p class="stat-text mb-0">Último pedido</p>
            </div>
        </div>
    </section>

    <section class="quick-actions rounded-4 bg-white shadow-sm p-4 mb-5">
        <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div>
                <h2 class="section-heading mb-1">Acciones rápidas</h2>
                <p class="section-description mb-0 text-muted">Accede a las funciones más importantes con un solo clic.</p>
            </div>
            <div class="action-list d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('menu')); ?>" class="btn btn-outline-primary btn-action">Ver menú</a>
                <button type="button" class="btn btn-outline-secondary btn-action">Repetir último pedido</button>
                <a href="<?php echo e(route('account')); ?>#favorites" class="btn btn-outline-primary btn-action">Ver favoritos</a>
                <a href="<?php echo e(route('account')); ?>#profile" class="btn btn-outline-secondary btn-action">Editar perfil</a>
            </div>
        </div>
    </section>

    <section id="orders" class="section-card rounded-4 bg-white shadow-sm p-4 mb-5">
        <div class="section-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="section-heading mb-1">Pedidos recientes</h2>
                <p class="section-description mb-0 text-muted">Los últimos pedidos con estado y detalles clave.</p>
            </div>
            <a href="#" class="btn btn-sm btn-outline-primary">Ver historial completo</a>
        </div>

        <div class="orders-list">
            <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="order-card rounded-4 p-4 mb-3">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                        <div class="order-meta-block">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="order-icon rounded-3 text-white <?php echo e($order['badge'] == 'success' ? 'bg-success' : ($order['badge'] == 'warning' ? 'bg-warning text-dark' : ($order['badge'] == 'danger' ? 'bg-danger' : 'bg-info'))); ?>">
                                    <i class="fa-solid fa-utensils"></i>
                                </span>
                                <div>
                                    <h3 class="order-title mb-1"><?php echo e($order['order_number']); ?></h3>
                                    <p class="order-meta mb-0 text-muted"><?php echo e($order['placed_at']); ?> · <?php echo e(count($order['items'])); ?> productos</p>
                                </div>
                            </div>
                            <p class="mb-0 text-muted"><?php echo e(implode(', ', $order['items'])); ?></p>
                        </div>
                        <div class="order-summary text-md-end">
                            <p class="mb-2 text-dark fw-semibold">$<?php echo e(number_format($order['total'], 2)); ?></p>
                            <span class="order-status badge rounded-pill <?php echo e($order['badge'] == 'success' ? 'bg-success' : ($order['badge'] == 'warning' ? 'bg-warning text-dark' : ($order['badge'] == 'danger' ? 'bg-danger' : 'bg-info'))); ?>"><?php echo e($order['status']); ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section id="favorites" class="section-card rounded-4 bg-white shadow-sm p-4 mb-5">
        <div class="section-header d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="section-heading mb-1">Favoritos</h2>
                <p class="section-description mb-0 text-muted">Tus productos favoritos listos para pedir nuevamente.</p>
            </div>
            <a href="<?php echo e(route('menu')); ?>" class="btn btn-sm btn-outline-secondary">Explorar menú</a>
        </div>

        <div class="favorites-grid">
            <?php $__empty_1 = true; $__currentLoopData = $favoriteProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="favorite-product-card rounded-4 overflow-hidden shadow-sm">
                    <div class="favorite-image position-relative">
                        <img src="<?php echo e($product->image ? asset($product->image) : site_logo()); ?>" alt="<?php echo e($product->name); ?>" class="img-fluid w-100 h-100 object-cover">
                    </div>
                    <div class="p-4 d-flex flex-column h-100">
                        <div class="d-flex align-items-start justify-content-between mb-3 gap-3">
                            <div>
                                <h3 class="h6 mb-1"><?php echo e($product->name); ?></h3>
                                <p class="text-muted small mb-0"><?php echo e(\Illuminate\Support\Str::limit($product->description, 70)); ?></p>
                            </div>
                            <span class="text-primary fw-semibold">$<?php echo e(number_format($product->price, 2)); ?></span>
                        </div>
                        <div class="mt-auto d-grid gap-2">
                            <a href="<?php echo e(route('product.detail', $product)); ?>" class="btn btn-sm btn-primary">Pedir nuevamente</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <div class="alert alert-secondary mb-0">Aún no tienes productos guardados. Explora el menú y añade tus favoritos.</div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="profile" class="section-card rounded-4 bg-white shadow-sm p-4 fade-up">
        <div class="section-header mb-4">
            <h2 class="section-heading mb-1">Configuración de cuenta</h2>
            <p class="section-description mb-0 text-muted">Una sección secundaria para ajustar tus datos cuando lo necesites.</p>
        </div>

        <form method="POST" action="<?php echo e(route('account.update')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="settings-group mb-4">
                <h3 class="settings-title">Información personal</h3>
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre completo</label>
                    <input type="text" name="name" id="name" value="<?php echo e(old('name', $user->name)); ?>" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="settings-group mb-4">
                <h3 class="settings-title">Seguridad</h3>
                <div class="mb-3">
                    <label for="password" class="form-label">Nueva contraseña</label>
                    <input type="password" name="password" id="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" autocomplete="new-password">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>

            <div class="settings-group mb-4">
                <h3 class="settings-title">Foto de perfil</h3>
                <div class="profile-card-preview d-flex align-items-center gap-3 mb-3">
                    <div class="profile-preview rounded-circle overflow-hidden border border-2 border-secondary">
                        <img src="<?php echo e($user->profile_photo ? asset($user->profile_photo) : site_logo()); ?>" alt="Vista previa" id="profilePreview" class="img-fluid">
                    </div>
                    <div>
                        <p class="mb-1 text-muted">Foto actual</p>
                        <p class="mb-0 small text-secondary">Formato JPG, PNG, WEBP</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="profile_photo" class="form-label">Actualizar foto</label>
                    <input class="form-control <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" type="file" name="profile_photo" id="profile_photo" accept="image/*">
                    <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
        </form>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const photoInput = document.getElementById('profile_photo');
            const previewImage = document.getElementById('profilePreview');

            if (!photoInput || !previewImage) {
                return;
            }

            photoInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImage.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/pages/account.blade.php ENDPATH**/ ?>