import { cn } from '../../lib/cn.js';
import { 
    generateId, 
    announceToScreenReader, 
    createScreenReaderText,
    AriaUtils,
    FocusManager,
    globalFocusManager,
    ReducedMotion
} from '../../lib/accessibility.js';

/**
 * Dialog component class for modal dialogs and confirmations
 * Provides focus management, keyboard navigation, and accessibility features with WCAG 2.1 AA compliance
 */
export class Dialog {
    constructor(options = {}) {
        this.options = {
            variant: 'content',
            size: 'default',
            modal: true,
            closable: true,
            closeOnOverlayClick: true,
            closeOnEscape: true,
            autoFocus: true,
            restoreFocus: true,
            className: '',
            overlayClassName: '',
            contentClassName: '',
            title: null,
            description: null,
            content: '',
            actions: null,
            onOpen: null,
            onClose: null,
            onConfirm: null,
            onCancel: null,
            ...options
        };
        
        this.isOpen = false;
        this.previousActiveElement = null;
        this.focusableElements = [];
        this.currentFocusIndex = 0;
        this.focusManager = new FocusManager();
        this.dialogId = generateId('dialog');
        
        this.element = this.createElement();
        this.overlay = this.element.querySelector('[data-dialog-overlay]');
        this.content = this.element.querySelector('[data-dialog-content]');
        this.closeButton = this.element.querySelector('[data-dialog-close]');
        
        this.bindEvents();
        this.updateFocusableElements();
    }
    
    /**
     * Create the dialog element structure
     */
    createElement() {
        const titleId = this.options.title ? this.dialogId + '-title' : null;
        const descriptionId = this.options.description ? this.dialogId + '-description' : null;
        
        const dialog = document.createElement('div');
        dialog.className = 'dialog-root';
        dialog.setAttribute('data-dialog', this.dialogId);
        dialog.setAttribute('data-variant', this.options.variant);
        dialog.setAttribute('data-size', this.options.size);
        dialog.setAttribute('data-modal', this.options.modal.toString());
        dialog.setAttribute('data-closable', this.options.closable.toString());
        dialog.setAttribute('data-state', 'closed');
        dialog.style.display = 'none';
        
        // Add accessibility attributes to root
        dialog.setAttribute('role', 'presentation');
        dialog.setAttribute('aria-hidden', 'true');
        
        // Create overlay
        const overlay = document.createElement('div');
        const animationClasses = ReducedMotion.prefersReducedMotion() 
            ? '' 
            : 'data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0';
            
        overlay.className = cn(
            'fixed inset-0 z-50 bg-black/80',
            animationClasses,
            this.options.overlayClassName
        );
        overlay.setAttribute('data-dialog-overlay', '');
        overlay.setAttribute('aria-hidden', 'true');
        
        if (this.options.modal && this.options.closable && this.options.closeOnOverlayClick) {
            overlay.setAttribute('data-close-on-click', '');
            overlay.setAttribute('aria-label', 'Close dialog');
        }
        
        // Create content container
        const content = document.createElement('div');
        content.className = this.getContentClasses();
        content.setAttribute('data-dialog-content', '');
        content.setAttribute('role', 'dialog');
        content.setAttribute('aria-modal', this.options.modal.toString());
        content.setAttribute('tabindex', '-1');
        content.id = this.dialogId + '-content';
        
        if (titleId) content.setAttribute('aria-labelledby', titleId);
        if (descriptionId) content.setAttribute('aria-describedby', descriptionId);
        
        // Add live region for dynamic announcements
        const liveRegion = document.createElement('div');
        liveRegion.setAttribute('aria-live', 'polite');
        liveRegion.setAttribute('aria-atomic', 'true');
        liveRegion.className = 'sr-only';
        liveRegion.id = this.dialogId + '-live';
        content.appendChild(liveRegion);
        
        // Create close button
        let closeButtonHtml = '';
        if (this.options.closable) {
            const transitionClass = ReducedMotion.prefersReducedMotion() ? '' : 'transition-opacity';
            closeButtonHtml = `
                <button
                    class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background ${transitionClass} hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none"
                    data-dialog-close
                    aria-label="Close dialog"
                    type="button"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" role="img" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span class="sr-only">Close</span>
                </button>
            `;
        }
        
        // Create header
        let headerHtml = '';
        if (this.options.title || this.options.description) {
            headerHtml = `
                <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                    ${this.options.title ? `<h2 class="text-lg font-semibold leading-none tracking-tight" id="${titleId}">${this.options.title}</h2>` : ''}
                    ${this.options.description ? `<p class="text-sm text-muted-foreground" id="${descriptionId}">${this.options.description}</p>` : ''}
                </div>
            `;
        }
        
        // Create body
        const bodyHtml = `<div class="dialog-body" data-dialog-body>${this.options.content}</div>`;
        
        // Create footer
        let footerHtml = '';
        if (this.options.actions) {
            footerHtml = `
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                    ${this.options.actions}
                </div>
            `;
        }
        
        content.innerHTML = closeButtonHtml + headerHtml + bodyHtml + footerHtml;
        
        dialog.appendChild(overlay);
        dialog.appendChild(content);
        
        return dialog;
    }
    
