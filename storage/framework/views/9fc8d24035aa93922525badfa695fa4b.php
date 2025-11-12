<?php $__env->startSection('title', $metaTags['title']); ?>
<?php $__env->startSection('meta-description', $metaTags['description']); ?>
<?php $__env->startSection('meta-keywords', $metaTags['keywords']); ?>

<?php $__env->startSection('content'); ?>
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

            <!-- Complaint Details -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Uw klacht</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <span class="text-sm font-medium text-gray-500">Klacht ID:</span>
                        <p class="text-lg font-mono text-gemeente-blauw">#<?php echo e($klacht->id); ?></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Datum:</span>
                        <p class="text-lg"><?php echo e($klacht->created_at->format('d-m-Y H:i')); ?></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Categorie:</span>
                        <p class="text-lg capitalize"><?php echo e(str_replace('_', ' ', $klacht->categorie)); ?></p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-500">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <?php echo e($klacht->status_label); ?>

                        </span>
                    </div>
                </div>

                <?php if($klacht->adres): ?>
                    <div class="mb-4">
                        <span class="text-sm font-medium text-gray-500">Locatie:</span>
                        <p class="text-lg"><?php echo e($klacht->adres); ?></p>
                    </div>
                <?php endif; ?>

                <div>
                    <span class="text-sm font-medium text-gray-500">Beschrijving:</span>
                    <p class="text-lg mt-1"><?php echo e($klacht->beschrijving); ?></p>
                </div>

                <?php if($klacht->fotos->count() > 0): ?>
                    <div class="mt-4">
                        <span class="text-sm font-medium text-gray-500">Bijgevoegde foto's:</span>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <?php $__currentLoopData = $klacht->fotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e($foto->url); ?>" 
                                     alt="Klacht foto" 
                                     class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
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
                            <li>• Bewaar het klacht ID (#<?php echo e($klacht->id); ?>) voor eventuele vragen</li>
                            <li>• De behandeltijd kan variëren afhankelijk van de aard van het probleem</li>
                            <li>• Bij spoedeisende situaties belt u direct naar 14 <?php echo e('[gemeente-nummer]'); ?></li>
                            <li>• Uw gegevens worden conform de AVG behandeld en na 6 maanden gearchiveerd</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Account Creation Prompt (for guests) -->
            <?php if(auth()->guard()->guest()): ?>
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
                            <a href="<?php echo e(route('register')); ?>" 
                               class="inline-flex items-center px-4 py-2 bg-gemeente-blauw text-white rounded-md hover:bg-blue-700 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                Account aanmaken
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('user.dashboard')); ?>" 
                       class="flex-1 text-center bg-gemeente-blauw text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200">
                        Naar mijn klachten
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('home')); ?>" 
                       class="flex-1 text-center bg-gemeente-blauw text-white px-6 py-3 rounded-md font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200">
                        Terug naar homepage
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('klacht.create')); ?>" 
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
                    <p class="mt-1">Vermeld altijd uw klacht ID: <span class="font-mono font-semibold">#<?php echo e($klacht->id); ?></span></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/klacht/success.blade.php ENDPATH**/ ?>