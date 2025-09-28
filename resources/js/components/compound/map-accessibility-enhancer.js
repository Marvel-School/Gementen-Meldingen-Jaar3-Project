/**
 * Map Accessibility Enhancer
 * Adds comprehensive keyboard navigation and accessibility features to map interactions
 */

class MapAccessibilityEnhancer {
    constructor(mapInstance, popoverIntegration) {
        this.map = mapInstance;
        this.popoverIntegration = popoverIntegration;
        
        // State
        this.focusedMarkerIndex = -1;
        this.markers = [];
        this.isKeyboardNavigationActive = false;
        this.announcer = null;

        this.init();
    }

    init() {
        this.createScreenReaderAnnouncer();
        this.setupKeyboardNavigation();
        this.enhanceMarkerAccessibility();
        this.addMapControls();
        this.bindEvents();
    }

    createScreenReaderAnnouncer() {
        // Create live region for screen reader announcements
        this.announcer = document.createElement('div');
        this.announcer.setAttribute('aria-live', 'polite');
        this.announcer.setAttribute('aria-atomic', 'true');
        this.announcer.className = 'sr-only';
        this.announcer.id = 'map-announcer';
        document.body.appendChild(this.announcer);
    }

    setupKeyboardNavigation() {
        // Add keyboard navigation instructions
        const mapContainer = this.map.map.getContainer();
        
        // Make map container focusable
        mapContainer.setAttribute('tabindex', '0');
        mapContainer.setAttribute('role', 'application');
        mapContainer.setAttribute('aria-label', 'Interactieve kaart met klachten. Gebruik pijltjestoetsen om te navigeren, Tab om markers te selecteren, Enter om details te bekijken.');

        // Add keyboard event listeners
        mapContainer.addEventListener('keydown', (e) => {
            this.handleMapKeydown(e);
        });

        mapContainer.addEventListener('focus', () => {
            this.isKeyboardNavigationActive = true;
            this.showKeyboardInstructions();
        });

        mapContainer.addEventListener('blur', () => {
            this.isKeyboardNavigationActive = false;
            this.hideKeyboardInstructions();
        });
    }

    handleMapKeydown(e) {
        switch (e.key) {
            case 'ArrowUp':
                e.preventDefault();
                this.panMap(0, -50);
                this.announce('Kaart omhoog verplaatst');
                break;
            case 'ArrowDown':
                e.preventDefault();
                this.panMap(0, 50);
                this.announce('Kaart omlaag verplaatst');
                break;
            case 'ArrowLeft':
                e.preventDefault();
                this.panMap(-50, 0);
                this.announce('Kaart naar links verplaatst');
                break;
            case 'ArrowRight':
                e.preventDefault();
                this.panMap(50, 0);
                this.announce('Kaart naar rechts verplaatst');
                break;
            case 'Tab':
                if (!e.shiftKey) {
                    e.preventDefault();
                    this.focusNextMarker();
                } else {
                    e.preventDefault();
                    this.focusPreviousMarker();
                }
                break;
            case 'Enter':
            case ' ':
                e.preventDefault();
                this.activateFocusedMarker();
                break;
            case '+':
            case '=':
                e.preventDefault();
                this.zoomIn();
                break;
            case '-':
                e.preventDefault();
                this.zoomOut();
                break;
            case 'Home':
                e.preventDefault();
                this.focusFirstMarker();
                break;
            case 'End':
                e.preventDefault();
                this.focusLastMarker();
                break;
            case 'Escape':
                e.preventDefault();
                this.clearMarkerFocus();
                break;
        }
    }

    panMap(deltaX, deltaY) {
        const center = this.map.map.getCenter();
        const zoom = this.map.map.getZoom();
        const pixelCenter = this.map.map.project(center, zoom);
        
        pixelCenter.x += deltaX;
        pixelCenter.y += deltaY;
        
        const newCenter = this.map.map.unproject(pixelCenter, zoom);
        this.map.map.panTo(newCenter);
    }

    zoomIn() {
        this.map.map.zoomIn();
        this.announce(`Ingezoomd naar niveau ${this.map.map.getZoom()}`);
    }

    zoomOut() {
        this.map.map.zoomOut();
        this.announce(`Uitgezoomd naar niveau ${this.map.map.getZoom()}`);
    }

    updateMarkersList() {
        this.markers = this.map.markers.filter(marker => 
            this.map.map.hasLayer(marker)
        );
    }

    focusNextMarker() {
        this.updateMarkersList();
        if (this.markers.length === 0) return;

        this.focusedMarkerIndex = (this.focusedMarkerIndex + 1) % this.markers.length;
        this.focusMarker(this.focusedMarkerIndex);
    }

    focusPreviousMarker() {
        this.updateMarkersList();
        if (this.markers.length === 0) return;

        this.focusedMarkerIndex = this.focusedMarkerIndex <= 0 
            ? this.markers.length - 1 
            : this.focusedMarkerIndex - 1;
        this.focusMarker(this.focusedMarkerIndex);
    }

