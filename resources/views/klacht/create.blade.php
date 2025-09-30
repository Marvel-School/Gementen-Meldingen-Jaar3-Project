@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@push('styles')
<style>
    .character-counter {
        font-size: 0.875rem;
        color: hsl(var(--muted-foreground));
        transition: color 0.2s ease;
    }
    .character-counter.warning {
        color: hsl(var(--warning));
    }
    .character-counter.danger {
        color: hsl(var(--destructive));
    }
    
    .photo-preview {
        position: relative;
        display: inline-block;
        margin: 0.5rem;
    }
    
    .photo-preview img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 2px solid hsl(var(--border));
    }
    
    .photo-preview .remove-photo {
        position: absolute;
        top: -8px;
        right: -8px;
        background: hsl(var(--destructive));
        color: hsl(var(--destructive-foreground));
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.2s ease;
    }
    
    .photo-preview .remove-photo:hover {
        opacity: 0.8;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-background py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-foreground sm:text-4xl">
                Meld een probleem
            </h1>
            <p class="mt-4 text-lg text-muted-foreground">
                Vertel ons wat er aan de hand is in uw omgeving. Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
            </p>
        </div>

        <!-- Form Card -->
        <x-ui.card class="p-6 md:p-8">
            <form action="{{ route('klacht.store') }}" method="POST" enctype="multipart/form-data" id="klacht-form">
                @csrf
                
                <!-- General Error Message -->
                @if($errors->has('general'))
                    <div class="mb-6">
                        <x-ui.alert variant="destructive">
                            {{ $errors->first('general') }}
                        </x-ui.alert>
                    </div>
                @endif

                <!-- Personal Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-foreground mb-4">Uw gegevens</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <x-ui.input 
                            type="text"
                            id="naam"
                            name="naam"
                            label="Naam"
                            :value="old('naam')"
                            maxlength="100"
                            required
                            :error="$errors->first('naam')"
                        />

                        <!-- Email -->
                        <x-ui.input 
                            type="email"
                            id="email"
                            name="email"
                            label="E-mailadres"
                            :value="old('email')"
                            maxlength="255"
                            required
                            :error="$errors->first('email')"
                        />
                    </div>
                </div>

                <!-- Complaint Details -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-foreground mb-4">Uw klacht</h2>
                    
                    <!-- Category -->
                    <div class="mb-6">
                        <label for="categorie" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 mb-2 block">
                            Categorie
                            <span class="text-destructive ml-1">*</span>
                        </label>
                        
                        <select 
                            name="categorie"
                            id="categorie"
                            required
                            class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('categorie') border-destructive focus:ring-destructive @enderror"
                        >
                            <option value="">Selecteer een categorie</option>
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" {{ old('categorie') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        
                        @if($errors->has('categorie'))
                            <p class="text-sm text-destructive mt-2" role="alert">{{ $errors->first('categorie') }}</p>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <x-ui.textarea 
                            id="beschrijving"
                            name="beschrijving"
                            label="Beschrijving"
                            rows="5"
                            maxlength="500"
                            placeholder="Beschrijf het probleem zo duidelijk mogelijk..."
                            :value="old('beschrijving')"
                            required
                            :error="$errors->first('beschrijving')"
                            data-character-counter="500"
                            data-warning-threshold="0.8"
                            data-danger-threshold="0.9"
                        />
                        <div class="flex justify-end mt-1">
                            <span id="beschrijving-counter" class="character-counter">0/500</span>
                        </div>
                    </div>

                    <!-- Photos -->
                    <div class="mb-6">
                        <x-ui.card variant="outlined" class="p-4">
                            <x-slot name="cardHeader">
                                <h3 class="text-sm font-medium text-foreground">Foto's (optioneel)</h3>
                                <p class="text-sm text-muted-foreground">
                                    Upload maximaal 3 foto's om het probleem te verduidelijken. Toegestane formaten: JPG, PNG. Maximaal 5MB per foto.
                                </p>
                            </x-slot>
                            
                            <input type="file" 
                                   id="fotos" 
                                   name="fotos[]" 
                                   multiple 
                                   accept="image/jpeg,image/jpg,image/png"
                                   class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 @error('fotos') border-destructive @enderror @error('fotos.*') border-destructive @enderror">
                            
                            <!-- Photo Preview Container -->
                            <div id="photo-preview-container" class="mt-3"></div>
                            
                            @if($errors->has('fotos') || $errors->has('fotos.*'))
                                <div class="mt-2">
                                    <x-ui.alert variant="destructive">
                                        {{ $errors->first('fotos') ?: $errors->first('fotos.*') }}
                                    </x-ui.alert>
                                </div>
                            @endif
                        </x-ui.card>
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-foreground mb-4">Locatie</h2>
                    
                    <!-- Location Status -->
                    <div id="location-status" style="display: none;"></div>
                    
                    <!-- GPS Button -->
                    <div class="mb-4">
                        <x-ui.button 
                            type="button"
                            id="get-location-btn"
                            variant="default"
                            class="mb-2"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Gebruik mijn locatie
                        </x-ui.button>
                        <p class="text-sm text-muted-foreground">
                            Of voer hieronder handmatig het adres in waar het probleem zich bevindt.
                        </p>
                    </div>

                    <!-- Manual Address -->
                    <x-ui.input 
                        type="text"
                        id="adres"
                        name="adres"
                        label="Adres"
                        :value="old('adres')"
                        maxlength="255"
                        placeholder="Bijv. Hoofdstraat 123, Amsterdam"
                        :error="$errors->first('adres') ?: $errors->first('latitude')"
                    />

                    <!-- Hidden GPS fields -->
                    <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                    <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                </div>

                <!-- Submit Button -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <x-ui.button 
                        type="submit"
                        variant="default"
                        size="lg"
                        class="flex-1"
                        id="submit-btn"
                    >
                        Klacht indienen
                    </x-ui.button>
                    
                    <x-ui.button 
                        variant="outline"
                        size="lg"
                        class="flex-1"
                        href="{{ route('home') }}"
                    >
                        Annuleren
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection

