<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'default',
    'header' => null,
    'footer' => null,
    'dark' => false,
]));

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

foreach (array_filter(([
    'variant' => 'default',
    'header' => null,
    'footer' => null,
    'dark' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $variantClasses = [
        'default' => 'shadow-sm hover:shadow-md',
        'elevated' => 'shadow-md hover:shadow-lg',
        'outlined' => 'border-2 border-neutral-300 shadow-none hover:border-neutral-400',
    ];
    
    $baseClasses = $dark 
        ? 'rounded-lg border transition-all duration-200'
        : 'rounded-lg border border-neutral-200 bg-white text-neutral-900 transition-all duration-200';
?>

<div <?php echo e($attributes->merge([
    'class' => $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['default'])
])); ?>>
    <?php if($header): ?>
        <div class="flex flex-col space-y-1.5 p-6">
            <?php echo e($header); ?>

        </div>
    <?php endif; ?>
    
    <?php if(isset($cardHeader)): ?>
        <div class="flex flex-col space-y-1.5 p-6">
            <?php echo e($cardHeader); ?>

        </div>
    <?php endif; ?>
    
    <div class="p-6 pt-0">
        <?php echo e($slot); ?>

    </div>
    
    <?php if($footer): ?>
        <div class="flex items-center p-6 pt-0">
            <?php echo e($footer); ?>

        </div>
    <?php endif; ?>
    
    <?php if(isset($cardFooter)): ?>
        <div class="flex items-center p-6 pt-0">
            <?php echo e($cardFooter); ?>

        </div>
    <?php endif; ?>
</div><?php /**PATH C:\Users\Marve\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/card.blade.php ENDPATH**/ ?>