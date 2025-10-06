@extends('layouts.admin')

@section('title', 'Kaart - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Kaartweergave van alle klachten voor beheerders')

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin="" />

<style>
    .admin-map-container {
        height: calc(100vh - 120px);
        position: relative;
        display: flex;
        gap: 1rem;
        padding: 1rem;
    }
    
    .map-controls {
        flex-shrink: 0;
        width: 300px;
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 1rem;
        max-height: calc(100vh - 140px);
        overflow-y: auto;
    }
    
    .map-wrapper {
        flex: 1;
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    
    .status-filter {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        background: white;
        color: #374151;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .status-filter:hover {
        border-color: #003e7e;
        background-color: #f0f9ff;
    }
    
    .status-filter.active {
        border-color: #003e7e;
        background-color: #003e7e;
        color: white;
    }
    
    .map-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-item {
        text-align: center;
        padding: 0.5rem;
        background: #f9fafb;
        border-radius: 0.375rem;
    }
    
    .stat-number {
        display: block;
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    #filter-indicator {
        background: #fef3c7;
        color: #92400e;
        padding: 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        text-align: center;
        margin-bottom: 1rem;
    }
    
    #admin-map {
        width: 100%;
        height: 100%;
        min-height: 500px;
    }
    
    @media (max-width: 768px) {
        .admin-map-container {
            flex-direction: column;
            height: auto;
            min-height: calc(100vh - 140px);
        }
        
        .map-controls {
            width: 100%;
            max-height: none;
        }
        
        .map-wrapper {
            min-height: 400px;
        }
        
        .map-stats {
            grid-template-columns: repeat(4, 1fr);
        }
    }
</style>
@endpush

@section('content')
<div class="admin-map-container">
    <!-- Map Controls Sidebar -->
    <div class="map-controls">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">Kaart Filters</h3>
        
        <!-- Statistics -->
        <div class="map-stats">
            <div class="stat-item">
                <span id="stat-total" class="stat-number">0</span>
                <span class="stat-label">Totaal</span>
            </div>
            <div class="stat-item">
                <span id="stat-open" class="stat-number">0</span>
                <span class="stat-label">Open</span>
            </div>
            <div class="stat-item">
                <span id="stat-in-behandeling" class="stat-number">0</span>
                <span class="stat-label">In behandeling</span>
            </div>
            <div class="stat-item">
                <span id="stat-gesloten" class="stat-number">0</span>
                <span class="stat-label">Gesloten</span>
            </div>
        </div>
        
        <!-- Filter Indicator -->
        <div id="filter-indicator" class="hidden">
            0 filter(s) actief
        </div>
        
        <!-- Status Filters -->
        <div class="mb-3">
            <label class="block text-xs font-medium text-gray-700 mb-2">Status Filter</label>
            <div class="flex flex-wrap">
                <button class="status-filter" data-status="open">Open</button>
                <button class="status-filter" data-status="in_behandeling">In behandeling</button>
                <button class="status-filter" data-status="gesloten">Gesloten</button>
            </div>
        </div>
        
        <!-- Category Filter -->
        <div class="mb-3">
            <label for="category-filter" class="block text-xs font-medium text-gray-700 mb-1">Categorie</label>
            <select id="category-filter" class="w-full text-sm border border-gray-300 rounded-md focus:ring-gemeente-blauw focus:border-gemeente-blauw">
                <option value="">Alle categorieën</option>
                <option value="straatverlichting">Straatverlichting</option>
                <option value="zwerfvuil">Zwerfvuil</option>
                <option value="groenvoorziening">Groenvoorziening</option>
                <option value="wegdek">Wegdek</option>
                <option value="overig">Overig</option>
            </select>
        </div>
        
        <!-- Action Buttons -->
        <div class="space-y-2">
            <button id="refresh-map" class="w-full inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Vernieuwen
            </button>
            
            <button id="fit-markers" class="w-full inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
                Toon Alles
            </button>
            
            <button id="clear-filters" class="w-full inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Wis Filters
            </button>
        </div>
    </div>

    <!-- Map Wrapper -->
    <div class="map-wrapper">
        <div id="admin-map"></div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

{{-- The AdminMapPage class will be initialized automatically by admin-map.js --}}
@endpush