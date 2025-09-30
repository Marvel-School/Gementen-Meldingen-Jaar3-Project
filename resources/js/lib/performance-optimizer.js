/**
 * Performance optimization utilities for JavaScript bundles
 * Handles lazy loading, preloading, and bundle size optimization
 */

class PerformanceOptimizer {
    constructor() {
        this.loadedModules = new Map();
        this.preloadedModules = new Set();
        this.performanceMetrics = {
            bundleLoadTime: 0,
            componentInitTime: new Map(),
            memoryUsage: 0,
        };
        this.init();
    }

    /**
     * Initialize performance optimizer
     */
    init() {
        this.measureBundleLoadTime();
        this.setupResourceHints();
        this.monitorMemoryUsage();
    }

    /**
     * Measure bundle loading time
     */
    measureBundleLoadTime() {
        const startTime = performance.now();
        
        window.addEventListener('load', () => {
            this.performanceMetrics.bundleLoadTime = performance.now() - startTime;
        });
    }

    /**
     * Setup resource hints for better loading performance
     */
    setupResourceHints() {
        // Preload critical resources
        this.preloadResource('/build/css/app.css', 'style');
        this.preloadResource('/build/js/app.js', 'script');
        
        // DNS prefetch for external resources
        this.dnsPrefetch('https://unpkg.com');
        this.dnsPrefetch('https://cdn.jsdelivr.net');
    }

    /**
     * Preload a resource
     * @param {string} href - Resource URL
     * @param {string} as - Resource type
     */
    preloadResource(href, as) {
        if (this.preloadedModules.has(href)) return;

        const link = document.createElement('link');
        link.rel = 'preload';
        link.href = href;
        link.as = as;
        
        if (as === 'script') {
            link.crossOrigin = 'anonymous';
        }
        
        document.head.appendChild(link);
        this.preloadedModules.add(href);
    }

    /**
     * Add DNS prefetch hint
     * @param {string} href - Domain to prefetch
     */
    dnsPrefetch(href) {
        const link = document.createElement('link');
        link.rel = 'dns-prefetch';
        link.href = href;
        document.head.appendChild(link);
    }

    /**
     * Lazy load module with performance tracking
     * @param {Function} importFunction - Dynamic import function
     * @param {string} moduleName - Name of the module
     * @returns {Promise<any>} Loaded module
     */
    async lazyLoadModule(importFunction, moduleName) {
        if (this.loadedModules.has(moduleName)) {
            return this.loadedModules.get(moduleName);
        }

        const startTime = performance.now();
        
        try {
            const module = await importFunction();
            const loadTime = performance.now() - startTime;
            
            this.loadedModules.set(moduleName, module);
            this.performanceMetrics.componentInitTime.set(moduleName, loadTime);
            
            return module;
        } catch (error) {
            console.error(`Failed to load module ${moduleName}:`, error);
            throw error;
        }
    }

    /**
     * Preload modules based on user interaction hints
     * @param {string[]} moduleNames - Array of module names to preload
     */
    async preloadOnInteraction(moduleNames) {
        const events = ['mouseenter', 'touchstart', 'focus'];
        
        const preloadHandler = () => {
            moduleNames.forEach(async (moduleName) => {
                try {
                    // Preload the module without executing it
                    const importMap = {
                        'button': () => import('@/components/ui/button.js'),
                        'input': () => import('@/components/ui/input.js'),
                        'card': () => import('@/components/ui/card.js'),
                        'dialog': () => import('@/components/ui/dialog.js'),
                        'table': () => import('@/components/ui/table.js'),
                    };
                    
                    const importFunction = importMap[moduleName];
                    if (importFunction) {
                        await this.lazyLoadModule(importFunction, moduleName);
                    }
                } catch (error) {
                    console.warn(`Failed to preload module ${moduleName}:`, error);
                }
            });
            
            // Remove event listeners after first interaction
            events.forEach(event => {
                document.removeEventListener(event, preloadHandler, { passive: true });
            });
        };

        // Add event listeners for user interaction
        events.forEach(event => {
            document.addEventListener(event, preloadHandler, { passive: true, once: true });
        });
    }

    /**
     * Monitor memory usage
     */
    monitorMemoryUsage() {
        if ('memory' in performance) {
            setInterval(() => {
                this.performanceMetrics.memoryUsage = performance.memory.usedJSHeapSize;
            }, 30000); // Check every 30 seconds
        }
    }

    /**
     * Optimize images for better loading performance
     */
    optimizeImages() {
        const images = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px',
        });

        images.forEach(img => imageObserver.observe(img));
    }

    /**
     * Implement service worker for caching
     */
    async setupServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/sw.js');
                console.log('Service Worker registered:', registration);
            } catch (error) {
                console.warn('Service Worker registration failed:', error);
            }
        }
    }

    /**
     * Get performance metrics
     * @returns {Object} Performance metrics
     */
    getMetrics() {
        return {
            ...this.performanceMetrics,
            loadedModules: Array.from(this.loadedModules.keys()),
            preloadedModules: Array.from(this.preloadedModules),
            navigationTiming: performance.getEntriesByType('navigation')[0],
            resourceTiming: performance.getEntriesByType('resource'),
        };
    }

    /**
     * Log performance metrics to console
     */
    logMetrics() {
        const metrics = this.getMetrics();
        console.group('Performance Metrics');
        console.log('Bundle Load Time:', metrics.bundleLoadTime.toFixed(2), 'ms');
        console.log('Memory Usage:', (metrics.memoryUsage / 1024 / 1024).toFixed(2), 'MB');
        console.log('Loaded Modules:', metrics.loadedModules);
        console.log('Component Init Times:', Object.fromEntries(metrics.componentInitTime));
        console.groupEnd();
    }

    /**
     * Send performance metrics to analytics
     * @param {string} endpoint - Analytics endpoint
     */
    async sendMetrics(endpoint) {
        try {
            const metrics = this.getMetrics();
            await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    timestamp: Date.now(),
                    url: window.location.href,
                    metrics: {
                        bundleLoadTime: metrics.bundleLoadTime,
                        memoryUsage: metrics.memoryUsage,
                        loadedModules: metrics.loadedModules.length,
                        fcp: metrics.navigationTiming?.firstContentfulPaint,
                        lcp: metrics.navigationTiming?.largestContentfulPaint,
                    },
                }),
            });
        } catch (error) {
            console.warn('Failed to send performance metrics:', error);
        }
    }
}

// Create singleton instance
const performanceOptimizer = new PerformanceOptimizer();

export default performanceOptimizer;

/**
 * Utility function to measure component performance
 * @param {string} componentName - Name of the component
 * @param {Function} initFunction - Component initialization function
 * @returns {Promise<any>} Component instance
 */
export async function measureComponentPerformance(componentName, initFunction) {
    const startTime = performance.now();
    
    try {
        const result = await initFunction();
        const endTime = performance.now();
        
        performanceOptimizer.performanceMetrics.componentInitTime.set(
            componentName, 
            endTime - startTime
        );
        
        return result;
    } catch (error) {
        console.error(`Performance measurement failed for ${componentName}:`, error);
        throw error;
    }
}

/**
 * Debounce function for performance optimization
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function} Debounced function
 */
export function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function for performance optimization
 * @param {Function} func - Function to throttle
 * @param {number} limit - Limit in milliseconds
 * @returns {Function} Throttled function
 */
export function throttle(func, limit) {
    let inThrottle;
    return function executedFunction(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}