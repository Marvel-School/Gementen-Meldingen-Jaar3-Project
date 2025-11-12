<?php $__env->startSection('title', $metaTags['title']); ?>
<?php $__env->startSection('meta-description', $metaTags['description']); ?>
<?php $__env->startSection('meta-keywords', $metaTags['keywords']); ?>

<?php $__env->startPush('styles'); ?>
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
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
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
            <form action="<?php echo e(route('klacht.store')); ?>" method="POST" enctype="multipart/form-data" id="klacht-form">
                <?php echo csrf_field(); ?>
                
                <!-- General Error Message -->
                <?php if($errors->has('general')): ?>
                    <div class="mb-6">
                        <?php if (isset($component)) { $__componentOriginal746de018ded8594083eb43be3f1332e1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal746de018ded8594083eb43be3f1332e1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.alert','data' => ['variant' => 'destructive']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'destructive']); ?>
                            <?php echo e($errors->first('general')); ?>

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

                <!-- Personal Information -->
                <div class="mb-10">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center mr-4">
                            <span class="text-2xl">👤</span>
                        </div>
                        <h2 class="text-2xl font-black text-white">Uw Gegevens</h2>
                    </div>
                    
                    <?php if(auth()->guard()->check()): ?>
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
                    <?php endif; ?>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['type' => 'text','id' => 'naam','name' => 'naam','label' => 'Naam','value' => old('naam', Auth::user()->name ?? ''),'maxlength' => '100','required' => true,'error' => $errors->first('naam')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'text','id' => 'naam','name' => 'naam','label' => 'Naam','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('naam', Auth::user()->name ?? '')),'maxlength' => '100','required' => true,'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('naam'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>

                        <!-- Email -->
                        <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['type' => 'email','id' => 'email','name' => 'email','label' => 'E-mailadres','value' => old('email', Auth::user()->email ?? ''),'maxlength' => '255','required' => true,'error' => $errors->first('email')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'email','id' => 'email','name' => 'email','label' => 'E-mailadres','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('email', Auth::user()->email ?? '')),'maxlength' => '255','required' => true,'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('email'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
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
                            class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 <?php $__errorArgs = ['categorie'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-destructive focus:ring-destructive <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        >
                            <option value="">Selecteer een categorie</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php echo e(old('categorie') == $value ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        
                        <?php if($errors->has('categorie')): ?>
                            <p class="text-sm text-destructive mt-2" role="alert"><?php echo e($errors->first('categorie')); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <?php if (isset($component)) { $__componentOriginal62d1193389a71cd99ff302a00abbf991 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal62d1193389a71cd99ff302a00abbf991 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.textarea','data' => ['id' => 'beschrijving','name' => 'beschrijving','label' => 'Beschrijving','rows' => '5','maxlength' => '500','placeholder' => 'Beschrijf het probleem zo duidelijk mogelijk...','value' => old('beschrijving'),'required' => true,'error' => $errors->first('beschrijving'),'dataCharacterCounter' => '500','dataWarningThreshold' => '0.8','dataDangerThreshold' => '0.9']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'beschrijving','name' => 'beschrijving','label' => 'Beschrijving','rows' => '5','maxlength' => '500','placeholder' => 'Beschrijf het probleem zo duidelijk mogelijk...','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('beschrijving')),'required' => true,'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('beschrijving')),'data-character-counter' => '500','data-warning-threshold' => '0.8','data-danger-threshold' => '0.9']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal62d1193389a71cd99ff302a00abbf991)): ?>
<?php $attributes = $__attributesOriginal62d1193389a71cd99ff302a00abbf991; ?>
<?php unset($__attributesOriginal62d1193389a71cd99ff302a00abbf991); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal62d1193389a71cd99ff302a00abbf991)): ?>
<?php $component = $__componentOriginal62d1193389a71cd99ff302a00abbf991; ?>
<?php unset($__componentOriginal62d1193389a71cd99ff302a00abbf991); ?>
<?php endif; ?>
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
                            
                            <?php if($errors->has('fotos') || $errors->has('fotos.*')): ?>
                                <div class="mt-4 p-4 bg-red-600 border-2 border-red-700 rounded-lg">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-white mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                                        </svg>
                                        <p class="text-sm text-white font-semibold">
                                            <?php echo e($errors->first('fotos') ?: $errors->first('fotos.*')); ?>

                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>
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
                    <?php if (isset($component)) { $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.input','data' => ['type' => 'text','id' => 'adres','name' => 'adres','label' => 'Adres','value' => old('adres'),'maxlength' => '255','placeholder' => 'Bijv. Hoofdstraat 123, Amsterdam','error' => $errors->first('adres') ?: $errors->first('latitude')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'text','id' => 'adres','name' => 'adres','label' => 'Adres','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('adres')),'maxlength' => '255','placeholder' => 'Bijv. Hoofdstraat 123, Amsterdam','error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->first('adres') ?: $errors->first('latitude'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $attributes = $__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__attributesOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46)): ?>
<?php $component = $__componentOriginal65bd7e7dbd93cec773ad6501ce127e46; ?>
<?php unset($__componentOriginal65bd7e7dbd93cec773ad6501ce127e46); ?>
<?php endif; ?>

                    <!-- Hidden GPS fields -->
                    <input type="hidden" id="latitude" name="latitude" value="<?php echo e(old('latitude')); ?>">
                    <input type="hidden" id="longitude" name="longitude" value="<?php echo e(old('longitude')); ?>">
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
                            href="<?php echo e(route('home')); ?>"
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // The complaint form is automatically initialized by app.js
    // This script is just for debugging
    console.log('Complaint form page loaded');
    console.log('Form element:', document.getElementById('klacht-form'));
    console.log('Location button:', document.getElementById('get-location-btn'));
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/klacht/create.blade.php ENDPATH**/ ?>