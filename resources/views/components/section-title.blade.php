@props([
    'title',
    'subtitle' => null,
    'align' => 'center',
    'kicker' => null,
])

<div class="section-title text-{{ $align }} mb-4">
    @if($kicker)
        <div class="section-kicker justify-content-{{ $align }}">
            <i class="fa-solid fa-bowl-food"></i>
            <span>{{ $kicker }}</span>
        </div>
    @endif
    <h2 class="fw-bold mb-2">{{ $title }}</h2>
    @if($subtitle)
        <p class="text-secondary mb-0">{{ $subtitle }}</p>
    @endif
</div>
