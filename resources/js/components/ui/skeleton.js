import { cn } from '../../lib/cn.js';

/**
 * Skeleton component class for loading placeholders
 * Provides programmatic skeleton creation and dynamic generation
 */
export class Skeleton {
    constructor(options = {}) {
        this.options = {
            variant: 'default',
            width: null,
            height: null,
            rounded: null,
            animate: true,
            className: '',
            count: 1,
            ...options
        };
        
        this.elements = [];
        this.createElement();
    }
    
    /**
     * Create skeleton element(s) with appropriate classes and attributes
     */
    createElement() {
        for (let i = 0; i < this.options.count; i++) {
            const skeleton = document.createElement('div');
            
            // Set accessibility attributes
            skeleton.setAttribute('role', 'status');
            skeleton.setAttribute('aria-label', 'Loading...');
            
            // Apply classes
            skeleton.className = this.getClasses();
            
            // Apply inline styles if specified
            const styles = this.getStyles();
            if (styles) {
                skeleton.style.cssText = styles;
            }
            
            // Add screen reader text
            const srText = document.createElement('span');
            srText.className = 'sr-only';
            srText.textContent = 'Loading...';
            skeleton.appendChild(srText);
            
            this.elements.push(skeleton);
        }
    }
    
    /**
     * Get computed classes for the skeleton
     */
    getClasses() {
        const baseClasses = 'bg-muted';
        const animateClass = this.options.animate ? 'animate-pulse' : '';
        
        const variantClasses = {
            default: 'rounded-md',
            text: 'rounded h-4',
            avatar: 'rounded-full',
            card: 'rounded-lg',
            button: 'rounded-md h-10',
            input: 'rounded-md h-10',
            'table-row': 'rounded h-12',
            'table-cell': 'rounded h-6',
        };
        
        let classes = cn(
            baseClasses,
            animateClass,
            variantClasses[this.options.variant] || variantClasses.default,
            this.options.className
        );
        
        // Apply custom rounded if specified
        if (this.options.rounded) {
            const roundedClass = `rounded-${this.options.rounded}`;
            classes = classes.replace(/rounded-\w+/g, roundedClass);
        }
        
        return classes;
    }
    
    /**
     * Get inline styles for width and height
     */
    getStyles() {
        const styles = [];
        
        if (this.options.width) {
            styles.push(`width: ${this.options.width}`);
        }
        
        if (this.options.height) {
            styles.push(`height: ${this.options.height}`);
        }
        
        return styles.join('; ');
    }
    
    /**
     * Update skeleton state
     */
    updateState(newOptions) {
        this.options = { ...this.options, ...newOptions };
        
        this.elements.forEach(element => {
            // Update classes
            element.className = this.getClasses();
            
            // Update styles
            const styles = this.getStyles();
            element.style.cssText = styles || '';
        });
    }
    
    /**
     * Set animation state
     */
    setAnimate(animate) {
        this.updateState({ animate });
    }
    
    /**
     * Set variant
     */
    setVariant(variant) {
        this.updateState({ variant });
    }
    
    /**
     * Set dimensions
     */
    setDimensions(width, height) {
        this.updateState({ width, height });
    }
    
    /**
     * Get the first element (or all elements if count > 1)
     */
    getElement() {
        return this.options.count === 1 ? this.elements[0] : this.elements;
    }
    
    /**
     * Append skeleton(s) to a container
     */
    appendTo(container) {
        this.elements.forEach(element => {
            container.appendChild(element);
        });
        return this;
    }
    
    /**
     * Remove skeleton(s) from DOM
     */
    remove() {
        this.elements.forEach(element => {
            if (element.parentNode) {
                element.parentNode.removeChild(element);
            }
        });
        return this;
    }
    
    /**
     * Destroy the skeleton and clean up
     */
    destroy() {
        this.remove();
        this.elements = [];
    }
}

/**
 * Skeleton generator for different content types
 */
export class SkeletonGenerator {
    /**
     * Generate text skeleton lines
     */
    static text(options = {}) {
        const defaults = {
            lines: 3,
            lastLineWidth: '75%',
            className: 'mb-2 last:mb-0'
        };
        
        const config = { ...defaults, ...options };
        const skeletons = [];
        
        for (let i = 0; i < config.lines; i++) {
            const isLastLine = i === config.lines - 1;
            const width = isLastLine && config.lastLineWidth ? config.lastLineWidth : '100%';
            
            const skeleton = new Skeleton({
                variant: 'text',
                width: width,
                className: config.className,
                ...options
            });
            
            skeletons.push(skeleton);
        }
        
        return skeletons;
    }
    
