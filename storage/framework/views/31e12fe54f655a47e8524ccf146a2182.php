

<?php $__env->startSection('meta_title', 'Nosotros | ' . config('kimchi.company_name')); ?>
<?php $__env->startSection('meta_description', 'Conoce la historia, misión, visión y valores de Kimchi Foods.'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="about-hero">
    <div class="container position-relative z-2">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-copy" data-aos="fade-right">
                    <span class="hero-eyebrow">Nuestra Historia</span>
                    <h1 class="hero-title">Sabor coreano con alma local</h1>
                    <p class="hero-text">Nace de la pasión por la comida coreana auténtica y el deseo de hacerla accesible, rápida y memorable para todos.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-hero-mascot" data-aos="zoom-in">
                    <div class="mascot-circle">🍜</div>
                    <div class="mascot-glow"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="about-hero-bg"></div>
</section>

<!-- Timeline Section -->
<section class="about-timeline py-5">
    <div class="container">
        <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Nuestro Viaje','subtitle' => 'Desde el primer ramen hasta hoy']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nuestro Viaje','subtitle' => 'Desde el primer ramen hasta hoy']); ?>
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
        
        <div class="timeline-wrapper">
            <div class="timeline-item" data-aos="fade-up">
                <div class="timeline-marker">2022</div>
                <div class="timeline-content">
                    <h4>La Idea</h4>
                    <p>Nace la visión de traer la auténtica gastronomía coreana a formato moderno y accesible.</p>
                </div>
            </div>

            <div class="timeline-item" data-aos="fade-up" data-aos-delay="100">
                <div class="timeline-marker">2023</div>
                <div class="timeline-content">
                    <h4>Lanzamiento</h4>
                    <p>Abrimos nuestras puertas con un menú diseñado para conquistar paladares.</p>
                </div>
            </div>

            <div class="timeline-item" data-aos="fade-up" data-aos-delay="200">
                <div class="timeline-marker">2024</div>
                <div class="timeline-content">
                    <h4>Crecimiento</h4>
                    <p>Expandimos nuestro alcance digital y consolidamos una comunidad de amantes del ramen.</p>
                </div>
            </div>

            <div class="timeline-item" data-aos="fade-up" data-aos-delay="300">
                <div class="timeline-marker">Hoy</div>
                <div class="timeline-content">
                    <h4>El Presente</h4>
                    <p>Seguimos innovando para traerte experiencias gastronómicas únicas desde tu puerta.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="about-pillars py-5 position-relative">
    <div class="pillars-bg"></div>
    <div class="container position-relative z-2">
        <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Nuestros Pilares','subtitle' => 'Los valores que nos guían']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Nuestros Pilares','subtitle' => 'Los valores que nos guían']); ?>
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
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="flip-left">
                <div class="pillar-card pillar-mission">
                    <div class="pillar-icon">🎯</div>
                    <h4>Misión</h4>
                    <p>Ofrecer comida coreana auténtica con una experiencia ágil, atractiva y accesible para todos.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="flip-left" data-aos-delay="100">
                <div class="pillar-card pillar-vision">
                    <div class="pillar-icon">🚀</div>
                    <h4>Visión</h4>
                    <p>Ser la marca referente de comida coreana urbana con fuerte identidad digital y crecimiento sostenible.</p>
                </div>
            </div>

            <div class="col-md-12 col-lg-4" data-aos="flip-left" data-aos-delay="200">
                <div class="pillar-card pillar-values">
                    <div class="pillar-icon">💎</div>
                    <h4>Valores</h4>
                    <ul class="values-list">
                        <li>✨ Calidad auténtica</li>
                        <li>❤️ Cercanía genuina</li>
                        <li>⚡ Rapidez confiable</li>
                        <li>🎨 Innovación constante</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Snapshot -->
<section class="about-team py-5">
    <div class="container">
        <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Hecho con ❤️','subtitle' => 'Por personas que aman lo que hacen']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Hecho con ❤️','subtitle' => 'Por personas que aman lo que hacen']); ?>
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
        
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="team-illustration" data-aos="fade-right">
                    <div class="team-icons">
                        <div class="team-icon team-icon-1">👨‍🍳</div>
                        <div class="team-icon team-icon-2">🎨</div>
                        <div class="team-icon team-icon-3">💻</div>
                        <div class="team-icon team-icon-4">📦</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h3>Un equipo apasionado</h3>
                <p>Chefs dedicados a mantener la autenticidad, diseñadores que viven el color, programadores que optimizan cada detalle y un equipo de logística que entrega con amor.</p>
                <p>Cada miembro de Kimchi Foods comparte la misma filosofía: transformar un simple pedido en una experiencia memorable.</p>
                <p class="team-quote">Porque cada ramen, cada corndog, cada plato que preparamos lleva la energía, el cuidado y la pasión de todo nuestro equipo.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="home-final-cta">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2>Únete a la experiencia Kimchi Foods</h2>
                <p>Descubre sabores que te sorprenderán en cada pedido.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?php echo e(route('menu')); ?>" class="btn btn-light btn-lg">Explorar Menú</a>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/pages/about.blade.php ENDPATH**/ ?>