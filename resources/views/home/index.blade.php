@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<!-- Modern Hero Section with Unique Gradient -->
<div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800">
    <!-- Decorative elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="text-center">
            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-8 border border-white/30">
                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                24/7 Beschikbaar
            </div>
            
            <!-- Main Heading -->
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white mb-6 tracking-tight">
                Meld Problemen
                <span class="block text-cyan-400">
                    In Uw Omgeving
                </span>
            </h1>
            
            <p class="mt-6 text-xl sm:text-2xl text-blue-100 max-w-3xl mx-auto font-medium leading-relaxed">
                Eenvoudig, snel en effectief. Uw klacht bij de juiste personen in slechts 2 minuten.
            </p>
            
            <!-- CTA Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('klacht.create') }}" 
                   class="pulse-button group relative inline-flex items-center px-8 py-4 bg-white text-blue-700 text-lg font-bold rounded-xl hover:bg-blue-50 transition-all shadow-2xl hover:shadow-white/50">
                    <svg class="w-6 h-6 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Meld Nu
                    <span class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
                </a>
                
                <a href="#hoe-werkt-het" 
                   class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white text-lg font-semibold rounded-xl hover:bg-white/20 transition-all border-2 border-white/30">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Hoe werkt het?
                </a>
            </div>
            
            <!-- Stats -->
            <div class="mt-16 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-4xl font-black text-white">1.2K+</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Opgeloste Klachten</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-black text-white">24u</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Gemiddelde Reactietijd</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-black text-white">98%</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Tevredenheid</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div id="hoe-werkt-het" class="bg-gradient-to-b from-gray-50 to-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-bold mb-4">
                SIMPEL & SNEL
            </span>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                Hoe Werkt Het?
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                In drie eenvoudige stappen lost u problemen op
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Step 1 -->
            <div class="feature-card relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl border-2 border-gray-100">
                <div class="absolute -top-6 left-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-xl flex items-center justify-center text-2xl font-black shadow-lg">
                        1
                    </div>
                </div>
                <div class="mt-8">
                    <div class="text-6xl mb-4 float-animation">📝</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Beschrijf Het Probleem</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Vertel ons wat er aan de hand is. Voeg foto's toe voor meer duidelijkheid.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="feature-card relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl border-2 border-gray-100">
                <div class="absolute -top-6 left-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-700 text-white rounded-xl flex items-center justify-center text-2xl font-black shadow-lg">
                        2
                    </div>
                </div>
                <div class="mt-8">
                    <div class="text-6xl mb-4 float-animation" style="animation-delay: 1s;">📍</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Geef De Locatie Aan</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Deel automatisch uw locatie of voer het adres handmatig in.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="feature-card relative bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl border-2 border-gray-100">
                <div class="absolute -top-6 left-8">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-700 text-white rounded-xl flex items-center justify-center text-2xl font-black shadow-lg">
                        3
                    </div>
                </div>
                <div class="mt-8">
                    <div class="text-6xl mb-4 float-animation" style="animation-delay: 2s;">✅</div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Wij Nemen Actie</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Uw klacht wordt direct doorgestuurd naar de juiste afdeling.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Bento Grid -->
<div class="bg-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm font-bold mb-4">
                CATEGORIEËN
            </span>
            <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                Wat Kunt U Melden?
            </h2>
            <p class="text-xl text-gray-600">
                Verschillende soorten klachten over de openbare ruimte
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="group bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6 hover:from-yellow-100 hover:to-yellow-200 transition-all cursor-pointer border-2 border-yellow-200 hover:border-yellow-400 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">💡</div>
                <h3 class="font-bold text-gray-900 text-lg">Straatverlichting</h3>
                <p class="text-sm text-gray-600 mt-2">Kapotte lampen</p>
            </div>

            <div class="group bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 hover:from-green-100 hover:to-green-200 transition-all cursor-pointer border-2 border-green-200 hover:border-green-400 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🗑️</div>
                <h3 class="font-bold text-gray-900 text-lg">Zwerfvuil</h3>
                <p class="text-sm text-gray-600 mt-2">Afval dumping</p>
            </div>

            <div class="group bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-2xl p-6 hover:from-emerald-100 hover:to-emerald-200 transition-all cursor-pointer border-2 border-emerald-200 hover:border-emerald-400 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🌳</div>
                <h3 class="font-bold text-gray-900 text-lg">Groenvoorziening</h3>
                <p class="text-sm text-gray-600 mt-2">Onderhoud groen</p>
            </div>

            <div class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-6 hover:from-gray-100 hover:to-gray-200 transition-all cursor-pointer border-2 border-gray-200 hover:border-gray-400 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🛣️</div>
                <h3 class="font-bold text-gray-900 text-lg">Wegdek</h3>
                <p class="text-sm text-gray-600 mt-2">Gaten, scheuren</p>
            </div>

            <div class="group bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 hover:from-blue-100 hover:to-blue-200 transition-all cursor-pointer border-2 border-blue-200 hover:border-blue-400 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">📋</div>
                <h3 class="font-bold text-gray-900 text-lg">Overig</h3>
                <p class="text-sm text-gray-600 mt-2">Andere problemen</p>
            </div>
        </div>
    </div>
</div>

<!-- Final CTA Section -->
<div class="bg-gradient-to-r from-slate-800 via-blue-900 to-slate-800 py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-black text-white mb-6">
            Klaar Om Te Beginnen?
        </h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
            Meld uw probleem nu en help uw omgeving schoner en veiliger te maken.
        </p>
        <a href="{{ route('klacht.create') }}" 
           class="inline-flex items-center px-10 py-5 bg-white text-blue-700 text-xl font-bold rounded-2xl hover:bg-blue-50 transition-all shadow-2xl hover:shadow-white/50 hover:scale-105">
            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Start Nu Gratis
        </a>
    </div>
</div>
@endsection