    focusFirstMarker() {
        this.updateMarkersList();
        if (this.markers.length === 0) return;

        this.focusedMarkerIndex = 0;
        this.focusMarker(this.focusedMarkerIndex);
    }

    focusLastMarker() {
        this.updateMarkersList();
        if (this.markers.length === 0) return;

        this.focusedMarkerIndex = this.markers.length - 1;
        this.focusMarker(this.focusedMarkerIndex);
    }

    focusMarker(index) {
        if (index < 0 || index >= this.markers.length) return;

        // Clear previous focus
        this.clearMarkerFocus();

        const marker = this.markers[index];
        const complaint = marker.complaintData;

        if (!complaint) return;

        // Add focus styling
        this.addMarkerFocusStyle(marker);

        // Pan to marker
        this.map.map.panTo(marker.getLatLng());

        // Announce marker details
        const statusLabel = this.map.statusLabels[complaint.status] || complaint.status;
        const category = this.map.formatCategory(complaint.categorie);
        
        this.announce(
            `Klacht ${index + 1} van ${this.markers.length}. ` +
            `Nummer ${complaint.id}, ${category}, status ${statusLabel}. ` +
            `Druk op Enter voor details.`
        );
    }

    addMarkerFocusStyle(marker) {
        const icon = marker.getElement();
        if (icon) {
            icon.classList.add('marker-focused');
            icon.setAttribute('aria-selected', 'true');
        }

        // Store reference for cleanup
        marker._isFocused = true;
    }

    clearMarkerFocus() {
        this.markers.forEach(marker => {
            if (marker._isFocused) {
                const icon = marker.getElement();
                if (icon) {
                    icon.classList.remove('marker-focused');
                    icon.removeAttribute('aria-selected');
                }
                marker._isFocused = false;
            }
        });
    }

    activateFocusedMarker() {
        if (this.focusedMarkerIndex >= 0 && this.focusedMarkerIndex < this.markers.length) {
            const marker = this.markers[this.focusedMarkerIndex];
            const complaint = marker.complaintData;

            if (complaint && this.popoverIntegration) {
                this.popoverIntegration.showComplaintDetails(complaint.id);
                this.announce(`Details geopend voor klacht ${complaint.id}`);
            }
        }
    }

    enhanceMarkerAccessibility() {
        // Override marker creation to add accessibility attributes
        const originalAddComplaint = this.map.addComplaint;
        
        this.map.addComplaint = (complaint) => {
            const marker = originalAddComplaint.call(this.map, complaint);
            
            if (marker) {
                this.enhanceMarkerWithAccessibility(marker, complaint);
            }
            
            return marker;
        };
    }

