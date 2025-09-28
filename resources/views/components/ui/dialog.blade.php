@props([
    'variant' => 'content',
    'size' => 'default',
    'open' => false,
    'modal' => true,
    'closable' => true,
    'class' => '',
    'overlayClass' => '',
    'contentClass' => '',
    'title' => null,
    'description' => null,
])

@php
    $overlayClasses = collect([
        'fixed inset-0 z-50 bg-black/80 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0',
        $overlayClass
    ])->filter()->implode(' ');
    
    $contentBaseClasses = 'fixed left-[50%] top-[50%] z-50 grid w-full translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg duration-200 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[state=closed]:slide-out-to-left-1/2 data-[state=closed]:slide-out-to-top-[48%] data-[state=open]:slide-in-from-left-1/2 data-[state=open]:slide-in-from-top-[48%] sm:rounded-lg';
    
    $sizeClasses = [
        'sm' => 'max-w-sm',
        'default' => 'max-w-lg',
        'lg' => 'max-w-xl',
        'xl' => 'max-w-2xl',
        'full' => 'max-w-full h-full',
    ];
    
    $variantClasses = [
        'alert' => 'border-destructive/50 text-destructive',
        'confirmation' => 'border-warning/50',
        'form' => 'max-h-[90vh] overflow-y-auto',
        'content' => '',
    ];
    
    $contentClasses = collect([
        $contentBaseClasses,
        $sizeClasses[$size] ?? $sizeClasses['default'],
        $variantClasses[$variant] ?? $variantClasses['content'],
        $contentClass,
        $class
    ])->filter()->implode(' ');
    
    $dialogId = 'dialog-' . uniqid();
    $titleId = $title ? $dialogId . '-title' : null;
    $descriptionId = $description ? $dialogId . '-description' : null;
@endphp

<div 
    class="dialog-root"
    data-dialog="{{ $dialogId }}"
    data-variant="{{ $variant }}"
    data-size="{{ $size }}"
    data-modal="{{ $modal ? 'true' : 'false' }}"
    data-closable="{{ $closable ? 'true' : 'false' }}"
    data-state="{{ $open ? 'open' : 'closed' }}"
    {{ $attributes->except(['variant', 'size', 'open', 'modal', 'closable', 'class', 'overlayClass', 'contentClass', 'title', 'description']) }}
>
    {{-- Dialog Overlay --}}
    <div 
        class="{{ $overlayClasses }}"
        data-dialog-overlay
        @if($modal && $closable) data-close-on-click @endif
        style="{{ $open ? '' : 'display: none;' }}"
    ></div>
    
    {{-- Dialog Content --}}
    <div 
        class="{{ $contentClasses }}"
        data-dialog-content
        role="dialog"
        aria-modal="{{ $modal ? 'true' : 'false' }}"
        @if($titleId) aria-labelledby="{{ $titleId }}" @endif
        @if($descriptionId) aria-describedby="{{ $descriptionId }}" @endif
        tabindex="-1"
        style="{{ $open ? '' : 'display: none;' }}"
    >
        {{-- Close Button --}}
        @if($closable)
            <button
                class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none data-[state=open]:bg-accent data-[state=open]:text-muted-foreground"
                data-dialog-close
                aria-label="Close dialog"
            >
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span class="sr-only">Close</span>
            </button>
        @endif
        
        {{-- Dialog Header --}}
        @if($title || $description)
            <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                @if($title)
                    <h2 
                        class="text-lg font-semibold leading-none tracking-tight"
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
        @endif
        
        {{-- Dialog Body --}}
        <div class="dialog-body" data-dialog-body>
            {{ $slot }}
        </div>
        
        {{-- Dialog Footer (if actions are provided) --}}
        @isset($actions)
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>

{{-- Predefined Dialog Variants --}}

{{-- Alert Dialog --}}
@if($variant === 'alert')
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dialog = document.querySelector('[data-dialog="{{ $dialogId }}"]');
                if (dialog) {
                    // Auto-focus the primary action button for alerts
                    const primaryButton = dialog.querySelector('[data-dialog-primary]');
                    if (primaryButton) {
                        setTimeout(() => primaryButton.focus(), 100);
                    }
                }
            });
        </script>
    @endpush
@endif

{{-- Confirmation Dialog --}}
@if($variant === 'confirmation')
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dialog = document.querySelector('[data-dialog="{{ $dialogId }}"]');
                if (dialog) {
                    // Auto-focus the cancel button for confirmations (safer default)
                    const cancelButton = dialog.querySelector('[data-dialog-cancel]');
                    if (cancelButton) {
                        setTimeout(() => cancelButton.focus(), 100);
                    }
                }
            });
        </script>
    @endpush
@endif