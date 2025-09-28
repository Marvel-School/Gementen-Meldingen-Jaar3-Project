import { cn } from '../../lib/cn.js';

/**
 * Button component class for enhanced functionality
 * Provides programmatic button creation and interaction handling
 */
export class Button {
    constructor(options = {}) {
        this.options = {
            variant: 'default',
            size: 'default',
            type: 'button',
            disabled: false,
            loading: false,
            className: '',
            children: '',
            onClick: null,
            ...options
        };
        
        this.element = this.createElement();
        this.bindEvents();
    }
    
    /**
     * Create the button element with appropriate classes and attributes
     */
    createElement() {
        const button = document.createElement('button');
        
        // Set basic attributes
        button.type = this.options.type;
        button.disabled = this.options.disabled || this.options.loading;
        
        // Apply classes
        button.className = this.getClasses();
        
        // Temporarily assign element so updateContent can work
        this.element = button;
        
        // Set content
        this.updateContent();
        
        return button;
    }
    
    /**
     * Get computed classes for the button
     */
    getClasses() {
        const baseClasses = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50';
        
        const variantClasses = {
            default: 'bg-primary text-primary-foreground hover:bg-primary/90',
            destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
            outline: 'border border-input bg-background hover:bg-accent hover:text-accent-foreground',
            secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
            ghost: 'hover:bg-accent hover:text-accent-foreground',
            link: 'text-primary underline-offset-4 hover:underline'
        };
        
        const sizeClasses = {
            default: 'h-10 px-4 py-2',
            sm: 'h-9 rounded-md px-3',
            lg: 'h-11 rounded-md px-8',
            icon: 'h-10 w-10'
        };
        
        return cn(
            baseClasses,
            variantClasses[this.options.variant] || variantClasses.default,
            sizeClasses[this.options.size] || sizeClasses.default,
            this.options.className
        );
    }
    
    /**
     * Update button content including loading state
     */
    updateContent() {
        let content = '';
        
        if (this.options.loading) {
            content += this.getLoadingSpinner();
        }
        
        if (typeof this.options.children === 'string') {
            content += this.options.children;
        } else if (this.options.children instanceof HTMLElement) {
            this.element.innerHTML = content;
            this.element.appendChild(this.options.children);
            return;
        }
        
        this.element.innerHTML = content;
    }
    
    /**
     * Get loading spinner SVG
     */
    getLoadingSpinner() {
        return `
            <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        `;
    }
    
    /**
     * Bind event listeners
     */
    bindEvents() {
        if (this.options.onClick) {
            this.element.addEventListener('click', (event) => {
                if (!this.options.disabled && !this.options.loading) {
                    this.options.onClick(event);
                }
            });
        }
    }
    
    /**
     * Update button state
     */
    updateState(newOptions) {
        this.options = { ...this.options, ...newOptions };
        
        // Update disabled state
        this.element.disabled = this.options.disabled || this.options.loading;
        
        // Update classes
        this.element.className = this.getClasses();
        
        // Update content
        this.updateContent();
    }
    
    /**
     * Set loading state
     */
    setLoading(loading) {
        this.updateState({ loading });
    }
    
    /**
     * Set disabled state
     */
    setDisabled(disabled) {
        this.updateState({ disabled });
    }
    
    /**
     * Set button text
     */
    setText(text) {
        this.updateState({ children: text });
    }
    
    /**
     * Trigger click programmatically
     */
    click() {
        if (!this.options.disabled && !this.options.loading) {
            this.element.click();
        }
    }
    
    /**
     * Focus the button
     */
    focus() {
        this.element.focus();
    }
    
    /**
     * Blur the button
     */
    blur() {
        this.element.blur();
    }
    
    /**
     * Destroy the button and clean up event listeners
     */
    destroy() {
        if (this.element.parentNode) {
            this.element.parentNode.removeChild(this.element);
        }
    }
}

/**
 * Initialize buttons with enhanced functionality
 * Automatically enhances existing buttons with data-button attributes
 */
export function initializeButtons() {
    const buttons = document.querySelectorAll('[data-button]');
    
    buttons.forEach(buttonElement => {
        const options = {
            variant: buttonElement.dataset.variant || 'default',
            size: buttonElement.dataset.size || 'default',
            loading: buttonElement.dataset.loading === 'true',
            disabled: buttonElement.disabled
        };
        
        // Create enhanced button functionality
        const button = new Button(options);
        
        // Replace existing button with enhanced version
        if (buttonElement.parentNode) {
            // Copy existing content
            button.options.children = buttonElement.innerHTML;
            button.updateContent();
            
            // Copy existing attributes
            Array.from(buttonElement.attributes).forEach(attr => {
                if (!['data-button', 'data-variant', 'data-size', 'data-loading'].includes(attr.name)) {
                    button.element.setAttribute(attr.name, attr.value);
                }
            });
            
            // Replace in DOM
            buttonElement.parentNode.replaceChild(button.element, buttonElement);
        }
    });
}

/**
 * Button variants configuration
 */
export const buttonVariants = {
    default: 'bg-primary text-primary-foreground hover:bg-primary/90',
    destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
    outline: 'border border-input bg-background hover:bg-accent hover:text-accent-foreground',
    secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
    ghost: 'hover:bg-accent hover:text-accent-foreground',
    link: 'text-primary underline-offset-4 hover:underline'
};

/**
 * Button sizes configuration
 */
export const buttonSizes = {
    default: 'h-10 px-4 py-2',
    sm: 'h-9 rounded-md px-3',
    lg: 'h-11 rounded-md px-8',
    icon: 'h-10 w-10'
};

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeButtons);
}