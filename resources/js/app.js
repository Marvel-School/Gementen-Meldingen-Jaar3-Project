import './bootstrap';
import './theme-init';

// Performance optimization: Lazy load modules based on page content
document.addEventListener('DOMContentLoaded', function() {
    // Only load location module if GPS functionality is needed
    if (document.querySelector('[data-gps-enabled]')) {
        import('./location').then(module => {
            if (module.default) module.default();
        });
    }

    // Only load form validation if forms are present
    if (document.querySelector('form[data-validate]')) {
        import('./form-validation').then(module => {
            if (module.default) module.default();
        });
    }

    // Only load character counter if textarea with counter exists
    if (document.querySelector('textarea[data-character-counter]')) {
        import('./character-counter').then(module => {
            if (module.default) module.default();
        });
    }

    // Only load complaint form functionality if complaint form exists
    if (document.querySelector('#klacht-form')) {
        import('./complaint-form').then(module => {
            if (module.default) module.default();
        });
    }

    // Only load public map if map container exists
    if (document.querySelector('#map')) {
        import('./map').then(module => {
            if (module.default) {
                const mapInstance = module.default(); // This calls initializePublicMap()
                
                // Initialize popover integration for public map
                if (mapInstance) {
                    import('./components/compound/map-popover-integration.js').then(integrationModule => {
                        window.mapPopoverIntegration = new integrationModule.MapPopoverIntegration(mapInstance, {
                            usePopover: true,
                            useSheet: true,
                            sheetSide: 'right',
                            sheetSize: 'lg'
                        });
                    });
                }
            }
        });
    }

    // Only load admin map if admin map container exists
    if (document.querySelector('#admin-map')) {
        import('./admin-map').then(module => {
            if (module.default) {
                const adminMapInstance = module.default(); // This calls initializeAdminMap()
                
                // Initialize popover integration for admin map
                if (adminMapInstance && adminMapInstance.map) {
                    import('./components/compound/map-popover-integration.js').then(integrationModule => {
                        window.adminMapPopoverIntegration = new integrationModule.MapPopoverIntegration(adminMapInstance.map, {
                            usePopover: true,
                            useSheet: true,
                            sheetSide: 'right',
                            sheetSize: 'xl'
                        });
                        
                        // Initialize accessibility enhancer for admin map
                        import('./components/compound/map-accessibility-enhancer.js').then(accessibilityModule => {
                            window.adminMapAccessibility = new accessibilityModule.MapAccessibilityEnhancer(
                                adminMapInstance.map, 
                                window.adminMapPopoverIntegration
                            );
                        });
                    });
                }
            }
        });
    }

    // Only load lazy images if images with data-src exist
    if (document.querySelector('img[data-src]')) {
        import('./lazy-images').then(module => {
            // LazyImageLoader is auto-initialized in the module
        });
    }

    // Initialize progressive enhancement features
    initProgressiveEnhancement();
    
    // Initialize shadcn/ui components
    initShadcnComponents();
    
    // Initialize navigation menu
    initNavigationMenu();
    
    // Initialize toast notifications
    initToastNotifications();
    
    // Initialize theme toggle functionality
    initThemeToggle();

    // Register service worker for offline functionality (production only)
    if (window.location.protocol === 'https:' || window.location.hostname === 'localhost') {
        import('./sw-register').then(module => {
            if (module.default) module.default();
        });
    }

    // Load performance monitoring in development or when enabled
    if (window.location.hostname === 'localhost' || window.DEBUG_PERFORMANCE) {
        import('./performance-monitor').then(module => {
            console.log('Performance monitoring enabled');
        });
    }
});

/**
 * Progressive enhancement for core functionality
 */
function initProgressiveEnhancement() {
    // Enhance forms with better UX
    enhanceForms();
    
    // Add loading states to buttons
    enhanceButtons();
    
    // Optimize images
    optimizeImages();
}

/**
 * Enhance forms with loading states and better UX
 */
function enhanceForms() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full mr-2"></span>Bezig...';
            }
        });
    });
}

/**
 * Enhance buttons with loading states
 */
function enhanceButtons() {
    const buttons = document.querySelectorAll('[data-loading-text]');
    
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            const loadingText = this.getAttribute('data-loading-text');
            const originalText = this.innerHTML;
            
            this.disabled = true;
            this.innerHTML = `<span class="animate-spin inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full mr-2"></span>${loadingText}`;
            
            // Re-enable after 5 seconds as fallback
            setTimeout(() => {
                this.disabled = false;
                this.innerHTML = originalText;
            }, 5000);
        });
    });
}

/**
 * Optimize images with lazy loading and responsive loading
 */
function optimizeImages() {
    // Native lazy loading for images
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove('lazy');
        });
    }
}

/**
 * Initialize shadcn/ui components
 */
function initShadcnComponents() {
    // Only load Input component if inputs with data-input exist
    if (document.querySelector('[data-input]')) {
        import('./components/ui/input.js').then(module => {
            if (module.initializeInputs) {
                module.initializeInputs();
            }
        });
    }
    
    // Only load Button component if buttons with data-button exist
    if (document.querySelector('[data-button]')) {
        import('./components/ui/button.js').then(module => {
            if (module.initializeButtons) {
                module.initializeButtons();
            }
        });
    }
    
    // Only load Select component if selects with data-select exist
    if (document.querySelector('[data-select]')) {
        import('./components/ui/select.js').then(module => {
            if (module.initializeSelects) {
                module.initializeSelects();
            }
        });
    }
    
    // Only load Popover component if popovers with data-popover exist
    if (document.querySelector('[data-popover]')) {
        import('./components/ui/popover.js').then(module => {
            if (module.initializePopovers) {
                module.initializePopovers();
            }
        });
    }
    
    // Only load Sheet component if sheets with data-sheet exist
    if (document.querySelector('[data-sheet]')) {
        import('./components/ui/sheet.js').then(module => {
            if (module.initializeSheets) {
                module.initializeSheets();
            }
        });
    }
}

/**
 * Initialize navigation menu
 */
function initNavigationMenu() {
    // Always load navigation menu component as it's present on all pages
    import('./components/ui/navigation-menu.js').then(module => {
        if (module.initializeNavigationMenus) {
            module.initializeNavigationMenus();
        }
    });
}

/**
 * Initialize toast notification system
 */
function initToastNotifications() {
    // Always load the alert/toast system for flash messages
    import('./components/ui/alert.js').then(module => {
        if (module.initializeToasts) {
            module.initializeToasts();
        }
        if (module.initializeAlerts) {
            module.initializeAlerts();
        }
    });
}

/**
 * Initialize theme toggle functionality
 */
function initThemeToggle() {
    // Always load theme toggle as it may be present in navigation
    import('./components/ui/theme-toggle.js').then(module => {
        if (module.initializeThemeToggles) {
            module.initializeThemeToggles();
        }
    });
}
