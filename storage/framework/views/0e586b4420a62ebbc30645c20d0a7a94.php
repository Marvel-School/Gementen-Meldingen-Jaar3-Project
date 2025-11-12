<?php $__env->startSection('title', $metaTags['title']); ?>
<?php $__env->startSection('meta-description', $metaTags['description']); ?>
<?php $__env->startSection('meta-keywords', $metaTags['keywords']); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section with Dark Animated Background -->
<div class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950">
    <!-- Decorative background elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-400/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="text-center">
            <!-- Badge -->
            <div class="inline-flex items-center px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-semibold mb-8 border border-white/30">
                <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                24/7 Beschikbaar
            </div>
            
            <!-- Main Heading -->
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-white mb-6 tracking-tight">
                Meld Problemen
                <span class="block text-cyan-400">
                    In Uw Omgeving
                </span>
            </h1>
            
            <p class="mt-6 text-xl sm:text-2xl text-blue-100 max-w-3xl mx-auto font-medium leading-relaxed">
                Eenvoudig, snel en effectief. Uw klacht bij de juiste personen in slechts 2 minuten.
            </p>
            
            <!-- CTA Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="<?php echo e(route('klacht.create')); ?>" 
                   class="pulse-button group relative inline-flex items-center px-8 py-4 bg-white text-blue-700 text-lg font-bold rounded-xl hover:bg-blue-50 transition-all shadow-2xl hover:shadow-white/50">
                    <svg class="w-6 h-6 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Meld Nu
                    <span class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
                </a>
                
                <a href="#hoe-werkt-het" 
                   class="inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white text-lg font-semibold rounded-xl hover:bg-white/20 transition-all border-2 border-white/30">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Hoe werkt het?
                </a>
            </div>
            
            <!-- Stats -->
            <div class="mt-16 grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                <div class="text-center">
                    <div class="text-4xl font-black text-white">1.2K+</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Opgeloste Klachten</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-black text-white">24u</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Gemiddelde Reactietijd</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl font-black text-white">98%</div>
                    <div class="text-blue-200 text-sm font-medium mt-1">Tevredenheid</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div id="hoe-werkt-het" class="bg-gradient-to-b from-slate-900 to-slate-950 py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-4">
                Hoe Werkt Het?
            </h2>
            <p class="text-xl text-blue-200 max-w-2xl mx-auto">
                In drie eenvoudige stappen lost u problemen op
            </p>
        </div>

<!-- Categories Section -->
<div class="py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-4">
                Meest Gemelde Problemen
            </h2>
            <p class="text-xl text-blue-200">
                Verschillende soorten klachten over de openbare ruimte
            </p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="group bg-gradient-to-br from-yellow-900 to-yellow-800 rounded-2xl p-6 hover:from-yellow-800 hover:to-yellow-700 transition-all cursor-pointer border-2 border-yellow-700 hover:border-yellow-500 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">💡</div>
                <h3 class="font-bold text-white text-lg">Straatverlichting</h3>
                <p class="text-sm text-yellow-200 mt-2">Kapotte lampen</p>
            </div>

            <div class="group bg-gradient-to-br from-green-900 to-green-800 rounded-2xl p-6 hover:from-green-800 hover:to-green-700 transition-all cursor-pointer border-2 border-green-700 hover:border-green-500 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🗑️</div>
                <h3 class="font-bold text-white text-lg">Zwerfvuil</h3>
                <p class="text-sm text-green-200 mt-2">Afval dumping</p>
            </div>

            <div class="group bg-gradient-to-br from-emerald-900 to-emerald-800 rounded-2xl p-6 hover:from-emerald-800 hover:to-emerald-700 transition-all cursor-pointer border-2 border-emerald-700 hover:border-emerald-500 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🌳</div>
                <h3 class="font-bold text-white text-lg">Groenvoorziening</h3>
                <p class="text-sm text-emerald-200 mt-2">Onderhoud groen</p>
            </div>

            <div class="group bg-gradient-to-br from-slate-800 to-slate-700 rounded-2xl p-6 hover:from-slate-700 hover:to-slate-600 transition-all cursor-pointer border-2 border-slate-600 hover:border-slate-500 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">🛣️</div>
                <h3 class="font-bold text-white text-lg">Wegdek</h3>
                <p class="text-sm text-gray-300 mt-2">Gaten, scheuren</p>
            </div>

            <div class="group bg-gradient-to-br from-blue-900 to-blue-800 rounded-2xl p-6 hover:from-blue-800 hover:to-blue-700 transition-all cursor-pointer border-2 border-blue-700 hover:border-blue-500 hover:shadow-xl">
                <div class="text-5xl mb-3 group-hover:scale-110 transition-transform">📋</div>
                <h3 class="font-bold text-white text-lg">Overig</h3>
                <p class="text-sm text-blue-200 mt-2">Andere problemen</p>
            </div>
        </div>
    </div>
</div>

<!-- Final CTA Section -->
<div class="bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 py-20 border-t border-slate-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-black text-white mb-6">
            Klaar Om Te Beginnen?
        </h2>
        <p class="text-xl text-blue-200 mb-10 max-w-2xl mx-auto">
            Meld uw probleem nu en help uw omgeving schoner en veiliger te maken.
        </p>
        <a href="<?php echo e(route('klacht.create')); ?>" 
           class="inline-flex items-center px-10 py-5 bg-blue-600 text-white text-xl font-bold rounded-2xl hover:bg-blue-500 transition-all shadow-2xl hover:shadow-blue-500/50 hover:scale-105">
            <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            Start Nu Gratis
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/home/index.blade.php ENDPATH**/ ?>