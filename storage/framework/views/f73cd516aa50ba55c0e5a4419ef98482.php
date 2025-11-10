<!DOCTYPE html>
<html lang="nl" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo $__env->yieldContent('title', 'Gemeente Klachtensysteem'); ?></title>
    
    <?php if (! empty(trim($__env->yieldContent('meta-description')))): ?>
        <meta name="description" content="<?php echo $__env->yieldContent('meta-description'); ?>">
    <?php endif; ?>
    
    <?php if (! empty(trim($__env->yieldContent('meta-keywords')))): ?>
        <meta name="keywords" content="<?php echo $__env->yieldContent('meta-keywords'); ?>">
    <?php endif; ?>
    
    <!-- Additional SEO and Accessibility Meta Tags -->
    <meta name="robots" content="index, follow">
    <meta name="author" content="Gemeente">
    <meta name="theme-color" content="#1a1f2e">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'Gemeente Klachtensysteem'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta-description', 'Meld eenvoudig problemen in uw omgeving bij de gemeente'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    

    
    <!-- Scripts and Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased bg-background text-foreground transition-colors duration-200">
    <div id="app">
        <!-- Navigation -->
        <?php
            $navigationItems = [
                [
                    'text' => 'Home',
                    'href' => route('home'),
                    'label' => 'Ga naar homepage',
                    'current' => request()->routeIs('home')
                ],
                [
                    'text' => 'Meld een probleem',
                    'href' => route('klacht.create'),
                    'label' => 'Meld een probleem bij de gemeente',
                    'current' => request()->routeIs('klacht.create')
                ],
                [
                    'text' => 'Track klacht',
                    'href' => route('klacht.track'),
                    'label' => 'Volg de status van uw klacht',
                    'current' => request()->routeIs('klacht.track*')
                ],
                [
                    'text' => 'Privacy',
                    'href' => route('privacy'),
                    'label' => 'Lees onze privacyverklaring',
                    'current' => request()->routeIs('privacy')
                ]
            ];

            // Add user-specific navigation items
            if (Auth::check()) {
                $navigationItems[] = [
                    'text' => 'Mijn Klachten',
                    'href' => route('user.dashboard'),
                    'label' => 'Bekijk uw klachten',
                    'current' => request()->routeIs('user.*')
                ];
            } else {
                $navigationItems[] = [
                    'text' => 'Inloggen',
                    'href' => route('login'),
                    'label' => 'Log in op uw account',
                    'current' => request()->routeIs('login')
                ];
            }
        ?>
        
        <?php if (isset($component)) { $__componentOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ab4f2c4ee157a21adc4a4f23d70c0c5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.navigation-menu','data' => ['items' => $navigationItems,'brand' => 'Gemeente Klachtensysteem','brandHref' => route('home'),'variant' => 'default']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.navigation-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($navigationItems),'brand' => 'Gemeente Klachtensysteem','brand-href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('home')),'variant' => 'default']); ?>
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->role === 'admin'): ?>
                    <!-- Admin Panel Access Button -->
                    <div class="relative ml-3">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105"
                           aria-label="Ga naar admin dashboard">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="hidden sm:inline">Admin Panel</span>
                            <span class="sm:hidden">Admin</span>
                        </a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Mobile slot for admin button -->
             <?php $__env->slot('mobileSlot', null, []); ?> 
                <?php if(auth()->guard()->check()): ?>
                    <?php if(Auth::user()->role === 'admin'): ?>
                        <div class="border-t border-border pt-3 mt-3">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" 
                               class="flex items-center gap-2 px-3 py-2 text-base font-bold text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-950 rounded-md transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                Admin Panel
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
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
        <main role="main" id="main-content">
            <!-- Skip to main content link for screen readers -->
            <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 bg-gemeente-blauw text-white px-4 py-2 z-50">
                Spring naar hoofdinhoud
            </a>
            
            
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
        
        <!-- Footer -->
        <footer class="bg-card text-card-foreground border-t border-border" role="contentinfo">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Gemeente Klachtensysteem</h3>
                        <p class="text-muted-foreground leading-relaxed">
                            Meld eenvoudig problemen in uw omgeving. 
                            Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Snelle links</h3>
                        <nav aria-label="Footer navigatie">
                            <ul class="space-y-3">
                                <li>
                                    <a href="<?php echo e(route('home')); ?>" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Ga naar homepage">
                                        Home
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('klacht.create')); ?>" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Meld een probleem bij de gemeente">
                                        Meld een probleem
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('privacy')); ?>" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Lees onze privacyverklaring">
                                        Privacyverklaring
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('data-subject.request-form')); ?>" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Dien een gegevensverzoek in">
                                        Gegevensverzoek (AVG)
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Contact</h3>
                        <div class="text-muted-foreground space-y-2">
                            <p>Telefoon: 14 [gemeente-nummer]</p>
                            <p>E-mail: info@gemeente.nl</p>
                            <p>Website: www.gemeente.nl</p>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-border mt-8 pt-8 text-center text-muted-foreground">
                    <p>&copy; <?php echo e(date('Y')); ?> Gemeente. Alle rechten voorbehouden.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
    

</body>
</html><?php /**PATH C:\Users\Marve\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/layouts/app.blade.php ENDPATH**/ ?>