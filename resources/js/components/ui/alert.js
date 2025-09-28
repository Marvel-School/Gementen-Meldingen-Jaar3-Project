import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';

/**
 * Modern toast notification system using Notyf
 * Provides a clean, accessible, and performant toast experience for Laravel
 */

// Global Notyf instance
let notyfInstance = null;

/**
 * Initialize the Notyf toast system
 */
export function initializeToasts() {
    if (!notyfInstance) {
        notyfInstance = new Notyf({
            duration: 4000,
            position: {
                x: 'right',
                y: 'top'
            },
            dismissible: true,
            ripple: true,
            types: [
                {
                    type: 'warning',
                    background: '#f59e0b',
                    icon: {
                        className: 'material-icons',
                        tagName: 'i',
                        text: 'warning'
                    }
                },
                {
                    type: 'info',
                    background: '#3b82f6',
                    icon: {
                        className: 'material-icons',
                        tagName: 'i',
                        text: 'info'
                    }
                }
            ]
        });
    }
    return notyfInstance;
}

/**
 * Get the Notyf instance (initialize if needed)
 */
function getNotyf() {
    if (!notyfInstance) {
        initializeToasts();
    }
    return notyfInstance;
}

/**
 * Show a success toast
 */
export function showSuccess(message, options = {}) {
    const notyf = getNotyf();
    return notyf.success({
        message,
        duration: 4000,
        ...options
    });
}

/**
 * Show an error toast
 */
export function showError(message, options = {}) {
    const notyf = getNotyf();
    return notyf.error({
        message,
        duration: 6000, // Longer duration for errors
        ...options
    });
}

/**
 * Show a warning toast
 */
export function showWarning(message, options = {}) {
    const notyf = getNotyf();
    return notyf.open({
        type: 'warning',
        message,
        duration: 5000,
        ...options
    });
}

/**
 * Show an info toast
 */
export function showInfo(message, options = {}) {
    const notyf = getNotyf();
    return notyf.open({
        type: 'info',
        message,
        duration: 4000,
        ...options
    });
}

/**
 * Show a default toast message
 */
export function showToast(message, options = {}) {
    return showInfo(message, options);
}

/**
 * Dismiss all toasts
 */
export function dismissAllToasts() {
    const notyf = getNotyf();
    return notyf.dismissAll();
}

/**
 * Legacy Alert class for backward compatibility
 * This provides a bridge between the old Alert system and new Notyf toasts
 */
export class Alert {
    constructor(options = {}) {
        this.options = {
            variant: 'default',
            title: null,
            message: '',
            dismissible: true,
            autoHide: true,
            autoHideDelay: 4000,
            ...options
        };
        
        // Convert to Notyf toast
        this.notification = this.createToast();
    }
    
    createToast() {
        const { variant, message, title, autoHideDelay } = this.options;
        
        const toastMessage = title ? `${title}: ${message}` : message;
        const duration = autoHideDelay;
        
        switch (variant) {
            case 'success':
                return showSuccess(toastMessage, { duration });
            case 'destructive':
            case 'error':
                return showError(toastMessage, { duration: duration + 2000 });
            case 'warning':
                return showWarning(toastMessage, { duration: duration + 1000 });
            case 'info':
            case 'default':
            default:
                return showInfo(toastMessage, { duration });
        }
    }
    
    dismiss() {
        if (this.notification) {
            const notyf = getNotyf();
            notyf.dismiss(this.notification);
        }
    }
    
    // Legacy methods for compatibility
    show() {
        return this;
    }
    
    destroy() {
        this.dismiss();
    }
    
    updateState(newOptions) {
        this.dismiss();
        this.options = { ...this.options, ...newOptions };
        this.notification = this.createToast();
    }
    
    // Legacy properties for compatibility
    get element() {
        return { 
            parentNode: document.body,
            remove: () => this.dismiss()
        };
    }
}

/**
 * Initialize legacy alerts (for backward compatibility)
 * Converts existing alert elements to Notyf toasts
 */
export function initializeAlerts() {
    const alerts = document.querySelectorAll('[data-alert]');
    
    alerts.forEach(alertElement => {
        const variant = alertElement.dataset.variant || 'default';
        const message = alertElement.textContent.trim();
        const autoHideDelay = parseInt(alertElement.dataset.autoHideDelay) || 4000;
        
        // Convert to Notyf toast
        switch (variant) {
            case 'success':
                showSuccess(message, { duration: autoHideDelay });
                break;
            case 'destructive':
            case 'error':
                showError(message, { duration: autoHideDelay + 2000 });
                break;
            case 'warning':
                showWarning(message, { duration: autoHideDelay + 1000 });
                break;
            case 'info':
            case 'default':
            default:
                showInfo(message, { duration: autoHideDelay });
                break;
        }
        
        // Remove the original alert element
        alertElement.remove();
    });
}

/**
 * Legacy function aliases for backward compatibility
 */
export const showAlert = showToast;

/**
 * Alert variants configuration (for compatibility)
 */
export const alertVariants = {
    default: 'info',
    destructive: 'error',
    warning: 'warning',
    success: 'success'
};

/**
 * Auto-initialize on DOM content loaded
 */
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        initializeToasts();
        initializeAlerts();
    });
}