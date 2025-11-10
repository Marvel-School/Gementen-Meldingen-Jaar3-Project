@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-background py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-primary/20 mb-4">
                <svg class="h-8 w-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-foreground mb-2">
                Track uw klacht
            </h1>
            <p class="text-lg text-muted-foreground">
                Voer uw klacht ID en tracking code in om de status te bekijken
            </p>
        </div>

        <!-- Alert if coming from success page -->
        @if(session('error'))
            <div class="bg-destructive/10 border border-destructive/50 rounded-lg p-4 mb-6">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-destructive mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-destructive">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Tracking Form -->
        <div class="bg-card rounded-lg shadow-sm border border-border p-6 md:p-8">
            <form method="POST" action="{{ route('klacht.track.submit') }}" class="space-y-6">
                @csrf

                <!-- Klacht ID -->
                <div>
                    <label for="klacht_id" class="block text-sm font-medium text-card-foreground mb-2">
                        Klacht ID
                    </label>
                    <input 
                        type="text" 
                        name="klacht_id" 
                        id="klacht_id" 
                        value="{{ old('klacht_id') }}"
                        class="w-full px-4 py-3 rounded-md border border-input bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent @error('klacht_id') border-destructive @enderror"
                        placeholder="Bijvoorbeeld: 12"
                        required
                    >
                    @error('klacht_id')
                        <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tracking Code -->
                <div>
                    <label for="tracking_code" class="block text-sm font-medium text-card-foreground mb-2">
                        Tracking Code
                    </label>
                    <input 
                        type="text" 
                        name="tracking_code" 
                        id="tracking_code" 
                        value="{{ old('tracking_code') }}"
                        class="w-full px-4 py-3 rounded-md border border-input bg-background text-foreground font-mono focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent @error('tracking_code') border-destructive @enderror"
                        placeholder="KLACHT-XXXX-XXXX-XXXX"
                        maxlength="21"
                        style="text-transform: uppercase;"
                        required
                        autocomplete="off"
                    >
                    @error('tracking_code')
                        <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-muted-foreground">
                        U heeft deze code ontvangen op de bevestigingspagina na het indienen van uw klacht
                    </p>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="w-full bg-primary text-primary-foreground px-6 py-3 rounded-md font-medium hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ring transition-colors duration-200"
                >
                    Klacht opzoeken
                </button>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-muted/50 border border-border rounded-lg p-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-primary mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-card-foreground mb-2">Waar vind ik mijn tracking code?</h3>
                    <ul class="text-muted-foreground space-y-1 text-sm">
                        <li>• De tracking code werd getoond op de bevestigingspagina na het indienen</li>
                        <li>• Het formaat is: KLACHT-XXXX-XXXX-XXXX</li>
                        <li>• Bewaar deze code goed om uw klacht te kunnen volgen</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-primary hover:text-primary/80 transition-colors">
                ← Terug naar homepage
            </a>
        </div>
    </div>
</div>

<script>
// Auto-format tracking code input
document.getElementById('tracking_code').addEventListener('input', function(e) {
    // Get cursor position before formatting
    let cursorPos = e.target.selectionStart;
    
    // Remove all non-alphanumeric characters and convert to uppercase
    let value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    
    // Remove "KLACHT" prefix if present to get just the code part
    if (value.startsWith('KLACHT')) {
        value = value.substring(6);
    }
    
    // Limit to 12 characters (4+4+4)
    value = value.substring(0, 12);
    
    // Format as KLACHT-XXXX-XXXX-XXXX
    let formatted = 'KLACHT';
    for (let i = 0; i < value.length; i++) {
        if (i % 4 === 0) {
            formatted += '-';
        }
        formatted += value[i];
    }
    
    // Update the input value
    e.target.value = formatted;
    
    // Restore cursor position (accounting for added dashes)
    let newCursorPos = cursorPos;
    if (cursorPos > 7) { // After "KLACHT-"
        // Count how many dashes should be before cursor
        let charsBeforeCursor = Math.min(cursorPos - 7, value.length);
        let dashesBeforeCursor = Math.floor(charsBeforeCursor / 4);
        newCursorPos = 7 + charsBeforeCursor + dashesBeforeCursor;
    }
    e.target.setSelectionRange(newCursorPos, newCursorPos);
});
</script>
@endsection
