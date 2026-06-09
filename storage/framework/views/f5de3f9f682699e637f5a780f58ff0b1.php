<nav class="navbar navbar-expand-lg navbar-dark kimchi-navbar">
    <div class="container py-3 py-lg-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('home')); ?>">
            <img src="<?php echo e(site_logo()); ?>" alt="Kimchi Foods" class="brand-logo">
            <span><?php echo e(site_setting('company_name', config('kimchi.company_name'))); ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Inicio</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">Nosotros</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('menu') || request()->routeIs('product.detail') ? 'active' : ''); ?>" href="<?php echo e(route('menu')); ?>">Menú</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('gallery') ? 'active' : ''); ?>" href="<?php echo e(route('gallery')); ?>">Galería</a></li>
                <li class="nav-item"><a class="nav-link <?php echo e(request()->routeIs('faq') ? 'active' : ''); ?>" href="<?php echo e(route('faq')); ?>">FAQ</a></li>
                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item ms-lg-3">
                        <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light btn-sm btn-login">Cuenta</a>
                    </li>
                <?php endif; ?>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 1 && Route::has('admin.dashboard')): ?>
                        <li class="nav-item ms-lg-3">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-light btn-sm btn-login">Panel Administrativo</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle btn btn-outline-light btn-sm btn-login d-flex align-items-center justify-content-center" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hola, <?php echo e(explode(' ', auth()->user()->name)[0]); ?>

                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="accountDropdown">
                                <li><a class="dropdown-item" href="<?php echo e(route('account')); ?>">Mi Cuenta</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('account')); ?>#orders">Mis Pedidos</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('account')); ?>#favorites">Favoritos</a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('account')); ?>#profile">Configuración</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="m-0">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if (! $__env->hasRenderedOnce('794e5665-ce63-4ca4-a875-9e8f1e601d15')): $__env->markAsRenderedOnce('794e5665-ce63-4ca4-a875-9e8f1e601d15'); ?>
    <?php $__env->startPush('scripts'); ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const navbar = document.querySelector('.kimchi-navbar');
                if (!navbar) return;

                let lastScroll = window.pageYOffset;
                const scrollThreshold = 70;
                const delta = 8;

                const updateNavbar = () => {
                    const currentScroll = window.pageYOffset;
                    if (Math.abs(currentScroll - lastScroll) <= delta) return;

                    if (currentScroll <= scrollThreshold) {
                        navbar.classList.remove('navbar-shrink', 'navbar-hidden');
                    } else {
                        navbar.classList.add('navbar-shrink');
                        if (currentScroll > lastScroll) {
                            navbar.classList.add('navbar-hidden');
                        } else {
                            navbar.classList.remove('navbar-hidden');
                        }
                    }

                    lastScroll = currentScroll;
                };

                window.addEventListener('scroll', () => requestAnimationFrame(updateNavbar));
            });
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH D:\Kimchi\resources\views/components/navbar.blade.php ENDPATH**/ ?>