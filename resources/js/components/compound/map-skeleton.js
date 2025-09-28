import { Skeleton, SkeletonGenerator } from '../ui/skeleton.js';
import { cn } from '../../lib/cn.js';

/**
 * Map-specific skeleton components for loading states
 * Provides specialized skeletons for map interface elements
 */
export class MapSkeleton {
    /**
     * Generate map container skeleton
     */
    static mapContainer(options = {}) {
        const defaults = {
            height: '400px',
            showControls: true,
            showLegend: true,
            className: 'relative'
        };
        
        const config = { ...defaults, ...options };
        const container = document.createElement('div');
        container.className = cn('relative bg-muted rounded-lg overflow-hidden', config.className);
        container.style.height = config.height;
        
        // Main map area
        const mapArea = new Skeleton({
            variant: 'default',
            className: 'absolute inset-0',
            animate: true
        });
        container.appendChild(mapArea.getElement());
        
        // Map controls overlay
        if (config.showControls) {
            const controls = this.mapControls();
            controls.className = cn(controls.className, 'absolute top-4 left-4 z-10');
            container.appendChild(controls);
        }
        
        // Legend overlay
        if (config.showLegend) {
            const legend = this.mapLegend();
            legend.className = cn(legend.className, 'absolute bottom-4 right-4 z-10');
            container.appendChild(legend);
        }
        
        return container;
    }
    
    /**
     * Generate map controls skeleton
     */
    static mapControls(options = {}) {
        const defaults = {
            showSearch: true,
            showFilters: true,
            className: 'bg-background/80 backdrop-blur-sm rounded-lg p-4 space-y-3'
        };
        
        const config = { ...defaults, ...options };
        const controls = document.createElement('div');
        controls.className = cn(config.className);
        
        // Search bar
        if (config.showSearch) {
            const searchContainer = document.createElement('div');
            searchContainer.className = 'space-y-2';
            
            const searchLabel = new Skeleton({
                variant: 'text',
                width: '60px',
                height: '12px'
            });
            searchContainer.appendChild(searchLabel.getElement());
            
            const searchInput = new Skeleton({
                variant: 'input',
                width: '200px'
            });
            searchContainer.appendChild(searchInput.getElement());
            
            controls.appendChild(searchContainer);
        }
        
        // Filter controls
        if (config.showFilters) {
            const filtersContainer = document.createElement('div');
            filtersContainer.className = 'space-y-2';
            
            const filtersLabel = new Skeleton({
                variant: 'text',
                width: '40px',
                height: '12px'
            });
            filtersContainer.appendChild(filtersLabel.getElement());
            
            // Filter buttons
            const filterButtons = document.createElement('div');
            filterButtons.className = 'flex space-x-2';
            
            for (let i = 0; i < 3; i++) {
                const button = new Skeleton({
                    variant: 'button',
                    width: '80px',
                    height: '32px'
                });
                filterButtons.appendChild(button.getElement());
            }
            
            filtersContainer.appendChild(filterButtons);
            controls.appendChild(filtersContainer);
        }
        
        return controls;
    }
    
    /**
     * Generate map legend skeleton
     */
    static mapLegend(options = {}) {
        const defaults = {
            items: 4,
            className: 'bg-background/80 backdrop-blur-sm rounded-lg p-3 space-y-2'
        };
        
        const config = { ...defaults, ...options };
        const legend = document.createElement('div');
        legend.className = cn(config.className);
        
        // Legend title
        const title = new Skeleton({
            variant: 'text',
            width: '60px',
            height: '14px',
            className: 'mb-3'
        });
        legend.appendChild(title.getElement());
        
        // Legend items
        for (let i = 0; i < config.items; i++) {
            const item = document.createElement('div');
            item.className = 'flex items-center space-x-2';
            
            // Color indicator
            const colorIndicator = new Skeleton({
                variant: 'default',
                width: '16px',
                height: '16px',
                rounded: 'sm'
            });
            item.appendChild(colorIndicator.getElement());
            
            // Label
            const label = new Skeleton({
                variant: 'text',
                width: `${60 + Math.random() * 40}px`,
                height: '12px'
            });
            item.appendChild(label.getElement());
            
            legend.appendChild(item);
        }
        
        return legend;
    }
    
    /**
     * Generate complaint marker skeleton
     */
    static complaintMarker(options = {}) {
        const defaults = {
            size: 'default',
            className: 'bg-primary/20 border-2 border-primary/40 rounded-full'
        };
        
        const config = { ...defaults, ...options };
        
        const sizes = {
            sm: { width: '8px', height: '8px' },
            default: { width: '12px', height: '12px' },
            lg: { width: '16px', height: '16px' }
        };
        
        const size = sizes[config.size] || sizes.default;
        
        const marker = new Skeleton({
            variant: 'default',
            width: size.width,
            height: size.height,
            className: config.className,
            animate: true
        });
        
        return marker.getElement();
    }
    
