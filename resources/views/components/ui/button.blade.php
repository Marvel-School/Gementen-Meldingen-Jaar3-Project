@props([
    'variant' => 'default',
    'size' => 'default',
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'href' => null,
    'target' => null,
    'class' => '',
])

@php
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
@endphp

@if($href)
    <a 
        href="{{ $href }}" 
        @if($target) target="{{ $target }}" @endif
        class="{{ $classes }}"
        @if($isDisabled) 
            aria-disabled="true" 
            tabindex="-1"
        @endif
        {{ $attributes->except(['variant', 'size', 'type', 'disabled', 'loading', 'href', 'target', 'class']) }}
    >
        @if($loading)
            <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        @endif
        {{ $slot }}
    </a>
@else
    <button 
        type="{{ $type }}" 
        @if($isDisabled) disabled @endif
        class="{{ $classes }}"
        {{ $attributes->except(['variant', 'size', 'type', 'disabled', 'loading', 'href', 'target', 'class']) }}
    >
        @if($loading)
            <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        @endif
        {{ $slot }}
    </button>
@endif