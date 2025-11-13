/**
 * Sheet Component
 * Provides slide-out panels for detailed content
 * Includes focus management, keyboard navigation, and accessibility features
 */

import { cn } from '../../lib/cn.js';

class Sheet {
    constructor(element, options = {}) {
        this.element = element;
        this.overlay = element.querySelector('[data-sheet-overlay]');
        this.content = element.querySelector('[data-sheet-content]');
        
        if (!this.overlay || !this.content) {
            console.warn('Sheet: Missing overlay or content element');
            return;
        }

        // Configuration
        this.options = {
            side: element.dataset.side || 'right',
            size: element.dataset.size || 'default',
            modal: element.dataset.modal !== 'false',
            closeOnOverlayClick: true,
            closeOnEscape: true,
            ...options
        };

        // State
        this.isOpen = element.dataset.defaultOpen === 'true' || element.dataset.open === 'true';
        this.isAnimating = false;
        this.focusedElementBeforeOpen = null;
        this.focusableElements = [];

        // Callbacks
        this.onOpenChange = element.dataset.onOpenChange ? 
            window[element.dataset.onOpenChange] : null;

        // Initialize
        this.init();
    }

    init() {
        this.bindEvents();
        this.setupAccessibility();
        this.updateFocusableElements();
        
        // Set initial state
        if (this.isOpen) {
            this.open();
        } else {
            this.element.setAttribute('data-state', 'closed');
        }
    }

