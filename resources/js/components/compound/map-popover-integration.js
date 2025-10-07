/**
 * Map Popover Integration
 * Integrates shadcn/ui Popover and Sheet components with Leaflet.js map
 * Provides enhanced complaint marker interactions
 */

import { Popover } from '../ui/popover.js';
import { Sheet } from '../ui/sheet.js';

class MapPopoverIntegration {
    constructor(mapInstance, options = {}) {
        this.map = mapInstance;
        this.options = {
            usePopover: true,
            useSheet: true,
            popoverMaxWidth: 320,
            sheetSide: 'right',
            sheetSize: 'lg',
            enableKeyboardNavigation: true,
            ...options
        };

        // State
        this.activePopover = null;
        this.activeSheet = null;
        this.popoverInstances = new Map();
        this.sheetInstance = null;

        this.init();
    }

    init() {
        if (!this.map || !this.map.map) {
            console.warn('MapPopoverIntegration: Invalid map instance');
            return;
        }

        this.createSheetContainer();
        this.bindMapEvents();
        this.setupKeyboardNavigation();
    }

    createSheetContainer() {
        if (!this.options.useSheet) return;

        // Create sheet container if it doesn't exist
        let sheetContainer = document.getElementById('complaint-detail-sheet');
        if (!sheetContainer) {
            sheetContainer = document.createElement('div');
            sheetContainer.innerHTML = this.getSheetTemplate();
            document.body.appendChild(sheetContainer);

            // Initialize sheet instance
            const sheetElement = sheetContainer.querySelector('[data-sheet]');
            if (sheetElement) {
                this.sheetInstance = new Sheet(sheetElement, {
                    side: this.options.sheetSide,
                    size: this.options.sheetSize,
                    modal: true
                });
            }
        }
    }

    bindMapEvents() {
        // Override the existing popup creation to use our components
        const originalCreatePopupContent = this.map.createPopupContent;
        
        this.map.createPopupContent = (complaint) => {
            if (this.options.usePopover) {
                return this.createPopoverContent(complaint);
            }
            return originalCreatePopupContent.call(this.map, complaint);
        };

        // Override marker creation to add our event handlers
        const originalAddComplaint = this.map.addComplaint;
        
        this.map.addComplaint = (complaint) => {
            const marker = originalAddComplaint.call(this.map, complaint);
            
            if (marker && this.options.usePopover) {
                this.enhanceMarkerWithPopover(marker, complaint);
            }
            
            return marker;
        };
    }

    enhanceMarkerWithPopover(marker, complaint) {
        // Remove default popup
        marker.unbindPopup();

        // Create popover trigger element
        const popoverContainer = this.createPopoverContainer(complaint);
        
        // Add to map as a custom control or overlay
        const popoverOverlay = L.divIcon({
            className: 'complaint-popover-trigger',
            html: popoverContainer.outerHTML,
            iconSize: [0, 0],
            iconAnchor: [0, 0]
        });

        // Store popover reference
        marker._popoverContainer = popoverContainer;
        marker._complaint = complaint;

        // Handle marker click to show popover
        marker.on('click', (e) => {
            this.showPopoverForMarker(marker, e);
        });

        // Handle marker hover for preview
        marker.on('mouseover', (e) => {
            if (!this.activePopover) {
                this.showPopoverPreview(marker, e);
            }
        });

        marker.on('mouseout', (e) => {
            this.hidePopoverPreview(marker);
        });
    }

    createPopoverContainer(complaint) {
        const container = document.createElement('div');
        container.className = 'complaint-popover-container';
        container.innerHTML = `
            <div data-popover data-side="top" data-align="center" class="complaint-marker-popover">
                <div data-popover-trigger class="sr-only">
                    Klacht #${complaint.id} details
                </div>
                <div data-popover-content class="complaint-popover-content">
                    ${this.createPopoverContent(complaint)}
                </div>
            </div>
        `;
        
        return container;
    }

