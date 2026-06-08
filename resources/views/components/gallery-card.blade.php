@props(['item'])

<div class="gallery-card zoom-hover scroll-animate" data-image="{{ asset($item->image) }}" data-title="{{ $item->title }}" data-aos="zoom-in">
    <button type="button" class="btn p-0 border-0 w-100 text-start gallery-trigger" data-bs-toggle="modal" data-bs-target="#galleryLightbox">
        <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="img-fluid rounded-4 shadow-sm gallery-image">
        <div class="gallery-overlay rounded-4">
            <span>{{ $item->title }}</span>
        </div>
    </button>
</div>
