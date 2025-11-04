/**
 * Map functionality using Leaflet.js for Gemeente Klachtensysteem
 * Handles complaint markers, popups, and responsive map behavior
 * Optimized for performance with lazy loading and efficient rendering
 */

import { MapLoadingManager } from './components/compound/map-skeleton.js';

// Lazy load Leaflet only when needed
let L = null;
let leafletLoaded = false;

class ComplaintMap {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.map = null;
        this.markers = [];
        this.markerClusterGroup = null;
        this.isInitialized = false;
        this.pendingComplaints = [];
        
        // Performance optimization: Use requestAnimationFrame for smooth rendering
        this.renderQueue = [];
        this.isRendering = false;
        
        // Initialize loading manager for skeleton states
        this.loadingManager = null;
        
        // Default options
        this.options = {
            center: [52.3676, 4.9041], // Amsterdam coordinates as default
            zoom: 13,
            minZoom: 8,
            maxZoom: 18,
            enableClustering: true,
            showPopups: true,
            responsive: true,
            lazyLoad: true,
            maxMarkersBeforeClustering: 50,
            ...options
        };

        // Status color mapping
        this.statusColors = {
            'open': '#ef4444',        // Red
            'in_behandeling': '#f59e0b', // Orange/Amber
            'gesloten': '#10b981'     // Green
        };

        // Status labels in Dutch
        this.statusLabels = {
            'open': 'Open',
            'in_behandeling': 'In behandeling',
            'gesloten': 'Gesloten'
        };

