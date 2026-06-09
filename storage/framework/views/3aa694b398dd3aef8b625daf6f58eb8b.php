<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('meta_title', 'Panel Administrativo | ' . site_setting('company_name', config('kimchi.company_name'))); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('assets/css/style.css')); ?>" rel="stylesheet">
</head>
<body class="admin-shell bg-light-gray">
    <div class="admin-shell-wrapper">
        <aside class="admin-sidebar">
            <div class="brand d-flex align-items-center gap-3 mb-4 text-decoration-none text-white">
                <img src="<?php echo e(site_logo()); ?>" alt="Logo" class="admin-logo">
                <div>
                    <div class="fw-bold">Kimchi Foods</div>
                    <small>Panel administrativo</small>
                </div>
            </div>
            <nav class="nav flex-column gap-2 admin-nav">
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>"><i class="fa-solid fa-gauge"></i><span>Dashboard</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.categories.index')); ?>"><i class="fa-solid fa-tags"></i><span>Categorías</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.products.index')); ?>"><i class="fa-solid fa-bowl-food"></i><span>Productos</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.gallery.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.gallery.index')); ?>"><i class="fa-solid fa-image"></i><span>Galería</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.testimonials.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.testimonials.index')); ?>"><i class="fa-solid fa-quote-left"></i><span>Testimonios</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users.index')); ?>"><i class="fa-solid fa-users"></i><span>Usuarios</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.contacts.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.contacts.index')); ?>"><i class="fa-solid fa-envelope"></i><span>Mensajes</span></a>
                <a class="nav-link admin-nav-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.settings.edit')); ?>"><i class="fa-solid fa-gear"></i><span>Configuración</span></a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="admin-sidebar-toggle d-lg-none">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="h4 mb-1"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                        <p class="text-muted mb-0">Bienvenido al panel administrativo de Kimchi Foods.</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="topbar-chip">
                        <span>Fecha</span>
                        <strong><?php echo e(now()->translatedFormat('d \d\e F, Y')); ?></strong>
                    </div>
                    <div class="topbar-chip topbar-chip-soft">
                        <i class="fa-solid fa-bell"></i>
                        <span>Notificaciones</span>
                    </div>
                    <div class="topbar-user d-flex align-items-center gap-2">
                        <div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?></div>
                        <div>
                            <div class="fw-semibold"><?php echo e(auth()->user()->name ?? 'Administrador'); ?></div>
                            <small class="text-muted">Administrador</small>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="mb-0">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-ghost btn-ghost-dark">Cerrar sesión</button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('assets/js/app.js')); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const shell = document.querySelector('.admin-shell');
            const toggle = document.querySelector('.admin-sidebar-toggle');

            if (toggle && shell) {
                toggle.addEventListener('click', function () {
                    shell.classList.toggle('sidebar-open');
                });
            }

            document.addEventListener('click', function (event) {
                if (!shell || !shell.classList.contains('sidebar-open')) return;
                const sidebar = shell.querySelector('.admin-sidebar');
                if (sidebar && !sidebar.contains(event.target) && !event.target.closest('.admin-sidebar-toggle')) {
                    shell.classList.remove('sidebar-open');
                }
            });

            document.querySelectorAll('.admin-dropzone').forEach(function (zone) {
                const input = zone.querySelector('input[type="file"]');

                if (!input) {
                    return;
                }

                zone.addEventListener('click', function () {
                    input.click();
                });

                ['dragenter', 'dragover'].forEach(function (eventName) {
                    zone.addEventListener(eventName, function (event) {
                        event.preventDefault();
                        zone.classList.add('dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(function (eventName) {
                    zone.addEventListener(eventName, function (event) {
                        event.preventDefault();
                        zone.classList.remove('dragover');
                    });
                });

                zone.addEventListener('drop', function (event) {
                    if (event.dataTransfer.files.length) {
                        input.files = event.dataTransfer.files;
                        input.dispatchEvent(new Event('change'));
                    }
                });

                input.addEventListener('change', function () {
                    const file = input.files[0];
                    if (!file) {
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (loadEvent) {
                        let preview = zone.parentElement.querySelector('.dropzone-preview');
                        if (!preview) {
                            preview = document.createElement('div');
                            preview.className = 'dropzone-preview mt-3';
                            zone.parentElement.appendChild(preview);
                        }
                        preview.innerHTML = '<img src="' + loadEvent.target.result + '" alt="Preview" class="img-fluid rounded-3">';
                    };
                    reader.readAsDataURL(file);
                });
            });
        });
    </script>
</body>
</html>
<?php /**PATH D:\Kimchi\resources\views/layouts/admin.blade.php ENDPATH**/ ?>