/**
 * Admin Dashboard JavaScript
 * Handles admin dashboard functionality including dialogs and actions
 */

import { Dialog } from './ui/dialog.js';

class AdminDashboard {
    constructor() {
        this.dialogs = new Map();
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeDialogs();
    }

    bindEvents() {
        // Delete personal data form
        const deleteForm = document.getElementById('delete-personal-data-form');
        if (deleteForm) {
            deleteForm.addEventListener('submit', (e) => this.handleDeletePersonalData(e));
        }

        // Status update buttons (if they exist on the page)
        document.addEventListener('click', (e) => {
            if (e.target.matches('[data-action="update-status"]')) {
                e.preventDefault();
                this.showStatusUpdateDialog(e.target);
            }
            
            if (e.target.matches('[data-action="delete-complaint"]')) {
                e.preventDefault();
                this.showDeleteConfirmDialog(e.target);
            }
            
            if (e.target.matches('[data-action="archive-complaint"]')) {
                e.preventDefault();
                this.showArchiveConfirmDialog(e.target);
            }
        });

        // Auto-submit filters on change (optional enhancement)
        const statusSelect = document.getElementById('status');
        const categorieSelect = document.getElementById('categorie');
        
        if (statusSelect) {
            statusSelect.addEventListener('change', () => {
                if (statusSelect.value !== '') {
                    document.getElementById('filter-form').submit();
                }
            });
        }
        
        if (categorieSelect) {
            categorieSelect.addEventListener('change', () => {
                if (categorieSelect.value !== '') {
                    document.getElementById('filter-form').submit();
                }
            });
        }
    }

    initializeDialogs() {
        // Initialize any existing dialogs on the page
        const dialogElements = document.querySelectorAll('[data-dialog]');
        dialogElements.forEach(element => {
            const dialogId = element.getAttribute('data-dialog');
            this.dialogs.set(dialogId, new Dialog(element));
        });
    }

