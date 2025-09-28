/**
 * Admin Map Page JavaScript
 * Initializes and manages the complaint map for admin users
 */

import { ComplaintMap } from './map.js';

class AdminMapPage {
    constructor() {
        this.map = null;
        this.complaints = [];
        this.currentFilters = {
            status: [],
            category: [],
            dateRange: null
        };
        
        this.initializeMap();
        this.bindEvents();
        this.loadComplaints();
    }

    initializeMap() {
        // Initialize the map with admin-specific options
        this.map = new ComplaintMap('admin-map', {
            center: [52.3676, 4.9041], // Default to Amsterdam
            zoom: 12,
            enableClustering: true,
            showPopups: true,
            responsive: true
        });

        console.log('Admin map initialized');
    }

    bindEvents() {
        // Status filter buttons
        const statusFilters = document.querySelectorAll('.status-filter');
        statusFilters.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleStatusFilter(button.dataset.status);
            });
        });

        // Category filter dropdown
        const categoryFilter = document.getElementById('category-filter');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', (e) => {
                this.setCategoryFilter(e.target.value);
            });
        }

        // Refresh button
        const refreshBtn = document.getElementById('refresh-map');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.refreshComplaints();
            });
        }

        // Fit to markers button
        const fitBtn = document.getElementById('fit-markers');
        if (fitBtn) {
            fitBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.map.fitToMarkers();
            });
        }

        // Clear filters button
        const clearBtn = document.getElementById('clear-filters');
        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.clearAllFilters();
            });
        }

        // Map click events
        this.map.on('popupopen', (e) => {
            this.onMarkerPopupOpen(e);
        });

        // Window resize handler
        window.addEventListener('resize', () => {
            setTimeout(() => {
                if (this.map && this.map.map) {
                    this.map.map.invalidateSize();
                }
            }, 100);
        });
    }

    async loadComplaints() {
        try {
            this.showLoadingState();
            
            const complaints = await ComplaintMap.loadComplaints('/admin/api/klachten');
            this.complaints = complaints;
            
            // Clear existing markers
            this.map.clearMarkers();
            
            // Add new markers
            this.map.addComplaints(complaints);
            
            this.hideLoadingState();
            this.updateStatistics();
            
            console.log(`Loaded ${complaints.length} complaints on map`);
            
        } catch (error) {
            console.error('Failed to load complaints:', error);
            this.showErrorState('Kon klachten niet laden. Probeer het opnieuw.');
        }
    }

    async refreshComplaints() {
        await this.loadComplaints();
        this.applyCurrentFilters();
    }

    toggleStatusFilter(status) {
        const button = document.querySelector(`[data-status="${status}"]`);
        if (!button) return;

        const isActive = button.classList.contains('active');
        
        if (isActive) {
            // Remove from filter
            button.classList.remove('active');
            this.currentFilters.status = this.currentFilters.status.filter(s => s !== status);
        } else {
            // Add to filter
            button.classList.add('active');
            this.currentFilters.status.push(status);
        }

        this.applyCurrentFilters();
        this.updateFilterDisplay();
    }

    setCategoryFilter(category) {
        if (category === '' || category === 'all') {
            this.currentFilters.category = [];
        } else {
            this.currentFilters.category = [category];
        }

        this.applyCurrentFilters();
        this.updateFilterDisplay();
    }

    applyCurrentFilters() {
        let filteredComplaints = [...this.complaints];

        // Apply status filter
        if (this.currentFilters.status.length > 0) {
            filteredComplaints = filteredComplaints.filter(complaint => 
                this.currentFilters.status.includes(complaint.status)
            );
        }

        // Apply category filter
        if (this.currentFilters.category.length > 0) {
            filteredComplaints = filteredComplaints.filter(complaint => 
                this.currentFilters.category.includes(complaint.categorie)
            );
        }

        // Clear map and add filtered complaints
        this.map.clearMarkers();
        this.map.addComplaints(filteredComplaints);

        this.updateStatistics(filteredComplaints);
    }

    clearAllFilters() {
        // Clear status filters
        this.currentFilters.status = [];
        document.querySelectorAll('.status-filter').forEach(btn => {
            btn.classList.remove('active');
        });

        // Clear category filter
        this.currentFilters.category = [];
        const categoryFilter = document.getElementById('category-filter');
        if (categoryFilter) {
            categoryFilter.value = '';
        }

        // Reapply (show all)
        this.applyCurrentFilters();
        this.updateFilterDisplay();
    }

    updateFilterDisplay() {
        const filterCount = this.currentFilters.status.length + this.currentFilters.category.length;
        const filterIndicator = document.getElementById('filter-indicator');
        
        if (filterIndicator) {
            if (filterCount > 0) {
                filterIndicator.textContent = `${filterCount} filter(s) actief`;
                filterIndicator.classList.remove('hidden');
            } else {
                filterIndicator.classList.add('hidden');
            }
        }
    }

    updateStatistics(complaints = null) {
        const data = complaints || this.complaints;
        
        const stats = {
            total: data.length,
            open: data.filter(c => c.status === 'open').length,
            in_behandeling: data.filter(c => c.status === 'in_behandeling').length,
            gesloten: data.filter(c => c.status === 'gesloten').length
        };

        // Update statistics display
        const totalElement = document.getElementById('stat-total');
        const openElement = document.getElementById('stat-open');
        const inBehandelingElement = document.getElementById('stat-in-behandeling');
        const geslotenElement = document.getElementById('stat-gesloten');

        if (totalElement) totalElement.textContent = stats.total;
        if (openElement) openElement.textContent = stats.open;
        if (inBehandelingElement) inBehandelingElement.textContent = stats.in_behandeling;
        if (geslotenElement) geslotenElement.textContent = stats.gesloten;
    }

    onMarkerPopupOpen(event) {
        const marker = event.popup._source;
        const complaint = marker.complaintData;
        
        if (complaint) {
            console.log('Opened popup for complaint:', complaint.id);
            
            // Track analytics if needed
            if (window.gtag) {
                gtag('event', 'map_popup_open', {
                    complaint_id: complaint.id,
                    complaint_status: complaint.status
                });
            }
        }
    }

    showLoadingState() {
        const mapContainer = document.getElementById('admin-map');
        if (!mapContainer) return;

        let loadingElement = mapContainer.querySelector('.map-loading');
        if (!loadingElement) {
            loadingElement = document.createElement('div');
            loadingElement.className = 'map-loading';
            loadingElement.innerHTML = `
                <div class="map-loading-spinner"></div>
                <p class="map-loading-text">Klachten laden...</p>
            `;
            mapContainer.appendChild(loadingElement);
        }
        loadingElement.style.display = 'flex';
    }

    hideLoadingState() {
        const mapContainer = document.getElementById('admin-map');
        if (!mapContainer) return;

        const loadingElement = mapContainer.querySelector('.map-loading');
        if (loadingElement) {
            loadingElement.style.display = 'none';
        }
    }

    showErrorState(message) {
        const mapContainer = document.getElementById('admin-map');
        if (!mapContainer) return;

        this.hideLoadingState();

        let errorElement = mapContainer.querySelector('.map-error');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'map-error';
            mapContainer.appendChild(errorElement);
        }

        errorElement.innerHTML = `
            <svg class="map-error-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <h3 class="map-error-title">Fout bij laden van kaart</h3>
            <p class="map-error-message">${message}</p>
            <button class="map-error-retry" onclick="window.adminMapPage.refreshComplaints()">
                Opnieuw proberen
            </button>
        `;

        errorElement.style.display = 'flex';
    }

    hideErrorState() {
        const mapContainer = document.getElementById('admin-map');
        if (!mapContainer) return;

        const errorElement = mapContainer.querySelector('.map-error');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
    }

    // Public method to update a complaint status from external sources
    updateComplaintStatus(complaintId, newStatus) {
        // Update in local data
        const complaint = this.complaints.find(c => c.id === complaintId);
        if (complaint) {
            complaint.status = newStatus;
        }

        // Update marker on map
        this.map.updateComplaintStatus(complaintId, newStatus);
        
        // Update statistics
        this.updateStatistics();
    }

    // Public method to remove a complaint from external sources
    removeComplaint(complaintId) {
        // Remove from local data
        this.complaints = this.complaints.filter(c => c.id !== complaintId);
        
        // Remove marker from map
        this.map.removeComplaint(complaintId);
        
        // Update statistics
        this.updateStatistics();
    }
}

// Initialize admin map
function initializeAdminMap() {
    if (document.getElementById('admin-map')) {
        window.adminMapPage = new AdminMapPage();
        return window.adminMapPage;
    }
    return null;
}

// Export for use in other modules
export default initializeAdminMap;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = AdminMapPage;
} else {
    window.AdminMapPage = AdminMapPage;
}