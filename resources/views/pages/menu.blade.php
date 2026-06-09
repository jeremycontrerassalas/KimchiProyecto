@extends('layouts.app')

@section('meta_title', 'Menú | ' . config('kimchi.company_name'))
@section('meta_description', 'Explora el menú digital de Kimchi Foods con buscador y filtro por categorías.')

@section('content')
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
        <form method="GET" action="{{ route('menu') }}" class="menu-search-form">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">🔍 Buscar</label>
                    <input type="search" name="search" value="{{ $search }}" class="form-control form-control-lg menu-search-input" placeholder="Ramen, corndogs, combos...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">📂 Categoría</label>
                    <select name="category" class="form-select form-select-lg menu-filter-select">
                        <option value="">Todas las categorías</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected($selectedCategory === $category->id)>{{ $category->name }}</option>
                        @endforeach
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
        @if($products->count() > 0)
            <div class="menu-count mb-4" data-aos="fade-up">
                <p class="text-muted">Mostrando <strong>{{ $products->count() }}</strong> productos deliciosos 🤤</p>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-6 col-lg-4" data-aos="fade-up">
                        <x-product-card :product="$product" />
                    </div>
                @empty
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @else
            <div class="menu-empty text-center py-5" data-aos="zoom-in">
                <div class="empty-icon">😕</div>
                <h4 class="mt-3">No encontramos productos</h4>
                <p class="text-muted">Intenta con otras palabras o filtra nuevamente.</p>
                <a href="{{ route('menu') }}" class="btn btn-primary mt-3">Ver todos los productos</a>
            </div>
        @endif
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
                <x-section-title title="Recomendaciones de Kimchi" subtitle="Nuestras favoritas para ti" align="start" />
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
            <a href="{{ whatsapp_link('Quiero hacer un pedido de Kimchi Foods') }}" target="_blank" class="btn btn-success btn-lg">
                <i class="fa-brands fa-whatsapp me-2"></i>Pedir ahora
            </a>
        </div>
    </div>
</section>

@endsection
