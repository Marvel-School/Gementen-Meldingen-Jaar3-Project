@extends('layouts.app')

@section('title', $metaTags['title'])
@section('meta-description', $metaTags['description'])
@section('meta-keywords', $metaTags['keywords'])

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-white rounded-lg shadow-sm p-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Privacyverklaring</h1>
            
            <div class="prose prose-lg max-w-none">
                <h2>Inleiding</h2>
                <p>
                    Deze privacyverklaring legt uit hoe wij omgaan met uw persoonlijke gegevens wanneer u gebruik maakt van het Gemeente Klachtensysteem. 
                    Wij respecteren uw privacy en handelen conform de Algemene Verordening Gegevensbescherming (AVG/GDPR).
                </p>

                <h2>Welke gegevens verzamelen wij?</h2>
                <p>Wij verzamelen alleen de gegevens die noodzakelijk zijn voor het behandelen van uw klacht:</p>
                <ul>
                    <li><strong>Contactgegevens:</strong> Uw naam en e-mailadres</li>
                    <li><strong>Klachtgegevens:</strong> Categorie, beschrijving en eventuele foto's</li>
                    <li><strong>Locatiegegevens:</strong> GPS-coördinaten of handmatig ingevoerd adres</li>
                    <li><strong>Technische gegevens:</strong> IP-adres (wordt na 30 dagen gehashed)</li>
                </ul>

                <h2>Waarom verzamelen wij deze gegevens?</h2>
                <p>Wij gebruiken uw gegevens uitsluitend voor:</p>
                <ul>
                    <li>Het behandelen en opvolgen van uw klacht</li>
                    <li>Contact opnemen indien nodig voor verduidelijking</li>
                    <li>Het verbeteren van onze dienstverlening</li>
                    <li>Het voorkomen van misbruik van het systeem</li>
                </ul>

                <h2>Hoe lang bewaren wij uw gegevens?</h2>
                <p>
                    Wij bewaren uw gegevens niet langer dan noodzakelijk:
                </p>
                <ul>
                    <li><strong>Klachtgegevens:</strong> Automatisch gearchiveerd na 6 maanden</li>
                    <li><strong>IP-adressen:</strong> Gehashed na 30 dagen voor privacybescherming</li>
                    <li><strong>Foto's:</strong> Bewaard zolang de klacht actief is</li>
                </ul>

                <h2>Delen wij uw gegevens?</h2>
                <p>
                    Wij delen uw persoonlijke gegevens niet met derden, behalve:
                </p>
                <ul>
                    <li>Binnen de gemeente met medewerkers die uw klacht behandelen</li>
                    <li>Wanneer wij wettelijk verplicht zijn gegevens te verstrekken</li>
                </ul>

                <h2>Uw rechten</h2>
                <p>U heeft de volgende rechten betreffende uw persoonlijke gegevens:</p>
                <ul>
                    <li><strong>Inzage:</strong> U kunt opvragen welke gegevens wij van u hebben</li>
                    <li><strong>Rectificatie:</strong> U kunt onjuiste gegevens laten corrigeren</li>
                    <li><strong>Verwijdering:</strong> U kunt verzoeken uw gegevens te laten verwijderen</li>
                    <li><strong>Beperking:</strong> U kunt de verwerking van uw gegevens laten beperken</li>
                    <li><strong>Overdraagbaarheid:</strong> U kunt uw gegevens in een gestructureerd formaat opvragen</li>
                    <li><strong>Bezwaar:</strong> U kunt bezwaar maken tegen de verwerking van uw gegevens</li>
                </ul>

                <h2>Beveiliging</h2>
                <p>
                    Wij nemen passende technische en organisatorische maatregelen om uw gegevens te beschermen tegen:
                </p>
                <ul>
                    <li>Ongeautoriseerde toegang</li>
                    <li>Verlies of diefstal</li>
                    <li>Ongewenste wijziging</li>
                    <li>Onrechtmatige verwerking</li>
                </ul>

                <h2>Cookies</h2>
                <p>
                    Onze website gebruikt alleen technisch noodzakelijke cookies voor:
                </p>
                <ul>
                    <li>Het functioneren van het klachtenformulier</li>
                    <li>Beveiliging tegen misbruik (CSRF-bescherming)</li>
                    <li>Sessiemanagement voor beheerders</li>
                </ul>

                <h2>Uw rechten uitoefenen</h2>
                <p>
                    Wilt u gebruik maken van uw rechten? U kunt eenvoudig een verzoek indienen via ons online formulier:
                </p>
                <div class="bg-gemeente-blauw/5 border border-gemeente-blauw/20 p-4 rounded-lg mt-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gemeente-blauw mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-medium text-gemeente-blauw mb-1">Online gegevensverzoek indienen</p>
                            <a href="{{ route('data-subject.request-form') }}" 
                               class="text-gemeente-blauw hover:underline text-sm">
                                Ga naar het gegevensverzoek formulier →
                            </a>
                        </div>
                    </div>
                </div>

                <h2>Contact</h2>
                <p>
                    Heeft u vragen over deze privacyverklaring of wilt u telefonisch contact opnemen? 
                    Neem dan contact op met onze functionaris gegevensbescherming:
                </p>
                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                    <p class="mb-2"><strong>E-mail:</strong> privacy@gemeente.nl</p>
                    <p class="mb-2"><strong>Telefoon:</strong> 14 [gemeente-nummer]</p>
                    <p><strong>Post:</strong> Gemeente [Naam], t.a.v. Functionaris Gegevensbescherming, [Adres], [Postcode] [Plaats]</p>
                </div>

                <h2>Klachten</h2>
                <p>
                    Bent u niet tevreden over hoe wij omgaan met uw persoonlijke gegevens? 
                    Dan kunt u een klacht indienen bij de Autoriteit Persoonsgegevens via 
                    <a href="https://autoriteitpersoonsgegevens.nl" class="text-gemeente-blauw hover:underline" target="_blank" rel="noopener">
                        autoriteitpersoonsgegevens.nl
                    </a>.
                </p>

                <h2>Wijzigingen</h2>
                <p>
                    Wij kunnen deze privacyverklaring van tijd tot tijd aanpassen. 
                    De meest actuele versie vindt u altijd op deze pagina.
                </p>

                <p class="text-sm text-gray-600 mt-8">
                    <strong>Laatst bijgewerkt:</strong> {{ date('d-m-Y') }}
                </p>
            </div>

            <div class="mt-8 pt-8 border-t border-gray-200">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-gemeente-blauw bg-blue-50 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Terug naar homepage
                </a>
            </div>
        </div>
    </div>
</div>
@endsection