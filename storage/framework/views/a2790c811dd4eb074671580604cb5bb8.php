<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'default',
    'size' => 'default',
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'href' => null,
    'target' => null,
    'class' => '',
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
    'size' => 'default',
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'href' => null,
    'target' => null,
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $baseClasses = 'inline-flex items-center justify-center whitespace-nowrap font-medium transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 disabled:cursor-not-allowed';
    
    $variantClasses = [
        'default' => 'bg-primary-600 text-white hover:bg-primary-700 active:bg-primary-800 shadow-sm hover:shadow-md',
        'destructive' => 'bg-error-600 text-white hover:bg-error-700 active:bg-error-800 shadow-sm hover:shadow-md',
        'outline' => 'border border-neutral-300 bg-white text-neutral-900 hover:bg-neutral-50 hover:border-neutral-400 active:bg-neutral-100 shadow-sm',
        'secondary' => 'bg-secondary-500 text-white hover:bg-secondary-600 active:bg-secondary-700 shadow-sm hover:shadow-md',
        'ghost' => 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900 active:bg-neutral-200',
        'link' => 'text-primary-600 hover:text-primary-700 underline-offset-4 hover:underline',
    ];
    
    $sizeClasses = [
        'default' => 'h-10 px-4 py-2 text-sm rounded-md',
        'sm' => 'h-8 px-3 py-1.5 text-sm rounded-md',
        'lg' => 'h-12 px-6 py-3 text-base rounded-lg',
        'icon' => 'h-10 w-10 rounded-md',
    ];
    
    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? $variantClasses['default'],
        $sizeClasses[$size] ?? $sizeClasses['default'],
        $class
    ])->filter()->implode(' ');
    
    $isDisabled = $disabled || $loading;
?>

<?php if($href): ?>
    <a 
        href="<?php echo e($href); ?>" 
        <?php if($target): ?> target="<?php echo e($target); ?>" <?php endif; ?>
        class="<?php echo e($classes); ?>"
        <?php if($isDisabled): ?> 
            aria-disabled="true" 
            tabindex="-1"
        <?php endif; ?>
        <?php echo e($attributes->except(['variant', 'size', 'type', 'disabled', 'loading', 'href', 'target', 'class'])); ?>

    >
        <?php if($loading): ?>
            <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        <?php endif; ?>
        <?php echo e($slot); ?>

    </a>
<?php else: ?>
    <button 
        type="<?php echo e($type); ?>" 
        <?php if($isDisabled): ?> disabled <?php endif; ?>
        class="<?php echo e($classes); ?>"
        <?php echo e($attributes->except(['variant', 'size', 'type', 'disabled', 'loading', 'href', 'target', 'class'])); ?>

    >
        <?php if($loading): ?>
            <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        <?php endif; ?>
        <?php echo e($slot); ?>

    </button>
<?php endif; ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/button.blade.php ENDPATH**/ ?>