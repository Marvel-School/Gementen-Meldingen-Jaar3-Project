@props([
    'stats' => [],
    'columns' => 4,
    'class' => '',
])

@php
    $gridClasses = match($columns) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-1 md:grid-cols-2',
        3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
        4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4'
    };
@endphp

<div class="grid {{ $gridClasses }} gap-4 {{ $class }}" {{ $attributes }}>
    @foreach($stats as $stat)
        <x-compound.stats-card
            :title="$stat['title']"
            :value="$stat['value']"
            :description="$stat['description'] ?? null"
            :trend="$stat['trend'] ?? null"
            :icon="$stat['icon'] ?? null"
            :variant="$stat['variant'] ?? 'default'"
        />
    @endforeach
    
    {{ $slot }}
</div>