@props([
    'class' => '',
])

@php
    $classes = collect([
        'p-6 pt-0',
        $class
    ])->filter()->implode(' ');
@endphp

<div class="{{ $classes }}" {{ $attributes->except(['class']) }}>
    {{ $slot }}
</div>