    createPopoverContent(complaint) {
        const statusLabel = this.map.statusLabels[complaint.status] || complaint.status;
        const statusColor = this.map.statusColors[complaint.status] || this.map.statusColors.open;
        
        // Format date
        const date = new Date(complaint.created_at);
        const formattedDate = date.toLocaleDateString('nl-NL', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Truncate description
        const maxDescLength = 120;
        const description = complaint.beschrijving.length > maxDescLength 
            ? complaint.beschrijving.substring(0, maxDescLength) + '...'
            : complaint.beschrijving;

        return `
            <div class="space-y-3">
                <div class="flex items-start justify-between">
                    <h3 class="font-semibold text-sm text-foreground">
                        Klacht #${complaint.id}
                    </h3>
                    <span 
                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium text-white"
                        style="background-color: ${statusColor};"
                        aria-label="Status: ${statusLabel}"
                    >
                        ${statusLabel}
                    </span>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div>
                        <span class="font-medium text-muted-foreground">Categorie:</span>
                        <span class="ml-1">${this.map.formatCategory(complaint.categorie)}</span>
                    </div>
                    
                    <div>
                        <span class="font-medium text-muted-foreground">Beschrijving:</span>
                        <p class="mt-1 text-foreground">${description}</p>
                    </div>
                    
                    <div>
                        <span class="font-medium text-muted-foreground">Ingediend:</span>
                        <span class="ml-1">${formattedDate}</span>
                    </div>
                    
                    ${complaint.adres ? `
                        <div>
                            <span class="font-medium text-muted-foreground">Adres:</span>
                            <span class="ml-1">${complaint.adres}</span>
                        </div>
                    ` : ''}
                </div>
                
                <div class="flex gap-2 pt-2 border-t">
                    <button 
                        class="flex-1 px-3 py-2 text-xs font-medium bg-primary text-primary-foreground rounded-md hover:bg-primary/90 transition-colors"
                        onclick="window.mapPopoverIntegration.showComplaintDetails(${complaint.id})"
                        aria-label="Bekijk volledige details van klacht ${complaint.id}"
                    >
                        Details bekijken
                    </button>
                    ${this.isAdminContext() ? `
                        <button 
                            class="px-3 py-2 text-xs font-medium bg-secondary text-secondary-foreground rounded-md hover:bg-secondary/80 transition-colors"
                            onclick="window.mapPopoverIntegration.editComplaint(${complaint.id})"
                            aria-label="Bewerk klacht ${complaint.id}"
                        >
                            Bewerken
                        </button>
                    ` : ''}
                </div>
            </div>
        `;
    }

    showPopoverForMarker(marker, event) {
        // Close any existing popover
        this.closeActivePopover();

        const complaint = marker._complaint;
        if (!complaint) return;

        // Create temporary popover element
        const popoverElement = document.createElement('div');
        popoverElement.className = 'fixed z-50 pointer-events-none';
        popoverElement.innerHTML = `
            <div data-popover data-side="top" data-align="center" data-default-open="true" class="complaint-marker-popover pointer-events-auto">
                <div data-popover-trigger class="sr-only">Klacht details</div>
                <div data-popover-content class="w-80 max-w-sm">
                    ${this.createPopoverContent(complaint)}
                </div>
            </div>
        `;

        // Position near the marker
        const markerPosition = this.map.map.latLngToContainerPoint(marker.getLatLng());
        popoverElement.style.left = `${markerPosition.x}px`;
        popoverElement.style.top = `${markerPosition.y - 10}px`;
        popoverElement.style.transform = 'translate(-50%, -100%)';

        document.body.appendChild(popoverElement);

        // Initialize popover
        const popoverInstance = new Popover(popoverElement.querySelector('[data-popover]'));
        
        // Store reference
        this.activePopover = {
            element: popoverElement,
            instance: popoverInstance,
            marker: marker
        };

        // Auto-close after delay if not interacted with
        setTimeout(() => {
            if (this.activePopover && this.activePopover.marker === marker) {
                this.closeActivePopover();
            }
        }, 5000);
    }

    showPopoverPreview(marker, event) {
        // Implement hover preview if needed
        // This could show a smaller preview on hover
    }

    hidePopoverPreview(marker) {
        // Hide hover preview
    }

    closeActivePopover() {
        if (this.activePopover) {
            this.activePopover.instance.close();
            setTimeout(() => {
                if (this.activePopover) {
                    document.body.removeChild(this.activePopover.element);
                    this.activePopover = null;
                }
            }, 150);
        }
    }

    showComplaintDetails(complaintId) {
        if (!this.sheetInstance) return;

        // Close popover first
        this.closeActivePopover();

        // Load complaint details
        this.loadComplaintDetails(complaintId)
            .then(complaint => {
                this.updateSheetContent(complaint);
                this.sheetInstance.open();
            })
            .catch(error => {
                console.error('Failed to load complaint details:', error);
                this.showErrorInSheet('Kon klachtdetails niet laden.');
            });
    }

    async loadComplaintDetails(complaintId) {
        const response = await fetch(`/api/klachten/${complaintId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        return await response.json();
    }

    updateSheetContent(complaint) {
        const content = this.createSheetContent(complaint);
        this.sheetInstance.updateContent(content);
        
        // Update title
        const titleElement = this.sheetInstance.content.querySelector('#complaint-detail-sheet-title');
        if (titleElement) {
            titleElement.textContent = `Klacht #${complaint.id}`;
        }
    }

    createSheetContent(complaint) {
        const statusLabel = this.map.statusLabels[complaint.status] || complaint.status;
        const statusColor = this.map.statusColors[complaint.status] || this.map.statusColors.open;
        
        const date = new Date(complaint.created_at);
        const formattedDate = date.toLocaleDateString('nl-NL', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        return `
            <div class="space-y-6">
                <!-- Status Badge -->
                <div class="flex items-center gap-3">
                    <span 
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white"
                        style="background-color: ${statusColor};"
                    >
                        ${statusLabel}
                    </span>
                    <span class="text-sm text-muted-foreground">
                        Ingediend op ${formattedDate}
                    </span>
                </div>

                <!-- Basic Information -->
                <div class="space-y-4">
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Categorie</h4>
                        <p class="text-sm text-muted-foreground">
                            ${this.map.formatCategory(complaint.categorie)}
                        </p>
                    </div>

                    <div>
                        <h4 class="font-medium text-foreground mb-2">Beschrijving</h4>
                        <p class="text-sm text-foreground leading-relaxed">
                            ${complaint.beschrijving}
                        </p>
                    </div>

                    ${complaint.adres ? `
                        <div>
                            <h4 class="font-medium text-foreground mb-2">Locatie</h4>
                            <p class="text-sm text-muted-foreground">
                                ${complaint.adres}
                            </p>
                            ${complaint.latitude && complaint.longitude ? `
                                <p class="text-xs text-muted-foreground mt-1">
                                    Coördinaten: ${complaint.latitude.toFixed(6)}, ${complaint.longitude.toFixed(6)}
                                </p>
                            ` : ''}
                        </div>
                    ` : ''}

                    ${complaint.contactpersoon ? `
                        <div>
                            <h4 class="font-medium text-foreground mb-2">Contactgegevens</h4>
                            <div class="space-y-1 text-sm text-muted-foreground">
                                <p><strong>Naam:</strong> ${complaint.contactpersoon}</p>
                                ${complaint.email ? `<p><strong>E-mail:</strong> ${complaint.email}</p>` : ''}
                                ${complaint.telefoon ? `<p><strong>Telefoon:</strong> ${complaint.telefoon}</p>` : ''}
                            </div>
                        </div>
                    ` : ''}
                </div>

                <!-- Photos if available -->
                ${complaint.fotos && complaint.fotos.length > 0 ? `
                    <div>
                        <h4 class="font-medium text-foreground mb-3">Foto's</h4>
                        <div class="grid grid-cols-2 gap-3">
                            ${complaint.fotos.map(foto => `
                                <div class="aspect-square rounded-lg overflow-hidden bg-muted">
                                    <img 
                                        src="${foto.url}" 
                                        alt="Foto van klacht"
                                        class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform"
                                        onclick="window.mapPopoverIntegration.showPhotoModal('${foto.url}')"
                                    />
                                </div>
                            `).join('')}
                        </div>
                    </div>
                ` : ''}

                <!-- Actions -->
                ${this.isAdminContext() ? `
                    <div class="flex gap-3 pt-4 border-t">
                        <button 
                            class="flex-1 px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90 transition-colors"
                            onclick="window.mapPopoverIntegration.editComplaint(${complaint.id})"
                        >
                            Bewerken
                        </button>
                        <button 
                            class="px-4 py-2 bg-secondary text-secondary-foreground rounded-md hover:bg-secondary/80 transition-colors"
                            onclick="window.mapPopoverIntegration.updateStatus(${complaint.id})"
                        >
                            Status wijzigen
                        </button>
                    </div>
                ` : `
                    <div class="pt-4 border-t">
                        <p class="text-sm text-muted-foreground">
                            Voor vragen over deze klacht kunt u contact opnemen met de gemeente.
                        </p>
                    </div>
                `}
            </div>
        `;
    }

    showErrorInSheet(message) {
        if (!this.sheetInstance) return;

        const errorContent = `
            <div class="flex flex-col items-center justify-center py-8 text-center">
                <svg class="w-12 h-12 text-muted-foreground mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <h3 class="font-medium text-foreground mb-2">Fout bij laden</h3>
                <p class="text-sm text-muted-foreground mb-4">${message}</p>
                <button 
                    class="px-4 py-2 bg-primary text-primary-foreground rounded-md hover:bg-primary/90 transition-colors"
                    onclick="window.mapPopoverIntegration.sheetInstance.close()"
                >
                    Sluiten
                </button>
            </div>
        `;

        this.sheetInstance.updateContent(errorContent);
        this.sheetInstance.open();
    }

    setupKeyboardNavigation() {
        if (!this.options.enableKeyboardNavigation) return;

        document.addEventListener('keydown', (e) => {
            // Escape key closes active popover or sheet
            if (e.key === 'Escape') {
                if (this.activePopover) {
                    this.closeActivePopover();
                } else if (this.sheetInstance && this.sheetInstance.isOpen) {
                    this.sheetInstance.close();
                }
            }
        });
    }

    getSheetTemplate() {
        return `
            <div 
                data-sheet 
                data-sheet-id="complaint-detail-sheet" 
                data-side="${this.options.sheetSide}" 
                data-size="${this.options.sheetSize}"
                id="complaint-detail-sheet"
                style="display: none;"
                data-state="closed"
            >
                <div data-sheet-overlay class="fixed inset-0 z-50 bg-black/80"></div>
                <div data-sheet-content class="fixed z-50 gap-4 bg-background p-6 shadow-lg transition ease-in-out inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-lg">
                    <div class="flex flex-col space-y-2 text-center sm:text-left">
                        <h2 class="text-lg font-semibold text-foreground" id="complaint-detail-sheet-title">
                            Klacht Details
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Bekijk de volledige informatie over deze klacht
                        </p>
                    </div>
                    <button 
                        class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"
                        data-sheet-close
                        aria-label="Sluiten"
                        type="button"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                    <div class="sheet-body mt-6">
                        <!-- Content will be dynamically inserted here -->
                    </div>
                </div>
            </div>
        `;
    }

    isAdminContext() {
        // Check if we're in admin context
        return window.location.pathname.includes('/admin') || 
               document.body.classList.contains('admin-context');
    }

    // Public API methods
    editComplaint(complaintId) {
        if (this.isAdminContext()) {
            window.location.href = `/admin/klacht/${complaintId}/edit`;
        }
    }

    updateStatus(complaintId) {
        // Implement status update functionality
        console.log('Update status for complaint:', complaintId);
    }

    showPhotoModal(photoUrl) {
        // Implement photo modal functionality
        console.log('Show photo modal for:', photoUrl);
    }

    destroy() {
        this.closeActivePopover();
        
        if (this.sheetInstance) {
            this.sheetInstance.destroy();
        }

        // Clean up sheet container
        const sheetContainer = document.getElementById('complaint-detail-sheet');
        if (sheetContainer) {
            document.body.removeChild(sheetContainer.parentElement);
        }
    }
}

// Export for use in other modules
export { MapPopoverIntegration };