    bindEvents() {
        // Close button
        const closeButton = this.content.querySelector('[data-sheet-close]');
        if (closeButton) {
            closeButton.addEventListener('click', () => this.close());
        }

        // Overlay click
        if (this.options.closeOnOverlayClick) {
            this.overlay.addEventListener('click', () => this.close());
        }

        // Escape key
        if (this.options.closeOnEscape) {
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) {
                    this.close();
                }
            });
        }

        // Focus trap
        this.content.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                this.handleTabKey(e);
            }
        });

        // Prevent scroll on body when sheet is open
        this.element.addEventListener('sheet:open', () => {
            if (this.options.modal) {
                document.body.style.overflow = 'hidden';
            }
        });

        this.element.addEventListener('sheet:close', () => {
            if (this.options.modal) {
                document.body.style.overflow = '';
            }
        });
    }

    setupAccessibility() {
        // Ensure proper ARIA attributes
        if (!this.content.hasAttribute('role')) {
            this.content.setAttribute('role', 'dialog');
        }
        
        if (!this.content.hasAttribute('aria-modal')) {
            this.content.setAttribute('aria-modal', this.options.modal.toString());
        }

        // Make content focusable
        if (!this.content.hasAttribute('tabindex')) {
            this.content.setAttribute('tabindex', '-1');
        }
    }

    updateFocusableElements() {
        const focusableSelectors = [
            'button:not([disabled])',
            'input:not([disabled])',
            'select:not([disabled])',
            'textarea:not([disabled])',
            'a[href]',
            '[tabindex]:not([tabindex="-1"])'
        ];

        this.focusableElements = Array.from(
            this.content.querySelectorAll(focusableSelectors.join(', '))
        ).filter(el => {
            return el.offsetParent !== null && 
                   getComputedStyle(el).visibility !== 'hidden';
        });
    }

    handleTabKey(e) {
        if (this.focusableElements.length === 0) return;

        const firstElement = this.focusableElements[0];
        const lastElement = this.focusableElements[this.focusableElements.length - 1];

        if (e.shiftKey) {
            // Shift + Tab
            if (document.activeElement === firstElement) {
                e.preventDefault();
                lastElement.focus();
            }
        } else {
            // Tab
            if (document.activeElement === lastElement) {
                e.preventDefault();
                firstElement.focus();
            }
        }
    }

    async open() {
        if (this.isOpen || this.isAnimating) return;

        this.isAnimating = true;
        this.isOpen = true;

        // Store currently focused element
        this.focusedElementBeforeOpen = document.activeElement;

        // Update state
        this.element.setAttribute('data-state', 'open');
        this.element.style.display = 'block';

        // Update focusable elements
        this.updateFocusableElements();

        // Animate in
        await this.animateIn();

        // Focus management
        if (this.options.modal) {
            this.content.focus();
        }

        this.isAnimating = false;

        // Callback
        if (this.onOpenChange) {
            this.onOpenChange(true);
        }

        // Dispatch event
        this.element.dispatchEvent(new CustomEvent('sheet:open', {
            detail: { sheet: this }
        }));
    }

    async close() {
        if (!this.isOpen || this.isAnimating) return;

        this.isAnimating = true;
        this.isOpen = false;

        // Update state
        this.element.setAttribute('data-state', 'closed');

        // Animate out
        await this.animateOut();

        // Hide element
        this.element.style.display = 'none';

        // Restore focus
        if (this.focusedElementBeforeOpen) {
            this.focusedElementBeforeOpen.focus();
            this.focusedElementBeforeOpen = null;
        }

        this.isAnimating = false;

        // Callback
        if (this.onOpenChange) {
            this.onOpenChange(false);
        }

        // Dispatch event
        this.element.dispatchEvent(new CustomEvent('sheet:close', {
            detail: { sheet: this }
        }));
    }

    async animateIn() {
        return new Promise((resolve) => {
            // Set initial state
            this.overlay.style.opacity = '0';
            this.content.style.transform = this.getClosedTransform();

            requestAnimationFrame(() => {
                // Apply transitions
                this.overlay.style.transition = 'opacity 150ms cubic-bezier(0.16, 1, 0.3, 1)';
                this.content.style.transition = 'transform 150ms cubic-bezier(0.16, 1, 0.3, 1)';

                // Animate to open state
                this.overlay.style.opacity = '1';
                this.content.style.transform = this.getOpenTransform();

                setTimeout(() => {
                    this.overlay.style.transition = '';
                    this.content.style.transition = '';
                    resolve();
                }, 150);
            });
        });
    }

    async animateOut() {
        return new Promise((resolve) => {
            // Apply transitions
            this.overlay.style.transition = 'opacity 150ms cubic-bezier(0.16, 1, 0.3, 1)';
            this.content.style.transition = 'transform 150ms cubic-bezier(0.16, 1, 0.3, 1)';

            // Animate to closed state
            this.overlay.style.opacity = '0';
            this.content.style.transform = this.getClosedTransform();

            setTimeout(() => {
                this.overlay.style.transition = '';
                this.content.style.transition = '';
                resolve();
            }, 150);
        });
    }

    getOpenTransform() {
        return 'translateX(0) translateY(0)';
    }

    getClosedTransform() {
        switch (this.options.side) {
            case 'top':
                return 'translateY(-100%)';
            case 'bottom':
                return 'translateY(100%)';
            case 'left':
                return 'translateX(-100%)';
            case 'right':
                return 'translateX(100%)';
            default:
                return 'translateX(100%)';
        }
    }

    // Public API
    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    setOpen(open) {
        if (open) {
            this.open();
        } else {
            this.close();
        }
    }

    updateContent(content) {
        const body = this.content.querySelector('.sheet-body');
        if (body) {
            body.innerHTML = content;
            this.updateFocusableElements();
        }
    }

    destroy() {
        // Close if open
        if (this.isOpen) {
            this.close();
        }
        
        // Remove event listeners and clean up
        // Additional cleanup implementation here
    }
}

// Sheet trigger functionality
class SheetTrigger {
    constructor(element, targetSheet) {
        this.element = element;
        this.targetSheet = targetSheet;
        
        this.bindEvents();
    }

    bindEvents() {
        this.element.addEventListener('click', (e) => {
            e.preventDefault();
            if (this.targetSheet) {
                this.targetSheet.open();
            }
        });

        this.element.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (this.targetSheet) {
                    this.targetSheet.open();
                }
            }
        });
    }
}

// Auto-initialize sheets
function initializeSheets() {
    const sheets = document.querySelectorAll('[data-sheet]');
    const instances = [];

    sheets.forEach(element => {
        if (!element._sheetInstance) {
            const instance = new Sheet(element);
            element._sheetInstance = instance;
            instances.push(instance);
        }
    });

    // Initialize triggers
    const triggers = document.querySelectorAll('[data-sheet-trigger]');
    triggers.forEach(trigger => {
        const targetId = trigger.dataset.sheetTrigger;
        const targetSheet = document.querySelector(`[data-sheet-id="${targetId}"]`);
        
        if (targetSheet && targetSheet._sheetInstance) {
            new SheetTrigger(trigger, targetSheet._sheetInstance);
        }
    });

    return instances;
}

// Initialize on DOM content loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeSheets);
} else {
    initializeSheets();
}

export { Sheet, SheetTrigger, initializeSheets };