@extends('layouts.app')

@section('title', 'Complaint Form with Select Component')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                Meld een probleem (Enhanced)
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Demonstrating the enhanced complaint form with shadcn/ui Select components
            </p>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-lg shadow-sm p-6 md:p-8">
            <form action="#" method="POST" enctype="multipart/form-data" id="enhanced-klacht-form">
                @csrf
                
                <!-- Personal Information -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Uw gegevens</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <x-ui.input
                            name="naam"
                            label="Naam"
                            required="true"
                            maxlength="100"
                        />

                        <!-- Email -->
                        <x-ui.input
                            type="email"
                            name="email"
                            label="E-mailadres"
                            required="true"
                            maxlength="255"
                        />
                    </div>
                </div>

                <!-- Complaint Details -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Uw klacht</h2>
                    
                    <!-- Enhanced Category Select -->
                    <div class="mb-6">
                        <x-ui.select
                            name="categorie"
                            label="Categorie"
                            placeholder="Selecteer een categorie"
                            required="true"
                            description="Kies de categorie die het beste bij uw klacht past"
                            :options="[
                                ['value' => 'afval', 'label' => 'Afval en Reiniging'],
                                ['value' => 'verkeer', 'label' => 'Verkeer en Vervoer'],
                                ['value' => 'openbare_ruimte', 'label' => 'Openbare Ruimte'],
                                ['value' => 'overlast', 'label' => 'Overlast'],
                                ['value' => 'wegen', 'label' => 'Wegen en Stoepen'],
                                ['value' => 'groen', 'label' => 'Groen en Parken'],
                                ['value' => 'water', 'label' => 'Water en Riolering'],
                                ['value' => 'verlichting', 'label' => 'Straatverlichting'],
                                ['value' => 'geluidshinder', 'label' => 'Geluidshinder'],
                                ['value' => 'hondenpoep', 'label' => 'Hondenpoep'],
                                ['value' => 'graffiti', 'label' => 'Graffiti en Vandalisme'],
                                ['value' => 'speeltoestellen', 'label' => 'Speeltoestellen'],
                            ]"
                        />
                    </div>

                    <!-- Priority Select -->
                    <div class="mb-6">
                        <x-ui.select
                            name="prioriteit"
                            label="Prioriteit"
                            placeholder="Selecteer prioriteit"
                            description="Hoe urgent is dit probleem?"
                            :options="[
                                ['value' => 'laag', 'label' => 'Laag - Kan wachten'],
                                ['value' => 'normaal', 'label' => 'Normaal - Binnen een week'],
                                ['value' => 'hoog', 'label' => 'Hoog - Binnen 24 uur'],
                                ['value' => 'urgent', 'label' => 'Urgent - Onmiddellijk'],
                            ]"
                        />
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <label for="beschrijving" class="block text-sm font-medium text-gray-700 mb-2">
                            Beschrijving <span class="text-red-500">*</span>
                        </label>
                        <textarea id="beschrijving" 
                                  name="beschrijving" 
                                  rows="5" 
                                  maxlength="500"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw"
                                  placeholder="Beschrijf het probleem zo duidelijk mogelijk..."
                                  required></textarea>
                        <p class="text-sm text-gray-600 mt-1">Maximaal 500 karakters</p>
                    </div>

                    <!-- Tags (Multi-select) -->
                    <div class="mb-6">
                        <x-ui.select
                            name="tags"
                            label="Tags (optioneel)"
                            placeholder="Selecteer relevante tags..."
                            :multiple="true"
                            description="Voeg tags toe om uw klacht beter te categoriseren"
                            :options="[
                                ['value' => 'gevaarlijk', 'label' => 'Gevaarlijk'],
                                ['value' => 'toegankelijkheid', 'label' => 'Toegankelijkheidsprobleem'],
                                ['value' => 'milieu', 'label' => 'Milieuprobleem'],
                                ['value' => 'kinderen', 'label' => 'Gevaar voor kinderen'],
                                ['value' => 'ouderen', 'label' => 'Probleem voor ouderen'],
                                ['value' => 'fietsers', 'label' => 'Probleem voor fietsers'],
                                ['value' => 'voetgangers', 'label' => 'Probleem voor voetgangers'],
                                ['value' => 'auto', 'label' => 'Probleem voor auto\'s'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Location -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Locatie</h2>
                    
                    <!-- Address -->
                    <div class="mb-6">
                        <x-ui.input
                            name="adres"
                            label="Adres"
                            placeholder="Bijv. Hoofdstraat 123, Amsterdam"
                            description="Voer het adres in waar het probleem zich bevindt"
                            maxlength="255"
                        />
                    </div>

                    <!-- District/Area Select -->
                    <div class="mb-6">
                        <x-ui.select
                            name="wijk"
                            label="Wijk/Gebied"
                            placeholder="Selecteer wijk of gebied"
                            description="In welke wijk bevindt zich het probleem?"
                            :options="[
                                ['value' => 'centrum', 'label' => 'Centrum'],
                                ['value' => 'noord', 'label' => 'Noord'],
                                ['value' => 'oost', 'label' => 'Oost'],
                                ['value' => 'west', 'label' => 'West'],
                                ['value' => 'zuid', 'label' => 'Zuid'],
                                ['value' => 'nieuw-west', 'label' => 'Nieuw-West'],
                                ['value' => 'zuidoost', 'label' => 'Zuidoost'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Contact Preferences -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Contact voorkeuren</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Preferred Contact Method -->
                        <x-ui.select
                            name="contact_methode"
                            label="Gewenste contactmethode"
                            placeholder="Hoe wilt u gecontacteerd worden?"
                            :options="[
                                ['value' => 'email', 'label' => 'E-mail'],
                                ['value' => 'telefoon', 'label' => 'Telefoon'],
                                ['value' => 'post', 'label' => 'Post'],
                                ['value' => 'geen', 'label' => 'Geen contact gewenst'],
                            ]"
                        />

                        <!-- Update Frequency -->
                        <x-ui.select
                            name="update_frequentie"
                            label="Update frequentie"
                            placeholder="Hoe vaak wilt u updates?"
                            :options="[
                                ['value' => 'direct', 'label' => 'Direct bij statuswijziging'],
                                ['value' => 'wekelijks', 'label' => 'Wekelijkse samenvatting'],
                                ['value' => 'maandelijks', 'label' => 'Maandelijkse samenvatting'],
                                ['value' => 'alleen_oplossing', 'label' => 'Alleen bij oplossing'],
                            ]"
                        />
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <x-ui.button
                        type="submit"
                        class="flex-1"
                    >
                        Klacht indienen
                    </x-ui.button>
                    
                    <x-ui.button
                        variant="outline"
                        type="button"
                        class="flex-1"
                        onclick="window.history.back()"
                    >
                        Annuleren
                    </x-ui.button>
                </div>
            </form>
        </div>

        <!-- Integration Notes -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Integration Features Demonstrated</h3>
            <ul class="space-y-2 text-blue-800">
                <li>• <strong>Category Selection:</strong> Enhanced dropdown with search functionality</li>
                <li>• <strong>Multi-select Tags:</strong> Multiple selection for better categorization</li>
                <li>• <strong>Priority Selection:</strong> Clear priority levels with descriptions</li>
                <li>• <strong>Location Filtering:</strong> District/area selection for better routing</li>
                <li>• <strong>Contact Preferences:</strong> User-friendly preference selection</li>
                <li>• <strong>Accessibility:</strong> Full keyboard navigation and screen reader support</li>
                <li>• <strong>Validation:</strong> Integrated error states and validation messages</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', function() {
        // Example of handling form submission with Select components
        const form = document.getElementById('enhanced-klacht-form');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Collect all form data including Select components
                const formData = new FormData(form);
                const data = {};
                
                for (let [key, value] of formData.entries()) {
                    if (data[key]) {
                        // Handle multiple values (like tags)
                        if (Array.isArray(data[key])) {
                            data[key].push(value);
                        } else {
                            data[key] = [data[key], value];
                        }
                    } else {
                        data[key] = value;
                    }
                }
                
                console.log('Form data:', data);
                alert('Form submitted! Check console for data. In real implementation, this would be sent to the server.');
            });
        }
    });
</script>
@endpush