

<?php $__env->startSection('title', $metaTags['title']); ?>
<?php $__env->startSection('meta-description', $metaTags['description']); ?>
<?php $__env->startSection('meta-keywords', $metaTags['keywords']); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 pt-24 pb-8 relative z-0">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php if (isset($component)) { $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.card','data' => ['dark' => true,'class' => 'p-8 bg-slate-800/50 backdrop-blur-sm border-slate-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['dark' => true,'class' => 'p-8 bg-slate-800/50 backdrop-blur-sm border-slate-700']); ?>
             <?php $__env->slot('cardHeader', null, []); ?> 
                <h1 class="text-3xl font-bold text-white mb-4">Gegevensverzoek (AVG/GDPR)</h1>
                <p class="text-gray-300 leading-relaxed">
                    Op basis van de Algemene Verordening Gegevensbescherming (AVG) heeft u verschillende rechten betreffende uw persoonlijke gegevens. 
                    Gebruik dit formulier om een verzoek in te dienen voor inzage, correctie, verwijdering of andere rechten.
                </p>
             <?php $__env->endSlot(); ?>

            <?php if(session('success')): ?>
                <div class="mb-6">
                    <?php if (isset($component)) { $__componentOriginal746de018ded8594083eb43be3f1332e1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal746de018ded8594083eb43be3f1332e1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.alert','data' => ['variant' => 'success']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'success']); ?>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm font-medium"><?php echo e(session('success')); ?></p>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal746de018ded8594083eb43be3f1332e1)): ?>
<?php $attributes = $__attributesOriginal746de018ded8594083eb43be3f1332e1; ?>
<?php unset($__attributesOriginal746de018ded8594083eb43be3f1332e1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal746de018ded8594083eb43be3f1332e1)): ?>
<?php $component = $__componentOriginal746de018ded8594083eb43be3f1332e1; ?>
<?php unset($__componentOriginal746de018ded8594083eb43be3f1332e1); ?>
<?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('data-subject.handle-request')); ?>" class="space-y-6">
                <?php echo csrf_field(); ?>

                <!-- Request Type -->
                <div>
                    <label for="request_type" class="block text-sm font-medium text-gray-300 mb-2">
                        Type verzoek <span class="text-red-500">*</span>
                    </label>
                    <select id="request_type" 
                            name="request_type" 
                            class="w-full px-3 py-2 border border-slate-600 bg-slate-700 text-white rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw <?php $__errorArgs = ['request_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required>
                        <option value="">Selecteer een verzoektype</option>
                        <option value="access" <?php echo e(old('request_type') == 'access' ? 'selected' : ''); ?>>
                            Inzage - Ik wil weten welke gegevens u van mij heeft
                        </option>
                        <option value="rectification" <?php echo e(old('request_type') == 'rectification' ? 'selected' : ''); ?>>
                            Correctie - Ik wil onjuiste gegevens laten corrigeren
                        </option>
                        <option value="erasure" <?php echo e(old('request_type') == 'erasure' ? 'selected' : ''); ?>>
                            Verwijdering - Ik wil mijn gegevens laten verwijderen
                        </option>
                        <option value="portability" <?php echo e(old('request_type') == 'portability' ? 'selected' : ''); ?>>
                            Overdraagbaarheid - Ik wil mijn gegevens in een gestructureerd formaat
                        </option>
                        <option value="restriction" <?php echo e(old('request_type') == 'restriction' ? 'selected' : ''); ?>>
                            Beperking - Ik wil de verwerking van mijn gegevens beperken
                        </option>
                        <option value="objection" <?php echo e(old('request_type') == 'objection' ? 'selected' : ''); ?>>
                            Bezwaar - Ik maak bezwaar tegen de verwerking van mijn gegevens
                        </option>
                    </select>
                    <?php $__errorArgs = ['request_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Personal Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="naam" class="block text-sm font-medium text-gray-300 mb-2">
                            Volledige naam <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="naam" 
                               name="naam" 
                               value="<?php echo e(old('naam')); ?>"
                               class="w-full px-3 py-2 border border-slate-600 bg-slate-700 text-white rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw <?php $__errorArgs = ['naam'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               required
                               maxlength="100">
                        <?php $__errorArgs = ['naam'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            E-mailadres <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo e(old('email')); ?>"
                               class="w-full px-3 py-2 border border-slate-600 bg-slate-700 text-white rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               required
                               maxlength="255">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p class="mt-1 text-sm text-gray-300">
                            Dit moet het e-mailadres zijn dat u heeft gebruikt bij het indienen van klachten.
                        </p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="beschrijving" class="block text-sm font-medium text-gray-300 mb-2">
                        Beschrijving van uw verzoek <span class="text-red-500">*</span>
                    </label>
                    <textarea id="beschrijving" 
                              name="beschrijving" 
                              rows="4"
                              class="w-full px-3 py-2 border border-slate-600 bg-slate-700 text-white rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw <?php $__errorArgs = ['beschrijving'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                              required
                              maxlength="1000"
                              placeholder="Beschrijf uw verzoek zo specifiek mogelijk. Bij een correctieverzoek, geef aan welke gegevens onjuist zijn en wat de juiste gegevens zouden moeten zijn."><?php echo e(old('beschrijving')); ?></textarea>
                    <?php $__errorArgs = ['beschrijving'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <p class="mt-1 text-sm text-gray-300">
                        <span id="beschrijving-count">0</span>/1000 karakters
                    </p>
                </div>

                <!-- Verification Information -->
                <div>
                    <label for="verificatie_info" class="block text-sm font-medium text-gray-300 mb-2">
                        Verificatie-informatie (optioneel)
                    </label>
                    <textarea id="verificatie_info" 
                              name="verificatie_info" 
                              rows="3"
                              class="w-full px-3 py-2 border border-slate-600 bg-slate-700 text-white rounded-md shadow-sm focus:outline-none focus:ring-gemeente-blauw focus:border-gemeente-blauw <?php $__errorArgs = ['verificatie_info'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                              maxlength="500"
                              placeholder="Om uw identiteit te verifiëren, kunt u hier aanvullende informatie verstrekken zoals klacht-ID's, data van indiening, of andere details die alleen u zou kunnen weten."><?php echo e(old('verificatie_info')); ?></textarea>
                    <?php $__errorArgs = ['verificatie_info'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <p class="mt-1 text-sm text-gray-300">
                        Deze informatie helpt ons uw identiteit te verifiëren. <span id="verificatie-count">0</span>/500 karakters
                    </p>
                </div>

                <!-- Information Box -->
                <div class="bg-blue-900/30 border border-blue-600 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-200">Belangrijk om te weten</h3>
                            <div class="mt-2 text-sm text-blue-300">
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
                    <a href="<?php echo e(route('privacy')); ?>" 
                       class="text-gemeente-blauw hover:underline text-sm">
                        Lees onze privacyverklaring
                    </a>
                    
                    <button type="submit" 
                            class="bg-gemeente-blauw text-white px-6 py-3 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw transition-colors duration-200 font-medium">
                        Verzoek indienen
                    </button>
                </div>
            </form>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $attributes = $__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__attributesOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93)): ?>
<?php $component = $__componentOriginaldae4cd48acb67888a4631e1ba48f2f93; ?>
<?php unset($__componentOriginaldae4cd48acb67888a4631e1ba48f2f93); ?>
<?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Marve\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/data-subject/request-form.blade.php ENDPATH**/ ?>