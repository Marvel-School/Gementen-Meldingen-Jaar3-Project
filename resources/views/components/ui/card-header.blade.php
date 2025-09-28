@props([
    'class' => '',
])

@php
    $classes = collect([
        'flex flex-col space-y-1.5 p-6',
        $class
    ])->filter()->implode(' ');
@endphp

<div class="{{ $classes }}" {{ $attributes->except(['class']) }}>
    {{ $slot }}
</div>