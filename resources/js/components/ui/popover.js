/**
 * Popover Component
 * Provides floating content that appears when triggered
 * Includes positioning, keyboard navigation, and accessibility features
 */

import { cn } from '../../lib/cn.js';

class Popover {
    constructor(element, options = {}) {
        this.element = element;
        this.trigger = element.querySelector('[data-popover-trigger]');
        this.content = element.querySelector('[data-popover-content]');
        
        if (!this.trigger || !this.content) {
            console.warn('Popover: Missing trigger or content element');
            return;
        }

        // Configuration
        this.options = {
            side: element.dataset.side || 'bottom',
            align: element.dataset.align || 'center',
            sideOffset: parseInt(element.dataset.sideOffset) || 4,
            alignOffset: parseInt(element.dataset.alignOffset) || 0,
            collisionPadding: parseInt(element.dataset.collisionPadding) || 8,
            sticky: element.dataset.sticky || 'partial',
            hideWhenDetached: element.dataset.hideWhenDetached === 'true',
            avoidCollisions: element.dataset.avoidCollisions !== 'false',
            modal: element.dataset.modal === 'true',
            ...options
        };

        // State
        this.isOpen = element.dataset.defaultOpen === 'true' || element.dataset.open === 'true';
        this.isAnimating = false;
        this.focusedElementBeforeOpen = null;

        // Callbacks
        this.onOpenChange = element.dataset.onOpenChange ? 
            window[element.dataset.onOpenChange] : null;

        // Initialize
        this.init();
    }

    init() {
        this.bindEvents();
        this.setupAccessibility();
        
        // Set initial state
        if (this.isOpen) {
            this.open();
        }
    }

