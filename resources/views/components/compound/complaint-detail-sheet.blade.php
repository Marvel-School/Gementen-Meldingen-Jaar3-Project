@props([
    'complaint' => null,
    'side' => 'right',
    'size' => 'lg',
    'showActions' => true,
    'className' => ''
])

@php
    if (!$complaint) {
        return;
    }
    
    $statusColors = [
        'open' => 'bg-red-500 text-white',
        'in_behandeling' => 'bg-amber-500 text-white',
        'gesloten' => 'bg-green-500 text-white'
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
        ? \Carbon\Carbon::parse($complaint['created_at'])->format('d F Y \o\m H:i')
        : 'Onbekend';
        
    $sheetId = 'complaint-detail-sheet-' . ($complaint['id'] ?? uniqid());
@endphp

<x-ui.sheet
    :id="$sheetId"
    :side="$side"
    :size="$size"
    :title="'Klacht #' . ($complaint['id'] ?? 'N/A')"
    :description="'Ingediend op ' . $formattedDate"
    :className="'complaint-detail-sheet ' . $className"
    data-complaint-id="{{ $complaint['id'] ?? '' }}"
>
    <div class="space-y-6">
        {{-- Status and Category --}}
        <div class="flex flex-wrap gap-3">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $statusColor }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($complaint['status'] === 'open')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @elseif($complaint['status'] === 'in_behandeling')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @endif
                </svg>
                {{ $statusLabel }}
            </span>
            
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-secondary text-secondary-foreground">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                {{ $categoryLabel }}
            </span>
        </div>

        {{-- Description --}}
        @if(isset($complaint['beschrijving']) && $complaint['beschrijving'])
            <x-ui.card>
                <x-ui.card-header>
                    <x-ui.card-title class="text-base">Beschrijving</x-ui.card-title>
                </x-ui.card-header>
                <x-ui.card-content>
                    <p class="text-sm text-muted-foreground leading-relaxed whitespace-pre-wrap">{{ $complaint['beschrijving'] }}</p>
                </x-ui.card-content>
            </x-ui.card>
        @endif

        {{-- Location Information --}}
        @if(isset($complaint['adres']) || isset($complaint['latitude']))
            <x-ui.card>
                <x-ui.card-header>
                    <x-ui.card-title class="text-base flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Locatie
                    </x-ui.card-title>
                </x-ui.card-header>
                <x-ui.card-content class="space-y-2">
                    @if(isset($complaint['adres']) && $complaint['adres'])
                        <div>
                            <span class="text-sm font-medium">Adres:</span>
                            <span class="text-sm text-muted-foreground ml-2">{{ $complaint['adres'] }}</span>
                        </div>
                    @endif
                    
                    @if(isset($complaint['latitude']) && isset($complaint['longitude']))
                        <div>
                            <span class="text-sm font-medium">Coördinaten:</span>
                            <span class="text-sm text-muted-foreground ml-2 font-mono">
                                {{ number_format($complaint['latitude'], 6) }}, {{ number_format($complaint['longitude'], 6) }}
                            </span>
                        </div>
                        
                        {{-- Mini Map --}}
                        <div class="mt-3">
                            <div 
                                class="w-full h-32 bg-muted rounded-md border"
                                data-mini-map
                                data-lat="{{ $complaint['latitude'] }}"
                                data-lng="{{ $complaint['longitude'] }}"
                                data-complaint-id="{{ $complaint['id'] ?? '' }}"
                            >
                                <div class="flex items-center justify-center h-full text-muted-foreground">
                                    <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                    Kaart laden...
                                </div>
                            </div>
                        </div>
                    @endif
                </x-ui.card-content>
            </x-ui.card>
        @endif

        {{-- Photos --}}
        @if(isset($complaint['fotos']) && count($complaint['fotos']) > 0)
            <x-ui.card>
                <x-ui.card-header>
                    <x-ui.card-title class="text-base flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Foto's ({{ count($complaint['fotos']) }})
                    </x-ui.card-title>
                </x-ui.card-header>
                <x-ui.card-content>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($complaint['fotos'] as $foto)
                            <div class="relative group">
                                <img 
                                    src="{{ $foto['url'] ?? '#' }}" 
                                    alt="Klacht foto"
                                    class="w-full h-24 object-cover rounded-md border cursor-pointer transition-transform group-hover:scale-105"
                                    data-action="view-photo"
                                    data-photo-url="{{ $foto['url'] ?? '#' }}"
                                    loading="lazy"
                                >
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all rounded-md flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card-content>
            </x-ui.card>
        @endif

        {{-- Contact Information --}}
        @if(isset($complaint['email']) || isset($complaint['telefoon']))
            <x-ui.card>
                <x-ui.card-header>
                    <x-ui.card-title class="text-base flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Contactgegevens
                    </x-ui.card-title>
                </x-ui.card-header>
                <x-ui.card-content class="space-y-2">
                    @if(isset($complaint['email']) && $complaint['email'])
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-sm">{{ $complaint['email'] }}</span>
                        </div>
                    @endif
                    
                    @if(isset($complaint['telefoon']) && $complaint['telefoon'])
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-sm">{{ $complaint['telefoon'] }}</span>
                        </div>
                    @endif
                </x-ui.card-content>
            </x-ui.card>
        @endif

        {{-- Admin Notes --}}
        @if(isset($complaint['notities']) && count($complaint['notities']) > 0)
            <x-ui.card>
                <x-ui.card-header>
                    <x-ui.card-title class="text-base flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Admin notities ({{ count($complaint['notities']) }})
                    </x-ui.card-title>
                </x-ui.card-header>
                <x-ui.card-content>
                    <div class="space-y-3">
                        @foreach($complaint['notities'] as $notitie)
                            <div class="border-l-2 border-primary pl-3 py-2">
                                <p class="text-sm text-muted-foreground mb-1">{{ $notitie['notitie'] ?? '' }}</p>
                                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                                    <span>{{ $notitie['user']['name'] ?? 'Onbekend' }}</span>
                                    <span>•</span>
                                    <span>{{ isset($notitie['created_at']) ? \Carbon\Carbon::parse($notitie['created_at'])->format('d-m-Y H:i') : 'Onbekend' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-ui.card-content>
            </x-ui.card>
        @endif

        {{-- Actions --}}
        @if($showActions)
            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                @if(isset($complaint['status']) && $complaint['status'] !== 'gesloten')
                    <x-ui.button
                        variant="default"
                        class="flex-1"
                        data-action="change-status"
                        data-complaint-id="{{ $complaint['id'] ?? '' }}"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Status wijzigen
                    </x-ui.button>
                @endif

                <x-ui.button
                    variant="outline"
                    class="flex-1"
                    data-action="add-note"
                    data-complaint-id="{{ $complaint['id'] ?? '' }}"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Notitie toevoegen
                </x-ui.button>

                <x-ui.button
                    variant="outline"
                    data-action="view-full"
                    data-complaint-id="{{ $complaint['id'] ?? '' }}"
                    title="Bekijk volledige details"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </x-ui.button>
            </div>
        @endif
    </div>
</x-ui.sheet>

@once
    @push('styles')
    <style>
        .complaint-detail-sheet {
            /* Custom styling for complaint detail sheet */
        }
        
        /* Mini map styling */
        [data-mini-map] {
            position: relative;
            overflow: hidden;
        }
        
        [data-mini-map] .leaflet-container {
            height: 100%;
            border-radius: 0.375rem;
        }
        
        /* Photo gallery styling */
        [data-action="view-photo"] {
            cursor: zoom-in;
        }
        
        /* Status badge colors */
        .bg-red-500 {
            background-color: hsl(var(--destructive));
        }
        
        .bg-amber-500 {
            background-color: hsl(45 93% 47%);
        }
        
        .bg-green-500 {
            background-color: hsl(142 71% 45%);
        }
    </style>
    @endpush
@endonce