@props([
    'class' => '',
])

@php
    $classes = collect([
        'flex items-center p-6 pt-0',
        $class
    ])->filter()->implode(' ');
@endphp

<div class="{{ $classes }}" {{ $attributes->except(['class']) }}>
    {{ $slot }}
</div>