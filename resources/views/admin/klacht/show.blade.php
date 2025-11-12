@extends('layouts.admin')

@section('title', 'Klacht #' . $klacht->id . ' - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Details van klacht #' . $klacht->id . ' voor beheerders')

@push('styles')
<!-- Leaflet CSS for mini-map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin="" />

<style>
    /* Modern dark theme background */
    .klacht-detail-bg {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        min-height: 100vh;
    }
    
    .mini-map {
        height: 250px;
        width: 100%;
        border-radius: 0.75rem;
        border: 2px solid rgba(148, 163, 184, 0.2);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .status-nieuw {
        background-color: hsl(var(--info) / 0.2);
        color: hsl(var(--info));
    }
    
    .status-in-behandeling {
        background-color: hsl(var(--warning) / 0.2);
        color: hsl(var(--warning-foreground));
    }
    
    .status-opgelost {
        background-color: hsl(var(--success) / 0.2);
        color: hsl(var(--success));
    }
    
    .status-gesloten {
        background-color: hsl(var(--muted) / 0.5);
        color: hsl(var(--foreground));
    }
    
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
    }
    
    .photo-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 1rem;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid rgba(148, 163, 184, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
    
    .photo-item:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 24px rgba(59, 130, 246, 0.3);
        border-color: rgba(59, 130, 246, 0.5);
    }
    
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .photo-item:hover img {
        transform: scale(1.1);
    }
    
    .photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(139, 92, 246, 0.8));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }
    
    .photo-item:hover .photo-overlay {
        opacity: 1;
    }
    
    .notes-section {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .note-item {
        border-left: 4px solid hsl(var(--border));
        padding-left: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid hsl(var(--muted));
    }
    
    .note-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .note-item.system {
        border-left-color: hsl(var(--muted-foreground));
    }
    
    .note-item.admin {
        border-left-color: hsl(var(--gemeente-blue));
    }
    
    .status-change-form {
        background: hsl(var(--muted) / 0.3);
        border: 1px solid hsl(var(--border));
        border-radius: 0.5rem;
        padding: 1.5rem;
    }
    
    .lightbox {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: hsl(0 0% 0% / 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease-in-out;
    }
    
    .lightbox.active {
        opacity: 1;
        visibility: visible;
    }
    
    .lightbox-content {
        position: relative;
        max-width: 90vw;
        max-height: 90vh;
    }
    
    .lightbox-content img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 0.5rem;
    }
    
    .lightbox-close {
        position: absolute;
        top: -40px;
        right: 0;
        background: hsl(var(--background));
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
        color: hsl(var(--foreground));
    }
    
    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .action-buttons .btn {
        flex: 1;
        min-width: 120px;
    }
    
    /* Mini-map popup styling - high contrast */
    #mini-map .leaflet-popup-content-wrapper {
        background: #ffffff !important;
        border: 2px solid #e2e8f0 !important;
        border-radius: 0.5rem !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2) !important;
    }
    
    #mini-map .leaflet-popup-content {
        margin: 12px !important;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
    }
    
    #mini-map .leaflet-popup-content h4 {
        color: #0f172a !important;
        font-weight: 800 !important;
        font-size: 1.125rem !important;
        margin: 0 0 8px 0 !important;
    }
    
    #mini-map .leaflet-popup-content p {
        color: #1e293b !important;
        font-weight: 700 !important;
        font-size: 1rem !important;
        margin: 0 !important;
    }
    
    #mini-map .leaflet-popup-close-button {
        color: #475569 !important;
        font-size: 24px !important;
        font-weight: 400 !important;
    }
    
    #mini-map .leaflet-popup-close-button:hover {
        color: #0f172a !important;
        background-color: #f1f5f9 !important;
    }
    
    #mini-map .leaflet-popup-tip {
        background: #ffffff !important;
    }
    
    @media (max-width: 768px) {
        .mini-map {
            height: 150px;
        }
        
        .photo-gallery {
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons .btn {
            flex: none;
            min-width: auto;
        }
    }
</style>
@endpush


@section('content')
<div class="klacht-detail-bg min-h-screen py-8 relative z-0">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-0">
    <!-- Modern Header -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="relative">
                <div class="absolute -inset-4 bg-gradient-to-r from-blue-500/20 via-purple-500/20 to-pink-500/20 rounded-2xl blur-2xl opacity-50"></div>
                <div class="relative">
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tight flex items-center gap-3">
                        Klacht #{{ $klacht->id }}
                        <span class="status-badge status-{{ $klacht->status }}">
                            {{ $klacht->status_label }}
                        </span>
                        @if($klacht->archived_at)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-bold bg-yellow-500/20 text-yellow-400 border-2 border-yellow-500/40" title="Gearchiveerd op {{ $klacht->archived_at->format('d-m-Y H:i') }}">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                </svg>
                                Gearchiveerd
                            </span>
                        @endif
                    </h1>
                    <p class="text-lg text-gray-300 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Ingediend op {{ $klacht->created_at->format('d-m-Y \o\m H:i') }}
                    </p>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 border-2 border-slate-600/50 rounded-xl bg-slate-800/50 text-gray-200 font-bold hover:bg-slate-700/50 hover:border-blue-500/50 hover:shadow-xl hover:shadow-blue-500/20 transition-all backdrop-blur-sm hover:scale-105">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Terug naar Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Klacht Details -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-white">Klacht Details</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">Naam</label>
                        <p class="text-base text-white font-semibold">{{ $klacht->naam }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">E-mail</label>
                        <p class="text-base text-white font-semibold">
                            <a href="mailto:{{ $klacht->email }}" class="text-blue-400 hover:text-blue-300 hover:underline transition-colors">
                                {{ $klacht->email }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">Categorie</label>
                        <p class="text-base text-white font-semibold">{{ ucfirst(str_replace('_', ' ', $klacht->categorie)) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">Status</label>
                        <span class="status-badge status-{{ $klacht->status }}">
                            {{ $klacht->status_label }}
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-400 mb-3 uppercase tracking-wider">Beschrijving</label>
                    <div class="bg-slate-900/80 border-2 border-blue-500/30 rounded-xl p-5 backdrop-blur-sm">
                        <p class="text-base text-white font-medium leading-relaxed whitespace-pre-wrap">{{ $klacht->beschrijving }}</p>
                    </div>
                </div>

                @if($klacht->adres)
                <div>
                    <label class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wider">Adres</label>
                    <p class="text-base text-white font-semibold flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        {{ $klacht->adres }}
                    </p>
                </div>
                @endif
            </div>

            <!-- Foto's -->
            @if($klacht->fotos->count() > 0)
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-white">Foto's</h2>
                        <p class="text-sm text-gray-400 font-medium">{{ $klacht->fotos->count() }} {{ $klacht->fotos->count() == 1 ? 'foto' : 'foto\'s' }} bijgevoegd</p>
                    </div>
                </div>
                
                <div class="photo-gallery">
                    @foreach($klacht->fotos as $foto)
                    <div class="photo-item" onclick="openLightbox('{{ $foto->url }}', '{{ $foto->originele_naam ?? 'Foto' }}')">
                        <img src="{{ $foto->url }}" 
                             alt="{{ $foto->originele_naam ?? 'Klacht foto' }}" 
                             loading="lazy">
                        <div class="photo-overlay">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                            </svg>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-400 font-medium">Geen foto's bijgevoegd bij deze klacht</p>
                </div>
            </div>
            @endif

            <!-- Locatie -->
            @if($klacht->latitude && $klacht->longitude)
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-600 rounded-xl flex items-center justify-center shadow-lg shadow-green-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-white">Locatie</h2>
                </div>
                <div class="mini-map" id="mini-map"></div>
                <div class="mt-4 space-y-2 text-sm text-gray-300 font-medium">
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        <strong class="text-white">Coördinaten:</strong> {{ $klacht->latitude }}, {{ $klacht->longitude }}
                    </p>
                    @if($klacht->adres)
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <strong class="text-white">Adres:</strong> {{ $klacht->adres }}
                    </p>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Wijzigen -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-white">Status Wijzigen</h2>
                        <p class="text-sm text-gray-400 font-medium">Update de status</p>
                    </div>
                </div>
                
                <form action="{{ route('admin.klacht.update-status', $klacht->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')
                    
                    <div>
                        <label for="status" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider">
                            Nieuwe Status
                        </label>
                        <select name="status" id="status" 
                                class="w-full h-14 px-5 bg-slate-900/80 border-2 border-slate-700/50 focus:border-amber-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-amber-500/30 backdrop-blur-sm font-medium">
                            <option value="open" {{ $klacht->status === 'open' ? 'selected' : '' }}>🔴 Open</option>
                            <option value="in_behandeling" {{ $klacht->status === 'in_behandeling' ? 'selected' : '' }}>🟡 In Behandeling</option>
                            <option value="gesloten" {{ $klacht->status === 'gesloten' ? 'selected' : '' }}>🟢 Gesloten</option>
                        </select>
                    </div>
                    
                    <button type="submit" 
                            class="w-full px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-2xl shadow-blue-500/40 transition-all hover:scale-105 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Status Bijwerken
                    </button>
                </form>
            </div>

            <!-- Notities Toevoegen -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-white">Notitie Toevoegen</h2>
                        <p class="text-sm text-gray-400 font-medium">Interne notitie</p>
                    </div>
                </div>
                
                <form action="{{ route('admin.klacht.add-notitie') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="klacht_id" value="{{ $klacht->id }}">
                    
                    <div>
                        <label for="notitie" class="block text-sm font-bold text-gray-300 mb-3 uppercase tracking-wider">
                            Interne Notitie
                        </label>
                        <textarea name="notitie" id="notitie" rows="4" 
                                  class="w-full px-5 py-4 bg-slate-900/80 border-2 border-slate-700/50 focus:border-purple-500 rounded-xl transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500/30 backdrop-blur-sm font-medium"
                                  placeholder="Voeg een interne notitie toe..." required></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-700 hover:from-green-700 hover:to-emerald-800 text-white font-bold rounded-xl shadow-2xl shadow-green-500/40 transition-all hover:scale-105 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Notitie Toevoegen
                    </button>
                </form>
            </div>

            <!-- Acties -->
            <div class="bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-green-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-white">Acties</h2>
                        <p class="text-sm text-gray-400 font-medium">Beheer deze klacht</p>
                    </div>
                </div>
                
                <div class="action-buttons flex-col space-y-3">
                    <a href="{{ route('admin.kaart') }}?klacht={{ $klacht->id }}" 
                       class="btn inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-blue-600/50 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/30 transition-all hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Bekijk op Kaart
                    </a>
                    
                    @if($klacht->archived_at)
                        <form id="unarchive-form" action="{{ route('admin.klacht.unarchive', $klacht->id) }}" method="POST" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="button" 
                                    id="unarchive-btn"
                                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-green-600/50 rounded-xl bg-green-600 text-white font-bold hover:bg-green-700 hover:border-green-500 hover:shadow-xl hover:shadow-green-500/30 transition-all hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Herstellen
                            </button>
                        </form>
                    @else
                        <form id="archive-form" action="{{ route('admin.klacht.archive', $klacht->id) }}" method="POST" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="button" 
                                    id="archive-btn"
                                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-yellow-600/50 rounded-xl bg-yellow-600 text-white font-bold hover:bg-yellow-700 hover:border-yellow-500 hover:shadow-xl hover:shadow-yellow-500/30 transition-all hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                </svg>
                                Archiveren
                            </button>
                        </form>
                    @endif
                    
                    <form id="delete-form" action="{{ route('admin.klacht.delete', $klacht->id) }}" method="POST" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="button" 
                                id="delete-btn"
                                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 border-2 border-red-600/50 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 hover:border-red-500 hover:shadow-xl hover:shadow-red-500/30 transition-all hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Verwijderen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notities Geschiedenis -->
    @if($klacht->notities->count() > 0)
    <div class="mt-6 bg-gradient-to-br from-slate-800/95 to-slate-900/98 backdrop-blur-xl border border-slate-700/50 shadow-2xl rounded-2xl p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-black text-white flex items-center gap-3">
                    Notities Geschiedenis
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-indigo-500/20 text-indigo-400 border border-indigo-500/30">
                        {{ $klacht->notities->count() }}
                    </span>
                </h2>
                <p class="text-sm text-gray-400 font-medium">Interne communicatie</p>
            </div>
        </div>
        
        <div class="notes-section space-y-4">
            @foreach($klacht->notities->sortByDesc('created_at') as $notitie)
            <div class="bg-slate-900/50 border-l-4 border-blue-500 rounded-xl p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-base font-bold text-white">{{ $notitie->user->name }}</p>
                            <p class="text-sm text-gray-400 font-medium">{{ $notitie->created_at->format('d-m-Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                <div class="ml-13">
                    <p class="text-base text-gray-200 font-medium leading-relaxed whitespace-pre-wrap">{{ $notitie->notitie }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
</div>
</div>

<!-- Lightbox for photos -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <img id="lightbox-image" src="" alt="">
    </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet JS for mini-map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

<script data-version="3.0-{{ time() }}">
// Inline modern dialog implementation - v3.0 with high contrast buttons
function createModernDialog(options) {
    return new Promise((resolve) => {
        // Create overlay
        const overlay = document.createElement('div');
        overlay.className = 'fixed inset-0 z-50 bg-black/80 opacity-0 transition-opacity duration-200';
        overlay.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; background: rgba(0, 0, 0, 0.8);';
        
        // Create dialog
        const dialog = document.createElement('div');
        dialog.className = 'fixed left-1/2 top-1/2 z-50 w-full max-w-lg -translate-x-1/2 -translate-y-1/2 scale-95 opacity-0 transition-all duration-200';
        dialog.style.cssText = 'position: fixed; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(0.95); z-index: 10000; width: 90%; max-width: 32rem; opacity: 0; transition: all 0.2s;';
        
        const variantColors = {
            default: { bg: 'bg-blue-600', hover: 'hover:bg-blue-700', icon: 'text-blue-600' },
            destructive: { bg: 'bg-red-600', hover: 'hover:bg-red-700', icon: 'text-red-600' }
        };
        
        const colors = variantColors[options.variant] || variantColors.default;
        
        dialog.innerHTML = `
            <div class="bg-white rounded-lg shadow-2xl border border-gray-200 p-6">
                ${options.icon ? `<div class="flex justify-center mb-4">${options.icon}</div>` : ''}
                <div class="mb-4">
                    <h2 class="text-xl font-bold text-gray-900">
                        ${options.title}
                    </h2>
                </div>
                <div class="mb-6 text-gray-600">
                    ${options.description}
                </div>
                <div style="display: flex; flex-direction: column-reverse; gap: 0.75rem;">
                    <button class="dialog-cancel" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: 3px solid #1e293b; background-color: #ffffff; color: #0f172a; font-weight: 800; font-size: 1rem; transition: all 0.2s; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); cursor: pointer;">
                        ${options.cancelText}
                    </button>
                    <button class="dialog-confirm" style="padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 800; font-size: 1rem; transition: all 0.2s; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); background-color: ${options.variant === 'destructive' ? '#dc2626' : '#2563eb'}; color: #ffffff; border: none; cursor: pointer;">
                        ${
            </div>
        `;
        
        function close(result) {
            overlay.style.opacity = '0';
            dialog.style.opacity = '0';
            dialog.style.transform = 'translate(-50%, -50%) scale(0.95)';
            
            setTimeout(() => {
                overlay.remove();
                dialog.remove();
                document.body.style.overflow = '';
            }, 200);
            
            resolve(result);
        }
        
        dialog.querySelector('.dialog-confirm').addEventListener('click', () => close(true));
        dialog.querySelector('.dialog-cancel').addEventListener('click', () => close(false));
        overlay.addEventListener('click', () => close(false));
        
        document.body.appendChild(overlay);
        document.body.appendChild(dialog);
        document.body.style.overflow = 'hidden';
        
        requestAnimationFrame(() => {
            overlay.style.opacity = '1';
            dialog.style.opacity = '1';
            dialog.style.transform = 'translate(-50%, -50%) scale(1)';
        });
    });
}

// Make it globally available
window.dialogConfirm = createModernDialog;
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize mini-map if coordinates are available
    @if($klacht->latitude && $klacht->longitude)
    const miniMap = L.map('mini-map').setView([{{ $klacht->latitude }}, {{ $klacht->longitude }}], 16);
    
    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(miniMap);
    
    // Add marker for the complaint location
    const marker = L.circleMarker([{{ $klacht->latitude }}, {{ $klacht->longitude }}], {
        radius: 10,
        fillColor: '#003E7E',
        color: 'white',
        weight: 3,
        fillOpacity: 0.8
    }).addTo(miniMap);
    
    // Add popup with complaint info
    marker.bindPopup(`
        <div style="text-align: center; padding: 8px;">
            <h4 style="font-weight: 800; font-size: 1.125rem; color: #0f172a; margin: 0 0 8px 0; line-height: 1.4;">Klacht #{{ $klacht->id }}</h4>
            <p style="font-weight: 700; font-size: 1rem; color: #1e293b; margin: 0; line-height: 1.5;">{{ ucfirst(str_replace('_', ' ', $klacht->categorie)) }}</p>
        </div>
    `).openPopup();
    @endif
});

// Lightbox functionality
function openLightbox(imageSrc, altText) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    
    lightboxImage.src = imageSrc;
    lightboxImage.alt = altText;
    lightbox.classList.add('active');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.remove('active');
    
    // Restore body scroll
    document.body.style.overflow = '';
}

// Keyboard navigation for lightbox
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

// Modern confirmation dialogs for archive and delete actions
async function handleArchive() {
    const archiveBtn = document.getElementById('archive-btn');
    const archiveForm = document.getElementById('archive-form');
    
    if (!archiveBtn || !archiveForm) return;
    
    const confirmed = await window.dialogConfirm({
            title: 'Klacht Archiveren',
            description: 'Weet je zeker dat je deze klacht wilt archiveren? De klacht wordt verplaatst naar het archief maar kan later weer worden hersteld.',
            confirmText: 'Ja, Archiveren',
            cancelText: 'Annuleren',
            variant: 'default',
            icon: `
                <svg class="w-16 h-16 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                </svg>
            `
        });
        
        if (confirmed) {
            // Show loading state
            archiveBtn.disabled = true;
            archiveBtn.innerHTML = `
                <svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Bezig...
            `;
            
            // Submit the form
            archiveForm.submit();
        }
}

async function handleDelete() {
    const deleteBtn = document.getElementById('delete-btn');
    const deleteForm = document.getElementById('delete-form');
    
    if (!deleteBtn || !deleteForm) return;
    
    const confirmed = await window.dialogConfirm({
            title: 'Klacht Permanent Verwijderen',
            description: 'WAARSCHUWING: Deze actie kan niet ongedaan worden gemaakt! Weet je absoluut zeker dat je deze klacht permanent wilt verwijderen? Alle gegevens, foto\'s en notities worden definitief verwijderd.',
            confirmText: 'Ja, Permanent Verwijderen',
            cancelText: 'Annuleren',
            variant: 'destructive',
            icon: `
                <svg class="w-16 h-16 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            `
        });
        
        if (confirmed) {
            // Show loading state
            deleteBtn.disabled = true;
            deleteBtn.innerHTML = `
                <svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Bezig...
            `;
            
            // Submit the form
            deleteForm.submit();
        }
}

// Handle unarchive
async function handleUnarchive() {
    const unarchiveBtn = document.getElementById('unarchive-btn');
    const unarchiveForm = document.getElementById('unarchive-form');
    
    if (!unarchiveBtn || !unarchiveForm) return;
    
    const confirmed = await window.dialogConfirm({
        title: 'Klacht Herstellen',
        description: 'Weet je zeker dat je deze klacht wilt herstellen uit het archief? De klacht wordt weer zichtbaar op het dashboard.',
        confirmText: 'Ja, Herstellen',
        cancelText: 'Annuleren',
        variant: 'default',
        icon: `
            <svg class="w-16 h-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
        `
    });
    
    if (confirmed) {
        // Show loading state
        unarchiveBtn.disabled = true;
        unarchiveBtn.innerHTML = `
            <svg class="w-4 h-4 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Bezig...
        `;
        
        // Submit the form
        unarchiveForm.submit();
    }
}

// Bind event listeners
document.addEventListener('DOMContentLoaded', function() {
    const archiveBtn = document.getElementById('archive-btn');
    const unarchiveBtn = document.getElementById('unarchive-btn');
    const deleteBtn = document.getElementById('delete-btn');
    
    if (archiveBtn) {
        archiveBtn.addEventListener('click', handleArchive);
    }
    
    if (unarchiveBtn) {
        unarchiveBtn.addEventListener('click', handleUnarchive);
    }
    
    if (deleteBtn) {
        deleteBtn.addEventListener('click', handleDelete);
    }
});
</script>
@endpush