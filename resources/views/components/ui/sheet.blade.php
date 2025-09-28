@props([
    'side' => 'right',
    'size' => 'default',
    'open' => null,
    'defaultOpen' => false,
    'modal' => true,
    'onOpenChange' => null,
    'className' => '',
    'overlayClassName' => '',
    'contentClassName' => '',
    'id' => null,
    'title' => null,
    'description' => null,
    'showClose' => true
])

@php
    $sheetId = $id ?? 'sheet-' . uniqid();
    $contentId = $sheetId . '-content';
    $titleId = $sheetId . '-title';
    $descriptionId = $sheetId . '-description';
    
    $sizeClasses = [
        'sm' => 'max-w-sm',
        'default' => 'max-w-lg',
        'lg' => 'max-w-xl',
        'xl' => 'max-w-2xl',
        'full' => 'max-w-full'
    ];
    
    $sideClasses = [
        'top' => 'inset-x-0 top-0 border-b',
        'bottom' => 'inset-x-0 bottom-0 border-t',
        'left' => 'inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm',
        'right' => 'inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm'
    ];
    
    $baseClasses = 'fixed z-50 gap-4 bg-background p-6 shadow-lg transition ease-in-out';
    $overlayClasses = 'fixed inset-0 z-50 bg-black/80';
    
    $contentClasses = $baseClasses . ' ' . ($sideClasses[$side] ?? $sideClasses['right']);
    
    if (in_array($side, ['top', 'bottom'])) {
        $contentClasses .= ' ' . ($sizeClasses[$size] ?? $sizeClasses['default']);
    }
    
    $mergedClasses = $className ? 'sheet-root ' . $className : 'sheet-root';
    $mergedOverlayClasses = $overlayClassName ? $overlayClasses . ' ' . $overlayClassName : $overlayClasses;
    $mergedContentClasses = $contentClassName ? $contentClasses . ' ' . $contentClassName : $contentClasses;
@endphp

<div 
    class="{{ $mergedClasses }}"
    data-sheet
    data-sheet-id="{{ $sheetId }}"
    data-side="{{ $side }}"
    data-size="{{ $size }}"
    data-modal="{{ $modal ? 'true' : 'false' }}"
    data-default-open="{{ $defaultOpen ? 'true' : 'false' }}"
    @if($open !== null) data-open="{{ $open ? 'true' : 'false' }}" @endif
    @if($onOpenChange) data-on-open-change="{{ $onOpenChange }}" @endif
    style="display: none;"
>
    {{-- Overlay --}}
    <div 
        class="{{ $mergedOverlayClasses }} sheet-overlay"
        data-sheet-overlay
        aria-hidden="true"
    ></div>

    {{-- Content --}}
    <div 
        class="{{ $mergedContentClasses }} sheet-content"
        data-sheet-content
        id="{{ $contentId }}"
        role="dialog"
        aria-modal="true"
        @if($title) aria-labelledby="{{ $titleId }}" @endif
        @if($description) aria-describedby="{{ $descriptionId }}" @endif
        tabindex="-1"
    >
        {{-- Header --}}
        <div class="flex flex-col space-y-2 text-center sm:text-left">
            @if($title)
                <h2 
                    class="text-lg font-semibold text-foreground"
                    id="{{ $titleId }}"
                >
                    {{ $title }}
                </h2>
            @endif
            
            @if($description)
                <p 
                    class="text-sm text-muted-foreground"
                    id="{{ $descriptionId }}"
                >
                    {{ $description }}
                </p>
            @endif
        </div>

        {{-- Close button --}}
        @if($showClose)
            <button 
                class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none"
                data-sheet-close
                aria-label="Sluiten"
                type="button"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        @endif

        {{-- Content --}}
        <div class="sheet-body mt-6">
            {{ $slot }}
        </div>
    </div>
</div>

@once
    @push('styles')
    <style>
        /* Sheet animations */
        .sheet-root {
            pointer-events: none;
        }

        .sheet-root[data-state="open"] {
            pointer-events: auto;
        }

        .sheet-overlay {
            opacity: 0;
            transition: opacity 150ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sheet-root[data-state="open"] .sheet-overlay {
            opacity: 1;
        }

        .sheet-content {
            transform: var(--sheet-transform-closed);
            transition: transform 150ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sheet-root[data-state="open"] .sheet-content {
            transform: var(--sheet-transform-open);
        }

        /* Side-specific transforms */
        .sheet-content[data-side="top"] {
            --sheet-transform-closed: translateY(-100%);
            --sheet-transform-open: translateY(0);
        }

        .sheet-content[data-side="bottom"] {
            --sheet-transform-closed: translateY(100%);
            --sheet-transform-open: translateY(0);
        }

        .sheet-content[data-side="left"] {
            --sheet-transform-closed: translateX(-100%);
            --sheet-transform-open: translateX(0);
        }

        .sheet-content[data-side="right"] {
            --sheet-transform-closed: translateX(100%);
            --sheet-transform-open: translateX(0);
        }

        /* Focus management */
        .sheet-content:focus {
            outline: none;
        }

        .sheet-content:focus-visible {
            outline: 2px solid hsl(var(--ring));
            outline-offset: 2px;
        }

        /* Scrollable content */
        .sheet-body {
            overflow-y: auto;
            max-height: calc(100vh - 8rem);
        }

        /* Mobile responsiveness */
        @media (max-width: 640px) {
            .sheet-content[data-side="left"],
            .sheet-content[data-side="right"] {
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
    @endpush
@endonce