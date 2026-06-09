@props([
    'title',
    'subtitle' => null,
    'align' => 'center',
])

<div class="section-title text-{{ $align }} mb-4">
    <h2 class="fw-bold mb-2">{{ $title }}</h2>
    @if($subtitle)
        <p class="text-secondary mb-0">{{ $subtitle }}</p>
    @endif
</div>
