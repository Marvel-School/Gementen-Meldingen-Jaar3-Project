@props([
    'variant' => 'default',
    'class' => '',
    'width' => null,
    'height' => null,
    'rounded' => null,
    'animate' => true,
])

@php
    $baseClasses = 'bg-muted animate-pulse';
    
    $variantClasses = [
        'default' => 'rounded-md',
        'text' => 'rounded h-4',
        'avatar' => 'rounded-full',
        'card' => 'rounded-lg',
        'button' => 'rounded-md h-10',
        'input' => 'rounded-md h-10',
        'table-row' => 'rounded h-12',
        'table-cell' => 'rounded h-6',
    ];
    
    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? $variantClasses['default'],
        !$animate ? '!animate-none' : '',
        $class
    ])->filter()->implode(' ');
    
    $styles = collect([
        $width ? "width: {$width}" : '',
        $height ? "height: {$height}" : '',
    ])->filter()->implode('; ');
    
    $roundedClass = $rounded ? "rounded-{$rounded}" : '';
    if ($roundedClass) {
        $classes = str_replace(['rounded-md', 'rounded-lg', 'rounded-full'], $roundedClass, $classes);
    }
@endphp

<div 
    class="{{ $classes }}"
    @if($styles) style="{{ $styles }}" @endif
    role="status" 
    aria-label="Loading..."
    {{ $attributes->except(['variant', 'class', 'width', 'height', 'rounded', 'animate']) }}
>
    @if($slot->isNotEmpty())
        {{ $slot }}
    @else
        <span class="sr-only">Loading...</span>
    @endif
</div>