    bindEvents() {
        // Trigger events
        this.trigger.addEventListener('click', (e) => {
            e.preventDefault();
            this.toggle();
        });

        this.trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.toggle();
            } else if (e.key === 'Escape' && this.isOpen) {
                this.close();
            }
        });

        // Content events
        const closeButton = this.content.querySelector('[data-popover-close]');
        if (closeButton) {
            closeButton.addEventListener('click', () => this.close());
        }

        // Outside click
        document.addEventListener('mousedown', (e) => {
            if (this.isOpen && !this.element.contains(e.target)) {
                this.close();
            }
        });

        // Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen) {
                this.close();
            }
        });

        // Window resize
        window.addEventListener('resize', () => {
            if (this.isOpen) {
                this.updatePosition();
            }
        });

        // Scroll events for repositioning
        window.addEventListener('scroll', () => {
            if (this.isOpen) {
                this.updatePosition();
            }
        }, { passive: true });
    }

    setupAccessibility() {
        // Ensure proper ARIA attributes
        if (!this.trigger.hasAttribute('aria-haspopup')) {
            this.trigger.setAttribute('aria-haspopup', 'dialog');
        }
        
        if (!this.trigger.hasAttribute('aria-expanded')) {
            this.trigger.setAttribute('aria-expanded', this.isOpen.toString());
        }

        // Make content focusable
        if (!this.content.hasAttribute('tabindex')) {
            this.content.setAttribute('tabindex', '-1');
        }
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    async open() {
        if (this.isOpen || this.isAnimating) return;

        this.isAnimating = true;
        this.isOpen = true;

        // Store currently focused element
        this.focusedElementBeforeOpen = document.activeElement;

        // Update ARIA attributes
        this.trigger.setAttribute('aria-expanded', 'true');

        // Show content
        this.content.classList.remove('hidden');
        
        // Position the popover
        this.updatePosition();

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
        this.element.dispatchEvent(new CustomEvent('popover:open', {
            detail: { popover: this }
        }));
    }

    async close() {
        if (!this.isOpen || this.isAnimating) return;

        this.isAnimating = true;
        this.isOpen = false;

        // Update ARIA attributes
        this.trigger.setAttribute('aria-expanded', 'false');

        // Animate out
        await this.animateOut();

        // Hide content
        this.content.classList.add('hidden');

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
        this.element.dispatchEvent(new CustomEvent('popover:close', {
            detail: { popover: this }
        }));
    }

    updatePosition() {
        if (!this.isOpen) return;

        const triggerRect = this.trigger.getBoundingClientRect();
        const contentRect = this.content.getBoundingClientRect();
        const viewport = {
            width: window.innerWidth,
            height: window.innerHeight
        };

        let position = this.calculatePosition(triggerRect, contentRect, viewport);

        // Apply collision detection if enabled
        if (this.options.avoidCollisions) {
            position = this.handleCollisions(position, contentRect, viewport);
        }

        // Apply position
        this.content.style.left = `${position.x}px`;
        this.content.style.top = `${position.y}px`;

        // Update transform origin for animations
        const originX = ((triggerRect.left + triggerRect.width / 2) - position.x) / contentRect.width * 100;
        const originY = ((triggerRect.top + triggerRect.height / 2) - position.y) / contentRect.height * 100;
        
        this.content.style.setProperty('--radix-popover-content-transform-origin', 
            `${Math.max(0, Math.min(100, originX))}% ${Math.max(0, Math.min(100, originY))}%`);
    }

    calculatePosition(triggerRect, contentRect, viewport) {
        const { side, align, sideOffset, alignOffset } = this.options;
        
        let x, y;

        // Calculate position based on side
        switch (side) {
            case 'top':
                x = triggerRect.left;
                y = triggerRect.top - contentRect.height - sideOffset;
                break;
            case 'bottom':
                x = triggerRect.left;
                y = triggerRect.bottom + sideOffset;
                break;
            case 'left':
                x = triggerRect.left - contentRect.width - sideOffset;
                y = triggerRect.top;
                break;
            case 'right':
                x = triggerRect.right + sideOffset;
                y = triggerRect.top;
                break;
            default:
                x = triggerRect.left;
                y = triggerRect.bottom + sideOffset;
        }

        // Adjust for alignment
        if (side === 'top' || side === 'bottom') {
            switch (align) {
                case 'start':
                    x += alignOffset;
                    break;
                case 'center':
                    x += (triggerRect.width - contentRect.width) / 2 + alignOffset;
                    break;
                case 'end':
                    x += triggerRect.width - contentRect.width - alignOffset;
                    break;
            }
        } else {
            switch (align) {
                case 'start':
                    y += alignOffset;
                    break;
                case 'center':
                    y += (triggerRect.height - contentRect.height) / 2 + alignOffset;
                    break;
                case 'end':
                    y += triggerRect.height - contentRect.height - alignOffset;
                    break;
            }
        }

        return { x, y };
    }

    handleCollisions(position, contentRect, viewport) {
        const { collisionPadding } = this.options;
        let { x, y } = position;

        // Check horizontal collisions
        if (x < collisionPadding) {
            x = collisionPadding;
        } else if (x + contentRect.width > viewport.width - collisionPadding) {
            x = viewport.width - contentRect.width - collisionPadding;
        }

        // Check vertical collisions
        if (y < collisionPadding) {
            y = collisionPadding;
        } else if (y + contentRect.height > viewport.height - collisionPadding) {
            y = viewport.height - contentRect.height - collisionPadding;
        }

        return { x, y };
    }

    async animateIn() {
        return new Promise((resolve) => {
            this.content.style.opacity = '0';
            this.content.style.transform = 'scale(0.95) translateY(-2px)';
            
            requestAnimationFrame(() => {
                this.content.style.transition = 'opacity 150ms cubic-bezier(0.16, 1, 0.3, 1), transform 150ms cubic-bezier(0.16, 1, 0.3, 1)';
                this.content.style.opacity = '1';
                this.content.style.transform = 'scale(1) translateY(0)';
                
                setTimeout(resolve, 150);
            });
        });
    }

    async animateOut() {
        return new Promise((resolve) => {
            this.content.classList.add('popover-closing');
            this.content.style.transition = 'opacity 100ms ease-in, transform 100ms ease-in';
            this.content.style.opacity = '0';
            this.content.style.transform = 'scale(0.95) translateY(-2px)';
            
            setTimeout(() => {
                this.content.classList.remove('popover-closing');
                this.content.style.transition = '';
                resolve();
            }, 100);
        });
    }

    // Public API
    setOpen(open) {
        if (open) {
            this.open();
        } else {
            this.close();
        }
    }

    destroy() {
        // Remove event listeners and clean up
        this.close();
        // Additional cleanup implementation here
    }
}

// Auto-initialize popovers
function initializePopovers() {
    const popovers = document.querySelectorAll('[data-popover]');
    const instances = [];

    popovers.forEach(element => {
        if (!element._popoverInstance) {
            const instance = new Popover(element);
            element._popoverInstance = instance;
            instances.push(instance);
        }
    });

    return instances;
}

// Initialize on DOM content loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePopovers);
} else {
    initializePopovers();
}

export { Popover, initializePopovers };