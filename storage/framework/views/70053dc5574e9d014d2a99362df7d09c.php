

<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-overview mb-4">
    <div class="dashboard-hero card admin-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h2 class="mb-2">Hola, <?php echo e(auth()->user()->name ?? 'Administrador'); ?>.</h2>
                <p class="text-muted mb-0">Este es el estado actual de tu tienda. Revisa los indicadores clave y la actividad más reciente.</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="topbar-chip topbar-chip-filled">
                    <i class="fa-solid fa-chart-line"></i>
                    Actualizado ahora
                </div>
                <div class="topbar-chip">
                    <i class="fa-solid fa-calendar-day"></i>
                    <?php echo e(now()->translatedFormat('d \d\e F')); ?>

                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-blue"><i class="fa-solid fa-bowl-food"></i></span>
                    <span class="text-muted">Productos</span>
                </div>
                <h3><?php echo e($totalProducts); ?></h3>
                <p>Items activos</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-orange"><i class="fa-solid fa-tags"></i></span>
                    <span class="text-muted">Categorías</span>
                </div>
                <h3><?php echo e($totalCategories); ?></h3>
                <p>Categorías disponibles</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-teal"><i class="fa-solid fa-users"></i></span>
                    <span class="text-muted">Usuarios</span>
                </div>
                <h3><?php echo e($totalUsers); ?></h3>
                <p>Registros recientes</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-violet"><i class="fa-solid fa-image"></i></span>
                    <span class="text-muted">Galería</span>
                </div>
                <h3><?php echo e($latestGallery->count()); ?></h3>
                <p>Imágenes recientes</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-slate"><i class="fa-solid fa-envelope"></i></span>
                    <span class="text-muted">Mensajes</span>
                </div>
                <h3><?php echo e($totalContacts); ?></h3>
                <p>Consultas recibidas</p>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="stat-badge stat-badge-amber"><i class="fa-solid fa-quote-left"></i></span>
                    <span class="text-muted">Testimonios</span>
                </div>
                <h3><?php echo e($totalTestimonials); ?></h3>
                <p>Reseñas activas</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h3 class="mb-1">Últimos productos agregados</h3>
                    <p class="text-muted mb-0">Revisa los productos añadidos recientemente.</p>
                </div>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-sm btn-outline-primary">Ver todos</a>
            </div>
            <div class="admin-card-body admin-table">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($product->name); ?></td>
                                    <td><?php echo e($product->category->name ?? '—'); ?></td>
                                    <td>$<?php echo e(number_format($product->price, 2, ',', '.')); ?></td>
                                    <td><?php echo e($product->status ? 'Activo' : 'Inactivo'); ?></td>
                                    <td><?php echo e($product->created_at->format('d/m/Y')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">No hay productos recientes.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="admin-card mb-4">
            <div class="admin-card-header">
                <div>
                    <h3 class="mb-1">Actividad reciente</h3>
                    <p class="text-muted mb-0">Resumen rápido de usuarios, imágenes y mensajes.</p>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <h5 class="mb-3">Últimos usuarios</h5>
                        <div class="list-group admin-list-group">
                            <?php $__empty_1 = true; $__currentLoopData = $latestUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong><?php echo e($user->name); ?></strong>
                                        <div class="text-muted small"><?php echo e($user->email); ?></div>
                                    </div>
                                    <div class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo e($user->role === 1 ? 'Admin' : 'Usuario'); ?></div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="list-group-item text-center text-muted py-4">No hay usuarios nuevos.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-3">Últimas imágenes</h5>
                        <div class="list-group admin-list-group">
                            <?php $__empty_1 = true; $__currentLoopData = $latestGallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong><?php echo e($item->title); ?></strong>
                                        <div class="text-muted small"><?php echo e($item->category); ?></div>
                                    </div>
                                    <span class="text-muted small"><?php echo e($item->created_at->format('d/m')); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="list-group-item text-center text-muted py-4">No hay imágenes recientes.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-3">Mensajes recientes</h5>
                        <div class="list-group admin-list-group">
                            <?php $__empty_1 = true; $__currentLoopData = $latestContacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                    <div>
                                        <strong><?php echo e($contact->name); ?></strong>
                                        <div class="text-muted small"><?php echo e(\Illuminate\Support\Str::limit($contact->message, 40)); ?></div>
                                    </div>
                                    <span class="text-muted small"><?php echo e($contact->created_at->format('d/m')); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="list-group-item text-center text-muted py-4">No hay mensajes recientes.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/admin/dashboard/index.blade.php ENDPATH**/ ?>