    /**
     * Generate complaint popup skeleton
     */
    static complaintPopup(options = {}) {
        const defaults = {
            showImage: true,
            showDetails: true,
            className: 'bg-background rounded-lg shadow-lg p-4 w-64'
        };
        
        const config = { ...defaults, ...options };
        const popup = document.createElement('div');
        popup.className = cn(config.className);
        
        // Header with title
        const header = document.createElement('div');
        header.className = 'space-y-2 mb-3';
        
        const title = new Skeleton({
            variant: 'text',
            width: '80%',
            height: '16px'
        });
        header.appendChild(title.getElement());
        
        const subtitle = new Skeleton({
            variant: 'text',
            width: '60%',
            height: '12px'
        });
        header.appendChild(subtitle.getElement());
        
        popup.appendChild(header);
        
        // Image placeholder
        if (config.showImage) {
            const image = new Skeleton({
                variant: 'default',
                className: 'w-full h-32 mb-3 rounded'
            });
            popup.appendChild(image.getElement());
        }
        
        // Details
        if (config.showDetails) {
            const details = document.createElement('div');
            details.className = 'space-y-2';
            
            const textSkeletons = SkeletonGenerator.text({
                lines: 2,
                className: 'mb-1 last:mb-0'
            });
            
            textSkeletons.forEach(skeleton => {
                details.appendChild(skeleton.getElement());
            });
            
            popup.appendChild(details);
        }
        
        // Action button
        const button = new Skeleton({
            variant: 'button',
            width: '100px',
            className: 'mt-3'
        });
        popup.appendChild(button.getElement());
        
        return popup;
    }
    
    /**
     * Generate loading overlay for map
     */
    static loadingOverlay(options = {}) {
        const defaults = {
            message: 'Loading map data...',
            showSpinner: true,
            className: 'absolute inset-0 bg-background/80 backdrop-blur-sm flex items-center justify-center z-50'
        };
        
        const config = { ...defaults, ...options };
        const overlay = document.createElement('div');
        overlay.className = cn(config.className);
        
        const content = document.createElement('div');
        content.className = 'text-center space-y-4';
        
        // Spinner
        if (config.showSpinner) {
            const spinner = document.createElement('div');
            spinner.className = 'mx-auto w-8 h-8 border-4 border-muted border-t-primary rounded-full animate-spin';
            content.appendChild(spinner);
        }
        
        // Message
        const message = document.createElement('p');
        message.className = 'text-muted-foreground text-sm';
        message.textContent = config.message;
        content.appendChild(message);
        
        overlay.appendChild(content);
        return overlay;
    }
}

/**
 * Map loading state manager
 * Handles showing and hiding loading states for map components
 */
export class MapLoadingManager {
    constructor(mapContainer) {
        this.mapContainer = mapContainer;
        this.activeSkeletons = new Map();
    }
    
    /**
     * Show loading state for map
     */
    showMapLoading(options = {}) {
        const skeleton = MapSkeleton.mapContainer(options);
        this.showSkeleton('map', skeleton);
        return this;
    }
    
    /**
     * Show loading state for controls
     */
    showControlsLoading(options = {}) {
        const skeleton = MapSkeleton.mapControls(options);
        this.showSkeleton('controls', skeleton);
        return this;
    }
    
    /**
     * Show loading overlay
     */
    showLoadingOverlay(options = {}) {
        const overlay = MapSkeleton.loadingOverlay(options);
        this.showSkeleton('overlay', overlay);
        return this;
    }
    
    /**
     * Show skeleton for a specific key
     */
    showSkeleton(key, skeleton) {
        // Remove existing skeleton if present
        this.hideSkeleton(key);
        
        // Add new skeleton
        this.mapContainer.appendChild(skeleton);
        this.activeSkeletons.set(key, skeleton);
    }
    
    /**
     * Hide skeleton for a specific key
     */
    hideSkeleton(key) {
        const skeleton = this.activeSkeletons.get(key);
        if (skeleton && skeleton.parentNode) {
            skeleton.parentNode.removeChild(skeleton);
            this.activeSkeletons.delete(key);
        }
        return this;
    }
    
    /**
     * Hide all skeletons
     */
    hideAll() {
        this.activeSkeletons.forEach((skeleton, key) => {
            this.hideSkeleton(key);
        });
        return this;
    }
    
    /**
     * Check if a skeleton is active
     */
    isActive(key) {
        return this.activeSkeletons.has(key);
    }
    
    /**
     * Get active skeleton keys
     */
    getActiveKeys() {
        return Array.from(this.activeSkeletons.keys());
    }
}