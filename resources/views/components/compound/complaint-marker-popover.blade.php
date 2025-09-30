@props([
    'complaint' => null,
    'showActions' => true,
    'className' => ''
])

@php
    if (!$complaint) {
        return;
    }
    
    $statusColors = [
        'open' => 'bg-red-500',
        'in_behandeling' => 'bg-amber-500',
        'gesloten' => 'bg-green-500'
    ];
    
    $statusLabels = [
        'open' => 'Open',
        'in_behandeling' => 'In behandeling',
        'gesloten' => 'Gesloten'
    ];
    
    $categoryLabels = [
        'straatverlichting' => 'Straatverlichting',
        'zwerfvuil' => 'Zwerfvuil',
        'groenvoorziening' => 'Groenvoorziening',
        'wegdek' => 'Wegdek',
        'overig' => 'Overig'
    ];
    
    $statusColor = $statusColors[$complaint['status']] ?? $statusColors['open'];
    $statusLabel = $statusLabels[$complaint['status']] ?? $complaint['status'];
    $categoryLabel = $categoryLabels[$complaint['categorie']] ?? $complaint['categorie'];
    
    $formattedDate = isset($complaint['created_at']) 
        ? \Carbon\Carbon::parse($complaint['created_at'])->format('d-m-Y H:i')
        : 'Onbekend';
    
    $description = $complaint['beschrijving'] ?? '';
    $maxDescLength = 150;
    $truncatedDescription = strlen($description) > $maxDescLength 
        ? substr($description, 0, $maxDescLength) . '...'
        : $description;
@endphp

<x-ui.popover
    side="top"
    align="center"
    sideOffset="8"
    className="complaint-marker-popover {{ $className }}"
    contentClassName="w-80 p-0"
    data-complaint-id="{{ $complaint['id'] ?? '' }}"
>
    {{-- Popover Content --}}
    @slot('content')
        <div class="complaint-popover-content">
            {{-- Header --}}
            <div class="flex items-start justify-between p-4 border-b">
                <div class="flex-1">
                    <h3 class="font-semibold text-lg text-foreground">
                        Klacht #{{ $complaint['id'] ?? 'N/A' }}
                    </h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium text-white {{ $statusColor }}">
                            {{ $statusLabel }}
                        </span>
                        <span class="text-sm text-muted-foreground">
                            {{ $categoryLabel }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-4 space-y-3">
                {{-- Description --}}
                @if($description)
                    <div>
                        <h4 class="text-sm font-medium text-foreground mb-1">Beschrijving</h4>
                        <p class="text-sm text-muted-foreground leading-relaxed">
                            {{ $truncatedDescription }}
                        </p>
                        @if(strlen($description) > $maxDescLength)
                            <button 
                                class="text-xs text-primary hover:underline mt-1"
                                data-action="show-full-description"
                            >
                                Lees meer...
                            </button>
                        @endif
                    </div>
                @endif

                {{-- Location --}}
                @if(isset($complaint['adres']) && $complaint['adres'])
                    <div>
                        <h4 class="text-sm font-medium text-foreground mb-1">Locatie</h4>
                        <p class="text-sm text-muted-foreground flex items-start gap-1">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $complaint['adres'] }}
                        </p>
                    </div>
                @endif

                {{-- Date --}}
                <div>
                    <h4 class="text-sm font-medium text-foreground mb-1">Ingediend op</h4>
                    <p class="text-sm text-muted-foreground flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        {{ $formattedDate }}
                    </p>
                </div>

                {{-- Photos indicator --}}
                @if(isset($complaint['fotos_count']) && $complaint['fotos_count'] > 0)
                    <div>
                        <p class="text-sm text-muted-foreground flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $complaint['fotos_count'] }} foto{{ $complaint['fotos_count'] !== 1 ? 's' : '' }}
                        </p>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            @if($showActions)
                <div class="border-t p-4">
                    <div class="flex gap-2">
                        <x-ui.button
                            variant="default"
                            size="sm"
                            class="flex-1"
                            data-action="view-details"
                            data-complaint-id="{{ $complaint['id'] ?? '' }}"
                        >
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Bekijk details
                        </x-ui.button>

                        @if(isset($complaint['status']) && $complaint['status'] !== 'gesloten')
                            <x-ui.button
                                variant="outline"
                                size="sm"
                                data-action="quick-status"
                                data-complaint-id="{{ $complaint['id'] ?? '' }}"
                                title="Snel status wijzigen"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </x-ui.button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endslot
</x-ui.popover>

@once
    @push('styles')
    <style>
        .complaint-marker-popover {
            /* Custom styling for complaint popover */
        }
        
        .complaint-popover-content {
            max-height: 400px;
            overflow-y: auto;
        }
        
        /* Smooth transitions for popover content */
        .complaint-popover-content > * {
            transition: all 150ms ease-in-out;
        }
        
        /* Status badge styling */
        .complaint-popover-content .bg-red-500 {
            background-color: hsl(var(--destructive));
        }
        
        .complaint-popover-content .bg-amber-500 {
            background-color: hsl(45 93% 47%);
        }
        
        .complaint-popover-content .bg-green-500 {
            background-color: hsl(142 71% 45%);
        }
    </style>
    @endpush
@endonce