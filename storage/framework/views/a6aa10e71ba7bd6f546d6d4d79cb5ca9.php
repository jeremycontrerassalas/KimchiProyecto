

<?php $__env->startSection('meta_title', 'Preguntas Frecuentes | ' . config('kimchi.company_name')); ?>
<?php $__env->startSection('meta_description', 'Respuestas sobre horarios, pagos, preparación y cobertura en Kimchi Foods.'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="faq-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-copy" data-aos="fade-right">
                    <span class="hero-eyebrow">Ayuda & Dudas</span>
                    <h1 class="hero-title">Preguntas respondidas</h1>
                    <p class="hero-text text-white">Kimchi Foods resuelve tus dudas más frecuentes. ¡Pregunta sin miedo!</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="faq-hero-mascot" data-aos="zoom-in">
                    <div class="mascot-talking">❓</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Accordion -->
<section class="faq-section py-5">
    <div class="container">
        <?php if (isset($component)) { $__componentOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6a0a1523cc2edf33c83fe20a5d1f7f78 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-title','data' => ['title' => 'Tus preguntas, nuestras respuestas','subtitle' => 'Filtra por categoría']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-title'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Tus preguntas, nuestras respuestas','subtitle' => 'Filtra por categoría']); ?>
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
        
        <div class="faq-accordion" id="faqAccordion">
            <!-- Category: Horarios y Pedidos -->
            <div class="faq-category" data-category="horarios">
                <h3 class="faq-category-title">⏰ Horarios y Pedidos</h3>
                
                <div class="accordion-item faq-item" data-aos="fade-up">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqOne">
                            <span class="faq-icon">🕐</span>
                            <span>¿Cuál es tu horario de atención?</span>
                        </button>
                    </h2>
                    <div id="faqOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">🍜</div>
                            <?php echo e(site_setting('opening_hours', config('kimchi.opening_hours'))); ?>

                        </div>
                    </div>
                </div>

                <div class="accordion-item faq-item" data-aos="fade-up" data-aos-delay="50">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqTime">
                            <span class="faq-icon">⚡</span>
                            <span>¿Cuánto tarda mi pedido?</span>
                        </button>
                    </h2>
                    <div id="faqTime" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">⏱️</div>
                            El tiempo de preparación depende del volumen de pedidos, pero buscamos despachar lo más rápido posible. En promedio, 15-30 minutos para pickup o delivery.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category: Pago -->
            <div class="faq-category" data-category="pago">
                <h3 class="faq-category-title">💳 Métodos de Pago</h3>
                
                <div class="accordion-item faq-item" data-aos="fade-up">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqPay">
                            <span class="faq-icon">💰</span>
                            <span>¿Qué métodos de pago aceptan?</span>
                        </button>
                    </h2>
                    <div id="faqPay" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">🎁</div>
                            Aceptamos:
                            <ul class="faq-list">
                                <li>💵 Efectivo (pickup)</li>
                                <li>💳 Transferencia bancaria</li>
                            </ul>
                            Confirma con nosotros antes de realizar tu pedido.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category: Delivery -->
            <div class="faq-category" data-category="delivery">
                <h3 class="faq-category-title">🚚 Delivery</h3>
                
                <div class="accordion-item faq-item" data-aos="fade-up">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCov">
                            <span class="faq-icon">🗺️</span>
                            <span>¿Hacen delivery a mi zona?</span>
                        </button>
                    </h2>
                    <div id="faqCov" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">📍</div>
                            La cobertura de delivery depende de tu zona. Lo mejor es que nos escribas por WhatsApp con tu ubicación y confirmamos si llegamos.
                            <div class="mt-3">
                                <a href="<?php echo e(whatsapp_link('¿Hacen delivery a mi zona?')); ?>" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fa-brands fa-whatsapp me-2"></i>Pregunta por WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category: Pedidos Especiales -->
            <div class="faq-category" data-category="especiales">
                <h3 class="faq-category-title">🌶️ Preferencias y Alergias</h3>
                
                <div class="accordion-item faq-item" data-aos="fade-up">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAlergy">
                            <span class="faq-icon">⚠️</span>
                            <span>¿Tienen opciones para alergias?</span>
                        </button>
                    </h2>
                    <div id="faqAlergy" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">👨‍⚕️</div>
                            Sí, podemos adaptar algunos platos. Es importante que nos comuniques tus alergias o restricciones dietéticas por WhatsApp para que nuestro equipo de cocina lo maneje adecuadamente.
                        </div>
                    </div>
                </div>

                <div class="accordion-item faq-item" data-aos="fade-up" data-aos-delay="50">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqSpicy">
                            <span class="faq-icon">🌶️</span>
                            <span>¿Puedo pedir menos/más picante?</span>
                        </button>
                    </h2>
                    <div id="faqSpicy" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            <div class="faq-mascot">🔥</div>
                            ¡Claro! Puedes indicar tu nivel de picor: suave, medio o muy picante. Nuestro equipo se encargará de ajustar tu pedido perfecto.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="faq-cta py-5">
    <div class="container text-center">
        <div data-aos="zoom-in">
            <h3 class="mb-3">¿Tienes otra pregunta?</h3>
            <p class="mb-4">Escríbenos directamente por WhatsApp, estaremos encantados de ayudarte.</p>
            <a href="<?php echo e(whatsapp_link('Tengo una pregunta sobre Kimchi Foods')); ?>" target="_blank" class="btn btn-success btn-lg">
                <i class="fa-brands fa-whatsapp me-2"></i>Chatear ahora
            </a>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Kimchi\resources\views/pages/faq.blade.php ENDPATH**/ ?>