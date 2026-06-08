@props([
    'title' => 'Sabor coreano que vende por sí solo',
    'subtitle' => 'Ramen, corndogs y street food coreana listos para pedir por WhatsApp.',
    'image' => 'assets/images/hero-ramen.svg',
])

<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-center text-lg-start scroll-animate" data-aos="fade-up">
                <span class="badge rounded-pill text-bg-warning px-3 py-2 mb-3 shadow-soft">Kimchi Foods</span>
                <h1 class="display-4 fw-bold text-white mb-3">{{ $title }}</h1>
                <p class="lead text-white-75 mb-4">{{ $subtitle }}</p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ route('menu') }}" class="btn btn-light btn-lg fw-semibold">Ver menú</a>
                    <a href="{{ whatsapp_link('Hola, quiero pedir en Kimchi Foods.') }}" target="_blank" class="btn btn-warning btn-lg fw-semibold">
                        <i class="fa-brands fa-whatsapp me-2"></i>Pedir por WhatsApp
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center justify-content-lg-start">
                    <div class="glass-card rounded-pill px-3 py-2 text-white"><strong>+20</strong> platos visuales</div>
                    <div class="glass-card rounded-pill px-3 py-2 text-white"><strong>100%</strong> mobile first</div>
                    <div class="glass-card rounded-pill px-3 py-2 text-white"><strong>1 click</strong> a WhatsApp</div>
                </div>
            </div>
            <div class="col-lg-6 scroll-animate" data-aos="zoom-in">
                <div class="hero-image-wrapper shadow-lg zoom-hover">
                    <img src="{{ asset($image) }}" alt="Kimchi Foods" class="img-fluid rounded-4 hero-image">
                </div>
            </div>
        </div>
    </div>
</section>
