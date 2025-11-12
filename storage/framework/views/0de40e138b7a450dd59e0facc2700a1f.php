<?php $__env->startSection('title', 'Kaart - Admin - Gemeente Klachtensysteem'); ?>
<?php $__env->startSection('meta-description', 'Kaartweergave van alle klachten voor beheerders'); ?>

<?php $__env->startPush('styles'); ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
      crossorigin="" />

<style>
    /* Prevent page scroll on map page */
    body.map-page {
        overflow: hidden;
        height: 100vh;
    }
    
    body.map-page main {
        height: 100vh;
        overflow: hidden;
    }
    
    .admin-map-container {
        height: calc(100vh - 120px);
        position: relative;
        display: flex;
        gap: 1rem;
        padding: 1rem;
        overflow: hidden;
    }
    
    .map-controls {
        flex-shrink: 0;
        width: 300px;
        background: hsl(var(--card) / 0.5);
        border: 1px solid hsl(var(--border) / 0.3);
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px hsl(var(--border) / 0.5);
        padding: 1rem;
        max-height: calc(100vh - 140px);
        overflow-y: auto;
    }
    
    .map-wrapper {
        flex: 1;
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px hsl(var(--border) / 0.3);
    }
    
    .status-filter {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        border: 2px solid hsl(var(--border) / 0.5);
        border-radius: 0.5rem;
        background: hsl(var(--primary) / 0.2);
        color: hsl(var(--foreground));
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .status-filter:hover {
        border-color: hsl(var(--primary));
        background-color: hsl(var(--primary) / 0.3);
    }
    
    .status-filter.active {
        border-color: hsl(var(--primary));
        background: linear-gradient(135deg, hsl(var(--primary)) 0%, hsl(var(--primary) / 0.8) 100%);
        color: hsl(var(--primary-foreground));
    }
    
    .map-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-item {
        text-align: center;
        padding: 0.5rem;
        background: hsl(var(--primary) / 0.2);
        border: 1px solid hsl(var(--border));
        border-radius: 0.375rem;
    }
    
    .stat-number {
        display: block;
        font-size: 1.25rem;
        font-weight: 700;
        color: hsl(var(--primary));
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: hsl(var(--muted-foreground));
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    #filter-indicator {
        background: hsl(var(--warning) / 0.2);
        color: hsl(var(--warning-foreground));
        border: 1px solid hsl(var(--warning) / 0.5);
        padding: 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        text-align: center;
        margin-bottom: 1rem;
    }
    
    #admin-map {
        width: 100%;
        height: 100%;
        min-height: 500px;
    }
    
    /* Dark mode button overrides */
    .map-controls button[id] {
        background: hsl(var(--primary) / 0.3) !important;
        border: 2px solid hsl(var(--primary) / 0.5) !important;
        color: hsl(var(--foreground)) !important;
    }
    
    .map-controls button[id]:hover {
        background: hsl(var(--primary) / 0.4) !important;
        border-color: hsl(var(--primary)) !important;
        color: hsl(var(--primary-foreground)) !important;
    }
    
    /* Dark mode select dropdown */
    .map-controls select {
        background-color: hsl(var(--primary) / 0.3) !important;
        border: 2px solid hsl(var(--primary) / 0.5) !important;
        color: hsl(var(--foreground)) !important;
    }
    
    .map-controls select:focus {
        border-color: hsl(var(--primary-light)) !important;
        box-shadow: 0 0 0 3px hsl(var(--primary) / 0.2) !important;
    }
    
    .map-controls select option {
        background-color: hsl(var(--card)) !important;
        color: hsl(var(--card-foreground)) !important;
    }
    
    /* Hide mobile-only elements on desktop */
    .map-controls-header {
        display: none;
    }
    
    /* Mobile filter toggle button */
    .filter-toggle-btn {
        display: none;
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        background: hsl(var(--primary));
        color: hsl(var(--primary-foreground));
        border: none;
        border-radius: 50%;
        width: 56px;
        height: 56px;
        box-shadow: 0 4px 12px hsl(0 0% 0% / 0.3);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .filter-toggle-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 16px hsl(0 0% 0% / 0.4);
    }
    
    .filter-toggle-btn svg {
        width: 24px;
        height: 24px;
    }
    
    @media (max-width: 768px) {
        .admin-map-container {
            flex-direction: column;
            height: 100vh;
            min-height: 100vh;
            padding: 0;
            gap: 0;
            overflow: hidden;
        }
        
        .filter-toggle-btn {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .map-controls {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            max-height: 100vh;
            z-index: 999;
            transform: translateY(-100%);
            transition: transform 0.3s ease;
            padding: 1rem;
            padding-top: 3.5rem;
            border-radius: 0;
            overflow-y: auto;
        }
        
        .map-controls.active {
            transform: translateY(0);
        }
        
        .map-controls-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid hsl(var(--border));
        }
        
        .map-controls-close {
            background: hsl(var(--destructive) / 0.2);
            color: hsl(var(--destructive-foreground));
            border: 1px solid hsl(var(--destructive));
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .map-controls-close:hover {
            background: hsl(var(--destructive) / 0.3);
        }
        
        .map-wrapper {
            height: 100vh;
            width: 100%;
            flex: 1;
        }
        
        .map-wrapper #map {
            height: 100% !important;
        }
        
        .map-stats {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.5rem;
        }
        
        .stat-item {
            padding: 0.75rem 0.5rem;
        }
        
        .stat-number {
            font-size: 1.5rem;
        }
        
        .stat-label {
            font-size: 0.7rem;
        }
        
        .status-filter {
            padding: 0.625rem 1rem;
            font-size: 0.9rem;
        }
    }

