@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-background py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <a href="{{ route('klacht.track') }}" class="text-primary hover:text-primary/80 transition-colors inline-flex items-center">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Andere klacht opzoeken
                </a>
                <button 
                    onclick="copyTrackingLink()"
                    class="text-muted-foreground hover:text-foreground transition-colors inline-flex items-center text-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span id="copy-link-text">Kopieer tracking link</span>
                </button>
            </div>
            <h1 class="text-3xl font-bold text-foreground">
                Klacht #{{ $klacht->id }}
            </h1>
            <p class="text-muted-foreground mt-1">
                Ingediend op {{ $klacht->created_at->format('d-m-Y H:i') }}
            </p>
        </div>

        <!-- Status Card -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-card-foreground">Huidige Status</h2>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($klacht->status === 'open') bg-blue-500/20 text-blue-400
                    @elseif($klacht->status === 'in_behandeling') bg-yellow-500/20 text-yellow-400
                    @else bg-green-500/20 text-green-400
                    @endif">
                    {{ $klacht->status_label }}
                </span>
            </div>
            
            <!-- Status Timeline -->
            @if($klacht->statusHistory->count() > 0)
                <div class="mt-6">
                    <h3 class="text-sm font-medium text-card-foreground mb-4">Status Geschiedenis</h3>
                    <div class="space-y-4">
                        @foreach($klacht->statusHistory->sortByDesc('created_at') as $history)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-2 h-2 rounded-full bg-primary mt-2 mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-card-foreground">
                                        Status gewijzigd naar: {{ \App\Enums\KlachtStatus::tryFrom($history->nieuwe_status)?->label() ?? $history->nieuwe_status }}
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        {{ $history->created_at->format('d-m-Y H:i') }}
                                    </p>
                                    @if($history->opmerking)
                                        <p class="text-sm text-muted-foreground mt-1">
                                            {{ $history->opmerking }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Klacht Details -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 mb-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <span class="text-sm font-medium text-muted-foreground">Categorie:</span>
                    <p class="text-card-foreground capitalize">{{ str_replace('_', ' ', $klacht->categorie) }}</p>
                </div>
                @if($klacht->adres)
                    <div>
                        <span class="text-sm font-medium text-muted-foreground">Locatie:</span>
                        <p class="text-card-foreground">{{ $klacht->adres }}</p>
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <span class="text-sm font-medium text-muted-foreground">Beschrijving:</span>
                <p class="text-card-foreground mt-1">{{ $klacht->beschrijving }}</p>
            </div>

            @if($klacht->fotos->count() > 0)
                <div>
                    <span class="text-sm font-medium text-muted-foreground">Bijgevoegde foto's:</span>
                    <div class="flex flex-wrap gap-2 mt-2">
                        @foreach($klacht->fotos as $foto)
                            <a href="{{ $foto->url }}" target="_blank" class="block">
                                <img src="{{ $foto->url }}" 
                                     alt="Klacht foto" 
                                     class="w-24 h-24 object-cover rounded-lg border border-border hover:opacity-80 transition-opacity">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Info Box -->
        <div class="bg-muted/50 border border-border rounded-lg p-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-card-foreground mb-2">Belangrijk</h3>
                    <ul class="text-muted-foreground space-y-1 text-sm">
                        <li>• Bewaar uw klacht ID (#{{ $klacht->id }}) en tracking code voor toekomstige referentie</li>
                        <li>• De status wordt automatisch bijgewerkt wanneer er wijzigingen zijn</li>
                        <li>• Bij vragen kunt u contact opnemen met de gemeente</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="mt-6 text-center">
            <p class="text-muted-foreground mb-2">
                Heeft u vragen over uw klacht?
            </p>
            <div class="text-sm text-muted-foreground">
                <p>Telefoon: 14 [gemeente-nummer] | E-mail: info@gemeente.nl</p>
                <p class="mt-1">Vermeld altijd uw klacht ID: <span class="font-mono font-semibold">#{{ $klacht->id }}</span></p>
            </div>
        </div>
    </div>
</div>

<script>
function copyTrackingLink() {
    const url = window.location.href;
    
    navigator.clipboard.writeText(url).then(() => {
        const span = document.getElementById('copy-link-text');
        const originalText = span.textContent;
        span.textContent = '✓ Link gekopieerd!';
        
        setTimeout(() => {
            span.textContent = originalText;
        }, 2000);
    }).catch(err => {
        alert('Kon link niet kopiëren.');
    });
}
</script>
@endsection
