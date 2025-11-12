<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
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
    'rows' => 3,
    'cols' => null,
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
    'rows' => 3,
    'cols' => null,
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
    $textareaId = $id ?? 'textarea-' . uniqid();
    
    // Check for Laravel validation errors
    $hasError = $error || ($errors && $name && $errors->has($name));
    $errorMessage = $error ?? ($errors && $name ? $errors->first($name) : null);
    
    // Base textarea classes
    $baseClasses = 'flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';
    
    // Error state classes
    $errorClasses = $hasError ? 'border-destructive focus-visible:ring-destructive' : '';
    
    // Combine all classes
    $textareaClasses = collect([
        $baseClasses,
        $errorClasses,
        $class
    ])->filter()->implode(' ');
    
    // Determine textarea attributes
    $textareaAttributes = collect([
        'id' => $textareaId,
        'name' => $name,
        'placeholder' => $placeholder,
        'disabled' => $disabled,
        'required' => $required,
        'readonly' => $readonly,
        'maxlength' => $maxlength,
        'minlength' => $minlength,
        'rows' => $rows,
        'cols' => $cols,
        'class' => $textareaClasses,
        'aria-invalid' => $hasError ? 'true' : 'false',
        'aria-required' => $required ? 'true' : null,
        'aria-describedby' => $hasError ? $textareaId . '-error' : ($description ? $textareaId . '-description' : null),
    ])->filter(function($value) {
        return $value !== null && $value !== false;
    });
?>

<div class="space-y-2">
    <?php if($label): ?>
        <label for="<?php echo e($textareaId); ?>" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            <?php echo e($label); ?>

            <?php if($required): ?>
                <span class="text-destructive ml-1">*</span>
            <?php endif; ?>
        </label>
    <?php endif; ?>
    
    <textarea 
        <?php $__currentLoopData = $textareaAttributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
        <?php echo e($attributes->except(['placeholder', 'value', 'disabled', 'required', 'readonly', 'error', 'label', 'description', 'id', 'name', 'maxlength', 'minlength', 'rows', 'cols', 'class'])); ?>

    ><?php echo e(old($name, $value)); ?></textarea>
    
    <?php if($description && !$hasError): ?>
        <p id="<?php echo e($textareaId); ?>-description" class="text-sm text-muted-foreground">
            <?php echo e($description); ?>

        </p>
    <?php endif; ?>
    
    <?php if($hasError): ?>
        <p id="<?php echo e($textareaId); ?>-error" class="text-sm text-destructive" role="alert">
            <?php echo e($errorMessage); ?>

        </p>
    <?php endif; ?>
</div><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/textarea.blade.php ENDPATH**/ ?>