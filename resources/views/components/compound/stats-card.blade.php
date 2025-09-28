@props([
    'title',
    'value',
    'description' => null,
    'trend' => null,
    'icon' => null,
    'variant' => 'default',
    'class' => '',
])

@php
    $trendColor = '';
    $trendIcon = '';
    
    if ($trend) {
        if ($trend['direction'] === 'up') {
            $trendColor = $trend['positive'] ?? true ? 'text-success' : 'text-destructive';
            $trendIcon = '↗';
        } else {
            $trendColor = $trend['positive'] ?? false ? 'text-success' : 'text-destructive';
            $trendIcon = '↘';
        }
    }
@endphp

<x-ui.card :variant="$variant" :class="$class" {{ $attributes }}>
    <x-slot name="cardHeader">
        <div class="flex items-center justify-between">
            <x-ui.card-title class="text-sm font-medium">
                {{ $title }}
            </x-ui.card-title>
            
            @if($icon)
                <div class="p-2 bg-primary/10 rounded-md">
                    {!! $icon !!}
                </div>
            @endif
        </div>
    </x-slot>
    
    <div class="space-y-2">
        <div class="flex items-baseline justify-between">
            <div class="text-3xl font-bold">
                {{ $value }}
            </div>
            
            @if($trend)
                <div class="flex items-center space-x-1 text-sm {{ $trendColor }}">
                    <span>{{ $trendIcon }}</span>
                    <span>{{ $trend['value'] }}</span>
                </div>
            @endif
        </div>
        
        @if($description)
            <p class="text-sm text-muted-foreground">
                {{ $description }}
            </p>
        @endif
    </div>
</x-ui.card>