@props(['testimonial'])

<div class="card testimonial-card h-100 border-0 shadow-sm lift-hover scroll-animate" data-aos="fade-up">
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-3 text-warning">
            @for($i = 0; $i < $testimonial->rating; $i++)
                <i class="fa-solid fa-star"></i>
            @endfor
        </div>
        <p class="mb-3 text-secondary">&ldquo;{{ $testimonial->comment }}&rdquo;</p>
        <div class="fw-semibold">{{ $testimonial->client_name }}</div>
    </div>
</div>
