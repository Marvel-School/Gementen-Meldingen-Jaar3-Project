<?php $__env->startSection('title', $metaTags['title']); ?>
<?php $__env->startSection('meta-description', $metaTags['description']); ?>
<?php $__env->startSection('meta-keywords', $metaTags['keywords']); ?>

<?php $__env->startSection('content'); ?>
<!-- Modern Privacy Page -->
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800">
    <!-- Hero Header -->
    <div class="bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center mb-6">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
            </div>
            <h1 class="text-4xl lg:text-5xl font-black text-center mb-4">Privacyverklaring</h1>
            <p class="text-xl text-blue-100 text-center max-w-3xl mx-auto">
                Uw privacy is belangrijk voor ons. Lees hoe wij uw gegevens beschermen conform de AVG/GDPR.
            </p>
            <div class="flex justify-center mt-8">
                <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold border border-white/30">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    AVG/GDPR Compliant
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation -->
    <div class="sticky top-0 z-10 bg-slate-800/95 backdrop-blur-sm border-b border-slate-700 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between overflow-x-auto">
                <div class="flex space-x-4 text-sm">
                    <a href="#gegevens" class="text-gray-300 hover:text-blue-400 font-medium whitespace-nowrap transition-colors">📊 Gegevens</a>
                    <a href="#rechten" class="text-gray-300 hover:text-blue-400 font-medium whitespace-nowrap transition-colors">⚖️ Uw Rechten</a>
                    <a href="#beveiliging" class="text-gray-300 hover:text-blue-400 font-medium whitespace-nowrap transition-colors">🔒 Beveiliging</a>
                    <a href="#contact" class="text-gray-300 hover:text-blue-400 font-medium whitespace-nowrap transition-colors">📧 Contact</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Introduction Card -->
        <div class="bg-gradient-to-br from-blue-900/30 to-purple-900/30 border border-blue-600/50 rounded-2xl p-8 mb-8">
            <div class="flex items-start space-x-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white mb-3">Inleiding</h2>
                    <p class="text-gray-300 leading-relaxed">
                        Deze privacyverklaring legt uit hoe wij omgaan met uw persoonlijke gegevens wanneer u gebruik maakt van het Gemeente Klachtensysteem. 
                        Wij respecteren uw privacy en handelen conform de Algemene Verordening Gegevensbescherming (AVG/GDPR).
                    </p>
                </div>
            </div>
        </div>

        <!-- Data Collection Section -->
        <div id="gegevens" class="mb-12 scroll-mt-24">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center mr-4">
                    <span class="text-2xl">📊</span>
                </div>
                <h2 class="text-3xl font-black text-white">Welke Gegevens Verzamelen Wij?</h2>
            </div>
            
            <p class="text-gray-300 mb-6 text-lg">Wij verzamelen alleen de gegevens die noodzakelijk zijn voor het behandelen van uw klacht:</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-800 rounded-xl p-6 border-2 border-slate-700 hover:border-green-500 hover:shadow-lg transition-all">
                    <div class="flex items-start">
                        <div class="text-3xl mr-4">👤</div>
                        <div>
                            <h3 class="font-bold text-white mb-2">Contactgegevens</h3>
                            <p class="text-gray-300 text-sm">Uw naam en e-mailadres</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-2 border-slate-700 hover:border-green-500 hover:shadow-lg transition-all">
                    <div class="flex items-start">
                        <div class="text-3xl mr-4">📝</div>
                        <div>
                            <h3 class="font-bold text-white mb-2">Klachtgegevens</h3>
                            <p class="text-gray-300 text-sm">Categorie, beschrijving en foto's</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-2 border-slate-700 hover:border-green-500 hover:shadow-lg transition-all">
                    <div class="flex items-start">
                        <div class="text-3xl mr-4">📍</div>
                        <div>
                            <h3 class="font-bold text-white mb-2">Locatiegegevens</h3>
                            <p class="text-gray-300 text-sm">GPS-coördinaten of adres</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-2 border-slate-700 hover:border-green-500 hover:shadow-lg transition-all">
                    <div class="flex items-start">
                        <div class="text-3xl mr-4">💻</div>
                        <div>
                            <h3 class="font-bold text-white mb-2">Technische gegevens</h3>
                            <p class="text-gray-300 text-sm">IP-adres (gehashed na 30 dagen)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Retention -->
        <div class="mb-12">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center mr-4">
                    <span class="text-2xl">⏱️</span>
                </div>
                <h2 class="text-3xl font-black text-white">Hoe Lang Bewaren Wij Uw Gegevens?</h2>
            </div>
            
            <div class="bg-gradient-to-br from-amber-900/30 to-orange-900/30 rounded-2xl p-8 border-2 border-amber-700">
                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-amber-400 rounded-full mr-3"></div>
                        <p class="text-gray-200"><strong class="text-white">Klachtgegevens:</strong> Automatisch gearchiveerd na 6 maanden</p>
                    </div>
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-amber-400 rounded-full mr-3"></div>
                        <p class="text-gray-200"><strong class="text-white">IP-adressen:</strong> Gehashed na 30 dagen voor privacybescherming</p>
                    </div>
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-amber-400 rounded-full mr-3"></div>
                        <p class="text-gray-200"><strong class="text-white">Foto's:</strong> Bewaard zolang de klacht actief is</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Your Rights Section -->
        <div id="rechten" class="mb-12 scroll-mt-24">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mr-4">
                    <span class="text-2xl">⚖️</span>
                </div>
                <h2 class="text-3xl font-black text-white">Uw Rechten</h2>
            </div>
            
            <p class="text-gray-300 mb-6 text-lg">U heeft de volgende rechten betreffende uw persoonlijke gegevens:</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-purple-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">👁️</span> Inzage
                    </h3>
                    <p class="text-gray-300 text-sm">Opvragen welke gegevens wij van u hebben</p>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-blue-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">✏️</span> Rectificatie
                    </h3>
                    <p class="text-gray-300 text-sm">Onjuiste gegevens laten corrigeren</p>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-red-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">🗑️</span> Verwijdering
                    </h3>
                    <p class="text-gray-300 text-sm">Verzoeken uw gegevens te laten verwijderen</p>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-yellow-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">⏸️</span> Beperking
                    </h3>
                    <p class="text-gray-300 text-sm">Verwerking van uw gegevens beperken</p>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-green-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">📦</span> Overdraagbaarheid
                    </h3>
                    <p class="text-gray-300 text-sm">Gegevens in gestructureerd formaat opvragen</p>
                </div>
                
                <div class="bg-slate-800 rounded-xl p-6 border-l-4 border-orange-500 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="font-bold text-white mb-2 flex items-center">
                        <span class="text-xl mr-2">🚫</span> Bezwaar
                    </h3>
                    <p class="text-gray-300 text-sm">Bezwaar maken tegen verwerking</p>
                </div>
            </div>

            <!-- CTA for Data Request -->
            <div class="mt-8 bg-gradient-to-r from-blue-700 to-cyan-600 rounded-2xl p-8 text-white">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-4 md:mb-0">
                        <h3 class="text-2xl font-bold mb-2">Uw Rechten Uitoefenen?</h3>
                        <p class="text-purple-100">Dien eenvoudig een verzoek in via ons online formulier</p>
                    </div>
                    <a href="<?php echo e(route('data-subject.request-form')); ?>" 
                       class="relative z-10 inline-flex items-center px-6 py-3 bg-white text-blue-700 font-bold rounded-xl hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl hover:scale-105">
                        Gegevensverzoek Indienen
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Security Section -->
        <div id="beveiliging" class="mb-12 scroll-mt-24">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-pink-600 rounded-xl flex items-center justify-center mr-4">
                    <span class="text-2xl">🔒</span>
                </div>
                <h2 class="text-3xl font-black text-white">Beveiliging</h2>
            </div>
            
            <div class="bg-gradient-to-br from-red-900/30 to-pink-900/30 rounded-2xl p-8 border-2 border-red-700">
                <p class="text-gray-200 mb-6 text-lg font-medium">Wij nemen passende technische en organisatorische maatregelen om uw gegevens te beschermen tegen:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-gray-200 font-medium">Ongeautoriseerde toegang</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-gray-200 font-medium">Verlies of diefstal</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-gray-200 font-medium">Ongewenste wijziging</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-gray-200 font-medium">Onrechtmatige verwerking</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div id="contact" class="mb-12 scroll-mt-24">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center mr-4">
                    <span class="text-2xl">📧</span>
                </div>
                <h2 class="text-3xl font-black text-white">Contact</h2>
            </div>
            
            <div class="bg-slate-800 rounded-2xl p-8 border-2 border-slate-700 shadow-lg">
                <p class="text-gray-300 mb-6">
                    Heeft u vragen over deze privacyverklaring of wilt u contact opnemen? 
                    Neem dan contact op met onze functionaris gegevensbescherming:
                </p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-start">
                        <div class="w-10 h-10 bg-blue-900 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400 mb-1">E-mail</p>
                            <p class="font-bold text-white">privacy@gemeente.nl</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-10 h-10 bg-green-900 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400 mb-1">Telefoon</p>
                            <p class="font-bold text-white">14 [gemeente]</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-10 h-10 bg-purple-900 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400 mb-1">Post</p>
                            <p class="font-bold text-white text-sm">Gemeente [Naam]<br>t.a.v. FG</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div class="bg-slate-800 rounded-2xl p-6 text-center border-2 border-slate-700">
            <p class="text-sm text-gray-300 mb-2">
                <strong>Laatst bijgewerkt:</strong> <?php echo e(date('d-m-Y')); ?>

            </p>
            <p class="text-xs text-gray-400">
                Wij kunnen deze privacyverklaring van tijd tot tijd aanpassen. De meest actuele versie vindt u altijd op deze pagina.
            </p>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="<?php echo e(route('home')); ?>" 
               class="inline-flex items-center px-6 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-700 transition-all shadow-lg hover:shadow-xl hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Terug naar Homepage
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Marve\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/home/privacy.blade.php ENDPATH**/ ?>