    enhanceMarkerWithAccessibility(marker, complaint) {
        const icon = marker.getElement();
        if (!icon) return;

        // Add ARIA attributes
        icon.setAttribute('role', 'button');
        icon.setAttribute('tabindex', '-1');
        icon.setAttribute('aria-describedby', 'map-announcer');
        
        const statusLabel = this.map.statusLabels[complaint.status] || complaint.status;
        const category = this.map.formatCategory(complaint.categorie);
        
        icon.setAttribute('aria-label', 
            `Klacht ${complaint.id}, ${category}, status ${statusLabel}. ` +
            `Klik voor details.`
        );

        // Add keyboard support to individual markers
        icon.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (this.popoverIntegration) {
                    this.popoverIntegration.showComplaintDetails(complaint.id);
                }
            }
        });

        // Add focus events
        icon.addEventListener('focus', () => {
            this.addMarkerFocusStyle(marker);
            const index = this.markers.indexOf(marker);
            if (index >= 0) {
                this.focusedMarkerIndex = index;
            }
        });

        icon.addEventListener('blur', () => {
            this.clearMarkerFocus();
        });
    }

    addMapControls() {
        // Add accessibility control panel
        const controlPanel = L.control({ position: 'topleft' });
        
        controlPanel.onAdd = () => {
            const div = L.DomUtil.create('div', 'map-accessibility-controls');
            div.innerHTML = `
                <button 
                    class="map-control-btn" 
                    id="toggle-keyboard-help"
                    aria-label="Toon toetsenbord instructies"
                    title="Toetsenbord instructies"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </button>
                <button 
                    class="map-control-btn" 
                    id="fit-all-markers"
                    aria-label="Toon alle klachten op kaart"
                    title="Toon alle klachten"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                    </svg>
                </button>
            `;
            
            // Prevent map events on control
            L.DomEvent.disableClickPropagation(div);
            L.DomEvent.disableScrollPropagation(div);
            
            return div;
        };

        controlPanel.addTo(this.map.map);
    }

    bindEvents() {
        // Keyboard help toggle
        document.addEventListener('click', (e) => {
            if (e.target.id === 'toggle-keyboard-help' || e.target.closest('#toggle-keyboard-help')) {
                this.toggleKeyboardHelp();
            }
        });

        // Fit all markers
        document.addEventListener('click', (e) => {
            if (e.target.id === 'fit-all-markers' || e.target.closest('#fit-all-markers')) {
                this.map.fitToMarkers();
                this.announce('Kaart aangepast om alle klachten te tonen');
            }
        });

        // Update markers list when map changes
        this.map.map.on('layeradd layerremove', () => {
            setTimeout(() => this.updateMarkersList(), 100);
        });
    }

    showKeyboardInstructions() {
        let instructions = document.getElementById('keyboard-instructions');
        if (!instructions) {
            instructions = document.createElement('div');
            instructions.id = 'keyboard-instructions';
            instructions.className = 'map-keyboard-instructions';
            instructions.innerHTML = `
                <div class="instructions-content">
                    <h3>Toetsenbord navigatie</h3>
                    <ul>
                        <li><kbd>↑↓←→</kbd> Kaart verplaatsen</li>
                        <li><kbd>Tab</kbd> Volgende klacht</li>
                        <li><kbd>Shift+Tab</kbd> Vorige klacht</li>
                        <li><kbd>Enter</kbd> Details bekijken</li>
                        <li><kbd>+/-</kbd> In/uitzoomen</li>
                        <li><kbd>Home/End</kbd> Eerste/laatste klacht</li>
                        <li><kbd>Esc</kbd> Selectie wissen</li>
                    </ul>
                </div>
            `;
            document.body.appendChild(instructions);
        }
        
        instructions.style.display = 'block';
        setTimeout(() => instructions.style.display = 'none', 5000);
    }

    hideKeyboardInstructions() {
        const instructions = document.getElementById('keyboard-instructions');
        if (instructions) {
            instructions.style.display = 'none';
        }
    }

    toggleKeyboardHelp() {
        let helpModal = document.getElementById('keyboard-help-modal');
        
        if (!helpModal) {
            helpModal = this.createKeyboardHelpModal();
            document.body.appendChild(helpModal);
        }
        
        helpModal.style.display = helpModal.style.display === 'none' ? 'block' : 'none';
        
        if (helpModal.style.display === 'block') {
            helpModal.querySelector('.help-content').focus();
        }
    }

    createKeyboardHelpModal() {
        const modal = document.createElement('div');
        modal.id = 'keyboard-help-modal';
        modal.className = 'keyboard-help-modal';
        modal.style.display = 'none';
        modal.innerHTML = `
            <div class="help-overlay" onclick="this.parentElement.style.display='none'"></div>
            <div class="help-content" tabindex="-1" role="dialog" aria-labelledby="help-title">
                <button class="help-close" onclick="this.closest('.keyboard-help-modal').style.display='none'" aria-label="Sluiten">×</button>
                <h2 id="help-title">Kaart Toegankelijkheid</h2>
                
                <div class="help-section">
                    <h3>Toetsenbord navigatie</h3>
                    <dl>
                        <dt><kbd>Pijltjestoetsen</kbd></dt>
                        <dd>Verplaats de kaart in alle richtingen</dd>
                        
                        <dt><kbd>Tab</kbd> / <kbd>Shift+Tab</kbd></dt>
                        <dd>Navigeer tussen klachten op de kaart</dd>
                        
                        <dt><kbd>Enter</kbd> of <kbd>Spatie</kbd></dt>
                        <dd>Open details van geselecteerde klacht</dd>
                        
                        <dt><kbd>+</kbd> / <kbd>-</kbd></dt>
                        <dd>Zoom in of uit op de kaart</dd>
                        
                        <dt><kbd>Home</kbd> / <kbd>End</kbd></dt>
                        <dd>Ga naar eerste of laatste klacht</dd>
                        
                        <dt><kbd>Escape</kbd></dt>
                        <dd>Wis huidige selectie</dd>
                    </dl>
                </div>
                
                <div class="help-section">
                    <h3>Schermlezer ondersteuning</h3>
                    <ul>
                        <li>Alle klachten hebben beschrijvende labels</li>
                        <li>Status wijzigingen worden aangekondigd</li>
                        <li>Navigatie instructies zijn beschikbaar</li>
                        <li>Focus indicatoren zijn zichtbaar</li>
                    </ul>
                </div>
                
                <div class="help-section">
                    <h3>Muis/touch ondersteuning</h3>
                    <ul>
                        <li>Klik op markers voor details</li>
                        <li>Gebruik kaart controls voor navigatie</li>
                        <li>Scroll om in/uit te zoomen</li>
                        <li>Sleep om kaart te verplaatsen</li>
                    </ul>
                </div>
            </div>
        `;
        
        return modal;
    }

    announce(message) {
        if (this.announcer) {
            this.announcer.textContent = message;
        }
    }

    destroy() {
        // Clean up announcer
        if (this.announcer) {
            document.body.removeChild(this.announcer);
        }

        // Clean up help modal
        const helpModal = document.getElementById('keyboard-help-modal');
        if (helpModal) {
            document.body.removeChild(helpModal);
        }

        // Clean up instructions
        const instructions = document.getElementById('keyboard-instructions');
        if (instructions) {
            document.body.removeChild(instructions);
        }

        // Clear marker focus
        this.clearMarkerFocus();
    }
}

export { MapAccessibilityEnhancer };