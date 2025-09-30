@extends('layouts.admin')

@section('title', 'Dashboard - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Beheerders dashboard voor het Gemeente Klachtensysteem')

@section('content')
<div class="min-h-screen bg-background p-6 space-y-8" data-admin-dashboard>
    <!-- Dashboard Header -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div class="space-y-1">
            <h1 class="text-3xl font-bold tracking-tight text-foreground">Dashboard</h1>
            <p class="text-muted-foreground">
                Welkom terug! Hier is een overzicht van uw klachtensysteem.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <x-ui.button variant="outline" href="{{ route('admin.kaart') }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                </svg>
                Kaartweergave
            </x-ui.button>
            <x-ui.button>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Exporteren
            </x-ui.button>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Complaints Card -->
        <x-ui.card>
            <x-slot name="cardHeader" class="flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Totaal Klachten</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </x-slot>
            <x-slot name="cardContent">
                <div class="text-2xl font-bold text-foreground">{{ $statistics['total'] ?? 0 }}</div>
                <p class="text-xs text-muted-foreground">
                    +2.1% van vorige maand
                </p>
            </x-slot>
        </x-ui.card>

        <!-- New Complaints Card -->
        <x-ui.card>
            <x-slot name="cardHeader" class="flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Nieuwe Klachten</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </x-slot>
            <x-slot name="cardContent">
                <div class="text-2xl font-bold text-foreground">{{ $statistics['nieuw'] ?? 0 }}</div>
                <p class="text-xs text-muted-foreground">
                    +12.5% van vorige week
                </p>
            </x-slot>
        </x-ui.card>

        <!-- In Progress Card -->
        <x-ui.card>
            <x-slot name="cardHeader" class="flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">In Behandeling</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </x-slot>
            <x-slot name="cardContent">
                <div class="text-2xl font-bold text-foreground">{{ $statistics['in_behandeling'] ?? 0 }}</div>
                <p class="text-xs text-muted-foreground">
                    -5.2% van vorige week
                </p>
            </x-slot>
        </x-ui.card>

        <!-- Resolved Card -->
        <x-ui.card>
            <x-slot name="cardHeader" class="flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="text-sm font-medium text-muted-foreground">Opgelost</h3>
                <svg class="h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </x-slot>
            <x-slot name="cardContent">
                <div class="text-2xl font-bold text-foreground">{{ $statistics['opgelost'] ?? 0 }}</div>
                <p class="text-xs text-muted-foreground">
                    +8.1% van vorige maand
                </p>
            </x-slot>
        </x-ui.card>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 lg:grid-cols-7">
        <!-- Recent Complaints - Takes up more space -->
        <div class="lg:col-span-4">
            <x-ui.card>
                <x-slot name="cardHeader">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-foreground">Recente Klachten</h3>
                            <p class="text-sm text-muted-foreground">
                                @if(isset($klachten) && $klachten->total() > 0)
                                    {{ $klachten->total() }} {{ $klachten->total() == 1 ? 'klacht' : 'klachten' }} gevonden
                                @else
                                    Geen klachten gevonden
                                @endif
                            </p>
                        </div>
                        <x-ui.button variant="outline" size="sm" href="{{ route('admin.kaart') }}">
                            Bekijk alles
                        </x-ui.button>
                    </div>
                </x-slot>
                <x-slot name="cardContent">
                    @if(isset($klachten) && $klachten->count() > 0)
                        <div class="space-y-4">
                            @foreach($klachten->take(5) as $klacht)
                                <div class="flex items-center justify-between p-4 border border-border rounded-lg hover:bg-accent/50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                                                <span class="text-sm font-medium text-primary">#{{ $klacht->id }}</span>
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-foreground truncate">
                                                {{ $klacht->naam }}
                                            </p>
                                            <p class="text-sm text-muted-foreground truncate">
                                                {{ Str::limit($klacht->beschrijving, 60) }}
                                            </p>
                                            <div class="flex items-center mt-1 space-x-2">
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                    @switch($klacht->status)
                                                        @case('open')
                                                            bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400
                                                            @break
                                                        @case('in_behandeling')
                                                            bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400
                                                            @break
                                                        @case('gesloten')
                                                            bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400
                                                            @break
                                                        @default
                                                            bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400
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
                                                <span class="text-xs text-muted-foreground">
                                                    {{ $klacht->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <x-ui.button variant="ghost" size="sm" href="{{ route('admin.klacht.detail', $klacht->id) }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </x-ui.button>
                                        @if($klacht->latitude && $klacht->longitude)
                                            <x-ui.button variant="ghost" size="sm" href="{{ route('admin.kaart') }}?klacht={{ $klacht->id }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                            </x-ui.button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-foreground">Geen klachten</h3>
                            <p class="mt-1 text-sm text-muted-foreground">Er zijn nog geen klachten ingediend.</p>
                        </div>
                    @endif
                </x-slot>
            </x-ui.card>
        </div>

        <!-- Sidebar Content -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Quick Actions -->
            <x-ui.card>
                <x-slot name="cardHeader">
                    <h3 class="text-lg font-semibold text-foreground">Snelle Acties</h3>
                </x-slot>
                <x-slot name="cardContent">
                    <div class="space-y-3">
                        <x-ui.button class="w-full justify-start" variant="outline">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Nieuwe klacht toevoegen
                        </x-ui.button>
                        <x-ui.button class="w-full justify-start" variant="outline" href="{{ route('admin.kaart') }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            Kaartweergave openen
                        </x-ui.button>
                        <x-ui.button class="w-full justify-start" variant="outline">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Rapport genereren
                        </x-ui.button>
                    </div>
                </x-slot>
            </x-ui.card>

            <!-- Category Distribution -->
            <x-ui.card>
                <x-slot name="cardHeader">
                    <h3 class="text-lg font-semibold text-foreground">Categorieën</h3>
                </x-slot>
                <x-slot name="cardContent">
                    <div class="space-y-3">
                        @php
                            $categories = [
                                'straatverlichting' => ['name' => 'Straatverlichting', 'count' => 12, 'color' => 'bg-blue-500'],
                                'zwerfvuil' => ['name' => 'Zwerfvuil', 'count' => 8, 'color' => 'bg-red-500'],
                                'groenvoorziening' => ['name' => 'Groenvoorziening', 'count' => 15, 'color' => 'bg-green-500'],
                                'wegdek' => ['name' => 'Wegdek', 'count' => 6, 'color' => 'bg-yellow-500'],
                                'overig' => ['name' => 'Overig', 'count' => 4, 'color' => 'bg-gray-500']
                            ];
                        @endphp
                        @foreach($categories as $key => $category)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-3 h-3 rounded-full {{ $category['color'] }}"></div>
                                    <span class="text-sm font-medium text-foreground">{{ $category['name'] }}</span>
                                </div>
                                <span class="text-sm text-muted-foreground">{{ $category['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </x-slot>
            </x-ui.card>

            <!-- Recent Activity -->
            <x-ui.card>
                <x-slot name="cardHeader">
                    <h3 class="text-lg font-semibold text-foreground">Recente Activiteit</h3>
                </x-slot>
                <x-slot name="cardContent">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-foreground">Nieuwe klacht ingediend</p>
                                <p class="text-xs text-muted-foreground">2 minuten geleden</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-foreground">Klacht #123 opgelost</p>
                                <p class="text-xs text-muted-foreground">15 minuten geleden</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full mt-2"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-foreground">Status bijgewerkt voor klacht #124</p>
                                <p class="text-xs text-muted-foreground">1 uur geleden</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-foreground">Rapport gegenereerd</p>
                                <p class="text-xs text-muted-foreground">3 uur geleden</p>
                            </div>
                        </div>
                    </div>
                </x-slot>
            </x-ui.card>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <x-ui.card>
        <x-slot name="cardHeader">
            <h3 class="text-lg font-semibold text-foreground">Zoeken & Filteren</h3>
        </x-slot>
        <x-slot name="cardContent">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="space-y-4" id="filter-form">
                <div class="grid gap-4 md:grid-cols-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-foreground mb-2">
                            Zoeken
                        </label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-4 w-4 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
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
                    <div>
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
                    <div>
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
                </div>

                <!-- Filter Buttons -->
                <div class="flex gap-2">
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
            </form>
        </x-slot>
    </x-ui.card>

    <!-- GDPR/AVG Management -->
    <x-ui.card>
        <x-slot name="cardHeader">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-foreground">Gegevensbescherming (AVG/GDPR)</h3>
                    <p class="text-sm text-muted-foreground">Beheer verzoeken voor persoonlijke gegevens</p>
                </div>
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>
        </x-slot>
        <x-slot name="cardContent">
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Export Personal Data -->
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Persoonlijke gegevens exporteren</h4>
                        <p class="text-sm text-muted-foreground mb-4">Export alle gegevens van een specifiek e-mailadres (JSON formaat)</p>
                    </div>
                    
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
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Exporteren
                        </x-ui.button>
                    </form>
                </div>

                <!-- Delete Personal Data -->
                <div class="space-y-4 p-4 border border-destructive/20 rounded-lg bg-destructive/5">
                    <div>
                        <h4 class="font-medium text-destructive mb-2">Persoonlijke gegevens verwijderen</h4>
                        <p class="text-sm text-destructive/80 mb-4">Permanent verwijderen van alle gegevens van een e-mailadres</p>
                    </div>
                    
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
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" 
                                   id="confirm_deletion" 
                                   name="confirm_deletion" 
                                   required
                                   class="h-4 w-4 text-destructive focus:ring-destructive border-destructive/50 rounded">
                            <label for="confirm_deletion" class="text-sm text-destructive">
                                Ik bevestig dat ik alle gegevens permanent wil verwijderen
                            </label>
                        </div>
                        <x-ui.button type="submit" variant="destructive" class="w-full">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Permanent verwijderen
                        </x-ui.button>
                    </form>
                </div>
            </div>
        </x-slot>
    </x-ui.card>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search input debounce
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