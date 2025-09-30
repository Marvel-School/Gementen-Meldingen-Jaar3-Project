@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-background py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        <x-ui.card class="p-6 md:p-8">
            <!-- Success Icon -->
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-foreground mb-2">
                    Klacht succesvol ingediend!
                </h1>
                <p class="text-lg text-muted-foreground">
                    Bedankt voor uw melding. Wij hebben uw klacht ontvangen en nemen deze in behandeling.
                </p>
            </div>

            <!-- Complaint Details -->
            <x-ui.card variant="outlined" class="p-6 mb-6">
                <x-slot name="cardHeader">
                    <h2 class="text-xl font-semibold text-foreground">Uw klacht</h2>
                </x-slot>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Klacht ID:</span>
                        <p class="text-lg font-mono text-primary">#{{ $klacht->id }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Datum:</span>
                        <p class="text-lg text-foreground">{{ $klacht->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Categorie:</span>
                        <p class="text-lg capitalize text-foreground">{{ str_replace('_', ' ', $klacht->categorie) }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            {{ $klacht->status_label }}
                        </span>
                    </div>
                </div>

                @if($klacht->adres)
                    <div class="mb-4">
                        <span class="text-sm font-medium text-muted-foreground">Locatie:</span>
                        <p class="text-lg text-foreground">{{ $klacht->adres }}</p>
                    </div>
                @endif

                <div>
                    <span class="text-sm font-medium text-muted-foreground">Beschrijving:</span>
                    <p class="text-lg mt-1 text-foreground">{{ $klacht->beschrijving }}</p>
                </div>

                @if($klacht->fotos->count() > 0)
                    <div class="mt-4">
                        <span class="text-sm font-medium text-muted-foreground">Bijgevoegde foto's:</span>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($klacht->fotos as $foto)
                                <img src="{{ $foto->url }}" 
                                     alt="Klacht foto" 
                                     class="w-20 h-20 object-cover rounded-lg border border-border">
                            @endforeach
                        </div>
                    </div>
                @endif
            </x-ui.card>

            <!-- What happens next -->
            <x-ui.alert variant="default" class="mb-6 border-primary/20 bg-primary/5">
                <h3 class="text-lg font-semibold text-primary mb-3">Wat gebeurt er nu?</h3>
                <div class="space-y-3 text-primary/90">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-primary-foreground rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            1
                        </div>
                        <p>Uw klacht wordt doorgestuurd naar de juiste afdeling binnen de gemeente.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-primary-foreground rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            2
                        </div>
                        <p>Een medewerker beoordeelt uw melding en bepaalt de prioriteit en aanpak.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-primary-foreground rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            3
                        </div>
                        <p>Indien nodig nemen wij contact met u op voor aanvullende informatie.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-primary text-primary-foreground rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            4
                        </div>
                        <p>Wij zorgen voor een passende oplossing van het gemelde probleem.</p>
                    </div>
                </div>
            </x-ui.alert>

            <!-- Important Information -->
            <x-ui.alert variant="warning" class="mb-6">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold mb-2">Belangrijk om te weten</h3>
                    <ul class="space-y-1 text-sm">
                        <li>• Bewaar het klacht ID (#{{ $klacht->id }}) voor eventuele vragen</li>
                        <li>• De behandeltijd kan variëren afhankelijk van de aard van het probleem</li>
                        <li>• Bij spoedeisende situaties belt u direct naar 14 {{ '[gemeente-nummer]' }}</li>
                        <li>• Uw gegevens worden conform de AVG behandeld en na 6 maanden gearchiveerd</li>
                    </ul>
                </div>
            </x-ui.alert>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <x-ui.button 
                    href="{{ route('home') }}"
                    variant="default"
                    size="lg"
                    class="flex-1"
                >
                    Terug naar homepage
                </x-ui.button>
                
                <x-ui.button 
                    href="{{ route('klacht.create') }}"
                    variant="outline"
                    size="lg"
                    class="flex-1"
                >
                    Nieuwe klacht indienen
                </x-ui.button>
            </div>

            <!-- Contact Information -->
            <div class="mt-8 pt-6 border-t border-border text-center">
                <p class="text-muted-foreground mb-2">
                    Heeft u vragen over uw klacht?
                </p>
                <div class="text-sm text-muted-foreground">
                    <p>Telefoon: 14 [gemeente-nummer] | E-mail: info@gemeente.nl</p>
                    <p class="mt-1">Vermeld altijd uw klacht ID: <span class="font-mono font-semibold text-foreground">#{{ $klacht->id }}</span></p>
                </div>
            </div>
        </x-ui.card>
    </div>
</div>
@endsection