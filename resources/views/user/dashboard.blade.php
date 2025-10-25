@extends('layouts.app')

@section('title', 'Mijn Klachten - Gemeente Klachtensysteem')
@section('meta-description', 'Bekijk en volg uw ingediende klachten')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-white">Mijn Klachten</h1>
                    <p class="text-gray-300 mt-1">Welkom, {{ Auth::user()->name }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-slate-700 text-gray-200 rounded-md hover:bg-slate-600 transition border border-slate-600">
                        Uitloggen
                    </button>
                </form>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-slate-900/50 border border-slate-700 rounded-lg p-4">
                    <div class="text-2xl font-bold text-white">{{ $statistics['total'] }}</div>
                    <div class="text-sm text-gray-300">Totaal</div>
                </div>
                <div class="bg-yellow-900/30 border border-yellow-600/50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-yellow-300">{{ $statistics['open'] }}</div>
                    <div class="text-sm text-yellow-400">Open</div>
                </div>
                <div class="bg-blue-900/30 border border-blue-600/50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-blue-300">{{ $statistics['in_behandeling'] }}</div>
                    <div class="text-sm text-blue-400">In behandeling</div>
                </div>
                <div class="bg-green-900/30 border border-green-600/50 rounded-lg p-4">
                    <div class="text-2xl font-bold text-green-300">{{ $statistics['gesloten'] }}</div>
                    <div class="text-sm text-green-400">Gesloten</div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-lg shadow-sm p-4 mb-6">
            <form method="GET" action="{{ route('user.dashboard') }}" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label for="status" class="block text-sm font-medium text-gray-300 mb-1">Status</label>
                    <select name="status" id="status" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-md focus:ring-2 focus:ring-blue-500">
                        <option value="">Alle statussen</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_behandeling" {{ request('status') == 'in_behandeling' ? 'selected' : '' }}>In behandeling</option>
                        <option value="opgelost" {{ request('status') == 'opgelost' ? 'selected' : '' }}>Opgelost</option>
                        <option value="gesloten" {{ request('status') == 'gesloten' ? 'selected' : '' }}>Gesloten</option>
                    </select>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label for="categorie" class="block text-sm font-medium text-gray-300 mb-1">Categorie</label>
                    <select name="categorie" id="categorie" class="w-full px-3 py-2 bg-slate-700 border border-slate-600 text-white rounded-md focus:ring-2 focus:ring-blue-500">
                        <option value="">Alle categorieën</option>
                        <option value="straatverlichting" {{ request('categorie') == 'straatverlichting' ? 'selected' : '' }}>Straatverlichting</option>
                        <option value="zwerfvuil" {{ request('categorie') == 'zwerfvuil' ? 'selected' : '' }}>Zwerfvuil</option>
                        <option value="groenvoorziening" {{ request('categorie') == 'groenvoorziening' ? 'selected' : '' }}>Groenvoorziening</option>
                        <option value="wegdek" {{ request('categorie') == 'wegdek' ? 'selected' : '' }}>Wegdek</option>
                        <option value="overig" {{ request('categorie') == 'overig' ? 'selected' : '' }}>Overig</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition">
                        Filteren
                    </button>
                </div>
            </form>
        </div>

        <!-- Complaints List -->
        @if($klachten->count() > 0)
            <div class="space-y-4">
                @foreach($klachten as $klacht)
                    <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-lg shadow-sm p-6 hover:shadow-md hover:border-slate-600 transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-semibold text-white">
                                        Klacht #{{ $klacht->id }}
                                    </h3>
                                    @php
                                        $statusColors = [
                                            'open' => 'bg-yellow-900/50 text-yellow-300 border border-yellow-600/50',
                                            'in_behandeling' => 'bg-blue-900/50 text-blue-300 border border-blue-600/50',
                                            'opgelost' => 'bg-green-900/50 text-green-300 border border-green-600/50',
                                            'gesloten' => 'bg-slate-700 text-gray-300 border border-slate-600'
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$klacht->status] ?? 'bg-slate-700 text-gray-300 border border-slate-600' }}">
                                        {{ $klacht->status_label }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-900/50 text-purple-300 border border-purple-600/50 capitalize">
                                        {{ str_replace('_', ' ', $klacht->categorie) }}
                                    </span>
                                </div>
                                
                                <p class="text-gray-300 mb-2">{{ Str::limit($klacht->beschrijving, 150) }}</p>
                                
                                <div class="flex items-center gap-4 text-sm text-gray-400">
                                    @if($klacht->adres)
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            {{ $klacht->adres }}
                                        </span>
                                    @endif
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $klacht->created_at->format('d-m-Y H:i') }}
                                    </span>
                                    @if($klacht->fotos->count() > 0)
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $klacht->fotos->count() }} foto's
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <a href="{{ route('user.klacht.show', $klacht->id) }}" 
                               class="ml-4 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition whitespace-nowrap">
                                Bekijken
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $klachten->links() }}
            </div>
        @else
            <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-lg shadow-sm p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-2 text-lg font-medium text-white">Geen klachten gevonden</h3>
                <p class="mt-1 text-gray-400">U heeft nog geen klachten ingediend.</p>
                <div class="mt-6">
                    <a href="{{ route('klacht.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-500 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Nieuwe klacht indienen
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
