@extends('layouts.app')

@section('meta_title', 'Galería | ' . config('kimchi.company_name'))
@section('meta_description', 'Galería responsive de Kimchi Foods con vista ampliada tipo lightbox.')

@section('content')
<!-- Hero Section -->
<section class="gallery-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-copy" data-aos="fade-right">
                    <span class="hero-eyebrow">Visual</span>
                    <h1 class="hero-title">Nuestra Galería</h1>
                    <p class="hero-text text-white">Cada foto cuenta una historia de sabor, pasión y dedicación. Inspírate con nuestro mundo visual.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="gallery-hero-mascot" data-aos="zoom-in">
                    <div class="mascot-photo">📸</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="gallery-section py-5">
    <div class="container">
        @if($galleryItems->count() > 0)
            <x-section-title title="Galería Visual" subtitle="Haz click en cualquier imagen para verla a mayor tamaño" />
            
            <div class="gallery-grid">
                @forelse($galleryItems as $item)
                    <div class="gallery-item" data-aos="fade-up">
                        <div class="gallery-wrapper">
                            <img 
                                src="{{ asset('storage/' . $item->image) }}" 
                                alt="{{ $item->alt_text ?? 'Kimchi Foods' }}" 
                                class="gallery-img"
                                data-bs-toggle="modal"
                                data-bs-target="#galleryLightbox"
                                data-image="{{ asset('storage/' . $item->image) }}"
                                data-title="{{ $item->alt_text ?? 'Galería' }}"
                                style="cursor: pointer;"
                            >
                            <div class="gallery-overlay">
                                <i class="fas fa-expand-alt"></i>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        @else
            <div class="gallery-empty text-center py-5" data-aos="zoom-in">
                <div class="empty-icon">🖼️</div>
                <h4 class="mt-3">Galería vacía</h4>
                <p class="text-muted">Aún no hay imágenes cargadas. ¡Vuelve pronto!</p>
            </div>
        @endif
    </div>
</section>

<!-- Behind the Scenes -->
<section class="gallery-behind py-5 position-relative">
    <div class="behind-bg"></div>
    <div class="container position-relative z-2">
        <x-section-title title="Detrás de cámaras" subtitle="El alma detrás de cada plato" />
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up">
                <div class="behind-card">
                    <div class="behind-icon">👨‍🍳</div>
                    <h5>Preparación</h5>
                    <p>Cada plato es preparado con cuidado y técnica coreana auténtica.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="behind-card">
                    <div class="behind-icon">🎨</div>
                    <h5>Presentación</h5>
                    <p>La presentación es arte. Queremos que disfrutes con los ojos primero.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="behind-card">
                    <div class="behind-icon">📦</div>
                    <h5>Empaques</h5>
                    <p>Empaquetamos con cuidado para que llegues tu comida en perfecto estado.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="behind-card">
                    <div class="behind-icon">❤️</div>
                    <h5>Amor</h5>
                    <p>Cada detalle hecho con amor para hacerte feliz.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Social -->
<section class="gallery-social py-5 text-center">
    <div class="container">
        <div data-aos="zoom-in">
            <h3 class="mb-3">¿Disfrutaste? Comparte tu experiencia</h3>
            <p class="mb-4 text-muted">Síguenos en redes y etiquétanos con tu foto con Kimchi Foods.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                @if(site_setting('instagram'))
                    <a href="{{ site_setting('instagram') }}" target="_blank" class="btn btn-outline-primary btn-lg">
                        <i class="fa-brands fa-instagram me-2"></i>Instagram
                    </a>
                @endif
                @if(site_setting('facebook'))
                    <a href="{{ site_setting('facebook') }}" target="_blank" class="btn btn-outline-primary btn-lg">
                        <i class="fa-brands fa-facebook me-2"></i>Facebook
                    </a>
                @endif
                <a href="{{ whatsapp_link('¡Me encanta Kimchi Foods!') }}" target="_blank" class="btn btn-outline-success btn-lg">
                    <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade gallery-lightbox-modal" id="galleryLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down modal-lg">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="galleryLightboxTitle">Galería</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="galleryLightboxImage" src="" alt="Galería" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const galleryModal = document.getElementById('galleryLightbox');
        const galleryImage = document.getElementById('galleryLightboxImage');
        const galleryTitle = document.getElementById('galleryLightboxTitle');

        document.querySelectorAll('.gallery-img').forEach(img => {
            img.addEventListener('click', function () {
                galleryImage.src = this.dataset.image;
                galleryTitle.textContent = this.dataset.title || 'Galería';
            });
        });
    });
</script>
@endpush

@endsection