        // Initialize map asynchronously for better performance
        this.initializeMapAsync();
    }

    async initializeMapAsync() {
        try {
            // Check if Leaflet is already loaded globally (from CDN)
            if (window.L) {
                L = window.L;
                leafletLoaded = true;
            } else if (!leafletLoaded) {
                // Load Leaflet dynamically for better performance
                L = await import('leaflet');
                L = L.default || L;
                leafletLoaded = true;
            }

            const container = document.getElementById(this.containerId);
            if (!container) {
                console.error(`Map container with ID '${this.containerId}' not found`);
                return;
            }

            // Initialize loading manager and show skeleton loading
            this.loadingManager = new MapLoadingManager(container);
            this.showSkeletonLoading();

            // Initialize the map with performance optimizations
            this.map = L.map(this.containerId, {
                center: this.options.center,
                zoom: this.options.zoom,
                minZoom: this.options.minZoom,
                maxZoom: this.options.maxZoom,
                zoomControl: true,
                attributionControl: true,
                preferCanvas: true, // Use Canvas for better performance with many markers
                renderer: L.canvas({ padding: 0.5 })
            });

            // Add OpenStreetMap tiles with performance optimizations
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19,
                keepBuffer: 2, // Keep tiles in memory for smoother panning
                updateWhenIdle: true, // Only update tiles when map is idle
                updateWhenZooming: false // Don't update tiles while zooming
            }).addTo(this.map);

            // Initialize marker cluster group if clustering is enabled
            if (this.options.enableClustering) {
                // For now, disable clustering as the plugin is not installed
                // In a real implementation, you would install leaflet.markercluster
                console.warn('Marker clustering plugin not installed, using regular markers');
                this.options.enableClustering = false;
            }

            // Make map responsive
            if (this.options.responsive) {
                this.makeResponsive();
            }

            // Add custom controls
            this.addCustomControls();

            this.isInitialized = true;
            this.hideSkeletonLoading();

            // Process any pending complaints
            if (this.pendingComplaints.length > 0) {
                this.addComplaints(this.pendingComplaints);
                this.pendingComplaints = [];
            }

            console.log('Map initialized successfully');
        } catch (error) {
            console.error('Failed to initialize map:', error);
            this.hideSkeletonLoading();
            this.showErrorMessage();
        }
    }

    showSkeletonLoading() {
        if (this.loadingManager) {
            this.loadingManager
                .showMapLoading({
                    height: '400px',
                    showControls: true,
                    showLegend: true
                })
                .showLoadingOverlay({
                    message: 'Kaart laden...',
                    showSpinner: true
                });
        }
    }

    hideSkeletonLoading() {
        if (this.loadingManager) {
            this.loadingManager.hideAll();
        }
    }

    showDataLoading() {
        if (this.loadingManager) {
            this.loadingManager.showLoadingOverlay({
                message: 'Klachten laden...',
                showSpinner: true
            });
        }
    }

    hideDataLoading() {
        if (this.loadingManager) {
            this.loadingManager.hideSkeleton('overlay');
        }
    }

    showErrorMessage() {
        const container = document.getElementById(this.containerId);
        if (container) {
            container.innerHTML = `
                <div class="flex items-center justify-center h-full bg-gray-100 text-gray-600">
                    <div class="text-center">
                        <p class="mb-2">Kaart kon niet worden geladen</p>
                        <button onclick="location.reload()" class="px-4 py-2 bg-gemeente-blauw text-white rounded hover:bg-blue-700">
                            Opnieuw proberen
                        </button>
                    </div>
                </div>
            `;
        }
    }

    makeResponsive() {
        // Handle window resize
        const resizeHandler = () => {
            if (this.map) {
                setTimeout(() => {
                    this.map.invalidateSize();
                }, 100);
            }
        };

        window.addEventListener('resize', resizeHandler);

        // Handle orientation change on mobile
        window.addEventListener('orientationchange', () => {
            setTimeout(resizeHandler, 500);
        });

        // Initial size invalidation
        setTimeout(() => {
            if (this.map) {
                this.map.invalidateSize();
            }
        }, 100);
    }

    addCustomControls() {
        // Add fullscreen control if available
        if (L.Control && L.Control.Fullscreen) {
            this.map.addControl(new L.Control.Fullscreen());
        }

        // Add scale control
        L.control.scale({
            metric: true,
            imperial: false,
            position: 'bottomleft'
        }).addTo(this.map);

        // Add legend control
        this.addLegendControl();
    }

    addLegendControl() {
        const legend = L.control({ position: 'topright' });

        legend.onAdd = () => {
            const div = L.DomUtil.create('div', 'map-legend');
            div.innerHTML = `
                <div class="legend-content">
                    <h4>Status</h4>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: ${this.statusColors.open}"></span>
                        <span class="legend-label">${this.statusLabels.open}</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: ${this.statusColors.in_behandeling}"></span>
                        <span class="legend-label">${this.statusLabels.in_behandeling}</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-color" style="background-color: ${this.statusColors.gesloten}"></span>
                        <span class="legend-label">${this.statusLabels.gesloten}</span>
                    </div>
                </div>
            `;
            return div;
        };

        legend.addTo(this.map);
    }

    createCustomIcon(status, size = 'medium') {
        const color = this.statusColors[status] || this.statusColors.open;
        
        const sizes = {
            small: { iconSize: [20, 20], iconAnchor: [10, 20] },
            medium: { iconSize: [25, 25], iconAnchor: [12, 25] },
            large: { iconSize: [30, 30], iconAnchor: [15, 30] }
        };

        const iconConfig = sizes[size] || sizes.medium;

        return L.divIcon({
            className: 'custom-complaint-marker',
            html: `
                <div class="marker-pin" style="background-color: ${color};">
                    <div class="marker-inner"></div>
                </div>
            `,
            iconSize: iconConfig.iconSize,
            iconAnchor: iconConfig.iconAnchor,
            popupAnchor: [0, -25]
        });
    }

    addComplaint(complaint) {
        if (!complaint.latitude || !complaint.longitude) {
            console.warn('Complaint missing coordinates:', complaint);
            return null;
        }

        const icon = this.createCustomIcon(complaint.status);
        const marker = L.marker([complaint.latitude, complaint.longitude], { icon });

        // Add popup if enabled
        if (this.options.showPopups) {
            const popupContent = this.createPopupContent(complaint);
            marker.bindPopup(popupContent, {
                maxWidth: 350,
                minWidth: 300,
                className: 'complaint-popup',
                closeButton: true,
                autoClose: true,
                closeOnClick: false,
                autoPan: true,
                autoPanPadding: [50, 50]
            });
        }

        // Add click animation
        marker.on('click', function(e) {
            const markerElement = e.target._icon;
            if (markerElement) {
                // Remove existing animation class
                markerElement.classList.remove('marker-clicked');
                // Trigger reflow to restart animation
                void markerElement.offsetWidth;
                // Add animation class
                markerElement.classList.add('marker-clicked');
                // Remove class after animation completes
                setTimeout(() => {
                    markerElement.classList.remove('marker-clicked');
                }, 1500);
            }
        });

        // Store complaint data with marker
        marker.complaintData = complaint;

        // Add to cluster group or directly to map
        if (this.markerClusterGroup) {
            this.markerClusterGroup.addLayer(marker);
        } else {
            marker.addTo(this.map);
        }

        this.markers.push(marker);
        return marker;
    }

    createPopupContent(complaint) {
        const statusLabel = this.statusLabels[complaint.status] || complaint.status;
        const statusColor = this.statusColors[complaint.status] || this.statusColors.open;
        
        // Format date
        const date = new Date(complaint.created_at);
        const formattedDate = date.toLocaleDateString('nl-NL', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Truncate description
        const maxDescLength = 150;
        const description = complaint.beschrijving.length > maxDescLength 
            ? complaint.beschrijving.substring(0, maxDescLength) + '...'
            : complaint.beschrijving;

        // Check if we're in admin context
        const isAdmin = window.location.pathname.includes('/admin');

        return `
            <div class="complaint-popup-content">
                <div class="popup-header">
                    <h3 class="popup-title">Klacht #${complaint.id} - ${this.formatCategory(complaint.categorie)}</h3>
                    <span class="popup-status" style="background-color: ${statusColor};" aria-label="Status: ${statusLabel}">
                        ${statusLabel}
                    </span>
                </div>
                <div class="popup-body">
                    <p class="popup-category">
                        <strong>Categorie:</strong> 
                        <span>${this.formatCategory(complaint.categorie)}</span>
                    </p>
                    <p class="popup-description">${description}</p>
                    <p class="popup-date">
                        <strong>Ingediend:</strong> 
                        <span>${formattedDate}</span>
                    </p>
                    ${complaint.adres ? `
                        <p class="popup-address">
                            <strong>📍 Adres:</strong> 
                            <span>${complaint.adres}</span>
                        </p>
                    ` : ''}
                    ${complaint.naam ? `
                        <p class="popup-name">
                            <strong>Ingediend door:</strong> 
                            <span>${complaint.naam}</span>
                        </p>
                    ` : ''}
                </div>
                <div class="popup-footer">
                    <a href="/admin/klacht/${complaint.id}" class="popup-link" aria-label="Bekijk details van klacht ${complaint.id}">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        Details
                    </a>
                    ${isAdmin ? `
                        <a href="/admin/klacht/${complaint.id}/edit" class="popup-link popup-link-secondary" aria-label="Bewerk klacht ${complaint.id}">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Bewerken
                        </a>
                    ` : ''}
                </div>
            </div>
        `;
    }

    formatCategory(category) {
        const categories = {
            'straatverlichting': 'Straatverlichting',
            'zwerfvuil': 'Zwerfvuil',
            'groenvoorziening': 'Groenvoorziening',
            'wegdek': 'Wegdek',
            'overig': 'Overig'
        };
        return categories[category] || category;
    }

    addComplaints(complaints) {
        if (!Array.isArray(complaints)) {
            console.error('Complaints must be an array');
            return;
        }

        // If map is not initialized yet, store complaints for later
        if (!this.isInitialized) {
            this.pendingComplaints = complaints;
            return;
        }

        // Performance optimization: Batch add markers
        this.batchAddMarkers(complaints);
    }

    batchAddMarkers(complaints) {
        // Show loading state for data processing
        this.showDataLoading();
        
        // Use requestAnimationFrame for smooth rendering
        const batchSize = 20; // Process 20 markers at a time
        let index = 0;

        const processBatch = () => {
            const endIndex = Math.min(index + batchSize, complaints.length);
            
            for (let i = index; i < endIndex; i++) {
                this.addComplaint(complaints[i]);
            }

            index = endIndex;

            if (index < complaints.length) {
                // Continue processing in next frame
                requestAnimationFrame(processBatch);
            } else {
                // All markers added, fit map to show all markers
                if (this.markers.length > 0) {
                    this.fitToMarkers();
                }
                
                // Hide loading state
                this.hideDataLoading();
            }
        };

        requestAnimationFrame(processBatch);
    }

    removeComplaint(complaintId) {
        const markerIndex = this.markers.findIndex(marker => 
            marker.complaintData && marker.complaintData.id === complaintId
        );

        if (markerIndex !== -1) {
            const marker = this.markers[markerIndex];
            
            if (this.markerClusterGroup) {
                this.markerClusterGroup.removeLayer(marker);
            } else {
                this.map.removeLayer(marker);
            }

            this.markers.splice(markerIndex, 1);
            return true;
        }

        return false;
    }

    updateComplaintStatus(complaintId, newStatus) {
        const marker = this.markers.find(marker => 
            marker.complaintData && marker.complaintData.id === complaintId
        );

        if (marker) {
            // Update marker data
            marker.complaintData.status = newStatus;
            
            // Update marker icon
            const newIcon = this.createCustomIcon(newStatus);
            marker.setIcon(newIcon);
            
            // Update popup content
            if (this.options.showPopups) {
                const newPopupContent = this.createPopupContent(marker.complaintData);
                marker.setPopupContent(newPopupContent);
            }

            return true;
        }

        return false;
    }

    clearMarkers() {
        if (this.markerClusterGroup) {
            this.markerClusterGroup.clearLayers();
        } else {
            this.markers.forEach(marker => {
                this.map.removeLayer(marker);
            });
        }
        this.markers = [];
    }

    fitToMarkers(padding = 20) {
        if (this.markers.length === 0) return;

        if (this.markers.length === 1) {
            // Single marker - center on it
            const marker = this.markers[0];
            this.map.setView(marker.getLatLng(), 15);
        } else {
            // Multiple markers - fit bounds
            const group = new L.featureGroup(this.markers);
            this.map.fitBounds(group.getBounds().pad(padding / 100));
        }
    }

    filterMarkersByStatus(statuses) {
        if (!Array.isArray(statuses)) {
            statuses = [statuses];
        }

        this.markers.forEach(marker => {
            const shouldShow = statuses.length === 0 || 
                             statuses.includes(marker.complaintData.status);

            if (this.markerClusterGroup) {
                if (shouldShow) {
                    if (!this.markerClusterGroup.hasLayer(marker)) {
                        this.markerClusterGroup.addLayer(marker);
                    }
                } else {
                    this.markerClusterGroup.removeLayer(marker);
                }
            } else {
                if (shouldShow) {
                    if (!this.map.hasLayer(marker)) {
                        marker.addTo(this.map);
                    }
                } else {
                    this.map.removeLayer(marker);
                }
            }
        });
    }

    setCenter(lat, lng, zoom = null) {
        if (zoom !== null) {
            this.map.setView([lat, lng], zoom);
        } else {
            this.map.panTo([lat, lng]);
        }
    }

    getCenter() {
        return this.map.getCenter();
    }

    getZoom() {
        return this.map.getZoom();
    }

    on(event, callback) {
        if (this.map) {
            this.map.on(event, callback);
        }
    }

    off(event, callback) {
        if (this.map) {
            this.map.off(event, callback);
        }
    }

    destroy() {
        if (this.map) {
            this.map.remove();
            this.map = null;
        }
        this.markers = [];
        this.markerClusterGroup = null;
    }

    // Static method to load complaints from API
    static async loadComplaints(apiUrl = 'api/klachten', mapInstance = null) {
        try {
            // Show loading state if map instance is provided
            if (mapInstance && mapInstance.showDataLoading) {
                mapInstance.showDataLoading();
            }

            const response = await fetch(apiUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            // Hide loading state if map instance is provided
            if (mapInstance && mapInstance.hideDataLoading) {
                mapInstance.hideDataLoading();
            }
            
            return data.complaints || data;
        } catch (error) {
            console.error('Failed to load complaints:', error);
            
            // Hide loading state on error
            if (mapInstance && mapInstance.hideDataLoading) {
                mapInstance.hideDataLoading();
            }
            
            throw error;
        }
    }
}

// Initialize map if container exists (for public pages)
function initializePublicMap() {
    const mapContainer = document.getElementById('map');
    if (mapContainer) {
        const map = new ComplaintMap('map', {
            center: [52.3676, 4.9041],
            zoom: 12,
            enableClustering: false, // Disable clustering for public map
            showPopups: true,
            responsive: true
        });

        // For now, just initialize empty map for public pages
        // In the future, you could load public complaints here
        console.log('Public map initialized');
        return map;
    }
    return null;
}

// Export for use in other modules
export default initializePublicMap;
export { ComplaintMap };

if (typeof module !== 'undefined' && module.exports) {
    module.exports = { default: initializePublicMap, ComplaintMap };
} else {
    window.ComplaintMap = ComplaintMap;
    window.initializePublicMap = initializePublicMap;
}