@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-gray-50 py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">Gegevensverzoek (AVG/GDPR)</h1>
                <p class="text-gray-600 leading-relaxed">
                    Op basis van de Algemene Verordening Gegevensbescherming (AVG) heeft u verschillende rechten betreffende uw persoonlijke gegevens. 
                    Gebruik dit formulier om een verzoek in te dienen voor inzage, correctie, verwijdering of andere rechten.
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md mb-6" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('data-subject.handle-request') }}" class="space-y-6">
                @csrf

                <!-- Request Type -->
                <div>
                    <label for="request_type" class="block text-sm font-medium text-gray-700 mb-2">
                        Type verzoek <span class="text-red-500">*</span>
                    </label>
                    <select id="request_type" 
                            name="request_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw @error('request_type') border-red-500 @enderror"
                            required>
                        <option value="">Selecteer een verzoektype</option>
                        <option value="access" {{ old('request_type') == 'access' ? 'selected' : '' }}>
                            Inzage - Ik wil weten welke gegevens u van mij heeft
                        </option>
                        <option value="rectification" {{ old('request_type') == 'rectification' ? 'selected' : '' }}>
                            Correctie - Ik wil onjuiste gegevens laten corrigeren
                        </option>
                        <option value="erasure" {{ old('request_type') == 'erasure' ? 'selected' : '' }}>
                            Verwijdering - Ik wil mijn gegevens laten verwijderen
                        </option>
                        <option value="portability" {{ old('request_type') == 'portability' ? 'selected' : '' }}>
                            Overdraagbaarheid - Ik wil mijn gegevens in een gestructureerd formaat
                        </option>
                        <option value="restriction" {{ old('request_type') == 'restriction' ? 'selected' : '' }}>
                            Beperking - Ik wil de verwerking van mijn gegevens beperken
                        </option>
                        <option value="objection" {{ old('request_type') == 'objection' ? 'selected' : '' }}>
                            Bezwaar - Ik maak bezwaar tegen de verwerking van mijn gegevens
                        </option>
                    </select>
                    @error('request_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Personal Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="naam" class="block text-sm font-medium text-gray-700 mb-2">
                            Volledige naam <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="naam" 
                               name="naam" 
                               value="{{ old('naam') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw @error('naam') border-red-500 @enderror"
                               required
                               maxlength="100">
                        @error('naam')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            E-mailadres <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw @error('email') border-red-500 @enderror"
                               required
                               maxlength="255">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">
                            Dit moet het e-mailadres zijn dat u heeft gebruikt bij het indienen van klachten.
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="beschrijving" class="block text-sm font-medium text-gray-700 mb-2">
                        Beschrijving van uw verzoek <span class="text-red-500">*</span>
                    </label>
                    <textarea id="beschrijving" 
                              name="beschrijving" 
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw @error('beschrijving') border-red-500 @enderror"
                              required
                              maxlength="1000"
                              placeholder="Beschrijf uw verzoek zo specifiek mogelijk. Bij een correctieverzoek, geef aan welke gegevens onjuist zijn en wat de juiste gegevens zouden moeten zijn.">{{ old('beschrijving') }}</textarea>
                    @error('beschrijving')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        <span id="beschrijving-count">0</span>/1000 karakters
                    </p>
                </div>

                <!-- Verification Information -->
                <div>
                    <label for="verificatie_info" class="block text-sm font-medium text-gray-700 mb-2">
                        Verificatie-informatie (optioneel)
                    </label>
                    <textarea id="verificatie_info" 
                              name="verificatie_info" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw @error('verificatie_info') border-red-500 @enderror"
                              maxlength="500"
                              placeholder="Om uw identiteit te verifiëren, kunt u hier aanvullende informatie verstrekken zoals klacht-ID's, data van indiening, of andere details die alleen u zou kunnen weten.">{{ old('verificatie_info') }}</textarea>
                    @error('verificatie_info')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">
                        Deze informatie helpt ons uw identiteit te verifiëren. <span id="verificatie-count">0</span>/500 karakters
                    </p>
                </div>

                <!-- Information Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Belangrijk om te weten</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Wij behandelen uw verzoek binnen 30 dagen</li>
                                    <li>Voor verificatie kunnen wij aanvullende informatie opvragen</li>
                                    <li>Bij complexe verzoeken kan de termijn met 60 dagen worden verlengd</li>
                                    <li>U ontvangt een bevestiging op het opgegeven e-mailadres</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-between items-center pt-6">
                    <a href="{{ route('privacy') }}" 
                       class="text-gemeente-blauw hover:underline text-sm">
                        Lees onze privacyverklaring
                    </a>
                    
                    <button type="submit" 
                            class="bg-gemeente-blauw text-white px-6 py-3 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200 font-medium">
                        Verzoek indienen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counting for description
    const beschrijvingTextarea = document.getElementById('beschrijving');
    const beschrijvingCount = document.getElementById('beschrijving-count');
    
    if (beschrijvingTextarea && beschrijvingCount) {
        function updateBeschrijvingCount() {
            const count = beschrijvingTextarea.value.length;
            beschrijvingCount.textContent = count;
            
            if (count > 900) {
                beschrijvingCount.classList.add('text-red-600');
            } else {
                beschrijvingCount.classList.remove('text-red-600');
            }
        }
        
        beschrijvingTextarea.addEventListener('input', updateBeschrijvingCount);
        updateBeschrijvingCount(); // Initial count
    }
    
    // Character counting for verification info
    const verificatieTextarea = document.getElementById('verificatie_info');
    const verificatieCount = document.getElementById('verificatie-count');
    
    if (verificatieTextarea && verificatieCount) {
        function updateVerificatieCount() {
            const count = verificatieTextarea.value.length;
            verificatieCount.textContent = count;
            
            if (count > 450) {
                verificatieCount.classList.add('text-red-600');
            } else {
                verificatieCount.classList.remove('text-red-600');
            }
        }
        
        verificatieTextarea.addEventListener('input', updateVerificatieCount);
        updateVerificatieCount(); // Initial count
    }
});
</script>
@endpush
@endsection