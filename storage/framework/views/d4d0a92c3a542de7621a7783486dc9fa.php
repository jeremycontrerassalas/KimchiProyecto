

<?php $__env->startSection('content'); ?>
<section class="home-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-copy">
                    <span class="hero-eyebrow">Bienvenido</span>
                    <h1 class="hero-title">Entra o crea tu cuenta</h1>
                    <p class="hero-text">Accede para pedir tus productos favoritos o crea una cuenta nueva en segundos. Mantendremos tu información segura.</p>
                    <div class="hero-actions">
                        <a href="#auth-form" class="btn btn-light">Acceder / Registrarse</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div id="auth-form" class="hero-mascot-card">
                    <ul class="nav nav-tabs mb-3" id="authTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">Iniciar sesión</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">Registrarme</button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="login" role="tabpanel">
                            <form method="POST" action="<?php echo e(route('login.attempt')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember">Recordarme</label>
                                    </div>
                                    <a href="#">¿Olvidaste tu contraseña?</a>
                                </div>
                                <?php if($errors->any()): ?>
                                    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                                <?php endif; ?>
                                <button class="btn btn-primary w-100">Ingresar</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="register" role="tabpanel">
                            <form method="POST" action="<?php echo e(route('register.attempt')); ?>">
                                <?php echo csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label">Nombre completo</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contraseña</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirmar contraseña</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                                <?php if($errors->any()): ?>
                                    <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
                                <?php endif; ?>
                                <button class="btn btn-primary w-100">Crear cuenta</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/auth/login-register.blade.php ENDPATH**/ ?>