<footer class="kimchi-footer">
    <div class="container py-5 text-white">
        <div class="row gy-4">
            <!-- Column 1: Brand -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="footer-brand d-flex gap-3 align-items-center">
                    <img src="<?php echo e(site_logo()); ?>" alt="Kimchi Foods" class="footer-logo">
                    <div>
                        <h5 class="mb-1 fw-bold">Kimchi Foods</h5>
                        <div class="mascot-small">🍜</div>
                    </div>
                </div>
                <p class="text-white-75 mt-3">Ramen, corndogs y comida coreana estilo street food, pensada para alegrar tu día y tus pedidos.</p>
                <p class="footer-phrase mt-2">Sabores coreanos que alegran tu día 🍜</p>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-6 col-md-4 col-lg-3">
                <h6 class="fw-semibold mb-3">Enlaces rápidos</h6>
                <ul class="list-unstyled footer-links mb-0">
                    <li><a href="<?php echo e(route('home')); ?>">Inicio</a></li>
                    <li><a href="<?php echo e(route('about')); ?>">Nosotros</a></li>
                    <li><a href="<?php echo e(route('menu')); ?>">Menú</a></li>
                    <li><a href="<?php echo e(route('gallery')); ?>">Galería</a></li>
                    <li><a href="<?php echo e(route('faq')); ?>">FAQ</a></li>
                </ul>
            </div>

            <!-- Column 3: Info -->
            <div class="col-6 col-md-4 col-lg-3">
                <h6 class="fw-semibold mb-3">Información</h6>
                <ul class="list-unstyled text-white-75 mb-0 footer-info">
                    <li><i class="fa-solid fa-location-dot me-2"></i> <?php echo e(site_setting('address', config('kimchi.address'))); ?></li>
                    <li><i class="fa-solid fa-phone me-2"></i> <a href="<?php echo e(whatsapp_link(site_setting('whatsapp', config('kimchi.whatsapp')))); ?>"><?php echo e(site_setting('whatsapp', config('kimchi.whatsapp'))); ?></a></li>
                    <li><i class="fa-solid fa-envelope me-2"></i> <a href="mailto:<?php echo e(site_setting('email', config('kimchi.email'))); ?>"><?php echo e(site_setting('email', config('kimchi.email'))); ?></a></li>
                    <li class="mt-2"><i class="fa-regular fa-clock me-2"></i> <?php echo e(site_setting('opening_hours', config('kimchi.opening_hours'))); ?></li>
                </ul>
            </div>

            <!-- Column 4: Social -->
            <div class="col-12 col-md-12 col-lg-3">
                <h6 class="fw-semibold mb-3">Redes sociales</h6>
                <p class="text-white-75">Síguenos para promociones, fotos y novedades.</p>
                <div class="d-flex gap-3 mt-2 social-list">
                    <?php if(site_setting('instagram')): ?>
                        <a href="<?php echo e(site_setting('instagram')); ?>" target="_blank" class="social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if(site_setting('facebook')): ?>
                        <a href="<?php echo e(site_setting('facebook')); ?>" target="_blank" class="social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <a href="<?php echo e(whatsapp_link('Hola, quiero hacer un pedido')); ?>" target="_blank" class="social-link" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-separator my-4"></div>

        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-white-75">
            <div>&copy; <?php echo e(date('Y')); ?> Kimchi Foods. Todos los derechos reservados.</div>
            <div class="d-flex align-items-center gap-2">Hecho con <span class="heart">❤️</span> para los amantes del ramen</div>
        </div>
    </div>
</footer>
<?php /**PATH D:\Kimchi\resources\views/components/footer.blade.php ENDPATH**/ ?>