    /**
     * Get computed classes for the content container
     */
    getContentClasses() {
        const animationClasses = ReducedMotion.prefersReducedMotion() 
            ? '' 
            : 'duration-200 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[state=closed]:slide-out-to-left-1/2 data-[state=closed]:slide-out-to-top-[48%] data-[state=open]:slide-in-from-left-1/2 data-[state=open]:slide-in-from-top-[48%]';
            
        const baseClasses = `fixed left-[50%] top-[50%] z-50 grid w-full translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg sm:rounded-lg ${animationClasses}`;
        
        const sizeClasses = {
            sm: 'max-w-sm',
            default: 'max-w-lg',
            lg: 'max-w-xl',
            xl: 'max-w-2xl',
            full: 'max-w-full h-full'
        };
        
        const variantClasses = {
            alert: 'border-destructive/50 text-destructive',
            confirmation: 'border-warning/50',
            form: 'max-h-[90vh] overflow-y-auto',
            content: ''
        };
        
        return cn(
            baseClasses,
            sizeClasses[this.options.size] || sizeClasses.default,
            variantClasses[this.options.variant] || variantClasses.content,
            this.options.contentClassName,
            this.options.className
        );
    }
    
    /**
     * Bind event listeners
     */
    bindEvents() {
        // Close button click
        if (this.closeButton) {
            this.closeButton.addEventListener('click', () => this.close());
        }
        
        // Overlay click
        if (this.overlay && this.options.closeOnOverlayClick) {
            this.overlay.addEventListener('click', (event) => {
                if (event.target === this.overlay) {
                    this.close();
                }
            });
        }
        
        // Keyboard events
        this.handleKeydown = this.handleKeydown.bind(this);
        
        // Action buttons
        this.bindActionButtons();
    }
    
    /**
     * Bind action button events
     */
    bindActionButtons() {
        // Confirm button
        const confirmButton = this.element.querySelector('[data-dialog-confirm]');
        if (confirmButton) {
            confirmButton.addEventListener('click', () => {
                if (this.options.onConfirm) {
                    const result = this.options.onConfirm();
                    if (result !== false) {
                        this.close();
                    }
                } else {
                    this.close();
                }
            });
        }
        
        // Cancel button
        const cancelButton = this.element.querySelector('[data-dialog-cancel]');
        if (cancelButton) {
            cancelButton.addEventListener('click', () => {
                if (this.options.onCancel) {
                    this.options.onCancel();
                }
                this.close();
            });
        }
        
        // Primary action button
        const primaryButton = this.element.querySelector('[data-dialog-primary]');
        if (primaryButton) {
            primaryButton.addEventListener('click', () => {
                if (this.options.onConfirm) {
                    const result = this.options.onConfirm();
                    if (result !== false) {
                        this.close();
                    }
                } else {
                    this.close();
                }
            });
        }
    }
    
    /**
     * Handle keyboard events
     */
    handleKeydown(event) {
        if (!this.isOpen) return;
        
        switch (event.key) {
            case 'Escape':
                if (this.options.closeOnEscape && this.options.closable) {
                    event.preventDefault();
                    this.close();
                }
                break;
                
            case 'Tab':
                event.preventDefault();
                this.focusManager.trapFocus(this.content, event);
                break;
                
            case 'Enter':
                if (event.target.tagName === 'BUTTON') {
                    event.target.click();
                }
                break;
                
            case 'F6':
                // Allow F6 to cycle through dialog sections
                event.preventDefault();
                this.cycleFocusSections(event.shiftKey);
                break;
        }
    }
    
    /**
     * Handle tab navigation within the dialog
     */
    handleTabNavigation(reverse = false) {
        if (this.focusableElements.length === 0) return;
        
        if (reverse) {
            this.currentFocusIndex = this.currentFocusIndex <= 0 
                ? this.focusableElements.length - 1 
                : this.currentFocusIndex - 1;
        } else {
            this.currentFocusIndex = this.currentFocusIndex >= this.focusableElements.length - 1 
                ? 0 
                : this.currentFocusIndex + 1;
        }
        
        this.focusableElements[this.currentFocusIndex].focus();
    }
    
    /**
     * Update the list of focusable elements
     */
    updateFocusableElements() {
        this.focusableElements = this.focusManager.getFocusableElements(this.content);
    }
    
