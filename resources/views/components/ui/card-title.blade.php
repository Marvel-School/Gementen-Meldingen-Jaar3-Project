@props([
    'class' => '',
    'as' => 'h3',
])

@php
    $classes = collect([
        'text-2xl font-semibold leading-none tracking-tight',
        $class
    ])->filter()->implode(' ');
@endphp

<{{ $as }} class="{{ $classes }}" {{ $attributes->except(['class', 'as']) }}>
    {{ $slot }}
</{{ $as }}>