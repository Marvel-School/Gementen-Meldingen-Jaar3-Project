import { cn } from '../../lib/cn.js';
import { 
    generateId, 
    announceToScreenReader, 
    createScreenReaderText,
    AriaUtils,
    ReducedMotion
} from '../../lib/accessibility.js';

/**
 * Button component class for enhanced functionality
 * Provides programmatic button creation and interaction handling with full accessibility support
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
            ariaLabel: null,
            ariaDescribedBy: null,
            ariaPressed: null, // For toggle buttons
            role: null, // Override default button role if needed
            ...options
        };
        
        this.id = this.options.id || generateId('button');
        this.element = this.createElement();
        this.bindEvents();
        this.setupAccessibility();
    }
    
    /**
     * Create the button element with appropriate classes and attributes
     */
    createElement() {
        const button = document.createElement('button');
        
        // Set basic attributes
        button.id = this.id;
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
        const baseClasses = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 relative';
        
        const variantClasses = {
            default: 'bg-primary text-primary-foreground hover:bg-primary/90 focus:bg-primary/90',
            destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90 focus:bg-destructive/90',
            outline: 'border border-input bg-background hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground',
            secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80 focus:bg-secondary/80',
            ghost: 'hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground',
            link: 'text-primary underline-offset-4 hover:underline focus:underline'
        };
        
        const sizeClasses = {
            default: 'h-10 px-4 py-2 min-w-[2.5rem]',
            sm: 'h-9 rounded-md px-3 min-w-[2.25rem]',
            lg: 'h-11 rounded-md px-8 min-w-[2.75rem]',
            icon: 'h-10 w-10'
        };
        
        // Add reduced motion classes if user prefers reduced motion
        const motionClasses = ReducedMotion.prefersReducedMotion() 
            ? 'transition-none' 
            : 'transition-colors duration-200';
        
        return cn(
            baseClasses,
            motionClasses,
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
     * Get loading spinner SVG with accessibility attributes
     */
    getLoadingSpinner() {
        const spinClass = ReducedMotion.prefersReducedMotion() ? '' : 'animate-spin';
        return `
            <svg class="mr-2 h-4 w-4 ${spinClass}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" role="img" aria-label="Loading">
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
        
        // Enhanced keyboard support
        this.element.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                if (!this.options.disabled && !this.options.loading) {
                    event.preventDefault();
                    this.element.click();
                }
            }
        });
        
        // Focus management for better accessibility
        this.element.addEventListener('focus', () => {
            if (this.options.loading) {
                announceToScreenReader('Button is loading, please wait');
            }
        });
    }
    
    /**
     * Set up accessibility attributes and features
     */
    setupAccessibility() {
        const ariaAttributes = {
            'role': this.options.role || 'button',
            'aria-label': this.options.ariaLabel,
            'aria-describedby': this.options.ariaDescribedBy,
            'aria-pressed': this.options.ariaPressed,
            'aria-disabled': (this.options.disabled || this.options.loading) ? 'true' : 'false'
        };
        
        AriaUtils.setAttributes(this.element, ariaAttributes);
        
        // Add loading state announcement
        if (this.options.loading) {
            this.element.setAttribute('aria-busy', 'true');
            
            // Add screen reader text for loading state
            const loadingText = createScreenReaderText('Loading');
            this.element.appendChild(loadingText);
        }
        
        // Ensure minimum touch target size (44x44px for mobile)
        if (this.options.size === 'sm' || this.options.size === 'icon') {
            this.element.style.minHeight = '44px';
            this.element.style.minWidth = '44px';
        }
    }
    
    /**
     * Update button state
     */
    updateState(newOptions) {
        const wasLoading = this.options.loading;
        this.options = { ...this.options, ...newOptions };
        
        // Update disabled state
        this.element.disabled = this.options.disabled || this.options.loading;
        
        // Update classes
        this.element.className = this.getClasses();
        
        // Update content
        this.updateContent();
        
        // Update accessibility attributes
        this.updateAccessibilityAttributes();
        
        // Announce loading state changes
        if (!wasLoading && this.options.loading) {
            announceToScreenReader('Button is now loading');
        } else if (wasLoading && !this.options.loading) {
            announceToScreenReader('Loading complete');
        }
    }
    
    /**
     * Update accessibility attributes
     */
    updateAccessibilityAttributes() {
        const ariaAttributes = {
            'aria-disabled': (this.options.disabled || this.options.loading) ? 'true' : 'false',
            'aria-busy': this.options.loading ? 'true' : 'false',
            'aria-pressed': this.options.ariaPressed,
            'aria-label': this.options.ariaLabel,
            'aria-describedby': this.options.ariaDescribedBy
        };
        
        AriaUtils.setAttributes(this.element, ariaAttributes);
        
        // Update screen reader loading text
        const existingLoadingText = this.element.querySelector('.sr-only');
        if (this.options.loading && !existingLoadingText) {
            const loadingText = createScreenReaderText('Loading');
            this.element.appendChild(loadingText);
        } else if (!this.options.loading && existingLoadingText) {
            existingLoadingText.remove();
        }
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
        
        // Announce state change
        if (disabled) {
            announceToScreenReader('Button disabled');
        } else {
            announceToScreenReader('Button enabled');
        }
    }
    
    /**
     * Set button text
     */
    setText(text) {
        this.updateState({ children: text });
    }
    
    /**
     * Set ARIA label
     */
    setAriaLabel(label) {
        this.updateState({ ariaLabel: label });
    }
    
    /**
     * Set ARIA pressed state (for toggle buttons)
     */
    setAriaPressed(pressed) {
        this.updateState({ ariaPressed: pressed ? 'true' : 'false' });
        
        // Announce toggle state
        if (pressed !== null) {
            announceToScreenReader(pressed ? 'Button pressed' : 'Button not pressed');
        }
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
    try {
        const buttons = document.querySelectorAll('[data-button]');
        
        buttons.forEach(buttonElement => {
            try {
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
            } catch (error) {
                console.warn('Failed to enhance button:', error);
                // Continue with other buttons
            }
        });
    } catch (error) {
        console.error('Error initializing buttons:', error);
    }
}

/**
 * Safe initialization function that can be called without 'new'
 */
export default function initButtons() {
    return initializeButtons();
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