@props([
    'size' => 'default',
    'variant' => 'ghost',
    'class' => '',
])

@php
    $baseClasses = 'inline-flex items-center justify-center whitespace-nowrap font-medium transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50';
    
    $variantClasses = [
        'ghost' => 'text-neutral-700 hover:bg-neutral-100 hover:text-neutral-900 active:bg-neutral-200 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-neutral-100',
        'outline' => 'border border-neutral-300 bg-white text-neutral-900 hover:bg-neutral-50 hover:border-neutral-400 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100 dark:hover:bg-neutral-700',
    ];
    
    $sizeClasses = [
        'default' => 'h-10 w-10 rounded-md',
        'sm' => 'h-8 w-8 rounded-md',
        'lg' => 'h-12 w-12 rounded-lg',
    ];
    
    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? $variantClasses['ghost'],
        $sizeClasses[$size] ?? $sizeClasses['default'],
        $class
    ])->filter()->implode(' ');
@endphp

<button 
    type="button"
    class="{{ $classes }}"
    data-theme-toggle
    aria-label="Schakel tussen licht en donker thema"
    title="Thema wisselen"
    {{ $attributes->except(['size', 'variant', 'class']) }}
>
    <!-- Sun icon (visible in dark mode) -->
    <svg 
        class="h-5 w-5 rotate-0 scale-100 transition-all dark:-rotate-90 dark:scale-0" 
        xmlns="http://www.w3.org/2000/svg" 
        fill="none" 
        viewBox="0 0 24 24" 
        stroke="currentColor"
        aria-hidden="true"
    >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
    
    <!-- Moon icon (visible in light mode) -->
    <svg 
        class="absolute h-5 w-5 rotate-90 scale-0 transition-all dark:rotate-0 dark:scale-100" 
        xmlns="http://www.w3.org/2000/svg" 
        fill="none" 
        viewBox="0 0 24 24" 
        stroke="currentColor"
        aria-hidden="true"
    >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
    </svg>
    
    <span class="sr-only">Thema wisselen</span>
</button>