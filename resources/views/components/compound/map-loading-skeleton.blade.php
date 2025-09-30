@props([
    'height' => '400px',
    'showControls' => true,
    'showLegend' => true,
    'showFilters' => true,
    'className' => ''
])

@php
    $containerClasses = 'relative bg-muted rounded-lg overflow-hidden ' . $className;
@endphp

<div class="{{ $containerClasses }}" style="height: {{ $height }}" data-map-loading-skeleton>
    {{-- Main Map Area --}}
    <div class="absolute inset-0">
        <x-ui.skeleton 
            variant="default" 
            class="w-full h-full rounded-lg"
            animate="true"
        />
        
        {{-- Map Pattern Overlay --}}
        <div class="absolute inset-0 opacity-20">
            <svg class="w-full h-full" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="map-grid" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                        <path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100" height="100" fill="url(#map-grid)" />
            </svg>
        </div>
    </div>

    {{-- Loading Overlay --}}
    <div class="absolute inset-0 flex items-center justify-center bg-background/80 backdrop-blur-sm">
        <div class="text-center space-y-3">
            {{-- Loading Spinner --}}
            <div class="mx-auto w-8 h-8 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
            
            {{-- Loading Text --}}
            <div class="space-y-1">
                <x-ui.skeleton variant="text" width="120px" class="mx-auto" />
                <x-ui.skeleton variant="text" width="80px" class="mx-auto" />
            </div>
        </div>
    </div>

    {{-- Map Controls Skeleton --}}
    @if($showControls)
        <div class="absolute top-4 right-4 space-y-2">
            {{-- Zoom Controls --}}
            <div class="bg-background border rounded-md shadow-sm">
                <x-ui.skeleton variant="button" width="40px" height="40px" class="rounded-t-md rounded-b-none" />
                <x-ui.skeleton variant="button" width="40px" height="40px" class="rounded-b-md rounded-t-none border-t" />
            </div>
            
            {{-- Additional Controls --}}
            <x-ui.skeleton variant="button" width="40px" height="40px" class="rounded-md" />
            <x-ui.skeleton variant="button" width="40px" height="40px" class="rounded-md" />
        </div>
    @endif

    {{-- Legend Skeleton --}}
    @if($showLegend)
        <div class="absolute top-4 left-4 bg-background border rounded-md shadow-sm p-3 space-y-2">
            <x-ui.skeleton variant="text" width="60px" height="16px" />
            
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <x-ui.skeleton variant="default" width="12px" height="12px" class="rounded-full" />
                    <x-ui.skeleton variant="text" width="40px" height="12px" />
                </div>
                <div class="flex items-center gap-2">
                    <x-ui.skeleton variant="default" width="12px" height="12px" class="rounded-full" />
                    <x-ui.skeleton variant="text" width="60px" height="12px" />
                </div>
                <div class="flex items-center gap-2">
                    <x-ui.skeleton variant="default" width="12px" height="12px" class="rounded-full" />
                    <x-ui.skeleton variant="text" width="50px" height="12px" />
                </div>
            </div>
        </div>
    @endif

    {{-- Filter Controls Skeleton --}}
    @if($showFilters)
        <div class="absolute bottom-4 left-4 right-4">
            <div class="bg-background border rounded-lg shadow-sm p-4">
                <div class="flex flex-col sm:flex-row gap-4">
                    {{-- Status Filter --}}
                    <div class="flex-1 space-y-2">
                        <x-ui.skeleton variant="text" width="80px" height="14px" />
                        <x-ui.skeleton variant="input" class="w-full" />
                    </div>
                    
                    {{-- Category Filter --}}
                    <div class="flex-1 space-y-2">
                        <x-ui.skeleton variant="text" width="90px" height="14px" />
                        <x-ui.skeleton variant="input" class="w-full" />
                    </div>
                    
                    {{-- Action Buttons --}}
                    <div class="flex gap-2 sm:items-end">
                        <x-ui.skeleton variant="button" width="80px" />
                        <x-ui.skeleton variant="button" width="90px" />
                        <x-ui.skeleton variant="button" width="85px" />
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Marker Skeletons --}}
    <div class="absolute inset-0 pointer-events-none">
        {{-- Simulate some complaint markers --}}
        <div class="absolute top-1/4 left-1/3">
            <x-ui.skeleton variant="default" width="20px" height="20px" class="rounded-full" />
        </div>
        <div class="absolute top-1/2 right-1/4">
            <x-ui.skeleton variant="default" width="20px" height="20px" class="rounded-full" />
        </div>
        <div class="absolute bottom-1/3 left-1/2">
            <x-ui.skeleton variant="default" width="20px" height="20px" class="rounded-full" />
        </div>
        <div class="absolute top-1/3 right-1/3">
            <x-ui.skeleton variant="default" width="20px" height="20px" class="rounded-full" />
        </div>
        <div class="absolute bottom-1/4 left-1/4">
            <x-ui.skeleton variant="default" width="20px" height="20px" class="rounded-full" />
        </div>
    </div>
</div>

@once
    @push('styles')
    <style>
        [data-map-loading-skeleton] {
            /* Ensure proper layering */
            position: relative;
            z-index: 1;
        }
        
        /* Map grid pattern styling */
        [data-map-loading-skeleton] svg {
            color: hsl(var(--muted-foreground));
        }
        
        /* Loading spinner animation */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            [data-map-loading-skeleton] .absolute.bottom-4 {
                position: static;
                margin-top: 1rem;
            }
        }
        
        /* Smooth transitions */
        [data-map-loading-skeleton] * {
            transition: opacity 200ms ease-in-out;
        }
    </style>
    @endpush
@endonce