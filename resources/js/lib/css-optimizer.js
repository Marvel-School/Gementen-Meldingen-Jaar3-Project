/**
 * CSS optimization utilities for shadcn/ui components
 * Handles dynamic CSS loading and unused style purging
 */

class CSSOptimizer {
    constructor() {
        this.loadedStyles = new Set();
        this.criticalStyles = new Set();
        this.observer = null;
        this.init();
    }

    /**
     * Initialize CSS optimizer
     */
    init() {
        // Mark critical styles that should always be loaded
        this.criticalStyles.add('base');
        this.criticalStyles.add('components');
        this.criticalStyles.add('utilities');

        // Set up intersection observer for lazy loading styles
        this.setupLazyStyleLoading();
    }

    /**
     * Load CSS for specific component
     * @param {string} componentName - Name of the component
     * @returns {Promise<void>}
     */
    async loadComponentStyles(componentName) {
        if (this.loadedStyles.has(componentName)) {
            return;
        }

        try {
            // Create a link element for component-specific styles
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = `/build/css/components/${componentName}.css`;
            link.dataset.component = componentName;

            // Add loading promise
            const loadPromise = new Promise((resolve, reject) => {
                link.onload = resolve;
                link.onerror = reject;
            });

            document.head.appendChild(link);
            await loadPromise;

            this.loadedStyles.add(componentName);
        } catch (error) {
            console.warn(`Failed to load styles for component ${componentName}:`, error);
        }
    }

    /**
     * Setup lazy loading for component styles
     */
    setupLazyStyleLoading() {
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const componentName = entry.target.dataset.component;
                    if (componentName) {
                        this.loadComponentStyles(componentName);
                    }
                }
            });
        }, {
            rootMargin: '100px',
            threshold: 0.01,
        });
    }

    /**
     * Observe element for lazy style loading
     * @param {HTMLElement} element - Element to observe
     * @param {string} componentName - Component name for styles
     */
    observeElement(element, componentName) {
        if (this.observer && element) {
            element.dataset.component = componentName;
            this.observer.observe(element);
        }
    }

    /**
     * Preload critical component styles
     * @param {string[]} componentNames - Array of component names
     */
    async preloadCriticalStyles(componentNames) {
        const loadPromises = componentNames.map(name => 
            this.loadComponentStyles(name).catch(error => {
                console.warn(`Failed to preload styles for ${name}:`, error);
            })
        );

        await Promise.allSettled(loadPromises);
    }

    /**
     * Remove unused styles from the page
     */
    purgeUnusedStyles() {
        // Get all loaded stylesheets
        const stylesheets = Array.from(document.querySelectorAll('link[data-component]'));
        
        stylesheets.forEach(stylesheet => {
            const componentName = stylesheet.dataset.component;
            
            // Check if component is still being used
            const componentElements = document.querySelectorAll(`[data-component="${componentName}"]`);
            
            if (componentElements.length === 0) {
                // Remove unused stylesheet
                stylesheet.remove();
                this.loadedStyles.delete(componentName);
            }
        });
    }

    /**
     * Get CSS loading statistics
     * @returns {Object} CSS statistics
     */
    getStats() {
        return {
            loadedStyles: Array.from(this.loadedStyles),
            criticalStyles: Array.from(this.criticalStyles),
            totalStylesheets: document.querySelectorAll('link[rel="stylesheet"]').length,
        };
    }

    /**
     * Cleanup observer
     */
    destroy() {
        if (this.observer) {
            this.observer.disconnect();
            this.observer = null;
        }
    }
}

// Create singleton instance
const cssOptimizer = new CSSOptimizer();

export default cssOptimizer;

/**
 * Utility function to ensure component styles are loaded
 * @param {string} componentName - Name of the component
 * @param {HTMLElement} element - Element that uses the component
 * @returns {Promise<void>}
 */
export async function ensureComponentStyles(componentName, element) {
    await cssOptimizer.loadComponentStyles(componentName);
    
    if (element) {
        cssOptimizer.observeElement(element, componentName);
    }
}

/**
 * Critical CSS loader for above-the-fold content
 */
export class CriticalCSSLoader {
    constructor() {
        this.criticalCSS = '';
        this.loaded = false;
    }

    /**
     * Inline critical CSS for faster rendering
     * @param {string} css - Critical CSS content
     */
    inlineCriticalCSS(css) {
        if (this.loaded) return;

        const style = document.createElement('style');
        style.textContent = css;
        style.dataset.critical = 'true';
        document.head.insertBefore(style, document.head.firstChild);
        
        this.loaded = true;
    }

    /**
     * Load critical CSS from external file
     * @param {string} url - URL to critical CSS file
     */
    async loadCriticalCSS(url) {
        try {
            const response = await fetch(url);
            const css = await response.text();
            this.inlineCriticalCSS(css);
        } catch (error) {
            console.warn('Failed to load critical CSS:', error);
        }
    }
}

// Export critical CSS loader instance
export const criticalCSSLoader = new CriticalCSSLoader();