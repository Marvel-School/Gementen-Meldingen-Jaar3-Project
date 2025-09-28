<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skeleton Component Demo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground">
    <div class="container mx-auto p-8 space-y-8">
        <h1 class="text-3xl font-bold mb-8">Skeleton Component Demo</h1>
        
        <!-- Basic Skeleton Examples -->
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold">Basic Skeletons</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Text Skeleton -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium">Text Skeleton</h3>
                    <x-ui.skeleton-group type="text" :count="3" />
                </div>
                
                <!-- Card Skeleton -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium">Card Skeleton</h3>
                    <div class="border rounded-lg">
                        <x-ui.skeleton-group type="card" />
                    </div>
                </div>
                
                <!-- Form Skeleton -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium">Form Skeleton</h3>
                    <x-ui.skeleton-group type="form" :count="3" />
                </div>
            </div>
        </section>
        
        <!-- Table Skeleton -->
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold">Table Skeleton</h2>
            <div class="border rounded-lg p-4">
                <x-ui.skeleton-group type="table" :count="5" />
            </div>
        </section>
        
        <!-- Map Skeleton Examples -->
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold">Map Skeletons</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Map Controls Skeleton -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium">Map Controls</h3>
                    <x-ui.skeleton-group type="map-controls" />
                </div>
                
                <!-- Map Legend Skeleton -->
                <div class="space-y-2">
                    <h3 class="text-lg font-medium">Map Legend</h3>
                    <x-ui.skeleton-group type="map-legend" />
                </div>
            </div>
            
            <!-- Complaint Popup Skeleton -->
            <div class="space-y-2">
                <h3 class="text-lg font-medium">Complaint Popup</h3>
                <div class="flex justify-center">
                    <x-ui.skeleton-group type="complaint-popup" />
                </div>
            </div>
        </section>
        
        <!-- Interactive Demo -->
        <section class="space-y-4">
            <h2 class="text-2xl font-semibold">Interactive Demo</h2>
            
            <div class="space-y-4">
                <div class="flex space-x-4">
                    <button id="show-loading" class="px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90">
                        Show Loading
                    </button>
                    <button id="hide-loading" class="px-4 py-2 bg-secondary text-secondary-foreground rounded-md hover:bg-secondary/80">
                        Hide Loading
                    </button>
                    <button id="toggle-animation" class="px-4 py-2 bg-accent text-accent-foreground rounded-md hover:bg-accent/80">
                        Toggle Animation
                    </button>
                </div>
                
                <!-- Demo Container -->
                <div id="demo-container" class="border rounded-lg p-6 min-h-[300px]">
                    <div class="text-center text-muted-foreground">
                        Click "Show Loading" to see skeleton components in action
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script type="module">
        import { Skeleton, SkeletonGenerator } from '/resources/js/components/ui/skeleton.js';
        import { MapSkeleton, MapLoadingManager } from '/resources/js/components/compound/map-skeleton.js';
        
        const demoContainer = document.getElementById('demo-container');
        const showLoadingBtn = document.getElementById('show-loading');
        const hideLoadingBtn = document.getElementById('hide-loading');
        const toggleAnimationBtn = document.getElementById('toggle-animation');
        
        let loadingManager = new MapLoadingManager(demoContainer);
        let animationEnabled = true;
        
        showLoadingBtn.addEventListener('click', () => {
            // Clear container
            demoContainer.innerHTML = '';
            
            // Show different types of skeletons
            const cardSkeleton = SkeletonGenerator.card({
                showAvatar: true,
                showTitle: true,
                showDescription: true,
                className: 'mb-4'
            });
            
            const tableSkeleton = SkeletonGenerator.table({
                rows: 3,
                columns: 4,
                className: 'mb-4'
            });
            
            const mapControls = MapSkeleton.mapControls();
            
            demoContainer.appendChild(cardSkeleton);
            demoContainer.appendChild(tableSkeleton);
            demoContainer.appendChild(mapControls);
            
            // Show loading overlay
            loadingManager.showLoadingOverlay({
                message: 'Loading demo content...',
                showSpinner: true
            });
        });
        
        hideLoadingBtn.addEventListener('click', () => {
            loadingManager.hideAll();
            demoContainer.innerHTML = '<div class="text-center text-muted-foreground">Content loaded!</div>';
        });
        
        toggleAnimationBtn.addEventListener('click', () => {
            animationEnabled = !animationEnabled;
            const skeletons = demoContainer.querySelectorAll('.animate-pulse');
            
            skeletons.forEach(skeleton => {
                if (animationEnabled) {
                    skeleton.classList.add('animate-pulse');
                } else {
                    skeleton.classList.remove('animate-pulse');
                }
            });
            
            toggleAnimationBtn.textContent = animationEnabled ? 'Disable Animation' : 'Enable Animation';
        });
    </script>
</body>
</html>