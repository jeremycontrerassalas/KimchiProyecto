<footer class="footer-section text-white mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold mb-3">Kimchi Foods</h5>
                <p class="text-white-50 mb-0">Ramen, corndogs y comida coreana estilo street food para pedidos rápidos por WhatsApp y una experiencia pensada para vender más.</p>
            </div>
            <div class="col-md-3">
                <h6 class="fw-semibold mb-3">Contacto</h6>
                <ul class="list-unstyled text-white-50 mb-0">
                    <li class="mb-2"><i class="fa-solid fa-phone me-2"></i>{{ site_setting('whatsapp', config('kimchi.whatsapp')) }}</li>
                    <li class="mb-2"><i class="fa-solid fa-envelope me-2"></i>{{ site_setting('email', config('kimchi.email')) }}</li>
                    <li><i class="fa-solid fa-location-dot me-2"></i>{{ site_setting('address', config('kimchi.address')) }}</li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold mb-3">Horario</h6>
                <p class="text-white-50">{{ site_setting('opening_hours', config('kimchi.opening_hours')) }}</p>
                <div class="d-flex gap-3">
                    @if(site_setting('facebook'))
                        <a href="{{ site_setting('facebook') }}" target="_blank" class="text-white"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if(site_setting('instagram'))
                        <a href="{{ site_setting('instagram') }}" target="_blank" class="text-white"><i class="fa-brands fa-instagram"></i></a>
                    @endif
                    <a href="{{ whatsapp_link('Hola, necesito información de Kimchi Foods.') }}" target="_blank" class="text-white"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 text-white-50 small">
            <span>&copy; {{ date('Y') }} Kimchi Foods. Todos los derechos reservados.</span>
            <span>Desarrollado con Laravel 12 y Bootstrap 5.3.</span>
        </div>
    </div>
</footer>
