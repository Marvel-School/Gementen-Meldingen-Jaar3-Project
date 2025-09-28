@extends('layouts.admin')

@section('title', 'Klacht #' . $klacht->id . ' - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Details van klacht #' . $klacht->id . ' voor beheerders')

@push('styles')
<!-- Leaflet CSS for mini-map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin="" />

<style>
    .mini-map {
        height: 200px;
        width: 100%;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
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
        background-color: #dbeafe;
        color: #1e40af;
    }
    
    .status-in-behandeling {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .status-opgelost {
        background-color: #d1fae5;
        color: #065f46;
    }
    
    .status-gesloten {
        background-color: #f3f4f6;
        color: #374151;
    }
    
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .photo-item {
        position: relative;
        aspect-ratio: 1;
        border-radius: 0.5rem;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.2s ease-in-out;
    }
    
    .photo-item:hover {
        transform: scale(1.02);
    }
    
    .photo-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .photo-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s ease-in-out;
    }
    
    .photo-item:hover .photo-overlay {
        opacity: 1;
    }
    
    .notes-section {
        max-height: 400px;
        overflow-y: auto;
    }
    
    .note-item {
        border-left: 4px solid #e5e7eb;
        padding-left: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .note-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .note-item.system {
        border-left-color: #6b7280;
    }
    
    .note-item.admin {
        border-left-color: #003E7E;
    }
    
    .status-change-form {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1.5rem;
    }
    
    .lightbox {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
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
        background: white;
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
        color: #374151;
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
       @endpush


@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Klacht #{{ $klacht->id }}</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Ingediend op {{ $klacht->created_at->format('d-m-Y \o\m H:i') }}
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <span class="status-badge status-{{ $klacht->status }}">
                    {{ $klacht->status_label }}
                </span>
                <a href="{{ route('admin.dashboard') }}" 
                   class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Klacht Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Naam</label>
                        <p class="text-sm text-gray-900">{{ $klacht->naam }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                        <p class="text-sm text-gray-900">
                            <a href="mailto:{{ $klacht->email }}" class="text-gemeente-blauw hover:underline">
                                {{ $klacht->email }}
                            </a>
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categorie</label>
                        <p class="text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $klacht->categorie)) }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="status-badge status-{{ $klacht->status }}">
                            {{ $klacht->status_label }}
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Beschrijving</label>
                    <div class="bg-gray-50 rounded-md p-4">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $klacht->beschrijving }}</p>
                    </div>
                </div>

                @if($klacht->adres)
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adres</label>
                    <p class="text-sm text-gray-900">{{ $klacht->adres }}</p>
                </div>
                @endif
            </div>

            <!-- Foto's -->
            @if($klacht->fotos->count() > 0)
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                    Foto's ({{ $klacht->fotos->count() }})
                </h2>
                
                <div class="photo-gallery">
                    @foreach($klacht->fotos as $foto)
                    <div class="photo-item" onclick="openLightbox('{{ $foto->url }}', '{{ $foto->originele_naam }}')">
                        <img src="{{ $foto->url }}" alt="{{ $foto->originele_naam }}" loading="lazy">
                        <div class="photo-overlay">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                            </svg>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Locatie -->
            @if($klacht->latitude && $klacht->longitude)
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Locatie</h2>
                <div class="mini-map" id="mini-map"></div>
                <div class="mt-3 text-sm text-gray-600">
                    <p><strong>Coördinaten:</strong> {{ $klacht->latitude }}, {{ $klacht->longitude }}</p>
                    @if($klacht->adres)
                    <p><strong>Adres:</strong> {{ $klacht->adres }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Wijzigen -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Status Wijzigen</h2>
                
                <form action="{{ route('admin.klacht.update-status', $klacht->id) }}" method="POST" class="status-change-form">
                    @csrf
                    @method('PATCH')
                    
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            Nieuwe Status
                        </label>
                        <select name="status" id="status" 
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gemeente-blauw focus:border-gemeente-blauw">
                            <option value="open" {{ $klacht->status === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_behandeling" {{ $klacht->status === 'in_behandeling' ? 'selected' : '' }}>In Behandeling</option>
                            <option value="gesloten" {{ $klacht->status === 'gesloten' ? 'selected' : '' }}>Gesloten</option>
                        </select>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-gemeente-blauw text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors">
                        Status Bijwerken
                    </button>
                </form>
            </div>

            <!-- Notities Toevoegen -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Notitie Toevoegen</h2>
                
                <form action="{{ route('admin.klacht.add-notitie') }}" method="POST">
                    @csrf
                    <input type="hidden" name="klacht_id" value="{{ $klacht->id }}">
                    
                    <div class="mb-4">
                        <label for="notitie" class="block text-sm font-medium text-gray-700 mb-2">
                            Interne Notitie
                        </label>
                        <textarea name="notitie" id="notitie" rows="4" 
                                  class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gemeente-blauw focus:border-gemeente-blauw"
                                  placeholder="Voeg een interne notitie toe..." required></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        Notitie Toevoegen
                    </button>
                </form>
            </div>

            <!-- Acties -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Acties</h2>
                
                <div class="action-buttons">
                    <a href="{{ route('admin.kaart') }}?klacht={{ $klacht->id }}" 
                       class="btn inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Bekijk op Kaart
                    </a>
                    
                    <form action="{{ route('admin.klacht.archive', $klacht->id) }}" method="POST" 
                          onsubmit="return confirm('Weet je zeker dat je deze klacht wilt archiveren?')" class="btn">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-yellow-300 text-sm font-medium rounded-md text-yellow-700 bg-yellow-50 hover:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8l4 4 4-4m6 5l-3 3-3-3"></path>
                            </svg>
                            Archiveren
                        </button>
                    </form>
                    
                    <form action="{{ route('admin.klacht.delete', $klacht->id) }}" method="POST" 
                          onsubmit="return confirm('WAARSCHUWING: Deze actie kan niet ongedaan worden gemaakt. Weet je zeker dat je deze klacht permanent wilt verwijderen?')" class="btn">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    <div class="mt-6 bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">
            Notities Geschiedenis ({{ $klacht->notities->count() }})
        </h2>
        
        <div class="notes-section">
            @foreach($klacht->notities->sortByDesc('created_at') as $notitie)
            <div class="note-item admin">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gemeente-blauw rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $notitie->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $notitie->created_at->format('d-m-Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                <div class="ml-10">
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $notitie->notitie }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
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
        <div class="text-center">
            <h4 class="font-semibold">Klacht #{{ $klacht->id }}</h4>
            <p class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $klacht->categorie)) }}</p>
        </div>
    `).openPopup();
    @endif
    
    // Success/error message handling
    @if(session('success'))
    showNotification('{{ session('success') }}', 'success');
    @endif
    
    @if(session('error'))
    showNotification('{{ session('error') }}', 'error');
    @endif
    
    @if($errors->any())
    showNotification('Er zijn validatiefouten opgetreden.', 'error');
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

// Notification system
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 max-w-sm w-full bg-white border-l-4 p-4 shadow-lg rounded-md transition-all duration-300 transform translate-x-full`;
    
    // Set border color based on type
    if (type === 'success') {
        notification.classList.add('border-green-500');
    } else if (type === 'error') {
        notification.classList.add('border-red-500');
    } else {
        notification.classList.add('border-blue-500');
    }
    
    notification.innerHTML = `
        <div class="flex items-start">
            <div class="flex-shrink-0">
                ${type === 'success' ? 
                    '<svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' :
                    type === 'error' ?
                    '<svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>' :
                    '<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>'
                }
            </div>
            <div class="ml-3 flex-1">
                <p class="text-sm text-gray-900">${message}</p>
            </div>
            <div class="ml-4 flex-shrink-0">
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}
</script>
@endpush