    /**
     * Cycle focus through dialog sections (header, body, footer)
     */
    cycleFocusSections(reverse = false) {
        const sections = [
            this.content.querySelector('.flex.flex-col.space-y-1\\.5'), // header
            this.content.querySelector('[data-dialog-body]'), // body
            this.content.querySelector('.flex.flex-col-reverse') // footer
        ].filter(Boolean);
        
        if (sections.length === 0) return;
        
        const currentSection = sections.find(section => section.contains(document.activeElement));
        let nextSectionIndex = 0;
        
        if (currentSection) {
            const currentIndex = sections.indexOf(currentSection);
            nextSectionIndex = reverse 
                ? (currentIndex - 1 + sections.length) % sections.length
                : (currentIndex + 1) % sections.length;
        }
        
        const nextSection = sections[nextSectionIndex];
        const focusableInSection = this.focusManager.getFocusableElements(nextSection);
        
        if (focusableInSection.length > 0) {
            focusableInSection[0].focus();
        }
    }
    
    /**
     * Open the dialog
     */
    open() {
        if (this.isOpen) return;
        
        // Store the currently focused element
        if (this.options.restoreFocus) {
            this.previousActiveElement = document.activeElement;
        }
        
        // Add to DOM if not already present
        if (!this.element.parentNode) {
            document.body.appendChild(this.element);
        }
        
        // Show the dialog
        this.element.style.display = 'block';
        this.element.setAttribute('data-state', 'open');
        this.element.setAttribute('aria-hidden', 'false');
        this.overlay.style.display = 'block';
        this.content.style.display = 'grid';
        
        // Set inert attribute on other content
        this.setInertOnOtherContent(true);
        
        // Update focusable elements
        this.updateFocusableElements();
        
        // Set initial focus
        if (this.options.autoFocus && this.focusableElements.length > 0) {
            // Focus based on variant
            let initialFocusElement = null;
            
            if (this.options.variant === 'alert') {
                initialFocusElement = this.element.querySelector('[data-dialog-primary]') || this.focusableElements[0];
            } else if (this.options.variant === 'confirmation') {
                initialFocusElement = this.element.querySelector('[data-dialog-cancel]') || this.focusableElements[0];
            } else {
                initialFocusElement = this.focusableElements[0];
            }
            
            if (initialFocusElement) {
                setTimeout(() => {
                    initialFocusElement.focus();
                    this.currentFocusIndex = this.focusableElements.indexOf(initialFocusElement);
                }, 100);
            }
        }
        
        // Add keyboard event listener
        document.addEventListener('keydown', this.handleKeydown);
        
        // Prevent body scroll
        if (this.options.modal) {
            document.body.style.overflow = 'hidden';
        }
        
        this.isOpen = true;
        
        // Call onOpen callback
        if (this.options.onOpen) {
            this.options.onOpen();
        }
        
        // Announce to screen readers
        const announcement = this.options.title 
            ? `Dialog opened: ${this.options.title}`
            : 'Dialog opened';
        this.announceToScreenReader(announcement);
    }
    
    /**
     * Close the dialog
     */
    close() {
        if (!this.isOpen) return;
        
        // Hide the dialog
        this.element.setAttribute('data-state', 'closed');
        this.element.setAttribute('aria-hidden', 'true');
        
        // Remove inert attribute from other content
        this.setInertOnOtherContent(false);
        
        // Remove keyboard event listener
        document.removeEventListener('keydown', this.handleKeydown);
        
        // Restore body scroll
        if (this.options.modal) {
            document.body.style.overflow = '';
        }
        
        // Restore focus
        if (this.options.restoreFocus && this.previousActiveElement) {
            this.previousActiveElement.focus();
            this.previousActiveElement = null;
        }
        
        // Hide after animation
        setTimeout(() => {
            if (!this.isOpen) {
                this.element.style.display = 'none';
                this.overlay.style.display = 'none';
                this.content.style.display = 'none';
            }
        }, 200);
        
        this.isOpen = false;
        
        // Call onClose callback
        if (this.options.onClose) {
            this.options.onClose();
        }
        
        // Announce to screen readers
        this.announceToScreenReader('Dialog closed');
    }
    
