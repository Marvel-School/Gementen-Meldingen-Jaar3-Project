@extends('layouts.app')

@section('title', 'Klacht #' . $klacht->id . ' - Gemeente Klachtensysteem')
@section('meta-description', 'Details van uw klacht')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin=""/>
<style>
    #complaint-map {
        height: 400px;
        width: 100%;
        border-radius: 0.5rem;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 pt-24 pb-8 relative z-0">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center text-blue-400 hover:text-blue-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Terug naar overzicht
            </a>
        </div>

        <!-- Complaint Details -->
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-lg shadow-sm p-6 md:p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">Klacht #{{ $klacht->id }}</h1>
                    <p class="text-gray-300">Ingediend op {{ $klacht->created_at->format('d-m-Y H:i') }}</p>
                </div>
                @php
                    $statusColors = [
                        'open' => 'bg-yellow-900/50 text-yellow-300 border border-yellow-600/50',
                        'in_behandeling' => 'bg-blue-900/50 text-blue-300 border border-blue-600/50',
                        'opgelost' => 'bg-green-900/50 text-green-300 border border-green-600/50',
                        'gesloten' => 'bg-slate-700 text-gray-300 border border-slate-600'
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$klacht->status] ?? 'bg-slate-700 text-gray-300 border border-slate-600' }}">
                    {{ $klacht->status_label }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-400 mb-1">Categorie</h3>
                    <p class="text-lg text-white capitalize">{{ str_replace('_', ' ', $klacht->categorie) }}</p>
                </div>

                @if($klacht->adres)
                <div>
                    <h3 class="text-sm font-medium text-gray-400 mb-1">Locatie</h3>
                    <p class="text-lg text-white">{{ $klacht->adres }}</p>
                </div>
                @endif
            </div>

            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-400 mb-2">Beschrijving</h3>
                <p class="text-gray-200 whitespace-pre-wrap">{{ $klacht->beschrijving }}</p>
            </div>

            @if($klacht->fotos->count() > 0)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-400 mb-3">Foto's</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($klacht->fotos as $foto)
                            <a href="{{ $foto->url }}" target="_blank" class="group">
                                <img src="{{ $foto->url }}" 
                                     alt="Klacht foto" 
                                     class="w-full h-48 object-cover rounded-lg border border-slate-600 group-hover:shadow-lg group-hover:border-blue-500 transition">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($klacht->latitude && $klacht->longitude)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-400 mb-3">Locatie op kaart</h3>
                    <div id="complaint-map"></div>
                    <p class="text-xs text-gray-400 mt-2">
                        Coördinaten: {{ number_format($klacht->latitude, 6) }}, {{ number_format($klacht->longitude, 6) }}
                    </p>
                </div>
            @endif

            <!-- Status Timeline -->
            <div class="border-t border-slate-700 pt-6 mb-6">
                <h3 class="text-lg font-semibold text-white mb-4">Status Geschiedenis</h3>
                
                @php
                    // Combine status history and public notes into timeline
                    $timeline = collect();
                    
                    // Add status changes
                    foreach($klacht->statusHistory as $history) {
                        $timeline->push([
                            'type' => 'status',
                            'date' => $history->created_at,
                            'data' => $history
                        ]);
                    }
                    
                    // Add public notes
                    foreach($klacht->notities->where('is_public', true) as $note) {
                        $timeline->push([
                            'type' => 'note',
                            'date' => $note->created_at,
                            'data' => $note
                        ]);
                    }
                    
                    // Sort by date descending
                    $timeline = $timeline->sortByDesc('date');
                @endphp

                @if($timeline->count() > 0)
                    <div class="space-y-4">
                        @foreach($timeline as $item)
                            <div class="flex gap-4">
                                <!-- Timeline dot -->
                                <div class="flex flex-col items-center">
                                    @if($item['type'] === 'status')
                                        @php
                                            $statusColors = [
                                                'open' => 'bg-yellow-500',
                                                'in_behandeling' => 'bg-blue-500',
                                                'opgelost' => 'bg-green-500',
                                                'gesloten' => 'bg-gray-500'
                                            ];
                                            $color = $statusColors[$item['data']->new_status] ?? 'bg-gray-500';
                                        @endphp
                                        <div class="w-3 h-3 {{ $color }} rounded-full mt-1.5"></div>
                                    @else
                                        <div class="w-3 h-3 bg-purple-500 rounded-full mt-1.5"></div>
                                    @endif
                                    @if(!$loop->last)
                                        <div class="w-0.5 h-full bg-gray-200 flex-1"></div>
                                    @endif
                                </div>

                                <!-- Timeline content -->
                                <div class="flex-1 pb-6">
                                    @if($item['type'] === 'status')
                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <div class="flex justify-between items-start mb-2">
                                                <div>
                                                    <span class="font-semibold text-gray-900">Status gewijzigd</span>
                                                    @if($item['data']->old_status)
                                                        <span class="text-gray-600">
                                                            van <span class="font-medium">{{ $item['data']->old_status_label }}</span>
                                                            naar <span class="font-medium">{{ $item['data']->new_status_label }}</span>
                                                        </span>
                                                    @else
                                                        <span class="text-gray-600">
                                                            naar <span class="font-medium">{{ $item['data']->new_status_label }}</span>
                                                        </span>
                                                    @endif
                                                </div>
                                                <span class="text-sm text-gray-500">
                                                    {{ $item['date']->format('d-m-Y H:i') }}
                                                </span>
                                            </div>
                                            @if($item['data']->note)
                                                <p class="text-gray-700 text-sm">{{ $item['data']->note }}</p>
                                            @endif
                                            @if($item['data']->changedBy)
                                                <p class="text-xs text-gray-500 mt-2">
                                                    Door: {{ $item['data']->changedBy->name }}
                                                </p>
                                            @endif
                                        </div>
                                    @else
                                        <div class="bg-purple-50 rounded-lg p-4">
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="font-semibold text-gray-900">Update van gemeente</span>
                                                <span class="text-sm text-gray-500">
                                                    {{ $item['date']->format('d-m-Y H:i') }}
                                                </span>
                                            </div>
                                            <p class="text-gray-700 text-sm">{{ $item['data']->notitie }}</p>
                                            @if($item['data']->user)
                                                <p class="text-xs text-gray-500 mt-2">
                                                    Door: {{ $item['data']->user->name }}
                                                </p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm">Nog geen statusupdates beschikbaar.</p>
                @endif
            </div>

            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contactgegevens</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Naam:</span>
                        <p class="text-gray-900">{{ $klacht->naam }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">E-mail:</span>
                        <p class="text-gray-900">{{ $klacht->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>
<script>
    @if($klacht->latitude && $klacht->longitude)
        // Initialize map
        const map = L.map('complaint-map').setView([{{ $klacht->latitude }}, {{ $klacht->longitude }}], 15);
        
        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Add marker for complaint location
        const marker = L.marker([{{ $klacht->latitude }}, {{ $klacht->longitude }}]).addTo(map);
        
        // Add popup with complaint info
        marker.bindPopup(`
            <div class="p-2">
                <strong>Klacht #{{ $klacht->id }}</strong><br>
                <span class="text-sm">{{ str_replace('_', ' ', ucfirst($klacht->categorie)) }}</span><br>
                @if($klacht->adres)
                    <span class="text-sm text-gray-600">{{ $klacht->adres }}</span>
                @endif
            </div>
        `).openPopup();
    @endif
</script>
@endpush
