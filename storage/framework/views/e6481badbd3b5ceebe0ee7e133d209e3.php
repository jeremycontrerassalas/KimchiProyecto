<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product']));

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

foreach (array_filter((['product']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="card product-card h-100 border-0 shadow-sm">
    <div class="ratio ratio-4x3 product-image-wrap">
        <img src="<?php echo e($product->image ? asset($product->image) : asset('assets/images/product-placeholder.svg')); ?>" class="card-img-top object-fit-cover" alt="<?php echo e($product->name); ?>">
    </div>
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <h5 class="card-title mb-0"><?php echo e($product->name); ?></h5>
            <span class="price-badge"><?php echo e(currency_format($product->price)); ?></span>
        </div>
        <p class="text-muted small mb-2"><?php echo e($product->category?->name); ?></p>
        <p class="card-text text-secondary flex-grow-1"><?php echo e(\Illuminate\Support\Str::limit($product->description, 90)); ?></p>
        <div class="d-flex gap-2 mt-3">
            <a href="<?php echo e(route('product.detail', $product->slug)); ?>" class="btn btn-outline-primary flex-grow-1">Ver detalle</a>
            <a href="<?php echo e(whatsapp_link('Hola, quiero pedir: ' . $product->name)); ?>" target="_blank" class="btn btn-warning flex-grow-1">
                <i class="fa-brands fa-whatsapp me-1"></i>Pedir
            </a>
        </div>
    </div>
</div>
<?php /**PATH D:\Kimchi\resources\views/components/product-card.blade.php ENDPATH**/ ?>