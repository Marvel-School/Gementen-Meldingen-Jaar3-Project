@props([
    'complaint',
    'showActions' => false,
    'variant' => 'default',
    'class' => '',
])

@php
    $statusColors = [
        'open' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'in-progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        'resolved' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'closed' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
    ];
    
    $priorityColors = [
        'low' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
        'medium' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'high' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
    ];
    
    $statusColor = $statusColors[$complaint->status ?? 'open'] ?? $statusColors['open'];
    $priorityColor = $priorityColors[$complaint->priority ?? 'medium'] ?? $priorityColors['medium'];
@endphp

<x-ui.card :variant="$variant" :class="$class" {{ $attributes }}>
    <x-slot name="cardHeader">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <x-ui.card-title class="text-lg">
                    #{{ $complaint->id }} - {{ Str::limit($complaint->title, 50) }}
                </x-ui.card-title>
                <x-ui.card-description>
                    <div class="flex items-center space-x-2 text-sm">
                        <span>{{ $complaint->location ?? 'Locatie niet opgegeven' }}</span>
                        <span>•</span>
                        <span>{{ $complaint->created_at->format('d-m-Y H:i') }}</span>
                    </div>
                </x-ui.card-description>
            </div>
            
            @if($showActions)
                <div class="flex items-center space-x-2">
                    <x-ui.button variant="ghost" size="sm" onclick="viewComplaint({{ $complaint->id }})">
                        Bekijken
                    </x-ui.button>
                </div>
            @endif
        </div>
    </x-slot>
    
    <div class="space-y-4">
        <!-- Status and Priority -->
        <div class="flex items-center justify-between">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">
                {{ ucfirst($complaint->status ?? 'open') }}
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $priorityColor }}">
                {{ ucfirst($complaint->priority ?? 'medium') }} prioriteit
            </span>
        </div>
        
        <!-- Description -->
        @if($complaint->description)
            <p class="text-sm text-muted-foreground">
                {{ Str::limit($complaint->description, 150) }}
            </p>
        @endif
        
        <!-- Category -->
        @if($complaint->category)
            <div class="flex items-center space-x-2">
                <span class="text-xs text-muted-foreground">Categorie:</span>
                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-secondary text-secondary-foreground">
                    {{ $complaint->category }}
                </span>
            </div>
        @endif
        
        <!-- Photos indicator -->
        @if($complaint->photos && $complaint->photos->count() > 0)
            <div class="flex items-center space-x-1 text-xs text-muted-foreground">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>{{ $complaint->photos->count() }} foto('s)</span>
            </div>
        @endif
    </div>
    
    @if($showActions)
        <x-slot name="cardFooter">
            <div class="flex items-center justify-between w-full">
                <div class="flex items-center space-x-2">
                    @if($complaint->status !== 'resolved' && $complaint->status !== 'closed')
                        <x-ui.button variant="outline" size="sm" onclick="updateComplaintStatus({{ $complaint->id }}, 'in-progress')">
                            In behandeling
                        </x-ui.button>
                        <x-ui.button variant="default" size="sm" onclick="updateComplaintStatus({{ $complaint->id }}, 'resolved')">
                            Oplossen
                        </x-ui.button>
                    @endif
                </div>
                
                <x-ui.button variant="ghost" size="sm" onclick="showComplaintOnMap({{ $complaint->latitude }}, {{ $complaint->longitude }})">
                    Toon op kaart
                </x-ui.button>
            </div>
        </x-slot>
    @endif
</x-ui.card>