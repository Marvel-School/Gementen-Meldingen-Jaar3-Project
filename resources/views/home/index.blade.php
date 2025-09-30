@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-background">
    <!-- Hero Section -->
    <div class="bg-primary text-primary-foreground">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h1 class="text-4xl font-bold sm:text-5xl md:text-6xl">
                    Gemeente Klachtensysteem
                </h1>
                <p class="mt-6 text-xl sm:text-2xl max-w-3xl mx-auto text-primary-foreground/90">
                    Meld eenvoudig problemen in uw omgeving. Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
                </p>
                <div class="mt-10">
                    <x-ui.button 
                        href="{{ route('klacht.create') }}"
                        size="lg"
                        variant="secondary"
                        class="text-lg px-8 py-4"
                    >
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Meld een probleem
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-foreground sm:text-4xl">
                Hoe werkt het?
            </h2>
            <p class="mt-4 text-xl text-muted-foreground max-w-3xl mx-auto">
                In drie eenvoudige stappen kunt u een klacht indienen over problemen in uw omgeving.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <x-ui.card class="text-center p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-primary text-primary-foreground rounded-full text-2xl font-bold mb-6">
                    1
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-4">Beschrijf het probleem</h3>
                <p class="text-muted-foreground">
                    Vertel ons wat er aan de hand is. Voeg eventueel foto's toe om het probleem te verduidelijken.
                </p>
            </x-ui.card>

            <!-- Step 2 -->
            <x-ui.card class="text-center p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-primary text-primary-foreground rounded-full text-2xl font-bold mb-6">
                    2
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-4">Geef de locatie aan</h3>
                <p class="text-muted-foreground">
                    Deel uw locatie automatisch of voer handmatig het adres in waar het probleem zich bevindt.
                </p>
            </x-ui.card>

            <!-- Step 3 -->
            <x-ui.card class="text-center p-6">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-primary text-primary-foreground rounded-full text-2xl font-bold mb-6">
                    3
                </div>
                <h3 class="text-xl font-semibold text-foreground mb-4">Wij nemen actie</h3>
                <p class="text-muted-foreground">
                    Uw klacht wordt doorgestuurd naar de juiste afdeling en wij zorgen voor een passende oplossing.
                </p>
            </x-ui.card>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="bg-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-foreground sm:text-4xl">
                    Wat kunt u melden?
                </h2>
                <p class="mt-4 text-xl text-muted-foreground">
                    Wij behandelen verschillende soorten klachten over de openbare ruimte.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <x-ui.card variant="outlined" class="p-6 text-center hover:bg-accent transition-colors cursor-pointer">
                    <div class="text-4xl mb-4">💡</div>
                    <h3 class="font-semibold text-foreground">Straatverlichting</h3>
                    <p class="text-sm text-muted-foreground mt-2">Kapotte lampen, donkere plekken</p>
                </x-ui.card>

                <x-ui.card variant="outlined" class="p-6 text-center hover:bg-accent transition-colors cursor-pointer">
                    <div class="text-4xl mb-4">🗑️</div>
                    <h3 class="font-semibold text-foreground">Zwerfvuil</h3>
                    <p class="text-sm text-muted-foreground mt-2">Afval op straat, volle prullenbakken</p>
                </x-ui.card>

                <x-ui.card variant="outlined" class="p-6 text-center hover:bg-accent transition-colors cursor-pointer">
                    <div class="text-4xl mb-4">🌳</div>
                    <h3 class="font-semibold text-foreground">Groenvoorziening</h3>
                    <p class="text-sm text-muted-foreground mt-2">Kapotte bomen, onkruid</p>
                </x-ui.card>

                <x-ui.card variant="outlined" class="p-6 text-center hover:bg-accent transition-colors cursor-pointer">
                    <div class="text-4xl mb-4">🛣️</div>
                    <h3 class="font-semibold text-foreground">Wegdek</h3>
                    <p class="text-sm text-muted-foreground mt-2">Gaten in de weg, kapotte stoepen</p>
                </x-ui.card>

                <x-ui.card variant="outlined" class="p-6 text-center hover:bg-accent transition-colors cursor-pointer">
                    <div class="text-4xl mb-4">❓</div>
                    <h3 class="font-semibold text-foreground">Overig</h3>
                    <p class="text-sm text-muted-foreground mt-2">Andere problemen in de openbare ruimte</p>
                </x-ui.card>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-primary-foreground sm:text-4xl">
                    Klaar om een probleem te melden?
                </h2>
                <p class="mt-4 text-xl text-primary-foreground/90">
                    Het duurt slechts een paar minuten om uw klacht in te dienen.
                </p>
                <div class="mt-8">
                    <x-ui.button 
                        href="{{ route('klacht.create') }}"
                        size="lg"
                        variant="secondary"
                        class="text-lg px-8 py-4"
                    >
                        Meld een probleem
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </x-ui.button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection