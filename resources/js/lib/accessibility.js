/**
 * Accessibility utilities for shadcn/ui components
 * Provides WCAG 2.1 AA compliance helpers and screen reader support
 */

/**
 * Generate unique IDs for accessibility attributes
 */
export function generateId(prefix = 'ui') {
    return `${prefix}-${Math.random().toString(36).substr(2, 9)}`;
}

/**
 * Announce messages to screen readers
 */
export function announceToScreenReader(message, priority = 'polite') {
    // Try to use existing live region first
    let liveRegion = document.getElementById('aria-live-region');
    
    if (liveRegion) {
        liveRegion.textContent = message;
        setTimeout(() => {
            liveRegion.textContent = '';
        }, 1000);
    } else {
        // Fallback to creating temporary announcement
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', priority);
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = message;
        
        document.body.appendChild(announcement);
        
        // Remove after announcement
        setTimeout(() => {
            if (document.body.contains(announcement)) {
                document.body.removeChild(announcement);
            }
        }, 1000);
    }
}

/**
 * Create screen reader only text element
 */
export function createScreenReaderText(text) {
    const element = document.createElement('span');
    element.className = 'sr-only';
    element.textContent = text;
    return element;
}

/**
 * Focus management utilities
 */
export class FocusManager {
    constructor() {
        this.focusStack = [];
    }
    
    /**
     * Store current focus and set new focus
     */
    pushFocus(element) {
        this.focusStack.push(document.activeElement);
        if (element && typeof element.focus === 'function') {
            element.focus();
        }
    }
    
    /**
     * Restore previous focus
     */
    popFocus() {
        const previousElement = this.focusStack.pop();
        if (previousElement && typeof previousElement.focus === 'function') {
            previousElement.focus();
        }
    }
    
    /**
     * Get focusable elements within a container
     */
    getFocusableElements(container) {
        const focusableSelectors = [
            'button:not([disabled]):not([aria-hidden="true"])',
            'input:not([disabled]):not([type="hidden"]):not([aria-hidden="true"])',
            'select:not([disabled]):not([aria-hidden="true"])',
            'textarea:not([disabled]):not([aria-hidden="true"])',
            'a[href]:not([aria-hidden="true"])',
            '[tabindex]:not([tabindex="-1"]):not([aria-hidden="true"])',
            '[contenteditable="true"]:not([aria-hidden="true"])'
        ];
        
        return Array.from(container.querySelectorAll(focusableSelectors.join(', ')))
            .filter(el => {
                // In test environment, getComputedStyle might not work properly
                if (typeof window.getComputedStyle === 'function') {
                    const style = window.getComputedStyle(el);
                    return style.display !== 'none' && 
                           style.visibility !== 'hidden' && 
                           el.offsetWidth > 0 && 
                           el.offsetHeight > 0;
                } else {
                    // Fallback for test environment
                    return !el.hidden && 
                           el.style.display !== 'none' && 
                           el.style.visibility !== 'hidden';
                }
            });
    }
    
    /**
     * Trap focus within a container
     */
    trapFocus(container, event) {
        const focusableElements = this.getFocusableElements(container);
        if (focusableElements.length === 0) return;
        
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];
        
        if (event.key === 'Tab') {
            if (event.shiftKey) {
                // Shift + Tab
                if (document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement.focus();
                }
            } else {
                // Tab
                if (document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement.focus();
                }
            }
        }
    }
}

/**
 * Keyboard navigation utilities
 */
export class KeyboardNavigation {
    /**
     * Handle arrow key navigation in a list
     */
    static handleArrowNavigation(event, items, currentIndex, options = {}) {
        const { 
            loop = true, 
            orientation = 'vertical',
            onSelect = null,
            onFocus = null 
        } = options;
        
        let newIndex = currentIndex;
        
        switch (event.key) {
            case 'ArrowDown':
                if (orientation === 'vertical') {
                    event.preventDefault();
                    newIndex = loop && currentIndex === items.length - 1 ? 0 : Math.min(currentIndex + 1, items.length - 1);
                }
                break;
                
            case 'ArrowUp':
                if (orientation === 'vertical') {
                    event.preventDefault();
                    newIndex = loop && currentIndex === 0 ? items.length - 1 : Math.max(currentIndex - 1, 0);
                }
                break;
                
            case 'ArrowRight':
                if (orientation === 'horizontal') {
                    event.preventDefault();
                    newIndex = loop && currentIndex === items.length - 1 ? 0 : Math.min(currentIndex + 1, items.length - 1);
                }
                break;
                
            case 'ArrowLeft':
                if (orientation === 'horizontal') {
                    event.preventDefault();
                    newIndex = loop && currentIndex === 0 ? items.length - 1 : Math.max(currentIndex - 1, 0);
                }
                break;
                
            case 'Home':
                event.preventDefault();
                newIndex = 0;
                break;
                
            case 'End':
                event.preventDefault();
                newIndex = items.length - 1;
                break;
                
            case 'Enter':
            case ' ':
                if (onSelect) {
                    event.preventDefault();
                    onSelect(currentIndex, items[currentIndex]);
                }
                return currentIndex;
        }
        
        if (newIndex !== currentIndex && items[newIndex]) {
            if (onFocus) {
                onFocus(newIndex, items[newIndex]);
            }
            if (typeof items[newIndex].focus === 'function') {
                items[newIndex].focus();
            }
        }
        
        return newIndex;
    }
}

/**
 * ARIA utilities
 */
export class AriaUtils {
    /**
     * Set ARIA attributes on an element
     */
    static setAttributes(element, attributes) {
        Object.entries(attributes).forEach(([key, value]) => {
            if (value !== null && value !== undefined) {
                element.setAttribute(key, value);
            } else {
                element.removeAttribute(key);
            }
        });
    }
    
    /**
     * Create ARIA describedby relationship
     */
    static createDescribedBy(element, descriptionElement) {
        if (!descriptionElement.id) {
            descriptionElement.id = generateId('description');
        }
        
        const existingDescribedBy = element.getAttribute('aria-describedby');
        const newDescribedBy = existingDescribedBy 
            ? `${existingDescribedBy} ${descriptionElement.id}`
            : descriptionElement.id;
            
        element.setAttribute('aria-describedby', newDescribedBy);
    }
    
    /**
     * Create ARIA labelledby relationship
     */
    static createLabelledBy(element, labelElement) {
        if (!labelElement.id) {
            labelElement.id = generateId('label');
        }
        
        element.setAttribute('aria-labelledby', labelElement.id);
    }
    
    /**
     * Update ARIA live region
     */
    static updateLiveRegion(message, priority = 'polite') {
        let liveRegion = document.getElementById('aria-live-region');
        
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.id = 'aria-live-region';
            liveRegion.setAttribute('aria-live', priority);
            liveRegion.setAttribute('aria-atomic', 'true');
            liveRegion.className = 'sr-only';
            document.body.appendChild(liveRegion);
        }
        
        liveRegion.textContent = message;
    }
}

/**
 * Color contrast utilities
 */
export class ColorContrast {
    /**
     * Calculate relative luminance of a color
     */
    static getLuminance(r, g, b) {
        const [rs, gs, bs] = [r, g, b].map(c => {
            c = c / 255;
            return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
        });
        
        return 0.2126 * rs + 0.7152 * gs + 0.0722 * bs;
    }
    
    /**
     * Calculate contrast ratio between two colors
     */
    static getContrastRatio(color1, color2) {
        const lum1 = this.getLuminance(...color1);
        const lum2 = this.getLuminance(...color2);
        
        const brightest = Math.max(lum1, lum2);
        const darkest = Math.min(lum1, lum2);
        
        return (brightest + 0.05) / (darkest + 0.05);
    }
    
    /**
     * Check if contrast ratio meets WCAG AA standards
     */
    static meetsWCAGAA(color1, color2, isLargeText = false) {
        const ratio = this.getContrastRatio(color1, color2);
        return isLargeText ? ratio >= 3 : ratio >= 4.5;
    }
}

/**
 * Focus visible utilities
 */
export class FocusVisible {
    constructor() {
        this.hadKeyboardEvent = false;
        this.keyboardThrottleTimeout = null;
        
        this.init();
    }
    
    init() {
        // Track keyboard usage
        document.addEventListener('keydown', this.onKeyDown.bind(this), true);
        document.addEventListener('mousedown', this.onPointerDown.bind(this), true);
        document.addEventListener('pointerdown', this.onPointerDown.bind(this), true);
        document.addEventListener('touchstart', this.onPointerDown.bind(this), true);
        
        // Add focus-visible polyfill behavior
        document.addEventListener('focus', this.onFocus.bind(this), true);
        document.addEventListener('blur', this.onBlur.bind(this), true);
    }
    
    onKeyDown(event) {
        if (event.metaKey || event.altKey || event.ctrlKey) {
            return;
        }
        
        this.hadKeyboardEvent = true;
        
        // Clear timeout to avoid multiple rapid keyboard events
        if (this.keyboardThrottleTimeout) {
            clearTimeout(this.keyboardThrottleTimeout);
        }
        
        this.keyboardThrottleTimeout = setTimeout(() => {
            this.hadKeyboardEvent = false;
        }, 100);
    }
    
    onPointerDown() {
        this.hadKeyboardEvent = false;
    }
    
    onFocus(event) {
        if (this.hadKeyboardEvent || this.focusTriggeredByKeyboard(event.target)) {
            event.target.setAttribute('data-focus-visible', '');
        }
    }
    
    onBlur(event) {
        event.target.removeAttribute('data-focus-visible');
    }
    
    focusTriggeredByKeyboard(element) {
        const type = element.type;
        const tagName = element.tagName;
        
        if (tagName === 'INPUT' && type && type !== 'range') {
            return true;
        }
        
        if (tagName === 'TEXTAREA') {
            return true;
        }
        
        if (element.isContentEditable) {
            return true;
        }
        
        return false;
    }
}

/**
 * Reduced motion utilities
 */
export class ReducedMotion {
    /**
     * Check if user prefers reduced motion
     */
    static prefersReducedMotion() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }
    
    /**
     * Apply animation only if motion is not reduced
     */
    static conditionalAnimation(element, animationClass, fallbackClass = '') {
        if (this.prefersReducedMotion()) {
            if (fallbackClass) {
                element.classList.add(fallbackClass);
            }
        } else {
            element.classList.add(animationClass);
        }
    }
}

/**
 * Initialize global accessibility features
 */
export function initializeAccessibility() {
    // Initialize focus-visible polyfill
    new FocusVisible();
    
    // Add screen reader only styles if not present
    if (!document.querySelector('style[data-accessibility-styles]')) {
        const style = document.createElement('style');
        style.setAttribute('data-accessibility-styles', '');
        style.textContent = `
            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }
            
            [data-focus-visible] {
                outline: 2px solid hsl(var(--ring));
                outline-offset: 2px;
            }
            
            @media (prefers-reduced-motion: reduce) {
                *,
                *::before,
                *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Create global ARIA live region
    if (!document.getElementById('aria-live-region')) {
        const liveRegion = document.createElement('div');
        liveRegion.id = 'aria-live-region';
        liveRegion.setAttribute('aria-live', 'polite');
        liveRegion.setAttribute('aria-atomic', 'true');
        liveRegion.className = 'sr-only';
        document.body.appendChild(liveRegion);
    }
}

// Initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeAccessibility);
}

// Export global focus manager instance
export const globalFocusManager = new FocusManager();