    async handleDeletePersonalData(event) {
        event.preventDefault();
        
        const form = event.target;
        const email = form.querySelector('#delete_email').value;
        const confirmed = form.querySelector('#confirm_deletion').checked;
        
        if (!email || !confirmed) {
            this.showAlert('Vul alle velden in en bevestig de verwijdering.', 'error');
            return;
        }

        // Show confirmation dialog
        const confirmDelete = await this.showConfirmDialog(
            'Persoonlijke gegevens verwijderen',
            `Weet u zeker dat u alle gegevens van ${email} permanent wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.`,
            'Ja, verwijderen',
            'Annuleren',
            'destructive'
        );

        if (!confirmDelete) return;

        try {
            const response = await fetch('/admin/personal-data/delete', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email })
            });

            const result = await response.json();

            if (response.ok) {
                this.showAlert('Persoonlijke gegevens succesvol verwijderd.', 'success');
                form.reset();
            } else {
                this.showAlert(result.message || 'Er is een fout opgetreden.', 'error');
            }
        } catch (error) {
            console.error('Error deleting personal data:', error);
            this.showAlert('Er is een fout opgetreden bij het verwijderen van de gegevens.', 'error');
        }
    }

    showStatusUpdateDialog(trigger) {
        const complaintId = trigger.getAttribute('data-complaint-id');
        const currentStatus = trigger.getAttribute('data-current-status');
        
        // Create dialog content
        const dialogContent = `
            <form id="status-update-form" class="space-y-4">
                <div>
                    <label for="new-status" class="block text-sm font-medium text-foreground mb-2">
                        Nieuwe status
                    </label>
                    <select id="new-status" name="status" class="w-full px-3 py-2 border border-input rounded-md">
                        <option value="nieuw" ${currentStatus === 'nieuw' ? 'selected' : ''}>Nieuw</option>
                        <option value="in_behandeling" ${currentStatus === 'in_behandeling' ? 'selected' : ''}>In behandeling</option>
                        <option value="opgelost" ${currentStatus === 'opgelost' ? 'selected' : ''}>Opgelost</option>
                        <option value="gesloten" ${currentStatus === 'gesloten' ? 'selected' : ''}>Gesloten</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" data-dialog-close class="px-4 py-2 border border-input rounded-md hover:bg-accent">
                        Annuleren
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90">
                        Status bijwerken
                    </button>
                </div>
            </form>
        `;

        this.showDialog('Status bijwerken', dialogContent, 'form');
        
        // Handle form submission
        document.getElementById('status-update-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const newStatus = document.getElementById('new-status').value;
            await this.updateComplaintStatus(complaintId, newStatus);
        });
    }

    async updateComplaintStatus(complaintId, newStatus) {
        try {
            const response = await fetch(`/admin/klacht/${complaintId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: newStatus })
            });

            if (response.ok) {
                this.showAlert('Status succesvol bijgewerkt.', 'success');
                // Refresh the page or update the UI
                setTimeout(() => window.location.reload(), 1000);
            } else {
                this.showAlert('Er is een fout opgetreden bij het bijwerken van de status.', 'error');
            }
        } catch (error) {
            console.error('Error updating status:', error);
            this.showAlert('Er is een fout opgetreden.', 'error');
        }
    }

    async showDeleteConfirmDialog(trigger) {
        const complaintId = trigger.getAttribute('data-complaint-id');
        
        const confirmed = await this.showConfirmDialog(
            'Klacht verwijderen',
            'Weet u zeker dat u deze klacht permanent wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.',
            'Ja, verwijderen',
            'Annuleren',
            'destructive'
        );

        if (confirmed) {
            await this.deleteComplaint(complaintId);
        }
    }

    async deleteComplaint(complaintId) {
        try {
            const response = await fetch(`/admin/klacht/${complaintId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                this.showAlert('Klacht succesvol verwijderd.', 'success');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                this.showAlert('Er is een fout opgetreden bij het verwijderen van de klacht.', 'error');
            }
        } catch (error) {
            console.error('Error deleting complaint:', error);
            this.showAlert('Er is een fout opgetreden.', 'error');
        }
    }

    showDialog(title, content, variant = 'content') {
        // Create dialog element
        const dialogId = 'dynamic-dialog-' + Date.now();
        const dialogHTML = `
            <div class="dialog-root" data-dialog="${dialogId}" data-variant="${variant}" data-state="closed">
                <div class="fixed inset-0 z-50 bg-black/80 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0" 
                     data-dialog-overlay data-close-on-click style="display: none;"></div>
                <div class="fixed left-[50%] top-[50%] z-50 grid w-full max-w-lg translate-x-[-50%] translate-y-[-50%] gap-4 border bg-background p-6 shadow-lg duration-200 data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[state=closed]:slide-out-to-left-1/2 data-[state=closed]:slide-out-to-top-[48%] data-[state=open]:slide-in-from-left-1/2 data-[state=open]:slide-in-from-top-[48%] sm:rounded-lg"
                     data-dialog-content role="dialog" aria-modal="true" tabindex="-1" style="display: none;">
                    <button class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"
                            data-dialog-close aria-label="Close dialog">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                        <h2 class="text-lg font-semibold leading-none tracking-tight">${title}</h2>
                    </div>
                    <div class="dialog-body" data-dialog-body>
                        ${content}
                    </div>
                </div>
            </div>
        `;

        // Add to DOM
        document.body.insertAdjacentHTML('beforeend', dialogHTML);
        const dialogElement = document.querySelector(`[data-dialog="${dialogId}"]`);
        
        // Initialize dialog
        const dialog = new Dialog(dialogElement);
        this.dialogs.set(dialogId, dialog);
        
        // Open dialog
        dialog.open();
        
        // Clean up when closed (mock event system for testing)
        if (dialog.on) {
            dialog.on('close', () => {
                setTimeout(() => {
                    dialogElement.remove();
                    this.dialogs.delete(dialogId);
                }, 300);
            });
        } else {
            // Fallback for testing
            setTimeout(() => {
                if (document.contains(dialogElement)) {
                    dialogElement.remove();
                    this.dialogs.delete(dialogId);
                }
            }, 5000);
        }

        return dialog;
    }

    async showConfirmDialog(title, message, confirmText = 'Bevestigen', cancelText = 'Annuleren', variant = 'confirmation') {
        return new Promise((resolve) => {
            const content = `
                <p class="text-sm text-muted-foreground mb-4">${message}</p>
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                    <button type="button" data-dialog-cancel class="px-4 py-2 border border-input rounded-md hover:bg-accent mb-2 sm:mb-0">
                        ${cancelText}
                    </button>
                    <button type="button" data-dialog-confirm class="px-4 py-2 ${variant === 'destructive' ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90' : 'bg-primary text-primary-foreground hover:bg-primary/90'} rounded-md">
                        ${confirmText}
                    </button>
                </div>
            `;

            const dialog = this.showDialog(title, content, variant);
            
            // Get the dialog element
            const dialogElement = dialog.element || document.querySelector('[data-dialog*="dynamic-dialog"]');
            
            // Handle button clicks
            const confirmBtn = dialogElement ? dialogElement.querySelector('[data-dialog-confirm]') : null;
            const cancelBtn = dialogElement ? dialogElement.querySelector('[data-dialog-cancel]') : null;
            
            if (confirmBtn) {
                confirmBtn.addEventListener('click', () => {
                    if (dialog.close) dialog.close();
                    resolve(true);
                });
            }
            
            if (cancelBtn) {
                cancelBtn.addEventListener('click', () => {
                    if (dialog.close) dialog.close();
                    resolve(false);
                });
            }
            
            // Handle dialog close (ESC key, overlay click)
            if (dialog.on) {
                dialog.on('close', () => resolve(false));
            }
        });
    }

    showAlert(message, type = 'info') {
        // Create alert element
        const alertId = 'alert-' + Date.now();
        const alertClass = type === 'error' ? 'border-destructive/50 text-destructive' : 
                          type === 'success' ? 'border-green-500/50 text-green-700' : 
                          'border-blue-500/50 text-blue-700';
        
        const alertHTML = `
            <div id="${alertId}" class="fixed top-4 right-4 z-50 max-w-sm p-4 border rounded-lg bg-background shadow-lg ${alertClass}" role="alert">
                <div class="flex items-center">
                    <div class="flex-1">
                        <p class="text-sm font-medium">${message}</p>
                    </div>
                    <button type="button" class="ml-2 opacity-70 hover:opacity-100" onclick="document.getElementById('${alertId}').remove()">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', alertHTML);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            const alertElement = document.getElementById(alertId);
            if (alertElement) {
                alertElement.remove();
            }
        }, 5000);
    }
}

// Initialize admin dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('[data-admin-dashboard]')) {
        window.adminDashboard = new AdminDashboard();
    }
});

export default AdminDashboard;