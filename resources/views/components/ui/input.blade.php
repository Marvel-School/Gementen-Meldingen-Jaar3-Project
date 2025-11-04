@props([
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
])

@php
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
@endphp

<div class="space-y-2">
    @if($label)
        <label for="{{ $inputId }}" class="text-sm font-medium text-neutral-900 leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            {{ $label }}
            @if($required)
                <span class="text-error-600 ml-1">*</span>
            @endif
        </label>
    @endif
    
    <input 
        @foreach($inputAttributes as $attr => $val)
            @if($attr === 'disabled' && $val)
                disabled
            @elseif($attr === 'required' && $val)
                required
            @elseif($attr === 'readonly' && $val)
                readonly
            @else
                {{ $attr }}="{{ $val }}"
            @endif
        @endforeach
        {{ $attributes->except(['type', 'placeholder', 'value', 'disabled', 'required', 'readonly', 'error', 'label', 'description', 'id', 'name', 'maxlength', 'minlength', 'min', 'max', 'step', 'pattern', 'autocomplete', 'class']) }}
    />
    
    @if($description && !$hasError)
        <p id="{{ $inputId }}-description" class="text-sm text-neutral-600">
            {{ $description }}
        </p>
    @endif
    
    @if($hasError)
        <p id="{{ $inputId }}-error" class="text-sm text-error-600" role="alert">
            {{ $errorMessage }}
        </p>
    @endif
</div>