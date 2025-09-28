@props([
    'type' => 'text',
    'count' => 3,
    'class' => '',
    'spacing' => 'space-y-2',
])

@php
    $containerClasses = collect([
        $spacing,
        $class
    ])->filter()->implode(' ');
@endphp

<div class="{{ $containerClasses }}" role="status" aria-label="Loading content...">
    @switch($type)
        @case('text')
            @for($i = 0; $i < $count; $i++)
                <x-ui.skeleton 
                    variant="text" 
                    :width="$i === $count - 1 ? '75%' : '100%'"
                    class="mb-2 last:mb-0"
                />
            @endfor
            @break
            
        @case('card')
            <div class="p-6 space-y-4">
                {{-- Header with avatar and title --}}
                <div class="flex items-center space-x-4">
                    <x-ui.skeleton variant="avatar" width="40px" height="40px" />
                    <div class="space-y-2 flex-1">
                        <x-ui.skeleton variant="text" width="60%" height="16px" />
                        <x-ui.skeleton variant="text" width="40%" height="12px" />
                    </div>
                </div>
                
                {{-- Content lines --}}
                <div class="space-y-2">
                    @for($i = 0; $i < 3; $i++)
                        <x-ui.skeleton 
                            variant="text" 
                            :width="$i === 2 ? '75%' : '100%'"
                        />
                    @endfor
                </div>
            </div>
            @break
            
        @case('table')
            <div class="space-y-2">
                {{-- Header row --}}
                <div class="flex space-x-2">
                    @for($i = 0; $i < 4; $i++)
                        <x-ui.skeleton variant="table-cell" class="flex-1" />
                    @endfor
                </div>
                
                {{-- Data rows --}}
                @for($row = 0; $row < $count; $row++)
                    <div class="flex space-x-2">
                        @for($col = 0; $col < 4; $col++)
                            <x-ui.skeleton variant="table-cell" class="flex-1" />
                        @endfor
                    </div>
                @endfor
            </div>
            @break
            
        @case('form')
            <div class="space-y-4">
                @for($i = 0; $i < $count; $i++)
                    <div class="space-y-2">
                        {{-- Label --}}
                        <x-ui.skeleton variant="text" width="25%" height="14px" />
                        {{-- Input --}}
                        <x-ui.skeleton variant="input" class="w-full" />
                    </div>
                @endfor
                
                {{-- Submit button --}}
                <x-ui.skeleton variant="button" width="120px" class="mt-6" />
            </div>
            @break
            
        @case('map-controls')
            <div class="bg-background/80 backdrop-blur-sm rounded-lg p-4 space-y-3">
                {{-- Search --}}
                <div class="space-y-2">
                    <x-ui.skeleton variant="text" width="60px" height="12px" />
                    <x-ui.skeleton variant="input" width="200px" />
                </div>
                
                {{-- Filters --}}
                <div class="space-y-2">
                    <x-ui.skeleton variant="text" width="40px" height="12px" />
                    <div class="flex space-x-2">
                        @for($i = 0; $i < 3; $i++)
                            <x-ui.skeleton variant="button" width="80px" height="32px" />
                        @endfor
                    </div>
                </div>
            </div>
            @break
            
        @case('map-legend')
            <div class="bg-background/80 backdrop-blur-sm rounded-lg p-3 space-y-2">
                {{-- Title --}}
                <x-ui.skeleton variant="text" width="60px" height="14px" class="mb-3" />
                
                {{-- Legend items --}}
                @for($i = 0; $i < 4; $i++)
                    <div class="flex items-center space-x-2">
                        <x-ui.skeleton variant="default" width="16px" height="16px" rounded="sm" />
                        <x-ui.skeleton variant="text" width="{{ 60 + rand(0, 40) }}px" height="12px" />
                    </div>
                @endfor
            </div>
            @break
            
        @case('complaint-popup')
            <div class="bg-background rounded-lg shadow-lg p-4 w-64">
                {{-- Header --}}
                <div class="space-y-2 mb-3">
                    <x-ui.skeleton variant="text" width="80%" height="16px" />
                    <x-ui.skeleton variant="text" width="60%" height="12px" />
                </div>
                
                {{-- Image --}}
                <x-ui.skeleton variant="default" class="w-full h-32 mb-3 rounded" />
                
                {{-- Details --}}
                <div class="space-y-2">
                    <x-ui.skeleton variant="text" width="100%" />
                    <x-ui.skeleton variant="text" width="75%" />
                </div>
                
                {{-- Action button --}}
                <x-ui.skeleton variant="button" width="100px" class="mt-3" />
            </div>
            @break
            
        @default
            @for($i = 0; $i < $count; $i++)
                <x-ui.skeleton />
            @endfor
    @endswitch
    
    <span class="sr-only">Loading content...</span>
</div>