@props([
    'variant' => 'default',
    'class' => '',
    'header' => null,
    'footer' => null,
])

@php
    $baseClasses = 'rounded-lg border bg-card text-card-foreground shadow-sm';
    
    $variantClasses = [
        'default' => '',
        'elevated' => 'shadow-md',
        'outlined' => 'border-2',
    ];
    
    $classes = collect([
        $baseClasses,
        $variantClasses[$variant] ?? '',
        $class
    ])->filter()->implode(' ');
@endphp

<div class="{{ $classes }}" {{ $attributes->except(['variant', 'class', 'header', 'footer']) }}>
    @if($header)
        <div class="flex flex-col space-y-1.5 p-6">
            {{ $header }}
        </div>
    @endif
    
    @if(isset($cardHeader))
        <div class="flex flex-col space-y-1.5 p-6">
            {{ $cardHeader }}
        </div>
    @endif
    
    <div class="p-6 pt-0">
        {{ $slot }}
    </div>
    
    @if($footer)
        <div class="flex items-center p-6 pt-0">
            {{ $footer }}
        </div>
    @endif
    
    @if(isset($cardFooter))
        <div class="flex items-center p-6 pt-0">
            {{ $cardFooter }}
        </div>
    @endif
</div>