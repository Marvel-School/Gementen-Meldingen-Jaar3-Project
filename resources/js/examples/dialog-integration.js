/**
 * Dialog Integration Examples
 * 
 * This file demonstrates how to integrate the Dialog component with existing
 * admin actions and complaint detail views in the Gemeente Klachtensysteem.
 */

import { Dialog, DialogUtils } from '../components/ui/dialog.js';

/**
 * Admin Actions Integration
 */
export class AdminDialogIntegration {
    constructor() {
        this.initializeAdminActions();
    }
    
    /**
     * Initialize admin action dialogs
     */
    initializeAdminActions() {
        // Delete complaint confirmation
        this.initializeDeleteConfirmation();
        
        // Status change confirmation
        this.initializeStatusChangeConfirmation();
        
        // Bulk actions confirmation
        this.initializeBulkActionsConfirmation();
        
        // Admin notes dialog
        this.initializeAdminNotesDialog();
    }
    
    /**
     * Delete complaint confirmation dialog
     */
    initializeDeleteConfirmation() {
        const deleteButtons = document.querySelectorAll('[data-action="delete-complaint"]');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                
                const complaintId = button.dataset.complaintId;
                const complaintTitle = button.dataset.complaintTitle || 'deze klacht';
                
                DialogUtils.confirm({
                    title: 'Klacht verwijderen',
                    description: `Weet je zeker dat je "${complaintTitle}" wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.`,
                    confirmText: 'Verwijderen',
                    variant: 'confirmation',
                    onConfirm: () => {
                        this.deleteComplaint(complaintId);
                    }
                });
            });
        });
    }
    
    /**
     * Status change confirmation dialog
     */
    initializeStatusChangeConfirmation() {
        const statusButtons = document.querySelectorAll('[data-action="change-status"]');
        
        statusButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                
                const complaintId = button.dataset.complaintId;
                const newStatus = button.dataset.newStatus;
                const statusLabel = button.dataset.statusLabel;
                
                DialogUtils.confirm({
                    title: 'Status wijzigen',
                    description: `Weet je zeker dat je de status wilt wijzigen naar "${statusLabel}"?`,
                    confirmText: 'Status wijzigen',
                    onConfirm: () => {
                        this.changeComplaintStatus(complaintId, newStatus);
                    }
                });
            });
        });
    }
    
    /**
     * Bulk actions confirmation dialog
     */
    initializeBulkActionsConfirmation() {
        const bulkActionForm = document.querySelector('#bulk-actions-form');
        
        if (bulkActionForm) {
            bulkActionForm.addEventListener('submit', (event) => {
                event.preventDefault();
                
                const selectedItems = document.querySelectorAll('input[name="selected_complaints[]"]:checked');
                const action = document.querySelector('select[name="bulk_action"]').value;
                
                if (selectedItems.length === 0) {
                    DialogUtils.alert({
                        title: 'Geen selectie',
                        description: 'Selecteer eerst één of meer klachten om een actie uit te voeren.'
                    });
                    return;
                }
                
                const actionLabels = {
                    'mark_resolved': 'markeren als opgelost',
                    'mark_in_progress': 'markeren als in behandeling',
                    'delete': 'verwijderen',
                    'export': 'exporteren'
                };
                
                const actionLabel = actionLabels[action] || action;
                const itemCount = selectedItems.length;
                
                DialogUtils.confirm({
                    title: 'Bulk actie bevestigen',
                    description: `Weet je zeker dat je ${itemCount} klacht${itemCount > 1 ? 'en' : ''} wilt ${actionLabel}?`,
                    confirmText: 'Uitvoeren',
                    onConfirm: () => {
                        this.executeBulkAction(action, selectedItems);
                    }
                });
            });
        }
    }
    
    /**
     * Admin notes dialog
     */
    initializeAdminNotesDialog() {
        const notesButtons = document.querySelectorAll('[data-action="add-admin-note"]');
        
        notesButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                
                const complaintId = button.dataset.complaintId;
                const existingNote = button.dataset.existingNote || '';
                
                DialogUtils.form({
                    title: 'Admin notitie toevoegen',
                    description: 'Voeg een interne notitie toe voor deze klacht.',
                    size: 'lg',
                    content: `
                        <div class="space-y-4">
                            <div>
                                <label for="admin-note" class="block text-sm font-medium text-foreground mb-2">
                                    Notitie
                                </label>
                                <textarea 
                                    id="admin-note" 
                                    name="admin_note" 
                                    rows="4" 
                                    class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent"
                                    placeholder="Voer hier je notitie in..."
                                >${existingNote}</textarea>
                            </div>
                            <div class="flex items-center">
                                <input 
                                    type="checkbox" 
                                    id="notify-citizen" 
                                    name="notify_citizen"
                                    class="h-4 w-4 text-primary focus:ring-ring border-input rounded"
                                >
                                <label for="notify-citizen" class="ml-2 block text-sm text-foreground">
                                    Burger op de hoogte stellen van deze update
                                </label>
                            </div>
                        </div>
                    `,
                    submitText: 'Notitie opslaan',
                    onSubmit: () => {
                        const noteText = document.getElementById('admin-note').value;
                        const notifyCitizen = document.getElementById('notify-citizen').checked;
                        
                        if (!noteText.trim()) {
                            DialogUtils.alert({
                                title: 'Validatiefout',
                                description: 'Voer een notitie in voordat je opslaat.'
                            });
                            return false; // Prevent dialog from closing
                        }
                        
                        this.saveAdminNote(complaintId, noteText, notifyCitizen);
                        return true; // Allow dialog to close
                    }
                });
            });
        });
    }
    
    /**
     * Delete complaint implementation
     */
    async deleteComplaint(complaintId) {
        try {
            const response = await fetch(`/admin/complaints/${complaintId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            
            if (response.ok) {
                // Remove the complaint row from the table
                const complaintRow = document.querySelector(`[data-complaint-id="${complaintId}"]`);
                if (complaintRow) {
                    complaintRow.remove();
                }
                
                DialogUtils.alert({
                    title: 'Klacht verwijderd',
                    description: 'De klacht is succesvol verwijderd.'
                });
            } else {
                throw new Error('Failed to delete complaint');
            }
        } catch (error) {
            DialogUtils.alert({
                title: 'Fout',
                description: 'Er is een fout opgetreden bij het verwijderen van de klacht. Probeer het opnieuw.',
                variant: 'alert'
            });
        }
    }
    
    /**
     * Change complaint status implementation
     */
    async changeComplaintStatus(complaintId, newStatus) {
        try {
            const response = await fetch(`/admin/complaints/${complaintId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: newStatus })
            });
            
            if (response.ok) {
                // Update the status in the UI
                const statusElement = document.querySelector(`[data-complaint-id="${complaintId}"] .status`);
                if (statusElement) {
                    statusElement.textContent = newStatus;
                    statusElement.className = `status status-${newStatus}`;
                }
                
                DialogUtils.alert({
                    title: 'Status gewijzigd',
                    description: 'De status van de klacht is succesvol gewijzigd.'
                });
            } else {
                throw new Error('Failed to change status');
            }
        } catch (error) {
            DialogUtils.alert({
                title: 'Fout',
                description: 'Er is een fout opgetreden bij het wijzigen van de status. Probeer het opnieuw.',
                variant: 'alert'
            });
        }
    }
    
    /**
     * Execute bulk action implementation
     */
    async executeBulkAction(action, selectedItems) {
        const complaintIds = Array.from(selectedItems).map(item => item.value);
        
        try {
            const response = await fetch('/admin/complaints/bulk-action', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    action: action,
                    complaint_ids: complaintIds
                })
            });
            
            if (response.ok) {
                // Refresh the page or update the UI accordingly
                window.location.reload();
            } else {
                throw new Error('Bulk action failed');
            }
        } catch (error) {
            DialogUtils.alert({
                title: 'Fout',
                description: 'Er is een fout opgetreden bij het uitvoeren van de bulk actie. Probeer het opnieuw.',
                variant: 'alert'
            });
        }
    }
    
    /**
     * Save admin note implementation
     */
    async saveAdminNote(complaintId, noteText, notifyCitizen) {
        try {
            const response = await fetch(`/admin/complaints/${complaintId}/notes`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    note: noteText,
                    notify_citizen: notifyCitizen
                })
            });
            
            if (response.ok) {
                DialogUtils.alert({
                    title: 'Notitie opgeslagen',
                    description: 'De admin notitie is succesvol opgeslagen.'
                });
            } else {
                throw new Error('Failed to save note');
            }
        } catch (error) {
            DialogUtils.alert({
                title: 'Fout',
                description: 'Er is een fout opgetreden bij het opslaan van de notitie. Probeer het opnieuw.',
                variant: 'alert'
            });
        }
    }
}

