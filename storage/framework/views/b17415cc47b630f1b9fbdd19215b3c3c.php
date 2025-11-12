<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'disabled' => false,
    'required' => false,
    'readonly' => false,
    'error' => null,
    'label' => null,
    'description' => null,
    'id' => null,
    'name' => null,
    'maxlength' => null,
    'minlength' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'pattern' => null,
    'autocomplete' => null,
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
    'type' => 'text',
    'placeholder' => '',
    'value' => '',
    'disabled' => false,
    'required' => false,
    'readonly' => false,
    'error' => null,
    'label' => null,
    'description' => null,
    'id' => null,
    'name' => null,
    'maxlength' => null,
    'minlength' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'pattern' => null,
    'autocomplete' => null,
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
    // Generate unique ID if not provided
    $inputId = $id ?? 'input-' . uniqid();
    
    // Check for Laravel validation errors
    $hasError = $error || ($errors && $name && $errors->has($name));
    $errorMessage = $error ?? ($errors && $name ? $errors->first($name) : null);
    
    // Base input classes with enhanced design tokens
    $baseClasses = 'flex h-10 w-full rounded-md border border-neutral-300 bg-white px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-500 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 hover:border-neutral-400 disabled:cursor-not-allowed disabled:opacity-50 disabled:bg-neutral-50';
    
    // Error state classes
    $errorClasses = $hasError ? 'border-error-500 focus:ring-error-500 focus:border-error-500' : '';
    
    // Combine all classes
    $inputClasses = collect([
        $baseClasses,
        $errorClasses,
        $class
    ])->filter()->implode(' ');
    
    // Determine input attributes
    $inputAttributes = collect([
        'type' => $type,
        'id' => $inputId,
        'name' => $name,
        'value' => old($name, $value),
        'placeholder' => $placeholder,
        'disabled' => $disabled,
        'required' => $required,
        'readonly' => $readonly,
        'maxlength' => $maxlength,
        'minlength' => $minlength,
        'min' => $min,
        'max' => $max,
        'step' => $step,
        'pattern' => $pattern,
        'autocomplete' => $autocomplete,
        'class' => $inputClasses,
        'aria-invalid' => $hasError ? 'true' : 'false',
        'aria-required' => $required ? 'true' : null,
        'aria-describedby' => $hasError ? $inputId . '-error' : ($description ? $inputId . '-description' : null),
    ])->filter(function($value) {
        return $value !== null && $value !== false;
    });
?>

<div class="space-y-2">
    <?php if($label): ?>
        <label for="<?php echo e($inputId); ?>" class="text-sm font-medium text-neutral-900 leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            <?php echo e($label); ?>

            <?php if($required): ?>
                <span class="text-error-600 ml-1">*</span>
            <?php endif; ?>
        </label>
    <?php endif; ?>
    
    <input 
        <?php $__currentLoopData = $inputAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($attr === 'disabled' && $val): ?>
                disabled
            <?php elseif($attr === 'required' && $val): ?>
                required
            <?php elseif($attr === 'readonly' && $val): ?>
                readonly
            <?php else: ?>
                <?php echo e($attr); ?>="<?php echo e($val); ?>"
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($attributes->except(['type', 'placeholder', 'value', 'disabled', 'required', 'readonly', 'error', 'label', 'description', 'id', 'name', 'maxlength', 'minlength', 'min', 'max', 'step', 'pattern', 'autocomplete', 'class'])); ?>

    />
    
    <?php if($description && !$hasError): ?>
        <p id="<?php echo e($inputId); ?>-description" class="text-sm text-neutral-600">
            <?php echo e($description); ?>

        </p>
    <?php endif; ?>
    
    <?php if($hasError): ?>
        <p id="<?php echo e($inputId); ?>-error" class="text-sm text-error-600" role="alert">
            <?php echo e($errorMessage); ?>

        </p>
    <?php endif; ?>
</div><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/input.blade.php ENDPATH**/ ?>