@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-background">
    <!-- Enhanced Hero Section -->
    <div class="hero-enhanced">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="text-center">
                <h1 class="text-4xl font-bold sm:text-5xl md:text-6xl lg:text-7xl tracking-tight">
                    Gemeente Klachtensysteem
                </h1>
                <p class="mt-8 text-xl sm:text-2xl max-w-4xl mx-auto text-primary-foreground/95 leading-relaxed">
                    Meld eenvoudig problemen in uw omgeving. Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
                </p>
                <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('klacht.create') }}" class="btn-enhanced btn-secondary-enhanced text-lg px-10 py-4 shadow-medium">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Meld een probleem
                    </a>
                    <a href="#info" class="btn-enhanced btn-ghost-enhanced text-lg px-8 py-4 text-primary-foreground/80 hover:text-primary-foreground">
                        Meer informatie
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Information Section -->
    <div id="info" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-foreground sm:text-4xl lg:text-5xl tracking-tight">
                Hoe werkt het?
            </h2>
            <p class="mt-6 text-xl text-muted-foreground max-w-4xl mx-auto leading-relaxed">
                In drie eenvoudige stappen kunt u een klacht indienen over problemen in uw omgeving.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Step 1 -->
            <div class="card-enhanced card-interactive text-center p-8">
                <div class="flex items-center justify-center w-20 h-20 mx-auto bg-gradient-to-br from-primary-500 to-primary-600 text-primary-foreground rounded-2xl text-2xl font-bold mb-8 shadow-soft">
                    1
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-6">Beschrijf het probleem</h3>
                <p class="text-muted-foreground leading-relaxed">
                    Vertel ons wat er aan de hand is. Voeg eventueel foto's toe om het probleem te verduidelijken.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="card-enhanced card-interactive text-center p-8">
                <div class="flex items-center justify-center w-20 h-20 mx-auto bg-gradient-to-br from-secondary-500 to-secondary-600 text-primary-foreground rounded-2xl text-2xl font-bold mb-8 shadow-soft">
                    2
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-6">Geef de locatie aan</h3>
                <p class="text-muted-foreground leading-relaxed">
                    Deel uw locatie automatisch of voer handmatig het adres in waar het probleem zich bevindt.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="card-enhanced card-interactive text-center p-8">
                <div class="flex items-center justify-center w-20 h-20 mx-auto bg-gradient-to-br from-success-500 to-success-600 text-primary-foreground rounded-2xl text-2xl font-bold mb-8 shadow-soft">
                    3
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-6">Wij nemen actie</h3>
                <p class="text-muted-foreground leading-relaxed">
                    Uw klacht wordt doorgestuurd naar de juiste afdeling en wij zorgen voor een passende oplossing.
                </p>
            </div>
        </div>
    </div>

    <!-- Enhanced Categories Section -->
    <div class="bg-gradient-to-b from-background to-surface-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-foreground sm:text-4xl lg:text-5xl tracking-tight">
                    Wat kunt u melden?
                </h2>
                <p class="mt-6 text-xl text-muted-foreground max-w-3xl mx-auto leading-relaxed">
                    Wij behandelen verschillende soorten klachten over de openbare ruimte.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 lg:gap-8">
                <div class="card-enhanced card-interactive p-8 text-center group cursor-pointer">
                    <div class="text-5xl mb-6 group-hover:scale-110 transition-transform duration-300">💡</div>
                    <h3 class="font-semibold text-foreground text-lg mb-3">Straatverlichting</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Kapotte lampen, donkere plekken</p>
                </div>

                <div class="card-enhanced card-interactive p-8 text-center group cursor-pointer">
                    <div class="text-5xl mb-6 group-hover:scale-110 transition-transform duration-300">🗑️</div>
                    <h3 class="font-semibold text-foreground text-lg mb-3">Zwerfvuil</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Afval op straat, volle prullenbakken</p>
                </div>

                <div class="card-enhanced card-interactive p-8 text-center group cursor-pointer">
                    <div class="text-5xl mb-6 group-hover:scale-110 transition-transform duration-300">🌳</div>
                    <h3 class="font-semibold text-foreground text-lg mb-3">Groenvoorziening</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Kapotte bomen, onkruid</p>
                </div>

                <div class="card-enhanced card-interactive p-8 text-center group cursor-pointer">
                    <div class="text-5xl mb-6 group-hover:scale-110 transition-transform duration-300">🛣️</div>
                    <h3 class="font-semibold text-foreground text-lg mb-3">Wegdek</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Gaten in de weg, kapotte stoepen</p>
                </div>

                <div class="card-enhanced card-interactive p-8 text-center group cursor-pointer">
                    <div class="text-5xl mb-6 group-hover:scale-110 transition-transform duration-300">❓</div>
                    <h3 class="font-semibold text-foreground text-lg mb-3">Overig</h3>
                    <p class="text-sm text-muted-foreground leading-relaxed">Andere problemen in de openbare ruimte</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced CTA Section -->
    <div class="hero-enhanced">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-primary-foreground sm:text-4xl lg:text-5xl tracking-tight">
                    Klaar om een probleem te melden?
                </h2>
                <p class="mt-6 text-xl text-primary-foreground/95 max-w-3xl mx-auto leading-relaxed">
                    Het duurt slechts een paar minuten om uw klacht in te dienen.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('klacht.create') }}" class="btn-enhanced btn-secondary-enhanced text-lg px-10 py-4 shadow-medium">
                        Meld een probleem
                        <svg class="ml-3 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    <a href="{{ route('privacy') }}" class="btn-enhanced btn-ghost-enhanced text-lg px-8 py-4 text-primary-foreground/80 hover:text-primary-foreground">
                        Privacy informatie
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection