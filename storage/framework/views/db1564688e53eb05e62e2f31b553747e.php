<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'items' => [],
    'brand' => null,
    'brandHref' => '/',
    'mobileBreakpoint' => 'md',
    'variant' => 'default',
    'sticky' => true,
    'class' => '',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'items' => [],
    'brand' => null,
    'brandHref' => '/',
    'mobileBreakpoint' => 'md',
    'variant' => 'default',
    'sticky' => true,
    'class' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $baseClasses = 'relative z-50 flex max-w-max flex-1 items-center justify-center';
    
    $variantClasses = [
        'default' => 'bg-white border-b border-gray-200 shadow-sm',
        'admin' => 'bg-primary text-primary-foreground shadow-lg',
        'transparent' => 'bg-white/95 backdrop-blur-md border-b border-gray-200',
    ];
    
    $stickyClass = $sticky ? 'sticky top-0 transition-shadow duration-300' : '';
    
    $navClasses = collect([
        $stickyClass,
        $variantClasses[$variant] ?? $variantClasses['default'],
        $class
    ])->filter()->implode(' ');
    
    // Ensure proper text color contrast for each variant
    $textColorClass = $variant === 'admin' ? 'text-white' : 'text-gray-800';
    $hoverColorClass = $variant === 'admin' ? 'hover:text-white hover:bg-primary/80' : 'hover:text-blue-700 hover:bg-blue-50';
    $activeColorClass = $variant === 'admin' ? 'text-white bg-primary/80 font-semibold' : 'text-blue-700 bg-blue-100 font-semibold';
    $mobileButtonClass = $variant === 'admin' ? 'text-white hover:text-white hover:bg-primary/80' : 'text-gray-800 hover:text-blue-700 hover:bg-blue-50';
    $mobileBgClass = $variant === 'admin' ? 'bg-primary border-primary/80' : 'bg-white border-gray-200';
?>

<nav class="<?php echo e($navClasses); ?>" role="navigation" aria-label="Hoofdnavigatie" data-navigation-menu data-nav-scrolled="false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Brand/Logo -->
            <?php if($brand): ?>
                <div class="flex items-center flex-shrink-0">
                    <a href="<?php echo e($brandHref); ?>" 
                       class="flex items-center group transition-transform duration-200 hover:scale-105" 
                       aria-label="Ga naar homepage">
                        <?php if(is_string($brand)): ?>
                            <span class="text-xl font-bold <?php echo e($variant === 'admin' ? 'text-white' : 'text-blue-900'); ?> transition-colors duration-200">
                                <?php echo e($brand); ?>

                            </span>
                        <?php else: ?>
                            <?php echo $brand; ?>

                        <?php endif; ?>
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Desktop Navigation -->
            <div class="hidden <?php echo e($mobileBreakpoint); ?>:flex items-center space-x-2" role="menubar">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(isset($item['children']) && count($item['children']) > 0): ?>
                        <!-- Dropdown Menu Item -->
                        <div class="relative" data-dropdown>
                            <button 
                                type="button"
                                class="<?php echo e($textColorClass); ?> <?php echo e($hoverColorClass); ?> px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                                role="menuitem"
                                aria-haspopup="true"
                                aria-expanded="false"
                                data-dropdown-trigger
                                <?php if(isset($item['label'])): ?> aria-label="<?php echo e($item['label']); ?>" <?php endif; ?>
                            >
                                <?php if(isset($item['icon'])): ?>
                                    <span class="flex-shrink-0"><?php echo $item['icon']; ?></span>
                                <?php endif; ?>
                                <span><?php echo e($item['text'] ?? $item['label']); ?></span>
                                <svg class="ml-1 h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" data-dropdown-icon>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-56 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 transform scale-95 transition-all duration-200 ease-out" 
                                 role="menu" 
                                 data-dropdown-menu
                                 aria-orientation="vertical">
                                <div class="py-1">
                                    <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e($child['href'] ?? '#'); ?>" 
                                           class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 focus:outline-none focus:bg-gray-100 <?php echo e(isset($child['current']) && $child['current'] ? 'bg-gray-50 text-primary font-medium' : ''); ?>"
                                           role="menuitem"
                                           tabindex="-1"
                                           <?php if(isset($child['label'])): ?> aria-label="<?php echo e($child['label']); ?>" <?php endif; ?>
                                           <?php if(isset($child['current']) && $child['current']): ?> aria-current="page" <?php endif; ?>>
                                            <?php if(isset($child['icon'])): ?>
                                                <span class="inline-flex items-center gap-2">
                                                    <span class="flex-shrink-0"><?php echo $child['icon']; ?></span>
                                                    <span><?php echo e($child['text'] ?? $child['label']); ?></span>
                                                </span>
                                            <?php else: ?>
                                                <?php echo e($child['text'] ?? $child['label']); ?>

                                            <?php endif; ?>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Enhanced Menu Item with Active Indicator -->
                        <a href="<?php echo e($item['href'] ?? '#'); ?>" 
                           class="relative px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 <?php echo e($textColorClass); ?> <?php echo e($hoverColorClass); ?> <?php echo e(isset($item['current']) && $item['current'] ? $activeColorClass : ''); ?> focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 group"
                           role="menuitem"
                           <?php if(isset($item['label'])): ?> aria-label="<?php echo e($item['label']); ?>" <?php endif; ?>
                           <?php if(isset($item['current']) && $item['current']): ?> aria-current="page" <?php endif; ?>>
                            <span class="flex items-center gap-2">
                                <?php if(isset($item['icon'])): ?>
                                    <span class="flex-shrink-0 transition-transform duration-200 group-hover:scale-110"><?php echo $item['icon']; ?></span>
                                <?php endif; ?>
                                <span><?php echo e($item['text'] ?? $item['label']); ?></span>
                            </span>
                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                <!-- Additional slot for custom items -->
                <?php echo e($slot); ?>

            </div>
            
            <!-- Mobile menu button -->
            <div class="<?php echo e($mobileBreakpoint); ?>:hidden flex items-center">
                <button type="button" 
                        class="mobile-menu-button inline-flex items-center justify-center p-2.5 rounded-md <?php echo e($mobileButtonClass); ?> focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary transition-colors duration-200"
                        aria-controls="mobile-menu" 
                        aria-expanded="false"
                        aria-label="Toggle navigation menu"
                        data-mobile-menu-button>
                    <span class="sr-only">Open hoofdmenu</span>
                    <!-- Hamburger icon -->
                    <svg class="block h-6 w-6 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-hamburger-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon (hidden by default) -->
                    <svg class="hidden h-6 w-6 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-close-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu (hidden by default) -->
    <div class="mobile-menu hidden <?php echo e($mobileBreakpoint); ?>:hidden overflow-hidden transition-all duration-300 ease-in-out max-h-0 opacity-0" 
         data-mobile-menu 
         role="menu" 
         aria-labelledby="mobile-menu-button"
         style="max-height: 0;">
        <div class="px-3 pt-2 pb-4 space-y-1 <?php echo e($mobileBgClass); ?> border-t <?php echo e($variant === 'admin' ? 'border-blue-700' : 'border-gray-200'); ?> shadow-inner">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(isset($item['children']) && count($item['children']) > 0): ?>
                    <!-- Mobile Dropdown -->
                    <div class="mobile-dropdown" data-mobile-dropdown>
                        <button type="button"
                                class="w-full text-left block px-4 py-3 text-base font-medium <?php echo e($variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50'); ?> rounded-lg transition-all duration-200 flex items-center justify-between group"
                                data-mobile-dropdown-trigger
                                aria-expanded="false">
                            <span class="flex items-center gap-2">
                                <?php if(isset($item['icon'])): ?>
                                    <span class="flex-shrink-0"><?php echo $item['icon']; ?></span>
                                <?php endif; ?>
                                <span><?php echo e($item['text'] ?? $item['label']); ?></span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" data-mobile-dropdown-icon>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="hidden pl-6 mt-1 space-y-1 overflow-hidden transition-all duration-300" data-mobile-dropdown-menu>
                            <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($child['href'] ?? '#'); ?>" 
                                   class="block px-4 py-2.5 text-sm <?php echo e($variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-600 hover:text-gemeente-blauw hover:bg-gray-50'); ?> rounded-lg transition-colors duration-200 <?php echo e(isset($child['current']) && $child['current'] ? ($variant === 'admin' ? 'bg-blue-700 text-white font-medium' : 'bg-gray-100 text-primary font-medium') : ''); ?>"
                                   role="menuitem"
                                   <?php if(isset($child['current']) && $child['current']): ?> aria-current="page" <?php endif; ?>>
                                    <?php if(isset($child['icon'])): ?>
                                        <span class="inline-flex items-center gap-2">
                                            <span class="flex-shrink-0"><?php echo $child['icon']; ?></span>
                                            <span><?php echo e($child['text'] ?? $child['label']); ?></span>
                                        </span>
                                    <?php else: ?>
                                        <?php echo e($child['text'] ?? $child['label']); ?>

                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Regular Mobile Menu Item -->
                    <?php
                        $mobileItemClasses = collect([
                            'block px-4 py-3 text-base font-medium rounded-lg transition-all duration-200',
                            $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50'
                        ]);
                        
                        if (isset($item['current']) && $item['current']) {
                            if ($variant === 'admin') {
                                $mobileItemClasses->push('text-white bg-blue-700 font-semibold');
                            } else {
                                $mobileItemClasses->push('text-gemeente-blauw bg-blue-50 font-semibold border-l-4 border-primary');
                            }
                        }
                    ?>
                    <a href="<?php echo e($item['href'] ?? '#'); ?>" 
                       class="<?php echo e($mobileItemClasses->implode(' ')); ?>"
                       role="menuitem"
                       <?php if(isset($item['current']) && $item['current']): ?> aria-current="page" <?php endif; ?>>
                        <span class="flex items-center gap-2">
                            <?php if(isset($item['icon'])): ?>
                                <span class="flex-shrink-0"><?php echo $item['icon']; ?></span>
                            <?php endif; ?>
                            <span><?php echo e($item['text'] ?? $item['label']); ?></span>
                        </span>
                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <!-- Mobile slot for additional content -->
            <?php if(isset($mobileSlot)): ?>
                <?php echo e($mobileSlot); ?>

            <?php endif; ?>
        </div>
    </div>
</nav><?php /**PATH C:\Users\Destiny\Herd\Gementen-Meldingen-Jaar3-Project\resources\views/components/ui/navigation-menu.blade.php ENDPATH**/ ?>