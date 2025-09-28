@props([
    'trigger' => null,
    'content' => null,
    'side' => 'bottom',
    'align' => 'center',
    'sideOffset' => 4,
    'alignOffset' => 0,
    'collisionPadding' => 8,
    'sticky' => 'partial',
    'hideWhenDetached' => false,
    'avoidCollisions' => true,
    'className' => '',
    'contentClassName' => '',
    'triggerClassName' => '',
    'open' => null,
    'defaultOpen' => false,
    'modal' => false,
    'onOpenChange' => null,
    'id' => null
])

@php
    $popoverId = $id ?? 'popover-' . uniqid();
    $triggerId = $popoverId . '-trigger';
    $contentId = $popoverId . '-content';
    
    $baseClasses = 'relative inline-block';
    $triggerClasses = 'inline-flex items-center justify-center';
    $contentClasses = 'z-50 w-72 rounded-md border bg-popover p-4 text-popover-foreground shadow-md outline-none';
    
    $mergedClasses = $className ? $baseClasses . ' ' . $className : $baseClasses;
    $mergedTriggerClasses = $triggerClassName ? $triggerClasses . ' ' . $triggerClassName : $triggerClasses;
    $mergedContentClasses = $contentClassName ? $contentClasses . ' ' . $contentClassName : $contentClasses;
@endphp

<div 
    class="{{ $mergedClasses }}"
    data-popover
    data-popover-id="{{ $popoverId }}"
    data-side="{{ $side }}"
    data-align="{{ $align }}"
    data-side-offset="{{ $sideOffset }}"
    data-align-offset="{{ $alignOffset }}"
    data-collision-padding="{{ $collisionPadding }}"
    data-sticky="{{ $sticky }}"
    data-hide-when-detached="{{ $hideWhenDetached ? 'true' : 'false' }}"
    data-avoid-collisions="{{ $avoidCollisions ? 'true' : 'false' }}"
    data-modal="{{ $modal ? 'true' : 'false' }}"
    data-default-open="{{ $defaultOpen ? 'true' : 'false' }}"
    @if($open !== null) data-open="{{ $open ? 'true' : 'false' }}" @endif
    @if($onOpenChange) data-on-open-change="{{ $onOpenChange }}" @endif
>
    {{-- Popover Trigger --}}
    <div 
        class="{{ $mergedTriggerClasses }}"
        data-popover-trigger
        id="{{ $triggerId }}"
        role="button"
        tabindex="0"
        aria-haspopup="dialog"
        aria-expanded="false"
        aria-controls="{{ $contentId }}"
        aria-describedby="{{ $contentId }}"
    >
        @if($trigger)
            {!! $trigger !!}
        @else
            {{ $slot }}
        @endif
    </div>

    {{-- Popover Content --}}
    <div 
        class="{{ $mergedContentClasses }} hidden"
        data-popover-content
        id="{{ $contentId }}"
        role="dialog"
        aria-labelledby="{{ $triggerId }}"
        tabindex="-1"
        style="position: absolute; z-index: 50;"
    >
        {{-- Close button for accessibility --}}
        <button 
            class="absolute right-2 top-2 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none"
            data-popover-close
            aria-label="Sluiten"
            type="button"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        {{-- Content --}}
        <div class="pr-6">
            @if($content)
                {!! $content !!}
            @else
                @isset($content)
                    {{ $content }}
                @else
                    @if(!$trigger)
                        <p class="text-sm text-muted-foreground">Geen inhoud beschikbaar</p>
                    @endif
                @endisset
            @endif
        </div>
    </div>
</div>

@once
    @push('styles')
    <style>
        /* Popover animations */
        [data-popover-content] {
            transform-origin: var(--radix-popover-content-transform-origin);
            animation: popover-in 150ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        [data-popover-content].popover-closing {
            animation: popover-out 100ms ease-in;
        }

        @keyframes popover-in {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-2px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes popover-out {
            from {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
            to {
                opacity: 0;
                transform: scale(0.95) translateY(-2px);
            }
        }

        /* Popover positioning styles */
        [data-popover-content][data-side="top"] {
            --popover-translate-y: -100%;
            --popover-translate-y-offset: calc(-1 * var(--popover-side-offset, 4px));
        }

        [data-popover-content][data-side="bottom"] {
            --popover-translate-y: 0%;
            --popover-translate-y-offset: var(--popover-side-offset, 4px);
        }

        [data-popover-content][data-side="left"] {
            --popover-translate-x: -100%;
            --popover-translate-x-offset: calc(-1 * var(--popover-side-offset, 4px));
        }

        [data-popover-content][data-side="right"] {
            --popover-translate-x: 0%;
            --popover-translate-x-offset: var(--popover-side-offset, 4px);
        }

        /* Focus styles */
        [data-popover-trigger]:focus-visible {
            outline: 2px solid hsl(var(--ring));
            outline-offset: 2px;
        }

        [data-popover-content]:focus-visible {
            outline: 2px solid hsl(var(--ring));
            outline-offset: 2px;
        }
    </style>
    @endpush
@endonce