@extends('layouts.admin')

@section('title', 'Dashboard - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Beheerders dashboard voor het Gemeente Klachtensysteem')

@push('styles')
<style>
    .stat-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .status-open {
        background-color: #dbeafe;
        color: #1e40af;
    }
    
    .status-in_behandeling {
        background-color: #fef3c7;
        color: #92400e;
    }
    
    .status-gesloten {
        background-color: #d1fae5;
        color: #065f46;
    }
    
    .priority-hoog {
        color: #dc2626;
    }
    
    .priority-normaal {
        color: #059669;
    }
    
    .priority-laag {
        color: #6b7280;
    }
    
    .search-filters {
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .mobile-table {
            display: block;
        }
        .mobile-table thead {
            display: none;
        }
        .mobile-table tbody,
        .mobile-table tr,
        .mobile-table td {
            display: block;
        }
        .mobile-table tr {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: white;
        }
        .mobile-table td {
            border: none;
            padding: 0.25rem 0;
        }
        .mobile-table td:before {
            content: attr(data-label) ": ";
            font-weight: 600;
            color: #374151;
        }
    }
</style>
@endpush

@section('content')
<div class="p-6" data-admin-dashboard>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-2 text-gray-600">Overzicht van alle klachten en statistieken</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Complaints -->
        <x-ui.card variant="elevated" class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-gemeente-blauw rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-muted-foreground">Totaal Klachten</p>
                    <p class="text-2xl font-bold text-foreground">{{ $statistics['total'] ?? 0 }}</p>
                </div>
            </div>
        </x-ui.card>

        <!-- New Complaints -->
        <x-ui.card variant="elevated" class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-muted-foreground">Nieuwe Klachten</p>
                    <p class="text-2xl font-bold text-foreground">{{ $statistics['nieuw'] ?? 0 }}</p>
                </div>
            </div>
        </x-ui.card>

        <!-- In Progress -->
        <x-ui.card variant="elevated" class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-muted-foreground">In Behandeling</p>
                    <p class="text-2xl font-bold text-foreground">{{ $statistics['in_behandeling'] ?? 0 }}</p>
                </div>
            </div>
        </x-ui.card>

        <!-- Resolved -->
        <x-ui.card variant="elevated" class="stat-card">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-muted-foreground">Opgelost</p>
                    <p class="text-2xl font-bold text-foreground">{{ $statistics['opgelost'] ?? 0 }}</p>
                </div>
            </div>
        </x-ui.card>
    </div>

    <!-- Data Subject Rights Management (GDPR/AVG) -->
    <x-ui.card class="mb-8">
        <x-slot name="cardHeader">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-foreground">Gegevensbescherming (AVG/GDPR)</h2>
                    <p class="text-sm text-muted-foreground">Beheer verzoeken voor persoonlijke gegevens</p>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>
        </x-slot>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Export Personal Data -->
            <x-ui.card variant="outlined">
                <h3 class="font-medium text-foreground mb-2">Persoonlijke gegevens exporteren</h3>
                <p class="text-sm text-muted-foreground mb-4">Export alle gegevens van een specifiek e-mailadres (JSON formaat)</p>
                
                <form action="{{ route('admin.personal-data.export') }}" method="GET" class="space-y-3">
                    <div>
                        <label for="export_email" class="block text-sm font-medium text-foreground mb-1">E-mailadres</label>
                        <x-ui.input 
                            type="email" 
                            id="export_email" 
                            name="email" 
                            required
                            placeholder="gebruiker@example.com"
                        />
                    </div>
                    <x-ui.button type="submit" class="w-full">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Exporteren
                    </x-ui.button>
                </form>
            </x-ui.card>

            <!-- Delete Personal Data -->
            <x-ui.card variant="outlined" class="border-destructive/50 bg-destructive/5">
                <h3 class="font-medium text-destructive mb-2">Persoonlijke gegevens verwijderen</h3>
                <p class="text-sm text-destructive/80 mb-4">Permanent verwijderen van alle gegevens van een e-mailadres</p>
                
                <form id="delete-personal-data-form" class="space-y-3">
                    <div>
                        <label for="delete_email" class="block text-sm font-medium text-destructive mb-1">E-mailadres</label>
                        <x-ui.input 
                            type="email" 
                            id="delete_email" 
                            name="email" 
                            required
                            placeholder="gebruiker@example.com"
                            class="border-destructive/50 focus:border-destructive focus:ring-destructive"
                        />
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" 
                               id="confirm_deletion" 
                               name="confirm_deletion" 
                               required
                               class="h-4 w-4 text-destructive focus:ring-destructive border-destructive/50 rounded">
                        <label for="confirm_deletion" class="ml-2 block text-sm text-destructive">
                            Ik bevestig dat ik alle gegevens permanent wil verwijderen
                        </label>
                    </div>
                    <x-ui.button type="submit" variant="destructive" class="w-full">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Permanent verwijderen
                    </x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </x-ui.card>

    <!-- Search and Filter Section -->
    <x-ui.card class="mb-6">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="space-y-4" id="filter-form">
            <div class="flex flex-col lg:flex-row lg:items-end lg:space-x-4 space-y-4 lg:space-y-0">
                <!-- Search -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-foreground mb-2">
                        Zoeken
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <x-ui.input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="{{ request('search') }}"
                            class="pl-10"
                            placeholder="Zoek op beschrijving, naam, email of adres..."
                        />
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="lg:w-48">
                    <label for="status" class="block text-sm font-medium text-foreground mb-2">
                        Status
                    </label>
                    <x-ui.select id="status" name="status">
                        <option value="">Alle statussen</option>
                        <option value="nieuw" {{ request('status') == 'nieuw' ? 'selected' : '' }}>Nieuw</option>
                        <option value="in_behandeling" {{ request('status') == 'in_behandeling' ? 'selected' : '' }}>In behandeling</option>
                        <option value="opgelost" {{ request('status') == 'opgelost' ? 'selected' : '' }}>Opgelost</option>
                        <option value="gesloten" {{ request('status') == 'gesloten' ? 'selected' : '' }}>Gesloten</option>
                    </x-ui.select>
                </div>

                <!-- Category Filter -->
                <div class="lg:w-48">
                    <label for="categorie" class="block text-sm font-medium text-foreground mb-2">
                        Categorie
                    </label>
                    <x-ui.select id="categorie" name="categorie">
                        <option value="">Alle categorieën</option>
                        <option value="straatverlichting" {{ request('categorie') == 'straatverlichting' ? 'selected' : '' }}>Straatverlichting</option>
                        <option value="zwerfvuil" {{ request('categorie') == 'zwerfvuil' ? 'selected' : '' }}>Zwerfvuil</option>
                        <option value="groenvoorziening" {{ request('categorie') == 'groenvoorziening' ? 'selected' : '' }}>Groenvoorziening</option>
                        <option value="wegdek" {{ request('categorie') == 'wegdek' ? 'selected' : '' }}>Wegdek</option>
                        <option value="overig" {{ request('categorie') == 'overig' ? 'selected' : '' }}>Overig</option>
                    </x-ui.select>
                </div>

                <!-- Filter Buttons -->
                <div class="flex space-x-2">
                    <x-ui.button type="submit">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                        </svg>
                        Filteren
                    </x-ui.button>
                    <x-ui.button variant="outline" href="{{ route('admin.dashboard') }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </x-ui.button>
                </div>
            </div>
        </form>
    </x-ui.card>

    <!-- Recent Complaints Table -->
    <x-ui.card>
        <x-slot name="cardHeader">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-semibold text-foreground">
                    Recente Klachten
                    @if(isset($klachten) && $klachten->total() > 0)
                        <span class="text-sm font-normal text-muted-foreground ml-2">
                            ({{ $klachten->total() }} {{ $klachten->total() == 1 ? 'klacht' : 'klachten' }})
                        </span>
                    @endif
                </h2>
                <div class="mt-2 sm:mt-0">
                    <x-ui.button variant="outline" href="{{ route('admin.kaart') }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        Bekijk op kaart
                    </x-ui.button>
                </div>
            </div>
        </x-slot>

        @if(isset($klachten) && $klachten->count() > 0)
            <x-ui.table 
                id="complaints-table"
                responsive="true"
                sortable="true"
                class="mobile-table"
            >
                <x-slot name="header">
                    <tr>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            ID
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            Klacht
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            Status
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            Categorie
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            Datum
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0">
                            Acties
                        </th>
                    </tr>
                </x-slot>
                
                <x-slot name="body">
                    @foreach($klachten as $klacht)
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="ID">
                                <span class="font-medium">#{{ $klacht->id }}</span>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Klacht">
                                <div class="max-w-xs">
                                    <p class="text-sm font-medium text-foreground truncate">
                                        {{ $klacht->naam }}
                                    </p>
                                    <p class="text-sm text-muted-foreground truncate">
                                        {{ Str::limit($klacht->beschrijving, 50) }}
                                    </p>
                                    @if($klacht->adres)
                                        <p class="text-xs text-muted-foreground truncate">
                                            📍 {{ Str::limit($klacht->adres, 30) }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Status">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium ring-1 ring-inset 
                                    @switch($klacht->status)
                                        @case('open')
                                            bg-blue-50 text-blue-700 ring-blue-600/20
                                            @break
                                        @case('in_behandeling')
                                            bg-yellow-50 text-yellow-800 ring-yellow-600/20
                                            @break
                                        @case('gesloten')
                                            bg-green-50 text-green-700 ring-green-600/20
                                            @break
                                        @default
                                            bg-gray-50 text-gray-700 ring-gray-600/20
                                    @endswitch
                                ">
                                    @switch($klacht->status)
                                        @case('open')
                                            Nieuw
                                            @break
                                        @case('in_behandeling')
                                            In Behandeling
                                            @break
                                        @case('gesloten')
                                            Gesloten
                                            @break
                                        @default
                                            {{ ucfirst(str_replace('_', ' ', $klacht->status)) }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Categorie">
                                @switch($klacht->categorie)
                                    @case('straatverlichting')
                                        Straatverlichting
                                        @break
                                    @case('zwerfvuil')
                                        Zwerfvuil
                                        @break
                                    @case('groenvoorziening')
                                        Groenvoorziening
                                        @break
                                    @case('wegdek')
                                        Wegdek
                                        @break
                                    @case('overig')
                                        Overig
                                        @break
                                    @default
                                        {{ ucfirst($klacht->categorie) }}
                                @endswitch
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Datum">
                                <span class="text-sm text-muted-foreground">
                                    {{ $klacht->created_at->format('d-m-Y H:i') }}
                                </span>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Acties">
                                <div class="flex space-x-2">
                                    <x-ui.button 
                                        variant="ghost" 
                                        size="sm"
                                        href="{{ route('admin.klacht.detail', $klacht->id) }}"
                                        aria-label="Bekijk klacht #{{ $klacht->id }}"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </x-ui.button>
                                    @if($klacht->latitude && $klacht->longitude)
                                        <x-ui.button 
                                            variant="ghost" 
                                            size="sm"
                                            href="{{ route('admin.kaart') }}?klacht={{ $klacht->id }}"
                                            aria-label="Bekijk klacht #{{ $klacht->id }} op kaart"
                                            class="text-green-600 hover:text-green-700"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </x-ui.button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-slot>
            </x-ui.table>

            <!-- Pagination -->
            @if($klachten->hasPages())
                <div class="px-6 py-4 border-t border-border">
                    {{ $klachten->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-foreground">Geen klachten gevonden</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    @if(request()->hasAny(['search', 'status', 'categorie']))
                        Probeer uw zoekcriteria aan te passen.
                    @else
                        Er zijn nog geen klachten ingediend.
                    @endif
                </p>
            </div>
        @endif
    </x-ui.card>
</div>
@endsection

@push('scripts')
<script type="module">
    import AdminDashboard from '/resources/js/components/admin-dashboard.js';
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search input debounce (optional)
        const searchInput = document.getElementById('search');
        let searchTimeout;
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    if (this.value.length >= 3 || this.value.length === 0) {
                        document.getElementById('filter-form').submit();
                    }
                }, 500);
            });
        }

        // Handle personal data deletion with confirmation
        const deleteForm = document.getElementById('delete-personal-data-form');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('delete_email').value;
                const confirmed = document.getElementById('confirm_deletion').checked;
                
                if (!email || !confirmed) {
                    alert('Vul alle velden in en bevestig de verwijdering.');
                    return;
                }
                
                if (confirm(`WAARSCHUWING: U staat op het punt om ALLE persoonlijke gegevens voor "${email}" permanent te verwijderen.\n\nDit kan NIET ongedaan worden gemaakt!\n\nWeet u zeker dat u wilt doorgaan?`)) {
                    // Create and submit form to delete endpoint
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("admin.personal-data.delete") }}';
                    
                    // Add CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    form.appendChild(csrfToken);
                    
                    // Add method override for DELETE
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    form.appendChild(methodField);
                    
                    // Add email field
                    const emailField = document.createElement('input');
                    emailField.type = 'hidden';
                    emailField.name = 'email';
                    emailField.value = email;
                    form.appendChild(emailField);
                    
                    // Add confirmation field
                    const confirmField = document.createElement('input');
                    confirmField.type = 'hidden';
                    confirmField.name = 'confirm_deletion';
                    confirmField.value = '1';
                    form.appendChild(confirmField);
                    
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    });
</script>
@endpush  
                      }, 500);
                    }
                }, 300);
            });
        }
    });
</script>
@endpush