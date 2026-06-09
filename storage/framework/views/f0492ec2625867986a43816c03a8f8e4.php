<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['testimonial']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['testimonial']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="card testimonial-card h-100 border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-3 text-warning">
            <?php for($i = 0; $i < $testimonial->rating; $i++): ?>
                <i class="fa-solid fa-star"></i>
            <?php endfor; ?>
        </div>
        <p class="mb-3 text-secondary">&ldquo;<?php echo e($testimonial->comment); ?>&rdquo;</p>
        <div class="fw-semibold"><?php echo e($testimonial->client_name); ?></div>
    </div>
</div>
<?php /**PATH D:\Kimchi\resources\views/components/testimonial-card.blade.php ENDPATH**/ ?>