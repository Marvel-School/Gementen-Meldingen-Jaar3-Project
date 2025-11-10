@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        <div class="bg-white rounded-lg shadow-sm p-6 md:p-8">
            <!-- Success Icon -->
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Klacht succesvol ingediend!
                </h1>
                <p class="text-lg text-gray-600">
                    Bedankt voor uw melding. Wij hebben uw klacht ontvangen en nemen deze in behandeling.
                </p>
            </div>

            <!-- Dashboard Link for Authenticated Users -->
            @auth
                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-blue-900 mb-2">Uw klacht is toegevoegd aan uw dashboard</h3>
                            <p class="text-blue-800 mb-4">
                                U kunt de status van al uw klachten bekijken en beheren via uw persoonlijke dashboard.
                            </p>
                            <a href="{{ route('user.dashboard') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gemeente-blauw text-white rounded-md hover:bg-blue-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                                </svg>
                                Ga naar mijn dashboard
                            </a>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Tracking Information - Prominent (for guests only) -->
            @guest
                <div class="bg-warning/10 border-2 border-warning rounded-lg p-6 mb-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-warning mr-3 mt-1 flex-shrink-0 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-warning mb-2">⚠️ Belangrijk: Bewaar deze gegevens!</h3>
                            <p class="text-muted-foreground text-sm mb-4">
                                U kunt de status van uw klacht volgen met onderstaande gegevens, zonder account aan te maken. 
                                <strong class="text-warning">Deze pagina wordt slechts één keer getoond!</strong>
                            </p>
                            <div class="bg-card rounded-lg p-4 space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-muted-foreground">Klacht ID:</span>
                                    <p class="text-2xl font-bold font-mono text-primary">#{{ $klacht->id }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-muted-foreground">Tracking Code:</span>
                                    <p class="text-2xl font-bold font-mono text-primary break-all">{{ $klacht->tracking_code }}</p>
                                </div>
                            </div>
                            <div class="flex gap-3 mt-4">
                                <a href="{{ route('klacht.track.direct', ['id' => $klacht->id, 'code' => $klacht->tracking_code]) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90 transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Bekijk status nu
                                </a>
                                <button 
                                    onclick="copyTrackingInfo()"
                                    class="inline-flex items-center px-4 py-2 bg-muted text-foreground rounded-md hover:bg-muted/80 transition">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <span id="copy-button-text">Kopieer gegevens</span>
                                </button>
                            </div>
                            <p class="text-xs text-muted-foreground mt-2">
                                💡 Tip: Klik op "Bekijk status nu" om direct uw klacht te volgen
                            </p>
                        </div>
                    </div>
                </div>
            @endguest

            <!-- Complaint Details -->
            <div class="bg-muted/30 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-foreground mb-4">Uw klacht</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Klacht ID:</span>
                        <p class="text-lg font-mono text-primary">#{{ $klacht->id }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Datum:</span>
                        <p class="text-lg text-gray-900">{{ $klacht->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Categorie:</span>
                        <p class="text-lg text-gray-900 capitalize">{{ str_replace('_', ' ', $klacht->categorie) }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            {{ $klacht->status_label }}
                        </span>
                    </div>
                </div>

                @if($klacht->adres)
                    <div class="mb-4">
                        <span class="text-sm font-medium text-gray-500">Locatie:</span>
                        <p class="text-lg text-gray-900">{{ $klacht->adres }}</p>
                    </div>
                @endif

                <div>
                    <span class="text-sm font-medium text-gray-500">Beschrijving:</span>
                    <p class="text-lg text-gray-900 mt-1">{{ $klacht->beschrijving }}</p>
                </div>

                @if($klacht->fotos->count() > 0)
                    <div class="mt-4">
                        <span class="text-sm font-medium text-gray-500">Bijgevoegde foto's:</span>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($klacht->fotos as $foto)
                                <img src="{{ $foto->url }}" 
                                     alt="Klacht foto" 
                                     class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- What happens next -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">Wat gebeurt er nu?</h3>
                <div class="space-y-3 text-blue-800">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            1
                        </div>
                        <p>Uw klacht wordt doorgestuurd naar de juiste afdeling binnen de gemeente.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            2
                        </div>
                        <p>Een medewerker beoordeelt uw melding en bepaalt de prioriteit en aanpak.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            3
                        </div>
                        <p>Indien nodig nemen wij contact met u op voor aanvullende informatie.</p>
                    </div>
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-sm font-bold mr-3 mt-0.5">
                            4
                        </div>
                        <p>Wij zorgen voor een passende oplossing van het gemelde probleem.</p>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-yellow-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-yellow-900 mb-2">Belangrijk om te weten</h3>
                        <ul class="text-yellow-800 space-y-1 text-sm">
                            <li>• Bewaar het klacht ID (#{{ $klacht->id }}) voor eventuele vragen</li>
                            <li>• De behandeltijd kan variëren afhankelijk van de aard van het probleem</li>
                            <li>• Bij spoedeisende situaties belt u direct naar 14 {{ '[gemeente-nummer]' }}</li>
                            <li>• Uw gegevens worden conform de AVG behandeld en na 6 maanden gearchiveerd</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Account Creation Prompt (for guests) -->
            @guest
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-blue-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-blue-900 mb-2">Volg uw klacht online</h3>
                            <p class="text-blue-800 mb-4">
                                Maak een gratis account aan om de status van uw klachten te volgen en een overzicht te krijgen van al uw meldingen.
                            </p>
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gemeente-blauw text-white rounded-md hover:bg-blue-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                Account aanmaken
                            </a>
                        </div>
                    </div>
                </div>
            @endguest

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                @auth
                    <a href="{{ route('user.dashboard') }}" 
                       class="flex-1 text-center bg-gemeente-blauw text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200">
                        Naar mijn klachten
                    </a>
                @else
                    <a href="{{ route('home') }}" 
                       class="flex-1 text-center bg-gemeente-blauw text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200">
                        Terug naar homepage
                    </a>
                @endauth
                <a href="{{ route('klacht.create') }}" 
                   class="flex-1 text-center bg-gray-200 text-gray-800 px-6 py-3 rounded-md font-medium hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    Nieuwe klacht indienen
                </a>
            </div>

            <!-- Contact Information -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <p class="text-gray-600 mb-2">
                    Heeft u vragen over uw klacht?
                </p>
                <div class="text-sm text-gray-500">
                    <p>Telefoon: 14 [gemeente-nummer] | E-mail: info@gemeente.nl</p>
                    <p class="mt-1">Vermeld altijd uw klacht ID: <span class="font-mono font-semibold">#{{ $klacht->id }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyTrackingInfo() {
    const text = `Klacht ID: {{ $klacht->id }}\nTracking Code: {{ $klacht->tracking_code }}\nTracking Link: {{ route('klacht.track.direct', ['id' => $klacht->id, 'code' => $klacht->tracking_code]) }}`;
    
    navigator.clipboard.writeText(text).then(() => {
        const button = document.getElementById('copy-button-text');
        const originalText = button.textContent;
        button.textContent = '✓ Gekopieerd!';
        button.parentElement.classList.add('bg-success/20', 'text-success');
        
        setTimeout(() => {
            button.textContent = originalText;
            button.parentElement.classList.remove('bg-success/20', 'text-success');
        }, 2000);
    }).catch(err => {
        alert('Kon niet kopiëren. Probeer handmatig te selecteren en kopiëren.');
    });
}
</script>
@endsection