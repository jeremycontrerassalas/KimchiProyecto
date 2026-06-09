<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['item']));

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

foreach (array_filter((['item']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="gallery-card" data-image="<?php echo e(asset($item->image)); ?>" data-title="<?php echo e($item->title); ?>">
    <button type="button" class="btn p-0 border-0 w-100 text-start gallery-trigger" data-bs-toggle="modal" data-bs-target="#galleryLightbox">
        <img src="<?php echo e(asset($item->image)); ?>" alt="<?php echo e($item->title); ?>" class="img-fluid rounded-4 shadow-sm gallery-image">
        <div class="gallery-overlay rounded-4">
            <span><?php echo e($item->title); ?></span>
        </div>
    </button>
</div>
<?php /**PATH D:\Kimchi\resources\views/components/gallery-card.blade.php ENDPATH**/ ?>