</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-map-container">
    <!-- Mobile Filter Toggle Button -->
    <button class="filter-toggle-btn" id="filter-toggle" aria-label="Open filters">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"></path>
        </svg>
    </button>

    <!-- Map Controls Sidebar -->
    <div class="map-controls" id="map-controls">
        <div class="map-controls-header">
            <h3 class="text-sm font-semibold text-white">Kaart Filters</h3>
            <button class="map-controls-close" id="filter-close">
                <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Sluiten
            </button>
        </div>
        
        <!-- Statistics -->
        <div class="map-stats">
            <div class="stat-item">
                <span id="stat-total" class="stat-number">0</span>
                <span class="stat-label">Totaal</span>
            </div>
            <div class="stat-item">
                <span id="stat-open" class="stat-number">0</span>
                <span class="stat-label">Open</span>
            </div>
            <div class="stat-item">
                <span id="stat-in-behandeling" class="stat-number">0</span>
                <span class="stat-label">In behandeling</span>
            </div>
            <div class="stat-item">
                <span id="stat-gesloten" class="stat-number">0</span>
                <span class="stat-label">Gesloten</span>
            </div>
        </div>
        
        <!-- Filter Indicator -->
        <div id="filter-indicator" class="hidden">
            0 filter(s) actief
        </div>
        
        <!-- Status Filters -->
        <div class="mb-3">
            <label class="block text-xs font-medium text-gray-300 mb-2">Status Filter</label>
            <div class="flex flex-wrap">
                <button class="status-filter" data-status="open">Open</button>
                <button class="status-filter" data-status="in_behandeling">In behandeling</button>
                <button class="status-filter" data-status="gesloten">Gesloten</button>
            </div>
        </div>
        
        <!-- Category Filter -->
        <div class="mb-3">
            <label for="category-filter" class="block text-xs font-medium text-gray-300 mb-1">Categorie</label>
            <select 
                id="category-filter"
                class="w-full h-12 px-4 bg-slate-900 border-2 border-slate-700 focus:border-blue-500 rounded-xl transition-all text-white focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
                <option value="">Alle categorieën</option>
                <option value="straatverlichting">Straatverlichting</option>
                <option value="zwerfvuil">Zwerfvuil</option>
                <option value="groenvoorziening">Groenvoorziening</option>
                <option value="wegdek">Wegdek</option>
                <option value="overig">Overig</option>
            </select>
        </div>
        
        <!-- Action Buttons -->
        <div class="space-y-2">
            <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['id' => 'refresh-map','variant' => 'outline','size' => 'sm','class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'refresh-map','variant' => 'outline','size' => 'sm','class' => 'w-full']); ?>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Vernieuwen
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['id' => 'fit-markers','variant' => 'outline','size' => 'sm','class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'fit-markers','variant' => 'outline','size' => 'sm','class' => 'w-full']); ?>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
                Toon Alles
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginala8bb031a483a05f647cb99ed3a469847 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala8bb031a483a05f647cb99ed3a469847 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.button','data' => ['id' => 'clear-filters','variant' => 'outline','size' => 'sm','class' => 'w-full']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'clear-filters','variant' => 'outline','size' => 'sm','class' => 'w-full']); ?>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Wis Filters
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $attributes = $__attributesOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__attributesOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala8bb031a483a05f647cb99ed3a469847)): ?>
<?php $component = $__componentOriginala8bb031a483a05f647cb99ed3a469847; ?>
<?php unset($__componentOriginala8bb031a483a05f647cb99ed3a469847); ?>
<?php endif; ?>
        </div>
    </div>

    <!-- Map Wrapper -->
    <div class="map-wrapper">
        <div id="admin-map"></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
        crossorigin=""></script>

<script>
    // Add map-page class to body to prevent scrolling
    document.body.classList.add('map-page');
    
    // Mobile filter toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const filterToggle = document.getElementById('filter-toggle');
        const filterClose = document.getElementById('filter-close');
        const mapControls = document.getElementById('map-controls');
        
        if (filterToggle && mapControls) {
            filterToggle.addEventListener('click', function() {
                mapControls.classList.add('active');
            });
            
            filterClose.addEventListener('click', function() {
                mapControls.classList.remove('active');
            });
            
            // Close on clicking outside (only on mobile)
            if (window.innerWidth <= 768) {
                mapControls.addEventListener('click', function(e) {
                    if (e.target === mapControls) {
                        mapControls.classList.remove('active');
                    }
                });
            }
        }
    });
</script>


<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/admin/kaart.blade.php ENDPATH**/ ?>