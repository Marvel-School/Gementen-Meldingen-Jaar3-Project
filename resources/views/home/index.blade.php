@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <div class="bg-gemeente-blauw text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold sm:text-5xl md:text-6xl">
                    Gemeente Klachtensysteem
                </h1>
                <p class="mt-6 text-xl sm:text-2xl max-w-3xl mx-auto">
                    Meld eenvoudig problemen in uw omgeving. Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
                </p>
                <div class="mt-10">
                    <a href="{{ route('klacht.create') }}" 
                       class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-medium rounded-md text-gemeente-blauw bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white transition-colors duration-200">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Meld een probleem
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                Hoe werkt het?
            </h2>
            <p class="mt-4 text-xl text-gray-600 max-w-3xl mx-auto">
                In drie eenvoudige stappen kunt u een klacht indienen over problemen in uw omgeving.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gemeente-blauw text-white rounded-full text-2xl font-bold">
                    1
                </div>
                <h3 class="mt-6 text-xl font-semibold text-gray-900">Beschrijf het probleem</h3>
                <p class="mt-4 text-gray-600">
                    Vertel ons wat er aan de hand is. Voeg eventueel foto's toe om het probleem te verduidelijken.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gemeente-blauw text-white rounded-full text-2xl font-bold">
                    2
                </div>
                <h3 class="mt-6 text-xl font-semibold text-gray-900">Geef de locatie aan</h3>
                <p class="mt-4 text-gray-600">
                    Deel uw locatie automatisch of voer handmatig het adres in waar het probleem zich bevindt.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gemeente-blauw text-white rounded-full text-2xl font-bold">
                    3
                </div>
                <h3 class="mt-6 text-xl font-semibold text-gray-900">Wij nemen actie</h3>
                <p class="mt-4 text-gray-600">
                    Uw klacht wordt doorgestuurd naar de juiste afdeling en wij zorgen voor een passende oplossing.
                </p>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                    Wat kunt u melden?
                </h2>
                <p class="mt-4 text-xl text-gray-600">
                    Wij behandelen verschillende soorten klachten over de openbare ruimte.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <div class="bg-gray-50 rounded-lg p-6 text-center hover:bg-gray-100 transition-colors">
                    <div class="text-4xl mb-4">💡</div>
                    <h3 class="font-semibold text-gray-900">Straatverlichting</h3>
                    <p class="text-sm text-gray-600 mt-2">Kapotte lampen, donkere plekken</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:bg-gray-100 transition-colors">
                    <div class="text-4xl mb-4">🗑️</div>
                    <h3 class="font-semibold text-gray-900">Zwerfvuil</h3>
                    <p class="text-sm text-gray-600 mt-2">Afval op straat, volle prullenbakken</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:bg-gray-100 transition-colors">
                    <div class="text-4xl mb-4">🌳</div>
                    <h3 class="font-semibold text-gray-900">Groenvoorziening</h3>
                    <p class="text-sm text-gray-600 mt-2">Kapotte bomen, onkruid</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:bg-gray-100 transition-colors">
                    <div class="text-4xl mb-4">🛣️</div>
                    <h3 class="font-semibold text-gray-900">Wegdek</h3>
                    <p class="text-sm text-gray-600 mt-2">Gaten in de weg, kapotte stoepen</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center hover:bg-gray-100 transition-colors">
                    <div class="text-4xl mb-4">❓</div>
                    <h3 class="font-semibold text-gray-900">Overig</h3>
                    <p class="text-sm text-gray-600 mt-2">Andere problemen in de openbare ruimte</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gemeente-blauw">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-white sm:text-4xl">
                    Klaar om een probleem te melden?
                </h2>
                <p class="mt-4 text-xl text-blue-100">
                    Het duurt slechts een paar minuten om uw klacht in te dienen.
                </p>
                <div class="mt-8">
                    <a href="{{ route('klacht.create') }}" 
                       class="inline-flex items-center px-8 py-4 border border-transparent text-lg font-medium rounded-md text-gemeente-blauw bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white transition-colors duration-200">
                        Meld een probleem
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection