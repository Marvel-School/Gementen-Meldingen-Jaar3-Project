@props([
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
])

@php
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
@endphp

<div class="space-y-2">
    @if($label)
        <label for="{{ $textareaId }}" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            {{ $label }}
            @if($required)
                <span class="text-destructive ml-1">*</span>
            @endif
        </label>
    @endif
    
    <textarea 
        @foreach($textareaAttributes as $attr => $val)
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
        {{ $attributes->except(['placeholder', 'value', 'disabled', 'required', 'readonly', 'error', 'label', 'description', 'id', 'name', 'maxlength', 'minlength', 'rows', 'cols', 'class']) }}
    >{{ old($name, $value) }}</textarea>
    
    @if($description && !$hasError)
        <p id="{{ $textareaId }}-description" class="text-sm text-muted-foreground">
            {{ $description }}
        </p>
    @endif
    
    @if($hasError)
        <p id="{{ $textareaId }}-error" class="text-sm text-destructive" role="alert">
            {{ $errorMessage }}
        </p>
    @endif
</div>