    /**
     * Generate card skeleton
     */
    static card(options = {}) {
        const defaults = {
            showAvatar: false,
            showTitle: true,
            showDescription: true,
            titleWidth: '60%',
            descriptionLines: 2
        };
        
        const config = { ...defaults, ...options };
        const container = document.createElement('div');
        container.className = cn('p-6 space-y-4', options.className);
        
        // Header with avatar and title
        if (config.showAvatar || config.showTitle) {
            const header = document.createElement('div');
            header.className = 'flex items-center space-x-4';
            
            if (config.showAvatar) {
                const avatar = new Skeleton({
                    variant: 'avatar',
                    width: '40px',
                    height: '40px'
                });
                header.appendChild(avatar.getElement());
            }
            
            if (config.showTitle) {
                const titleContainer = document.createElement('div');
                titleContainer.className = 'space-y-2 flex-1';
                
                const title = new Skeleton({
                    variant: 'text',
                    width: config.titleWidth,
                    height: '16px'
                });
                titleContainer.appendChild(title.getElement());
                
                header.appendChild(titleContainer);
            }
            
            container.appendChild(header);
        }
        
        // Description lines
        if (config.showDescription) {
            const description = document.createElement('div');
            description.className = 'space-y-2';
            
            const textSkeletons = SkeletonGenerator.text({
                lines: config.descriptionLines,
                className: 'mb-2 last:mb-0'
            });
            
            textSkeletons.forEach(skeleton => {
                description.appendChild(skeleton.getElement());
            });
            
            container.appendChild(description);
        }
        
        return container;
    }
    
    /**
     * Generate table skeleton
     */
    static table(options = {}) {
        const defaults = {
            rows: 5,
            columns: 4,
            showHeader: true,
            className: 'w-full'
        };
        
        const config = { ...defaults, ...options };
        const table = document.createElement('div');
        table.className = cn('space-y-2', config.className);
        
        // Header row
        if (config.showHeader) {
            const headerRow = document.createElement('div');
            headerRow.className = 'flex space-x-2';
            
            for (let i = 0; i < config.columns; i++) {
                const cell = new Skeleton({
                    variant: 'table-cell',
                    className: 'flex-1'
                });
                headerRow.appendChild(cell.getElement());
            }
            
            table.appendChild(headerRow);
        }
        
        // Data rows
        for (let i = 0; i < config.rows; i++) {
            const row = document.createElement('div');
            row.className = 'flex space-x-2';
            
            for (let j = 0; j < config.columns; j++) {
                const cell = new Skeleton({
                    variant: 'table-cell',
                    className: 'flex-1'
                });
                row.appendChild(cell.getElement());
            }
            
            table.appendChild(row);
        }
        
        return table;
    }
    
    /**
     * Generate form skeleton
     */
    static form(options = {}) {
        const defaults = {
            fields: 3,
            showSubmitButton: true,
            className: 'space-y-4'
        };
        
        const config = { ...defaults, ...options };
        const form = document.createElement('div');
        form.className = cn(config.className);
        
        // Form fields
        for (let i = 0; i < config.fields; i++) {
            const fieldContainer = document.createElement('div');
            fieldContainer.className = 'space-y-2';
            
            // Label
            const label = new Skeleton({
                variant: 'text',
                width: '25%',
                height: '14px'
            });
            fieldContainer.appendChild(label.getElement());
            
            // Input
            const input = new Skeleton({
                variant: 'input',
                className: 'w-full'
            });
            fieldContainer.appendChild(input.getElement());
            
            form.appendChild(fieldContainer);
        }
        
        // Submit button
        if (config.showSubmitButton) {
            const button = new Skeleton({
                variant: 'button',
                width: '120px',
                className: 'mt-6'
            });
            form.appendChild(button.getElement());
        }
        
        return form;
    }
}

/**
 * Initialize skeletons with enhanced functionality
 * Automatically enhances existing skeletons with data-skeleton attributes
 */
export function initializeSkeletons() {
    const skeletons = document.querySelectorAll('[data-skeleton]');
    
    skeletons.forEach(skeletonElement => {
        const options = {
            variant: skeletonElement.dataset.variant || 'default',
            animate: skeletonElement.dataset.animate !== 'false',
            width: skeletonElement.dataset.width || null,
            height: skeletonElement.dataset.height || null,
            rounded: skeletonElement.dataset.rounded || null
        };
        
        // Create enhanced skeleton functionality
        const skeleton = new Skeleton(options);
        
        // Replace existing element with enhanced version
        if (skeletonElement.parentNode) {
            // Copy existing attributes
            Array.from(skeletonElement.attributes).forEach(attr => {
                if (!attr.name.startsWith('data-skeleton')) {
                    skeleton.getElement().setAttribute(attr.name, attr.value);
                }
            });
            
            // Replace in DOM
            skeletonElement.parentNode.replaceChild(skeleton.getElement(), skeletonElement);
        }
    });
}

/**
 * Skeleton variants configuration
 */
export const skeletonVariants = {
    default: 'rounded-md',
    text: 'rounded h-4',
    avatar: 'rounded-full',
    card: 'rounded-lg',
    button: 'rounded-md h-10',
    input: 'rounded-md h-10',
    'table-row': 'rounded h-12',
    'table-cell': 'rounded h-6',
};

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeSkeletons);
}