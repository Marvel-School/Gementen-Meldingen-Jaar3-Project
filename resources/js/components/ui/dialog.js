import { cn } from '../../lib/cn.js';

/**
 * Dialog component class for modal dialogs and confirmations
 * Provides focus management, keyboard navigation, and accessibility features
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
        const dialogId = 'dialog-' + Math.random().toString(36).substr(2, 9);
        const titleId = this.options.title ? dialogId + '-title' : null;
        const descriptionId = this.options.description ? dialogId + '-description' : null;
        
        const dialog = document.createElement('div');
        dialog.className = 'dialog-root';
        dialog.setAttribute('data-dialog', dialogId);
        dialog.setAttribute('data-variant', this.options.variant);
        dialog.setAttribute('data-size', this.options.size);
        dialog.setAttribute('data-modal', this.options.modal.toString());
        dialog.setAttribute('data-closable', this.options.closable.toString());
        dialog.setAttribute('data-state', 'closed');
        dialog.style.display = 'none';
        
        // Create overlay
        const overlay = document.createElement('div');
        overlay.className = cn(
            'fixed inset-0 z-50 bg-black/80 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0',
            this.options.overlayClassName
        );
        overlay.setAttribute('data-dialog-overlay', '');
        if (this.options.modal && this.options.closable && this.options.closeOnOverlayClick) {
            overlay.setAttribute('data-close-on-click', '');
        }
        
        // Create content container
        const content = document.createElement('div');
        content.className = this.getContentClasses();
        content.setAttribute('data-dialog-content', '');
        content.setAttribute('role', 'dialog');
        content.setAttribute('aria-modal', this.options.modal.toString());
        content.setAttribute('tabindex', '-1');
        
        if (titleId) content.setAttribute('aria-labelledby', titleId);
        if (descriptionId) content.setAttribute('aria-describedby', descriptionId);
        
        // Create close button
        let closeButtonHtml = '';
        if (this.options.closable) {
            closeButtonHtml = `
                <button
                    class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none"
                    data-dialog-close
                    aria-label="Close dialog"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
        const baseClasses = 'fixed left-[50%] top-[50%] z-50 grid w-full translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg duration-200 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[state=closed]:slide-out-to-left-1/2 data-[state=closed]:slide-out-to-top-[48%] data-[state=open]:slide-in-from-left-1/2 data-[state=open]:slide-in-from-top-[48%] sm:rounded-lg';
        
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
                this.handleTabNavigation(event.shiftKey);
                break;
                
            case 'Enter':
                if (event.target.tagName === 'BUTTON') {
                    event.target.click();
                }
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
            return el.offsetWidth > 0 && el.offsetHeight > 0 && !el.hidden;
        });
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
        this.overlay.style.display = 'block';
        this.content.style.display = 'grid';
        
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
        this.announceToScreenReader('Dialog opened');
    }
    
    /**
     * Close the dialog
     */
    close() {
        if (!this.isOpen) return;
        
        // Hide the dialog
        this.element.setAttribute('data-state', 'closed');
        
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
        const announcement = document.createElement('div');
        announcement.setAttribute('aria-live', 'polite');
        announcement.setAttribute('aria-atomic', 'true');
        announcement.className = 'sr-only';
        announcement.textContent = message;
        
        document.body.appendChild(announcement);
        
        setTimeout(() => {
            document.body.removeChild(announcement);
        }, 1000);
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