    /**
     * Toggle dialog open/closed state
     */
    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }
    
    /**
     * Update dialog content
     */
    updateContent(content) {
        const body = this.element.querySelector('[data-dialog-body]');
        if (body) {
            body.innerHTML = content;
            this.updateFocusableElements();
        }
    }
    
    /**
     * Update dialog title
     */
    updateTitle(title) {
        const titleElement = this.element.querySelector('h2');
        if (titleElement) {
            titleElement.textContent = title;
        }
    }
    
    /**
     * Update dialog description
     */
    updateDescription(description) {
        const descElement = this.element.querySelector('p.text-muted-foreground');
        if (descElement) {
            descElement.textContent = description;
        }
    }
    
    /**
     * Announce message to screen readers
     */
    announceToScreenReader(message) {
        // Use the dialog's live region if available
        const liveRegion = this.element.querySelector(`#${this.dialogId}-live`);
        if (liveRegion) {
            liveRegion.textContent = message;
            setTimeout(() => {
                liveRegion.textContent = '';
            }, 1000);
        } else {
            // Fallback to global announcement
            announceToScreenReader(message);
        }
    }
    
    /**
     * Set inert attribute on other page content
     */
    setInertOnOtherContent(inert) {
        if (!this.options.modal) return;
        
        const allElements = document.body.children;
        Array.from(allElements).forEach(element => {
            if (element !== this.element && element.tagName !== 'SCRIPT') {
                if (inert) {
                    element.setAttribute('inert', '');
                    element.setAttribute('aria-hidden', 'true');
                } else {
                    element.removeAttribute('inert');
                    element.removeAttribute('aria-hidden');
                }
            }
        });
    }
    
    /**
     * Destroy the dialog and clean up
     */
    destroy() {
        if (this.isOpen) {
            this.close();
        }
        
        document.removeEventListener('keydown', this.handleKeydown);
        
        if (this.element.parentNode) {
            this.element.parentNode.removeChild(this.element);
        }
    }
}

/**
 * Dialog utility functions for common dialog types
 */
export const DialogUtils = {
    /**
     * Show an alert dialog
     */
    alert(options = {}) {
        const dialog = new Dialog({
            variant: 'alert',
            size: 'sm',
            closable: true,
            title: options.title || 'Alert',
            description: options.description,
            content: options.content || '',
            actions: `
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2"
                    data-dialog-primary
                >
                    OK
                </button>
            `,
            onConfirm: options.onConfirm,
            ...options
        });
        
        dialog.open();
        return dialog;
    },
    
    /**
     * Show a confirmation dialog
     */
    confirm(options = {}) {
        const dialog = new Dialog({
            variant: 'confirmation',
            size: 'sm',
            closable: true,
            title: options.title || 'Confirm Action',
            description: options.description,
            content: options.content || '',
            actions: `
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2"
                    data-dialog-cancel
                >
                    Cancel
                </button>
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-destructive text-destructive-foreground hover:bg-destructive/90 h-10 px-4 py-2"
                    data-dialog-confirm
                >
                    ${options.confirmText || 'Confirm'}
                </button>
            `,
            onConfirm: options.onConfirm,
            onCancel: options.onCancel,
            ...options
        });
        
        dialog.open();
        return dialog;
    },
    
    /**
     * Show a form dialog
     */
    form(options = {}) {
        const dialog = new Dialog({
            variant: 'form',
            size: options.size || 'lg',
            closable: true,
            title: options.title,
            description: options.description,
            content: options.content || '',
            actions: options.actions || `
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2"
                    data-dialog-cancel
                >
                    Cancel
                </button>
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2"
                    data-dialog-confirm
                >
                    ${options.submitText || 'Submit'}
                </button>
            `,
            onConfirm: options.onSubmit,
            onCancel: options.onCancel,
            ...options
        });
        
        dialog.open();
        return dialog;
    },
    
    /**
     * Show a content dialog
     */
    content(options = {}) {
        const dialog = new Dialog({
            variant: 'content',
            size: options.size || 'default',
            closable: true,
            title: options.title,
            description: options.description,
            content: options.content || '',
            actions: options.actions,
            ...options
        });
        
        dialog.open();
        return dialog;
    }
};

/**
 * Initialize dialogs with enhanced functionality
 * Automatically enhances existing dialogs with data-dialog attributes
 */
export function initializeDialogs() {
    const dialogs = document.querySelectorAll('[data-dialog]');
    
    dialogs.forEach(dialogElement => {
        const dialogId = dialogElement.dataset.dialog;
        const variant = dialogElement.dataset.variant || 'content';
        const size = dialogElement.dataset.size || 'default';
        const modal = dialogElement.dataset.modal !== 'false';
        const closable = dialogElement.dataset.closable !== 'false';
        
        // Create enhanced dialog functionality
        const dialog = new Dialog({
            variant,
            size,
            modal,
            closable
        });
        
        // Replace existing dialog with enhanced version
        if (dialogElement.parentNode) {
            dialogElement.parentNode.replaceChild(dialog.element, dialogElement);
        }
        
        // Store reference for programmatic access
        dialog.element.dialogInstance = dialog;
    });
    
    // Initialize dialog triggers
    const triggers = document.querySelectorAll('[data-dialog-trigger]');
    triggers.forEach(trigger => {
        const targetId = trigger.dataset.dialogTrigger;
        const targetDialog = document.querySelector(`[data-dialog="${targetId}"]`);
        
        if (targetDialog && targetDialog.dialogInstance) {
            trigger.addEventListener('click', () => {
                targetDialog.dialogInstance.open();
            });
        }
    });
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeDialogs);
}