@props(['product'])

<div class="card product-card h-100 border-0 shadow-sm lift-hover scroll-animate zoom-hover" data-aos="fade-up">
    <div class="ratio ratio-4x3 product-image-wrap">
        <img src="{{ $product->image ? asset($product->image) : asset('assets/images/product-placeholder.svg') }}" class="card-img-top object-fit-cover" alt="{{ $product->name }}">
    </div>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h5 class="card-title mb-0">{{ $product->name }}</h5>
            <span class="price-badge">{{ currency_format($product->price) }}</span>
        </div>
        <p class="text-muted small mb-2">{{ $product->category?->name }}</p>
        <p class="card-text text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('product.detail', $product->slug) }}" class="btn btn-outline-primary flex-grow-1">Ver detalle</a>
            <a href="{{ whatsapp_link('Hola, quiero pedir: ' . $product->name) }}" target="_blank" class="btn btn-warning flex-grow-1">
                <i class="fa-brands fa-whatsapp me-1"></i>Pedir
            </a>
        </div>
    </div>
</div>
