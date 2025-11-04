@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@push('styles')
<style>
    /* Fix input text colors for dark theme */
    input[type="text"],
    input[type="email"],
    input[type="file"],
    select,
    textarea {
        background-color: hsl(0 0% 12%) !important;
        color: hsl(0 0% 95%) !important;
        border-color: hsl(0 0% 25%) !important;
    }
    
    /* Fix file input specifically */
    input[type="file"] {
        background-color: hsl(0 0% 12%) !important;
        color: hsl(0 0% 95%) !important;
        border: 2px solid hsl(0 0% 25%) !important;
        padding: 0.75rem !important;
        border-radius: 0.5rem !important;
    }
    
    input[type="file"]::file-selector-button {
        background-color: hsl(var(--primary)) !important;
        color: hsl(var(--primary-foreground)) !important;
        border: none !important;
        padding: 0.5rem 1rem !important;
        border-radius: 0.375rem !important;
        font-weight: 600 !important;
        cursor: pointer !important;
        margin-right: 1rem !important;
    }
    
    input[type="file"]::file-selector-button:hover {
        background-color: hsl(var(--primary) / 0.9) !important;
    }
    
    input::placeholder,
    textarea::placeholder {
        color: hsl(0 0% 60%) !important;
    }
    
    select option {
        background-color: hsl(0 0% 12%) !important;
        color: hsl(0 0% 95%) !important;
    }
    
    .character-counter {
        font-size: 0.875rem;
        color: hsl(0 0% 70%);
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
    
    /* Fix label colors */
    label {
        color: hsl(var(--foreground)) !important;
        font-weight: 600 !important;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Modern Header with Icon -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-2xl mb-6 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div>
            <h1 class="text-4xl lg:text-5xl font-black text-white mb-4">
                Meld Een Probleem
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                Vertel ons wat er aan de hand is. Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
            </p>
            
            <!-- Progress Steps -->
            <div class="flex items-center justify-center mt-8 space-x-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold text-sm">1</div>
                    <span class="ml-2 text-sm font-semibold text-gray-300">Gegevens</span>
                </div>
                <div class="w-12 h-0.5 bg-gray-600"></div>
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-gray-700 text-gray-300 rounded-full flex items-center justify-center font-bold text-sm">2</div>
                    <span class="ml-2 text-sm font-semibold text-gray-400">Klacht</span>
                </div>
                <div class="w-12 h-0.5 bg-gray-600"></div>
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-gray-700 text-gray-300 rounded-full flex items-center justify-center font-bold text-sm">3</div>
                    <span class="ml-2 text-sm font-semibold text-gray-400">Locatie</span>
                </div>
            </div>
        </div>

        <!-- Modern Form Card -->
        <div class="bg-slate-800 rounded-2xl shadow-2xl border-2 border-slate-700 p-8 md:p-12">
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
                <div class="mb-10">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center mr-4">
                            <span class="text-2xl">👤</span>
                        </div>
                        <h2 class="text-2xl font-black text-white">Uw Gegevens</h2>
                    </div>
                    
                    @auth
                        <div class="bg-blue-900/50 border border-blue-700 rounded-lg p-4 mb-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                                <p class="text-sm text-blue-200">
                                    Uw gegevens zijn automatisch ingevuld. U kunt deze indien nodig aanpassen.
                                </p>
                            </div>
                        </div>
                    @endauth

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <x-ui.input 
                            type="text"
                            id="naam"
                            name="naam"
                            label="Naam"
                            :value="old('naam', Auth::user()->name ?? '')"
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
                            :value="old('email', Auth::user()->email ?? '')"
                            maxlength="255"
                            required
                            :error="$errors->first('email')"
                        />
                    </div>
                </div>

                <!-- Complaint Details -->
                <div class="mb-10">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mr-4">
                            <span class="text-2xl">📝</span>
                        </div>
                        <h2 class="text-2xl font-black text-white">Uw Klacht</h2>
                    </div>
                    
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
                        <div class="bg-slate-900 border-2 border-slate-700 rounded-xl p-6">
                            <div class="mb-4">
                                <h3 class="text-lg font-bold text-white mb-2">📸 Foto's (optioneel)</h3>
                                <p class="text-sm text-gray-300">
                                    Upload maximaal 3 foto's om het probleem te verduidelijken. Toegestane formaten: JPG, PNG. Maximaal 5MB per foto.
                                </p>
                            </div>
                            
                            <input type="file" 
                                   id="fotos" 
                                   name="fotos[]" 
                                   multiple 
                                   accept="image/jpeg,image/jpg,image/png"
                                   class="w-full">
                            
                            <!-- Photo Preview Container -->
                            <div id="photo-preview-container" class="mt-4"></div>
                            
                            @if($errors->has('fotos') || $errors->has('fotos.*'))
                                <div class="mt-4 p-4 bg-red-600 border-2 border-red-700 rounded-lg">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-white mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p class="text-sm text-white font-semibold">
                                            {{ $errors->first('fotos') ?: $errors->first('fotos.*') }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-10">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-4">
                            <span class="text-2xl">📍</span>
                        </div>
                        <h2 class="text-2xl font-black text-white">Locatie</h2>
                    </div>
                    
                    <!-- Location Status -->
                    <div id="location-status" style="display: none;"></div>
                    
                    <!-- GPS Button -->
                    <div class="mb-4">
                        <button 
                            type="button"
                            id="get-location-btn"
                            class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition-all shadow-md hover:shadow-lg mb-3"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Gebruik Mijn Locatie
                        </button>
                        <p class="text-sm text-gray-300">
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
                <div class="mt-12 pt-8 border-t-2 border-slate-700">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button 
                            type="submit"
                            id="submit-btn"
                            class="flex-1 inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-blue-600 to-cyan-600 text-white text-lg font-bold rounded-xl hover:from-blue-700 hover:to-cyan-700 transition-all shadow-lg hover:shadow-xl hover:scale-105"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Klacht Indienen
                        </button>
                        
                        <a 
                            href="{{ route('home') }}"
                            class="flex-1 inline-flex items-center justify-center px-8 py-4 bg-slate-700 text-gray-200 text-lg font-bold rounded-xl hover:bg-slate-600 transition-all"
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Annuleren
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // The complaint form is automatically initialized by app.js
    // This script is just for debugging
    console.log('Complaint form page loaded');
    console.log('Form element:', document.getElementById('klacht-form'));
    console.log('Location button:', document.getElementById('get-location-btn'));
</script>
@endpush