/**
 * Complaint Detail View Integration
 */
export class ComplaintDetailDialogIntegration {
    constructor() {
        this.initializeComplaintDetailActions();
    }
    
    /**
     * Initialize complaint detail view dialogs
     */
    initializeComplaintDetailActions() {
        // Photo gallery dialog
        this.initializePhotoGallery();
        
        // Location details dialog
        this.initializeLocationDetails();
        
        // History timeline dialog
        this.initializeHistoryTimeline();
        
        // Contact citizen dialog
        this.initializeContactCitizen();
    }
    
    /**
     * Photo gallery dialog
     */
    initializePhotoGallery() {
        const photoThumbnails = document.querySelectorAll('[data-action="view-photo"]');
        
        photoThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', (event) => {
                event.preventDefault();
                
                const photoUrl = thumbnail.dataset.photoUrl;
                const photoCaption = thumbnail.dataset.photoCaption || '';
                const allPhotos = JSON.parse(thumbnail.dataset.allPhotos || '[]');
                const currentIndex = parseInt(thumbnail.dataset.photoIndex || '0');
                
                this.showPhotoGallery(allPhotos, currentIndex);
            });
        });
    }
    
    /**
     * Show photo gallery dialog
     */
    showPhotoGallery(photos, startIndex = 0) {
        let currentIndex = startIndex;
        
        const dialog = new Dialog({
            variant: 'content',
            size: 'xl',
            title: `Foto ${currentIndex + 1} van ${photos.length}`,
            content: this.generatePhotoGalleryContent(photos[currentIndex]),
            actions: `
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2"
                    data-dialog-prev
                    ${currentIndex === 0 ? 'disabled' : ''}
                >
                    Vorige
                </button>
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2"
                    data-dialog-next
                    ${currentIndex === photos.length - 1 ? 'disabled' : ''}
                >
                    Volgende
                </button>
                <button 
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2"
                    data-dialog-close
                >
                    Sluiten
                </button>
            `
        });
        
        // Add navigation event listeners
        const prevButton = dialog.element.querySelector('[data-dialog-prev]');
        const nextButton = dialog.element.querySelector('[data-dialog-next]');
        
        prevButton.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                this.updatePhotoGallery(dialog, photos, currentIndex);
            }
        });
        
        nextButton.addEventListener('click', () => {
            if (currentIndex < photos.length - 1) {
                currentIndex++;
                this.updatePhotoGallery(dialog, photos, currentIndex);
            }
        });
        
        dialog.open();
    }
    
    /**
     * Generate photo gallery content
     */
    generatePhotoGalleryContent(photo) {
        return `
            <div class="text-center">
                <img 
                    src="${photo.url}" 
                    alt="${photo.caption || 'Klacht foto'}"
                    class="max-w-full max-h-96 mx-auto rounded-lg shadow-lg"
                >
                ${photo.caption ? `<p class="mt-4 text-sm text-muted-foreground">${photo.caption}</p>` : ''}
                ${photo.timestamp ? `<p class="mt-2 text-xs text-muted-foreground">Geüpload op ${photo.timestamp}</p>` : ''}
            </div>
        `;
    }
    
    /**
     * Update photo gallery content
     */
    updatePhotoGallery(dialog, photos, currentIndex) {
        dialog.updateTitle(`Foto ${currentIndex + 1} van ${photos.length}`);
        dialog.updateContent(this.generatePhotoGalleryContent(photos[currentIndex]));
        
        // Update button states
        const prevButton = dialog.element.querySelector('[data-dialog-prev]');
        const nextButton = dialog.element.querySelector('[data-dialog-next]');
        
        prevButton.disabled = currentIndex === 0;
        nextButton.disabled = currentIndex === photos.length - 1;
    }
    
    /**
     * Location details dialog
     */
    initializeLocationDetails() {
        const locationButtons = document.querySelectorAll('[data-action="view-location"]');
        
        locationButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                
                const latitude = button.dataset.latitude;
                const longitude = button.dataset.longitude;
                const address = button.dataset.address;
                
                DialogUtils.content({
                    title: 'Locatie details',
                    size: 'lg',
                    content: `
                        <div class="space-y-4">
                            <div>
                                <h4 class="font-medium text-foreground mb-2">Adres</h4>
                                <p class="text-muted-foreground">${address}</p>
                            </div>
                            <div>
                                <h4 class="font-medium text-foreground mb-2">Coördinaten</h4>
                                <p class="text-muted-foreground">
                                    Breedtegraad: ${latitude}<br>
                                    Lengtegraad: ${longitude}
                                </p>
                            </div>
                            <div>
                                <h4 class="font-medium text-foreground mb-2">Kaart</h4>
                                <div id="location-map" class="h-64 bg-muted rounded-lg"></div>
                            </div>
                        </div>
                    `,
                    onOpen: () => {
                        // Initialize map in the dialog
                        this.initializeLocationMap(latitude, longitude);
                    }
                });
            });
        });
    }
    
    /**
     * Initialize location map in dialog
     */
    initializeLocationMap(latitude, longitude) {
        // This would integrate with the existing Leaflet.js map implementation
        setTimeout(() => {
            const mapContainer = document.getElementById('location-map');
            if (mapContainer && window.L) {
                const map = L.map('location-map').setView([latitude, longitude], 15);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
                
                L.marker([latitude, longitude]).addTo(map);
            }
        }, 100);
    }
    
    /**
     * Contact citizen dialog
     */
    initializeContactCitizen() {
        const contactButtons = document.querySelectorAll('[data-action="contact-citizen"]');
        
        contactButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                
                const complaintId = button.dataset.complaintId;
                const citizenName = button.dataset.citizenName;
                const citizenEmail = button.dataset.citizenEmail;
                
                DialogUtils.form({
                    title: `Contact opnemen met ${citizenName}`,
                    size: 'lg',
                    content: `
                        <div class="space-y-4">
                            <div>
                                <label for="contact-subject" class="block text-sm font-medium text-foreground mb-2">
                                    Onderwerp
                                </label>
                                <input 
                                    type="text" 
                                    id="contact-subject" 
                                    name="subject"
                                    class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent"
                                    placeholder="Onderwerp van het bericht"
                                >
                            </div>
                            <div>
                                <label for="contact-message" class="block text-sm font-medium text-foreground mb-2">
                                    Bericht
                                </label>
                                <textarea 
                                    id="contact-message" 
                                    name="message" 
                                    rows="6" 
                                    class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent"
                                    placeholder="Typ hier je bericht..."
                                ></textarea>
                            </div>
                            <div class="bg-muted p-3 rounded-md">
                                <p class="text-sm text-muted-foreground">
                                    <strong>Let op:</strong> Dit bericht wordt verzonden naar ${citizenEmail}
                                </p>
                            </div>
                        </div>
                    `,
                    submitText: 'Bericht verzenden',
                    onSubmit: () => {
                        const subject = document.getElementById('contact-subject').value;
                        const message = document.getElementById('contact-message').value;
                        
                        if (!subject.trim() || !message.trim()) {
                            DialogUtils.alert({
                                title: 'Validatiefout',
                                description: 'Vul zowel het onderwerp als het bericht in.'
                            });
                            return false;
                        }
                        
                        this.sendMessageToCitizen(complaintId, subject, message);
                        return true;
                    }
                });
            });
        });
    }
    
    /**
     * Send message to citizen implementation
     */
    async sendMessageToCitizen(complaintId, subject, message) {
        try {
            const response = await fetch(`/admin/complaints/${complaintId}/contact`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    subject: subject,
                    message: message
                })
            });
            
            if (response.ok) {
                DialogUtils.alert({
                    title: 'Bericht verzonden',
                    description: 'Het bericht is succesvol verzonden naar de burger.'
                });
            } else {
                throw new Error('Failed to send message');
            }
        } catch (error) {
            DialogUtils.alert({
                title: 'Fout',
                description: 'Er is een fout opgetreden bij het verzenden van het bericht. Probeer het opnieuw.',
                variant: 'alert'
            });
        }
    }
}

// Auto-initialize when DOM is loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        new AdminDialogIntegration();
        new ComplaintDetailDialogIntegration();
    });
}