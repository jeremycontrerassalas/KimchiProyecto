

<?php $__env->startSection('meta_title', 'Menú | ' . config('kimchi.company_name')); ?>
<?php $__env->startSection('meta_description', 'Explora el menú digital de Kimchi Foods con buscador y filtro por categorías.'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="menu-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-copy" data-aos="fade-right">
                    <span class="hero-eyebrow">Experiencia Gastronómica</span>
                    <h1 class="hero-title">Nuestro Menú</h1>
                    <p class="hero-text text-white">Ramen auténtico, corndogs crujientes y opciones street food que te enamorarán. ¡Explora, filtra y pide!</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="menu-hero-mascot" data-aos="zoom-in">
                    <div class="mascot-eating">🍴</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter -->
<section class="menu-filters py-5">
    <div class="container">
        <form method="GET" action="<?php echo e(route('menu')); ?>" class="menu-search-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">🔍 Buscar</label>
                    <input type="search" name="search" value="<?php echo e($search); ?>" class="form-control form-control-lg menu-search-input" placeholder="Ramen, corndogs, combos...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">📂 Categoría</label>
                    <select name="category" class="form-select form-select-lg menu-filter-select">
                        <option value="">Todas las categorías</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php if($selectedCategory === $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary btn-lg" type="submit">Filtrar</button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Products Grid -->
<section class="menu-grid py-5">
    <div class="container">
        <?php if($products->count() > 0): ?>
            <div class="menu-count mb-4" data-aos="fade-up">
                <p class="text-muted">Mostrando <strong><?php echo e($products->count()); ?></strong> productos deliciosos 🤤</p>
            </div>

            <div class="row g-4">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                <?php echo e($products->links()); ?>

            </div>
        <?php else: ?>
            <div class="menu-empty text-center py-5" data-aos="zoom-in">
                <div class="empty-icon">😕</div>
                <h4 class="mt-3">No encontramos productos</h4>
                <p class="text-muted">Intenta con otras palabras o filtra nuevamente.</p>
                <a href="<?php echo e(route('menu')); ?>" class="btn btn-primary mt-3">Ver todos los productos</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Recommendations -->
<section class="menu-recommendations py-5 position-relative">
    <div class="recommendations-bg"></div>
    <div class="container position-relative z-2">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5">
                <div class="recommendations-mascot" data-aos="zoom-in">
                    <div class="mascot-rec">💡</div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Recomendaciones de Kimchi','subtitle' => 'Nuestras favoritas para ti','align' => 'start']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Recomendaciones de Kimchi','subtitle' => 'Nuestras favoritas para ti','align' => 'start']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78)): ?>
<?php $attributes = $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78; ?>
<?php unset($__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78)): ?>
<?php $component = $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78; ?>
<?php unset($__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78); ?>
<?php endif; ?>
                <ul class="recommendations-list">
                    <li><strong>🍜 Ramen Fusion:</strong> La mezcla perfecta entre tradición y sabor moderno.</li>
                    <li><strong>🌭 Corndog Mega:</strong> Crujiente por fuera, tierno por dentro. Irresistible.</li>
                    <li><strong>🍚 Combo Kimchi:</strong> La experiencia completa: ramen + acompañamientos + bebida.</li>
                    <li><strong>⭐ Del Día:</strong> Descubre qué especial preparó nuestro chef hoy.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="menu-cta py-5 text-center">
    <div class="container">
        <div data-aos="zoom-in">
            <h3 class="mb-3">¿Listo para probar?</h3>
            <p class="mb-4 text-muted">Selecciona tu favorito y confirma por WhatsApp.</p>
            <a href="<?php echo e(whatsapp_link('Quiero hacer un pedido de Kimchi Foods')); ?>" target="_blank" class="btn btn-success btn-lg">
                <i class="fa-brands fa-whatsapp me-2"></i>Pedir ahora
            </a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/pages/menu.blade.php ENDPATH**/ ?>