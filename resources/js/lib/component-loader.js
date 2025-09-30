/**
 * Dynamic component loader for code splitting
 * Loads shadcn/ui components on demand to optimize bundle size
 */

class ComponentLoader {
    constructor() {
        this.loadedComponents = new Map();
        this.loadingPromises = new Map();
    }

    /**
     * Dynamically load a UI component
     * @param {string} componentName - Name of the component to load
     * @returns {Promise<Object>} The loaded component module
     */
    async loadComponent(componentName) {
        // Return cached component if already loaded
        if (this.loadedComponents.has(componentName)) {
            return this.loadedComponents.get(componentName);
        }

        // Return existing loading promise if component is currently being loaded
        if (this.loadingPromises.has(componentName)) {
            return this.loadingPromises.get(componentName);
        }

        // Create loading promise
        const loadingPromise = this.importComponent(componentName);
        this.loadingPromises.set(componentName, loadingPromise);

        try {
            const component = await loadingPromise;
            this.loadedComponents.set(componentName, component);
            this.loadingPromises.delete(componentName);
            return component;
        } catch (error) {
            this.loadingPromises.delete(componentName);
            console.error(`Failed to load component ${componentName}:`, error);
            throw error;
        }
    }

    /**
     * Import component module dynamically
     * @param {string} componentName - Name of the component
     * @returns {Promise<Object>} The imported module
     */
    async importComponent(componentName) {
        const componentMap = {
            // UI Components
            'button': () => import('@/components/ui/button.js'),
            'input': () => import('@/components/ui/input.js'),
            'card': () => import('@/components/ui/card.js'),
            'alert': () => import('@/components/ui/alert.js'),
            'dialog': () => import('@/components/ui/dialog.js'),
            'select': () => import('@/components/ui/select.js'),
            'table': () => import('@/components/ui/table.js'),
            'navigation-menu': () => import('@/components/ui/navigation-menu.js'),
            'sheet': () => import('@/components/ui/sheet.js'),
            'popover': () => import('@/components/ui/popover.js'),
            'skeleton': () => import('@/components/ui/skeleton.js'),
            'theme-toggle': () => import('@/components/ui/theme-toggle.js'),

            // Compound Components
            'admin-dashboard': () => import('@/components/compound/admin-dashboard.js'),
            'complaint-form': () => import('@/components/compound/complaint-form.js'),
            'map-interface': () => import('@/components/compound/map-interface.js'),
        };

        const importFunction = componentMap[componentName];
        if (!importFunction) {
            throw new Error(`Component "${componentName}" not found in component map`);
        }

        return await importFunction();
    }

    /**
     * Preload critical components for better performance
     * @param {string[]} componentNames - Array of component names to preload
     */
    async preloadComponents(componentNames) {
        const preloadPromises = componentNames.map(name => 
            this.loadComponent(name).catch(error => {
                console.warn(`Failed to preload component ${name}:`, error);
            })
        );

        await Promise.allSettled(preloadPromises);
    }

    /**
     * Load components based on page context
     * @param {string} pageType - Type of page (e.g., 'home', 'admin', 'form')
     */
    async loadPageComponents(pageType) {
        const pageComponentMap = {
            'home': ['button', 'card', 'navigation-menu'],
            'form': ['button', 'input', 'card', 'alert', 'select'],
            'admin': ['button', 'card', 'table', 'dialog', 'navigation-menu', 'admin-dashboard'],
            'map': ['button', 'card', 'popover', 'sheet', 'skeleton', 'map-interface'],
        };

        const components = pageComponentMap[pageType] || [];
        await this.preloadComponents(components);
    }

    /**
     * Get component loading statistics
     * @returns {Object} Loading statistics
     */
    getStats() {
        return {
            loadedComponents: this.loadedComponents.size,
            loadingComponents: this.loadingPromises.size,
            componentNames: Array.from(this.loadedComponents.keys()),
        };
    }
}

// Create singleton instance
const componentLoader = new ComponentLoader();

export default componentLoader;

/**
 * Utility function to load and initialize a component
 * @param {string} componentName - Name of the component
 * @param {HTMLElement} element - Element to initialize component on
 * @param {Object} options - Component options
 * @returns {Promise<Object>} Initialized component instance
 */
export async function initializeComponent(componentName, element, options = {}) {
    try {
        const componentModule = await componentLoader.loadComponent(componentName);
        
        // Get the default export or named export
        const ComponentClass = componentModule.default || componentModule[componentName];
        
        if (!ComponentClass) {
            throw new Error(`Component class not found in module ${componentName}`);
        }

        // Initialize component
        return new ComponentClass(element, options);
    } catch (error) {
        console.error(`Failed to initialize component ${componentName}:`, error);
        throw error;
    }
}

/**
 * Lazy load components when they enter the viewport
 * @param {string} componentName - Name of the component
 * @param {string} selector - CSS selector for elements to observe
 * @param {Object} options - Component options
 */
export function lazyLoadComponent(componentName, selector, options = {}) {
    const observer = new IntersectionObserver(async (entries) => {
        for (const entry of entries) {
            if (entry.isIntersecting) {
                try {
                    await initializeComponent(componentName, entry.target, options);
                    observer.unobserve(entry.target);
                } catch (error) {
                    console.error(`Failed to lazy load component ${componentName}:`, error);
                }
            }
        }
    }, {
        rootMargin: '50px',
        threshold: 0.1,
    });

    // Observe all matching elements
    document.querySelectorAll(selector).forEach(element => {
        observer.observe(element);
    });

    return observer;
}