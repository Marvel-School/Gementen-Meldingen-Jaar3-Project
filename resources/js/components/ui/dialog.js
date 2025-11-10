/**
 * Dialog Component (shadcn/ui style)
 * Modern confirmation and alert dialogs
 */

class Dialog {
    constructor(options = {}) {
        this.options = {
            title: options.title || 'Bevestiging',
            description: options.description || '',
            confirmText: options.confirmText || 'Bevestigen',
            cancelText: options.cancelText || 'Annuleren',
            variant: options.variant || 'default', // default, destructive, success
            onConfirm: options.onConfirm || (() => {}),
            onCancel: options.onCancel || (() => {}),
            showCancel: options.showCancel !== false,
            icon: options.icon || null
        };
        
        this.dialog = null;
        this.overlay = null;
        this.isOpen = false;
    }

    open() {
        if (this.isOpen) return;
        
        this.createDialog();
        this.show();
        this.isOpen = true;
    }

    close() {
        if (!this.isOpen) return;
        
        this.hide();
        setTimeout(() => {
            if (this.dialog) this.dialog.remove();
            if (this.overlay) this.overlay.remove();
            this.dialog = null;
            this.overlay = null;
        }, 200);
        
        this.isOpen = false;
    }

    createDialog() {
        // Create overlay
        this.overlay = document.createElement('div');
        this.overlay.className = 'dialog-overlay fixed inset-0 z-50 bg-black/80 opacity-0 transition-opacity duration-200';
        this.overlay.addEventListener('click', () => this.handleCancel());

        // Create dialog container
        this.dialog = document.createElement('div');
        this.dialog.className = 'dialog-container fixed left-1/2 top-1/2 z-50 w-full max-w-lg -translate-x-1/2 -translate-y-1/2 scale-95 opacity-0 transition-all duration-200';
        
        // Get variant styles
        const variantStyles = this.getVariantStyles();
        
        // Build dialog content
        this.dialog.innerHTML = `
            <div class="dialog-content bg-white rounded-lg shadow-2xl border border-gray-200 p-6 animate-in">
                ${this.options.icon ? `
                    <div class="dialog-icon flex justify-center mb-4">
                        ${this.options.icon}
                    </div>
                ` : ''}
                
                <div class="dialog-header mb-4">
                    <h2 class="text-xl font-bold text-gray-900">
                        ${this.options.title}
                    </h2>
                </div>
                
                ${this.options.description ? `
                    <div class="dialog-description mb-6 text-gray-700">
                        ${this.options.description}
                    </div>
                ` : ''}
                
                <div class="dialog-footer flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                    ${this.options.showCancel ? `
                        <button 
                            type="button" 
                            class="dialog-cancel px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-700 font-medium hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
                        >
                            ${this.options.cancelText}
                        </button>
                    ` : ''}
                    
                    <button 
                        type="button" 
                        class="dialog-confirm px-4 py-2 rounded-md font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 ${variantStyles.button}"
                    >
                        ${this.options.confirmText}
                    </button>
                </div>
            </div>
        `;

        // Bind events
        const confirmBtn = this.dialog.querySelector('.dialog-confirm');
        const cancelBtn = this.dialog.querySelector('.dialog-cancel');
        
        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => this.handleConfirm());
        }
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.handleCancel());
        }

        // Append to body
        document.body.appendChild(this.overlay);
        document.body.appendChild(this.dialog);
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }

    show() {
        // Trigger animation
        requestAnimationFrame(() => {
            if (this.overlay) {
                this.overlay.classList.remove('opacity-0');
                this.overlay.classList.add('opacity-100');
            }
            
            if (this.dialog) {
                this.dialog.classList.remove('scale-95', 'opacity-0');
                this.dialog.classList.add('scale-100', 'opacity-100');
            }
        });
    }

    hide() {
        if (this.overlay) {
            this.overlay.classList.remove('opacity-100');
            this.overlay.classList.add('opacity-0');
        }
        
        if (this.dialog) {
            this.dialog.classList.remove('scale-100', 'opacity-100');
            this.dialog.classList.add('scale-95', 'opacity-0');
        }
        
        // Restore body scroll
        document.body.style.overflow = '';
    }

    handleConfirm() {
        this.options.onConfirm();
        this.close();
    }

    handleCancel() {
        this.options.onCancel();
        this.close();
    }

    getVariantStyles() {
        const variants = {
            default: {
                button: 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500'
            },
            destructive: {
                button: 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500'
            },
            success: {
                button: 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500'
            }
        };
        
        return variants[this.options.variant] || variants.default;
    }
}

// Utility function for quick confirmation dialogs
export function confirm(options) {
    return new Promise((resolve) => {
        const dialog = new Dialog({
            ...options,
            onConfirm: () => resolve(true),
            onCancel: () => resolve(false)
        });
        
        dialog.open();
    });
}

// Utility function for alert dialogs
export function alert(options) {
    return new Promise((resolve) => {
        const dialog = new Dialog({
            ...options,
            showCancel: false,
            onConfirm: () => resolve(true)
        });
        
        dialog.open();
    });
}

export default Dialog;

if (typeof window !== 'undefined') {
    window.Dialog = Dialog;
    window.dialogConfirm = confirm;
    window.dialogAlert = alert;
}
