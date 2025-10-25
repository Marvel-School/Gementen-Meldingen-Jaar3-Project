@extends('layouts.admin')

@section('title', 'Dashboard - Admin - Gemeente Klachtensysteem')
@section('meta-description', 'Beheerders dashboard voor het Gemeente Klachtensysteem')

@push('styles')
<style>
    /* Modern gradient background - DARK MODE */
    .dashboard-bg {
        background: linear-gradient(135deg, hsl(220 13% 9%) 0%, hsl(220 13% 13%) 100%);
        min-height: 100vh;
    }
    
    /* Animated stat cards with glassmorphism - DARK MODE */
    .stat-card {
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: hsl(var(--card) / 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid hsl(var(--border) / 0.5);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, hsl(var(--muted) / 0.4), transparent);
        transition: left 0.5s;
    }
    
    .stat-card:hover::before {
        left: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px hsl(var(--primary) / 0.3);
        border-color: hsl(var(--primary) / 0.5);
    }
    
    /* Animated icon containers */
    .stat-icon {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(5deg);
    }
    
    /* Number ticker animation */
    .stat-number {
        font-variant-numeric: tabular-nums;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-number {
        color: hsl(var(--primary-light));
        transform: scale(1.05);
    }
    
    /* Gradient text - DARK MODE */
    .gradient-text {
        background: linear-gradient(135deg, hsl(var(--primary-light)) 0%, hsl(var(--primary)) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Animated border beam effect */
    @keyframes border-beam {
        0% {
            offset-distance: 0%;
        }
        100% {
            offset-distance: 100%;
        }
    }
    
    .border-beam {
        position: relative;
        overflow: hidden;
    }
    
    .border-beam::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: inherit;
        padding: 2px;
        background: linear-gradient(90deg, transparent, hsl(var(--gemeente-blue)), transparent);
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: border-beam 3s linear infinite;
    }
    
    /* Modern card styling - DARK MODE */
    .modern-card {
        background: linear-gradient(135deg, hsl(var(--card)) 0%, hsl(var(--card-dark)) 100%);
        border: 1px solid hsl(var(--border));
        box-shadow: 0 10px 30px hsl(0 0% 0% / 0.5);
    }
    
    /* Smooth table row hover */
    .table-row-hover {
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
    }
    
    .table-row-hover:hover {
        background: linear-gradient(90deg, hsl(var(--gemeente-blue) / 0.03) 0%, hsl(var(--gemeente-blue-light) / 0.05) 100%);
        box-shadow: inset 4px 0 0 0 hsl(var(--gemeente-blue) / 0.3);
    }
    
    /* Pulse animation for live indicator */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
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
        background-color: hsl(var(--info) / 0.2);
        color: hsl(var(--info));
    }
    
    .status-in_behandeling {
        background-color: hsl(var(--warning) / 0.2);
        color: hsl(var(--warning-foreground));
    }
    
    .status-gesloten {
        background-color: hsl(var(--success) / 0.2);
        color: hsl(var(--success));
    }
    
    .priority-hoog {
        color: hsl(var(--destructive));
    }
    
    .priority-normaal {
        color: hsl(var(--success));
    }
    
    .priority-laag {
        color: hsl(var(--muted-foreground));
    }
    
    .search-filters {
        background: hsl(var(--background));
        border-radius: 0.5rem;
        box-shadow: 0 1px 3px hsl(0 0% 0% / 0.1);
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
            border: 1px solid hsl(var(--border));
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background: hsl(var(--background));
        }
        .mobile-table td {
            border: none;
            padding: 0.25rem 0;
        }
        .mobile-table td:before {
            content: attr(data-label) ": ";
            font-weight: 600;
            color: hsl(var(--muted-foreground));
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-bg p-6" data-admin-dashboard>
    <!-- Modern Page Header -->
    <div class="mb-10">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-5xl font-black text-white mb-2 tracking-tight">
                    Dashboard
                    <span class="inline-block w-3 h-3 bg-blue-500 rounded-full ml-2 animate-pulse"></span>
                </h1>
                <p class="text-lg text-gray-300 font-medium">Realtime overzicht van alle klachten en statistieken</p>
            </div>
            <div class="hidden lg:flex items-center space-x-3">
                <div class="px-4 py-2 bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-xl shadow-sm">
                    <p class="text-xs text-gray-400 font-medium">Laatste update</p>
                    <p class="text-sm font-bold text-white">{{ now()->format('H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards with Modern Design -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Complaints -->
        <x-ui.card variant="elevated" class="stat-card border-beam group">
            <div class="flex flex-col p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Totaal</p>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black stat-number gradient-text mb-1">{{ $statistics['total'] ?? 0 }}</p>
                    <p class="text-sm text-gray-300 font-medium">Alle klachten</p>
                </div>
            </div>
        </x-ui.card>

        <!-- New Complaints -->
        <x-ui.card variant="elevated" class="stat-card group">
            <div class="flex flex-col p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon w-14 h-14 bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">Nieuw</p>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black stat-number text-red-400 mb-1">{{ $statistics['nieuw'] ?? 0 }}</p>
                    <p class="text-sm text-gray-300 font-medium">Nieuwe meldingen</p>
                </div>
            </div>
        </x-ui.card>

        <!-- In Progress -->
        <x-ui.card variant="elevated" class="stat-card group">
            <div class="flex flex-col p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Actief</p>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black stat-number text-amber-400 mb-1">{{ $statistics['in_behandeling'] ?? 0 }}</p>
                    <p class="text-sm text-gray-300 font-medium">In behandeling</p>
                </div>
            </div>
        </x-ui.card>

        <!-- Resolved -->
        <x-ui.card variant="elevated" class="stat-card group">
            <div class="flex flex-col p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="stat-icon w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Klaar</p>
                    </div>
                </div>
                <div>
                    <p class="text-4xl font-black stat-number text-emerald-400 mb-1">{{ $statistics['opgelost'] ?? 0 }}</p>
                    <p class="text-sm text-gray-300 font-medium">Opgelost</p>
                </div>
            </div>
        </x-ui.card>
    </div>

    <!-- Data Subject Rights Management (GDPR/AVG) - Modern Design -->
    <div class="mb-8 modern-card rounded-2xl p-8 relative overflow-hidden">
        <!-- Decorative background pattern -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-blue-500/10 to-purple-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Gegevensbescherming</h2>
                        <p class="text-sm text-gray-300 font-medium">AVG/GDPR compliance tools</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 px-3 py-1.5 bg-blue-900/50 border border-blue-600/50 rounded-lg">
                    <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                    <span class="text-xs font-semibold text-blue-300">Beveiligd</span>
                </div>
            </div>
        
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Export Personal Data - Modern Card -->
                <div class="bg-gradient-to-br from-slate-800 to-blue-900/30 border border-blue-600/30 rounded-xl p-6 hover:border-blue-500/50 transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/20">
                    <div class="flex items-start space-x-3 mb-4">
                        <div class="w-10 h-10 bg-blue-600/50 border border-blue-500/50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-1">Gegevens Exporteren</h3>
                            <p class="text-sm text-gray-300">Download alle data in JSON formaat</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.personal-data.export') }}" method="GET" class="space-y-4">
                        <div>
                            <label for="export_email" class="block text-sm font-semibold text-gray-300 mb-2">E-mailadres</label>
                            <input 
                                type="email" 
                                id="export_email" 
                                name="email" 
                                required
                                placeholder="gebruiker@example.com"
                                class="w-full px-4 py-2.5 bg-slate-900 border-2 border-slate-700 focus:border-blue-500 rounded-lg transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                            />
                        </div>
                        <button type="submit" class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 text-white font-semibold rounded-lg transition-all inline-flex items-center justify-center">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                            </svg>
                            Exporteren
                        </button>
                    </form>
                </div>

                <!-- Delete Personal Data - Modern Warning Card -->
                <div class="bg-gradient-to-br from-slate-800 to-red-900/30 border-2 border-red-600/50 rounded-xl p-6 hover:border-red-500/70 transition-all duration-300 hover:shadow-lg hover:shadow-red-500/20">
                    <div class="flex items-start space-x-3 mb-4">
                        <div class="w-10 h-10 bg-red-600/50 border border-red-500/50 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-1">Gegevens Verwijderen</h3>
                            <p class="text-sm text-red-300">Permanent en onomkeerbaar</p>
                        </div>
                    </div>
                    
                    <form id="delete-personal-data-form" class="space-y-4">
                        <div>
                            <label for="delete_email" class="block text-sm font-semibold text-gray-300 mb-2">E-mailadres</label>
                            <input 
                                type="email" 
                                id="delete_email" 
                                name="email" 
                                required
                                placeholder="gebruiker@example.com"
                                class="w-full px-4 py-2.5 bg-slate-900 border-2 border-red-600/50 focus:border-red-500 rounded-lg transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-red-500/20"
                            />
                        </div>
                        <div class="flex items-start space-x-2 p-3 bg-red-50 rounded-lg border border-red-200">
                            <input type="checkbox" 
                                   id="confirm_deletion" 
                                   name="confirm_deletion" 
                                   required
                                   class="mt-0.5 h-4 w-4 text-red-600 focus:ring-red-500 border-red-300 rounded">
                            <label for="confirm_deletion" class="text-xs text-red-900 font-medium leading-tight">
                                Ik bevestig dat ik alle gegevens permanent wil verwijderen. Deze actie kan niet ongedaan worden gemaakt.
                            </label>
                        </div>
                        <button type="submit" class="w-full px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 shadow-lg shadow-red-500/30 text-white font-semibold rounded-lg transition-all inline-flex items-center justify-center">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Permanent Verwijderen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Search and Filter Section -->
    <div class="modern-card rounded-2xl p-6 mb-6">
        <div class="flex items-center space-x-3 mb-6">
            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/30">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Zoeken & Filteren</h2>
                <p class="text-sm text-gray-600">Vind snel wat je zoekt</p>
            </div>
        </div>
        
        <form method="GET" action="{{ route('admin.dashboard') }}#results" class="space-y-4" id="filter-form">
            <div class="flex flex-col lg:flex-row lg:items-end lg:space-x-4 space-y-4 lg:space-y-0">
                <!-- Search with modern styling -->
                <div class="flex-1">
                    <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
                        🔍 Zoeken
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-10">
                            <svg class="h-5 w-5 text-gray-400 group-focus-within:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            id="search" 
                            name="search" 
                            value="{{ request('search') }}"
                            class="w-full pl-12 h-12 bg-slate-900 border-2 border-slate-700 focus:border-blue-500 rounded-xl transition-all text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                            placeholder="Zoek op beschrijving, naam, email of adres..."
                        />
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="lg:w-56">
                    <label for="status" class="block text-sm font-semibold text-gray-300 mb-2">
                        📊 Status
                    </label>
                    <select 
                        id="status" 
                        name="status" 
                        class="w-full h-12 px-4 bg-slate-900 border-2 border-slate-700 focus:border-blue-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="">Alle statussen</option>
                        <option value="nieuw" {{ request('status') == 'nieuw' ? 'selected' : '' }}>🔴 Nieuw</option>
                        <option value="in_behandeling" {{ request('status') == 'in_behandeling' ? 'selected' : '' }}>🟡 In behandeling</option>
                        <option value="opgelost" {{ request('status') == 'opgelost' ? 'selected' : '' }}>🟢 Opgelost</option>
                        <option value="gesloten" {{ request('status') == 'gesloten' ? 'selected' : '' }}>⚫ Gesloten</option>
                    </select>
                </div>

                <!-- Category Filter -->
                <div class="lg:w-56">
                    <label for="categorie" class="block text-sm font-semibold text-gray-300 mb-2">
                        🏷️ Categorie
                    </label>
                    <select 
                        id="categorie" 
                        name="categorie" 
                        class="w-full h-12 px-4 bg-slate-900 border-2 border-slate-700 focus:border-blue-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    >
                        <option value="">Alle categorieën</option>
                        <option value="straatverlichting" {{ request('categorie') == 'straatverlichting' ? 'selected' : '' }}>💡 Straatverlichting</option>
                        <option value="zwerfvuil" {{ request('categorie') == 'zwerfvuil' ? 'selected' : '' }}>🗑️ Zwerfvuil</option>
                        <option value="groenvoorziening" {{ request('categorie') == 'groenvoorziening' ? 'selected' : '' }}>🌳 Groenvoorziening</option>
                        <option value="wegdek" {{ request('categorie') == 'wegdek' ? 'selected' : '' }}>🛣️ Wegdek</option>
                        <option value="overig" {{ request('categorie') == 'overig' ? 'selected' : '' }}>📋 Overig</option>
                    </select>
                </div>

                <!-- Filter Buttons with modern styling -->
                <div class="flex space-x-3">
                    <button type="submit" class="h-12 px-6 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/30 text-white font-semibold rounded-lg transition-all inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Zoeken
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="h-12 px-6 border-2 border-gray-300 bg-white hover:bg-gray-50 text-gray-900 font-semibold rounded-lg transition-all inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Recent Complaints Table - Modern Design -->
    <div id="results" class="modern-card rounded-2xl overflow-hidden scroll-mt-6">
        <!-- Modern Table Header -->
        <div class="p-6 bg-gradient-to-r from-gray-50 to-blue-50/30 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-green-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Recente Klachten
                        </h2>
                        @if(isset($klachten) && $klachten->total() > 0)
                            <p class="text-sm text-gray-600 font-medium">
                                {{ $klachten->total() }} {{ $klachten->total() == 1 ? 'klacht' : 'klachten' }} gevonden
                            </p>
                        @endif
                    </div>
                </div>
                <div class="mt-4 sm:mt-0 flex space-x-3">
                    <a href="{{ route('admin.kaart') }}" class="inline-flex items-center px-4 py-2 border-2 border-gray-300 rounded-lg bg-white text-gray-900 font-semibold hover:bg-gray-50 hover:border-blue-500 hover:shadow-lg transition-all">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                        Kaartweergave
                    </a>
                </div>
            </div>
        </div>

        @if(isset($klachten) && $klachten->count() > 0)
            <div class="overflow-x-auto">
                <x-ui.table 
                    id="complaints-table"
                    responsive="true"
                    sortable="true"
                    class="mobile-table"
                >
                <x-slot name="header">
                    <tr>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            ID
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            Klacht
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            Categorie
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            Datum
                        </th>
                        <th scope="col" class="h-12 px-4 text-left align-middle font-bold text-gray-700 uppercase text-xs tracking-wider">
                            Acties
                        </th>
                    </tr>
                </x-slot>
                
                <x-slot name="body">
                    @foreach($klachten as $klacht)
                        <tr class="border-b border-gray-100 table-row-hover group">
                            <td class="p-4 align-middle" data-label="ID">
                                <span class="inline-flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 text-white font-bold rounded-lg shadow-sm group-hover:shadow-md group-hover:scale-105 transition-all">
                                    {{ $klacht->id }}
                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Klacht">
                                <div class="max-w-xs">
                                    <p class="text-sm font-bold text-gray-900 truncate">
                                        {{ $klacht->naam }}
                                    </p>
                                    <p class="text-sm text-gray-700 truncate font-medium">
                                        {{ Str::limit($klacht->beschrijving, 50) }}
                                    </p>
                                    @if($klacht->adres)
                                        <p class="text-xs text-gray-600 truncate font-medium">
                                            📍 {{ Str::limit($klacht->adres, 30) }}
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 align-middle" data-label="Status">
                                <span class="inline-flex items-center rounded-xl px-3 py-1.5 text-xs font-bold shadow-sm
                                    @switch($klacht->status)
                                        @case('open')
                                            bg-gradient-to-r from-red-500 to-pink-600 text-white
                                            @break
                                        @case('in_behandeling')
                                            bg-gradient-to-r from-amber-500 to-orange-600 text-white
                                            @break
                                        @case('gesloten')
                                            bg-gradient-to-r from-emerald-500 to-green-600 text-white
                                            @break
                                        @default
                                            bg-gradient-to-r from-gray-500 to-gray-600 text-white
                                    @endswitch
                                ">
                                    @switch($klacht->status)
                                        @case('open')
                                            🔴 Nieuw
                                            @break
                                        @case('in_behandeling')
                                            🟡 In Behandeling
                                            @break
                                        @case('gesloten')
                                            🟢 Gesloten
                                            @break
                                        @default
                                            {{ ucfirst(str_replace('_', ' ', $klacht->status)) }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Categorie">
                                <span class="text-sm font-semibold text-gray-900">
                                    @switch($klacht->categorie)
                                        @case('straatverlichting')
                                            💡 Straatverlichting
                                            @break
                                        @case('zwerfvuil')
                                            🗑️ Zwerfvuil
                                            @break
                                        @case('groenvoorziening')
                                            🌳 Groenvoorziening
                                            @break
                                        @case('wegdek')
                                            🛣️ Wegdek
                                            @break
                                        @case('overig')
                                            📋 Overig
                                            @break
                                        @default
                                            {{ ucfirst($klacht->categorie) }}
                                    @endswitch
                                </span>
                            </td>
                            <td class="p-4 align-middle" data-label="Datum">
                                <span class="text-sm font-semibold text-gray-900">
                                    {{ $klacht->created_at->format('d-m-Y H:i') }}
                                </span>
                            </td>
                            <td class="p-4 align-middle [&:has([role=checkbox])]:pr-0" data-label="Acties">
                                <div class="flex space-x-2">
                                    <x-ui.button 
                                        variant="ghost" 
                                        size="sm"
                                        href="{{ route('admin.klacht.show', $klacht->id) }}"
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
            </div>

            <!-- Pagination -->
            @if($klachten->hasPages())
                <div class="px-6 py-4 border-t border-border">
                    {{ $klachten->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-lg font-bold text-gray-900">Geen klachten gevonden</h3>
                <p class="mt-1 text-sm font-medium text-gray-700">
                    @if(request()->hasAny(['search', 'status', 'categorie']))
                        Probeer uw zoekcriteria aan te passen.
                    @else
                        Er zijn nog geen klachten ingediend.
                    @endif
                </p>
            </div>
        @endif
    </div>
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
                        const form = document.getElementById('filter-form');
                        // Ensure the form action includes the #results anchor
                        if (!form.action.includes('#results')) {
                            form.action = form.action + '#results';
                        }
                        form.submit();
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