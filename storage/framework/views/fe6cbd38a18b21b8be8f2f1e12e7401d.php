<!DOCTYPE html>
<html lang="nl" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo $__env->yieldContent('title', 'Admin - Gemeente Klachtensysteem'); ?></title>
    
    <?php if (! empty(trim($__env->yieldContent('meta-description')))): ?>
        <meta name="description" content="<?php echo $__env->yieldContent('meta-description'); ?>">
    <?php endif; ?>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Dark theme permanently enabled -->
    <script>
        // Force dark mode immediately to prevent FOUC
        document.documentElement.setAttribute('data-theme', 'dark');
        document.documentElement.classList.add('dark');
    </script>
    
    <!-- Scripts and Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Admin High Contrast CSS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/admin-high-contrast.css']); ?>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gradient-to-b from-slate-900 to-slate-800 admin-layout" data-admin-layout>
    <div id="app">
        <!-- Admin Navigation -->
        <?php
            $dashboardIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
            </svg>';
            
            $mapIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
            </svg>';
            
            $gdprIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>';
            
            $logoutIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>';
            
            $adminNavigationItems = [
                [
                    'text' => 'Dashboard',
                    'href' => route('admin.dashboard'),
                    'label' => 'Dashboard',
                    'icon' => $dashboardIcon,
                    'current' => request()->routeIs('admin.dashboard')
                ],
                [
                    'text' => 'Kaart',
                    'href' => route('admin.kaart'),
                    'label' => 'Kaart',
                    'icon' => $mapIcon,
                    'current' => request()->routeIs('admin.kaart')
                ],
                [
                    'text' => 'Data Beheer',
                    'href' => route('admin.gdpr'),
                    'label' => 'Data Management',
                    'icon' => $gdprIcon,
                    'current' => request()->routeIs('admin.gdpr')
                ]
            ];
        ?>
        
        <?php if (isset($component)) { $__componentOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.navigation-menu','data' => ['items' => $adminNavigationItems,'brand' => 'Admin - Gemeente Klachtensysteem','brandHref' => route('admin.dashboard'),'variant' => 'admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.navigation-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($adminNavigationItems),'brand' => 'Admin - Gemeente Klachtensysteem','brand-href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('admin.dashboard')),'variant' => 'admin']); ?>
            <!-- View Public Site Button -->
            <div class="relative ml-3">
                <a href="<?php echo e(route('home')); ?>" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105"
                   aria-label="Bekijk publieke website">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="hidden lg:inline">Publieke Site</span>
                    <span class="lg:hidden">Publiek</span>
                </a>
            </div>
            
            <!-- User Menu in Desktop Navigation -->
            <div class="relative ml-3">
                <div class="flex items-center space-x-4">
                    <span class="text-blue-100 text-sm">
                        Welkom, <?php echo e(Auth::user()->name); ?>

                    </span>
                    <form method="POST" action="<?php echo e(route('admin.logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" 
                                class="text-blue-100 hover:text-white px-3 py-2 text-sm font-medium transition-colors duration-200"
                                aria-label="Uitloggen">
                            <?php echo $logoutIcon; ?>

                            Uitloggen
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Mobile slot for user menu -->
             <?php $__env->slot('mobileSlot', null, []); ?> 
                <div class="border-t border-blue-700 pt-3 mt-3">
                    <!-- View Public Site Button (Mobile) -->
                    <a href="<?php echo e(route('home')); ?>" 
                       class="flex items-center gap-2 px-3 py-2 mb-2 text-base font-bold text-green-400 hover:text-green-300 hover:bg-blue-700 rounded-md transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Bekijk Publieke Site
                    </a>
                    
                    <div class="px-3 py-2 text-sm text-blue-200">
                        Welkom, <?php echo e(Auth::user()->name); ?>

                    </div>
                    <form method="POST" action="<?php echo e(route('admin.logout')); ?>" class="block">
                        <?php echo csrf_field(); ?>
                        <button type="submit" 
                                class="w-full text-left px-3 py-2 text-base font-medium text-blue-100 hover:text-white hover:bg-blue-700 rounded-md transition-colors duration-200">
                            <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Uitloggen
                        </button>
                    </form>
                </div>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5)): ?>
<?php $attributes = $__attributesOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5; ?>
<?php unset($__attributesOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5)): ?>
<?php $component = $__componentOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5; ?>
<?php unset($__componentOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5); ?>
<?php endif; ?>
        
        <!-- Main Content -->
        <main class="min-h-screen">
            
            <?php if (isset($component)) { $__componentOriginal5b09c79149dfb771c232996af5f9dae4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5b09c79149dfb771c232996af5f9dae4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash-messages','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash-messages'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5b09c79149dfb771c232996af5f9dae4)): ?>
<?php $attributes = $__attributesOriginal5b09c79149dfb771c232996af5f9dae4; ?>
<?php unset($__attributesOriginal5b09c79149dfb771c232996af5f9dae4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5b09c79149dfb771c232996af5f9dae4)): ?>
<?php $component = $__componentOriginal5b09c79149dfb771c232996af5f9dae4; ?>
<?php unset($__componentOriginal5b09c79149dfb771c232996af5f9dae4); ?>
<?php endif; ?>
            
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
    
    <script>
        // Session timeout warning (30 minutes = 1800 seconds)
        document.addEventListener('DOMContentLoaded', function() {
            let sessionTimeout = 1800; // 30 minutes in seconds
            let warningShown = false;
            
            function showSessionWarning() {
                if (!warningShown) {
                    warningShown = true;
                    if (confirm('Uw sessie verloopt over 5 minuten. Klik OK om uw sessie te verlengen.')) {
                        // Refresh the page to extend session
                        window.location.reload();
                    }
                }
            }
            
            // Show warning 5 minutes before session expires
            setTimeout(showSessionWarning, (sessionTimeout - 300) * 1000);
            
            // Auto logout after session expires
            setTimeout(function() {
                alert('Uw sessie is verlopen. U wordt automatisch uitgelogd.');
                window.location.href = '<?php echo e(route("admin.login")); ?>';
            }, sessionTimeout * 1000);
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/layouts/admin.blade.php ENDPATH**/ ?>