@props([
    'class' => '',
])

@php
    $classes = collect([
        'text-sm text-muted-foreground',
        $class
    ])->filter()->implode(' ');
@endphp

<p class="{{ $classes }}" {{ $attributes->except(['class']) }}>
    {{ $slot }}
</p>