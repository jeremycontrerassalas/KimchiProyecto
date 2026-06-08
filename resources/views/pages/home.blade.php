@extends('layouts.app')

@section('meta_title', config('kimchi.seo.title'))
@section('meta_description', config('kimchi.seo.description'))

@section('content')
    <x-hero
        title="Ramen, corndogs y street food coreana que provocan volver"
        subtitle="Kimchi Foods une sabor, diseño y pedidos rápidos para convertir visitas en ventas reales."
        image="assets/images/hero-ramen.svg"
    />

    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="row g-3 g-lg-4" data-aos="fade-up">
                <div class="col-md-6">
                    <a href="{{ route('menu', ['category' => $categories->firstWhere('name', 'Ramen')?->id]) }}" class="banner-card ramen text-decoration-none h-100">
                        <span class="banner-eyebrow"><i class="fa-solid fa-fire"></i>Top categoría</span>
                        <h2 class="h1 fw-bold mb-2">Ramen para vender por impulso</h2>
                        <p class="mb-0 text-white-75">Bowl visual, alto contraste y llamada directa a WhatsApp.</p>
                    </a>
                </div>
                <div class="col-md-6 d-grid gap-3">
                    <a href="{{ route('menu', ['category' => $categories->firstWhere('name', 'Corndogs')?->id]) }}" class="banner-card corndog text-decoration-none">
                        <span class="banner-eyebrow"><i class="fa-solid fa-wand-magic-sparkles"></i>Snack estrella</span>
                        <h3 class="h2 fw-bold mb-2">Corndogs con estética street food</h3>
                        <p class="mb-0 text-white-75">Productos pensados para la foto, el antojo y la conversión.</p>
                    </a>
                    <a href="{{ route('menu') }}" class="banner-card combos text-decoration-none">
                        <span class="banner-eyebrow"><i class="fa-solid fa-layer-group"></i>Combos que convierten</span>
                        <h3 class="h2 fw-bold mb-2">Menú visual y rápido</h3>
                        <p class="mb-0 text-white-75">Distribución simple, navegación directa y foco en ventas.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <x-section-title kicker="Catálogo visual" title="Productos Destacados" subtitle="Los favoritos de la casa para impulsar tus pedidos." />
            <div class="row g-4">
                @forelse($featuredProducts as $product)
                    <div class="col-md-6 col-xl-3">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12"><p class="text-center text-secondary">Aún no hay productos destacados.</p></div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <x-section-title kicker="Navegación simple" title="Categorías Principales" subtitle="Banners grandes para acceder rápido a cada sección del menú." />
            <div class="row g-3 g-lg-4">
                @foreach($categories as $category)
                    @php
                        $bannerClass = match($category->name) {
                            'Ramen' => 'ramen',
                            'Corndogs' => 'corndog',
                            default => 'combos',
                        };
                    @endphp
                    <div class="col-6 col-lg-3">
                        <a href="{{ route('menu', ['category' => $category->id]) }}" class="banner-card {{ $bannerClass }} text-decoration-none h-100 min-vh-25" data-aos="fade-up">
                            <span class="banner-eyebrow"><i class="fa-solid fa-arrow-right"></i>Explorar</span>
                            <h4 class="fw-bold mb-1">{{ $category->name }}</h4>
                            <p class="mb-0 text-white-75 small">{{ $category->description }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <x-section-title kicker="Ventas rápidas" title="Promociones" subtitle="Ofertas estratégicas para aumentar el ticket promedio." />
            <div class="row g-4 align-items-stretch">
                @forelse($promotions as $product)
                    <div class="col-md-6 col-xl-4">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary">Agrega productos destacados para mostrarlos aquí.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <x-section-title kicker="Prueba social" title="Testimonios" subtitle="Prueba social para generar confianza y conversión." />
            <div class="row g-4">
                @forelse($testimonials as $testimonial)
                    <div class="col-md-6 col-lg-4">
                        <x-testimonial-card :testimonial="$testimonial" />
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary">Agrega testimonios desde el panel administrativo.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <x-section-title kicker="Instagram feel" title="Galería" subtitle="Imágenes atractivas que refuerzan el antojo." />
            <div class="row g-2 g-lg-3 instagram-grid">
                @forelse($galleryItems as $item)
                    <div class="col-6 col-lg-4">
                        <x-gallery-card :item="$item" />
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary">Agrega imágenes al módulo de galería.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <x-section-title kicker="Contacto directo" title="Información de contacto" subtitle="Todo lo que el cliente necesita para decidir y pedir." />
            <div class="row g-4">
                <div class="col-md-4"><div class="info-box h-100 lift-hover" data-aos="fade-up"><i class="fa-solid fa-location-dot mb-3"></i><h5>Dirección</h5><p class="mb-0">{{ site_setting('address', config('kimchi.address')) }}</p></div></div>
                <div class="col-md-4"><div class="info-box h-100 lift-hover" data-aos="fade-up"><i class="fa-brands fa-whatsapp mb-3"></i><h5>WhatsApp</h5><p class="mb-0">{{ site_setting('whatsapp', config('kimchi.whatsapp')) }}</p></div></div>
                <div class="col-md-4"><div class="info-box h-100 lift-hover" data-aos="fade-up"><i class="fa-solid fa-clock mb-3"></i><h5>Horario</h5><p class="mb-0">{{ site_setting('opening_hours', config('kimchi.opening_hours')) }}</p></div></div>
            </div>
        </div>
    </section>

    <section class="py-5 cta-section text-white text-center">
        <div class="container py-4">
            <h2 class="fw-bold mb-3">Pide ahora y convierte tu antojo en un combo completo</h2>
            <p class="lead text-white-75 mb-4">Atención rápida, visual atractivo y pedidos directos por WhatsApp.</p>
            <a href="{{ whatsapp_link('Hola, quiero hacer un pedido en Kimchi Foods.') }}" target="_blank" class="btn btn-warning btn-lg fw-semibold">
                <i class="fa-brands fa-whatsapp me-2"></i>Quiero pedir ahora
            </a>
        </div>
    </section>
@endsection
