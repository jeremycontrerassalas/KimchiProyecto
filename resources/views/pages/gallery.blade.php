@extends('layouts.app')

@section('meta_title', 'Galería | ' . config('kimchi.company_name'))
@section('meta_description', 'Galería responsive de Kimchi Foods con vista ampliada tipo lightbox.')

@section('content')
<section class="page-header py-5 text-white">
    <div class="container py-4">
        <h1 class="fw-bold mb-2">Galería</h1>
        <p class="mb-0">Imágenes del producto, ambiente y experiencia visual de la marca.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-2 g-lg-3 instagram-grid">
            @forelse($galleryItems as $item)
                <div class="col-6 col-lg-4">
                    <x-gallery-card :item="$item" />
                </div>
            @empty
                <div class="col-12 text-center text-secondary">Aún no hay imágenes cargadas.</div>
            @endforelse
        </div>
    </div>
</section>

<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white">
                <h5 class="modal-title" id="galleryLightboxTitle">Imagen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-0">
                <img id="galleryLightboxImage" src="" alt="Galería" class="img-fluid rounded-4">
            </div>
        </div>
    </div>
</div>
@endsection
