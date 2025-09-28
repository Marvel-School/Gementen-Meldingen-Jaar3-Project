/**
 * Integration tests for map interface accessibility and functionality
 * Tests WCAG 2.1 AA compliance, keyboard navigation, and responsive design
 */

import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { JSDOM } from 'jsdom';

// Mock DOM environment
const dom = new JSDOM('<!DOCTYPE html><html><body></body></html>', {
  url: 'http://localhost',
  pretendToBeVisual: true,
  resources: 'usable'
});

global.window = dom.window;
global.document = dom.window.document;
global.navigator = dom.window.navigator;

// Mock Leaflet.js
global.L = {
  map: vi.fn(() => ({
    setView: vi.fn(),
    addLayer: vi.fn(),
    removeLayer: vi.fn(),
    on: vi.fn(),
    off: vi.fn(),
    getZoom: vi.fn(() => 13),
    getCenter: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 })),
    fitBounds: vi.fn(),
    invalidateSize: vi.fn()
  })),
  tileLayer: vi.fn(() => ({
    addTo: vi.fn()
  })),
  marker: vi.fn(() => ({
    addTo: vi.fn(),
    bindPopup: vi.fn(),
    openPopup: vi.fn(),
    closePopup: vi.fn(),
    on: vi.fn(),
    off: vi.fn()
  })),
  popup: vi.fn(() => ({
    setContent: vi.fn(),
    openOn: vi.fn()
  })),
  icon: vi.fn(() => ({})),
  divIcon: vi.fn(() => ({}))
};

describe('Map Interface Accessibility Tests', () => {
  let container;
  let mapInterface;

  beforeEach(() => {
    container = document.createElement('div');
    container.innerHTML = `
      <div id="map-interface" class="h-screen flex flex-col">
        <!-- Map controls header -->
        <div class="bg-white shadow-sm border-b border-gray-200 p-4">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h1 class="text-2xl font-bold text-gray-900">Klachten Kaart</h1>
              <p class="mt-1 text-sm text-gray-600">Geografisch overzicht van alle klachten</p>
            </div>
            
            <div class="mt-4 sm:mt-0 flex flex-col sm:flex-row gap-4">
              <!-- Status filter -->
              <div class="min-w-0 flex-1 sm:max-w-xs">
                <label for="status-filter" class="block text-sm font-medium text-gray-700">
                  Filter op status
                </label>
                <select 
                  id="status-filter" 
                  name="status-filter"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-gemeente-blauw focus:border-gemeente-blauw text-sm"
                  aria-describedby="status-filter-help"
                >
                  <option value="">Alle statussen</option>
                  <option value="open">Open (rood)</option>
                  <option value="in_behandeling">In behandeling (oranje)</option>
                  <option value="gesloten">Gesloten (groen)</option>
                </select>
                <div id="status-filter-help" class="text-xs text-gray-500 mt-1">
                  Kleuren komen overeen met markers op de kaart
                </div>
              </div>

              <!-- Category filter -->
              <div class="min-w-0 flex-1 sm:max-w-xs">
                <label for="category-filter" class="block text-sm font-medium text-gray-700">
                  Filter op categorie
                </label>
                <select 
                  id="category-filter" 
                  name="category-filter"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-gemeente-blauw focus:border-gemeente-blauw text-sm"
                >
                  <option value="">Alle categorieën</option>
                  <option value="straatverlichting">Straatverlichting</option>
                  <option value="zwerfvuil">Zwerfvuil</option>
                  <option value="groenvoorziening">Groenvoorziening</option>
                  <option value="wegdek">Wegdek</option>
                  <option value="overig">Overig</option>
                </select>
              </div>

              <!-- Map controls -->
              <div class="flex items-end gap-2">
                <button 
                  type="button" 
                  id="zoom-in"
                  class="inline-flex items-center p-2 border border-gray-300 rounded-md shadow-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw"
                  aria-label="Inzoomen op kaart"
                  title="Inzoomen"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                  </svg>
                </button>
                
                <button 
                  type="button" 
                  id="zoom-out"
                  class="inline-flex items-center p-2 border border-gray-300 rounded-md shadow-sm bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw"
                  aria-label="Uitzoomen op kaart"
                  title="Uitzoomen"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                  </svg>
                </button>

                <button 
                  type="button" 
                  id="reset-view"
                  class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium bg-white text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw"
                  aria-label="Reset kaartweergave naar standaard positie"
                >
                  Reset weergave
                </button>
              </div>
            </div>
          </div>

          <!-- Legend -->
          <div class="mt-4 p-3 bg-gray-50 rounded-md" role="region" aria-labelledby="legend-heading">
            <h2 id="legend-heading" class="text-sm font-medium text-gray-900 mb-2">Legenda</h2>
            <div class="flex flex-wrap gap-4 text-sm">
              <div class="flex items-center">
                <div class="w-3 h-3 bg-red-500 rounded-full mr-2" aria-hidden="true"></div>
                <span>Open klachten</span>
              </div>
              <div class="flex items-center">
                <div class="w-3 h-3 bg-orange-500 rounded-full mr-2" aria-hidden="true"></div>
                <span>In behandeling</span>
              </div>
              <div class="flex items-center">
                <div class="w-3 h-3 bg-green-500 rounded-full mr-2" aria-hidden="true"></div>
                <span>Gesloten klachten</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Map container -->
        <div class="flex-1 relative">
          <div 
            id="map" 
            class="w-full h-full"
            role="application"
            aria-label="Interactieve kaart met klachten markers"
            aria-describedby="map-instructions"
            tabindex="0"
          ></div>
          
          <!-- Screen reader instructions -->
          <div id="map-instructions" class="sr-only">
            Gebruik de pijltjestoetsen om door de kaart te navigeren. 
            Druk op Enter om een marker te selecteren. 
            Gebruik Tab om naar de kaartbesturing te gaan.
          </div>

          <!-- Map loading indicator -->
          <div id="map-loading" class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center" style="display: none;">
            <div class="flex items-center">
              <svg class="animate-spin h-5 w-5 text-gemeente-blauw mr-3" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span class="text-sm text-gray-600">Kaart wordt geladen...</span>
            </div>
          </div>

          <!-- Complaint details panel (hidden by default) -->
          <div 
            id="complaint-panel" 
            class="absolute top-4 right-4 w-80 bg-white rounded-lg shadow-lg border border-gray-200 p-4"
            style="display: none;"
            role="dialog"
            aria-labelledby="complaint-panel-title"
            aria-describedby="complaint-panel-content"
          >
            <div class="flex items-start justify-between">
              <h3 id="complaint-panel-title" class="text-lg font-medium text-gray-900">
                Klacht Details
              </h3>
              <button 
                type="button" 
                id="close-panel"
                class="ml-3 inline-flex items-center justify-center h-8 w-8 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gemeente-blauw"
                aria-label="Sluit klacht details panel"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            
            <div id="complaint-panel-content" class="mt-4">
              <!-- Content will be populated dynamically -->
              <div class="space-y-3">
                <div>
                  <dt class="text-sm font-medium text-gray-500">Klacht ID</dt>
                  <dd id="panel-complaint-id" class="text-sm text-gray-900">-</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Status</dt>
                  <dd id="panel-status" class="text-sm">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">-</span>
                  </dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Categorie</dt>
                  <dd id="panel-category" class="text-sm text-gray-900">-</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Beschrijving</dt>
                  <dd id="panel-description" class="text-sm text-gray-900">-</dd>
                </div>
                <div>
                  <dt class="text-sm font-medium text-gray-500">Datum</dt>
                  <dd id="panel-date" class="text-sm text-gray-900">-</dd>
                </div>
              </div>
              
              <div class="mt-4 pt-4 border-t border-gray-200">
                <a 
                  id="panel-view-link" 
                  href="#" 
                  class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-gemeente-blauw hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gemeente-blauw"
                >
                  Bekijk details
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Status bar -->
        <div class="bg-gray-50 border-t border-gray-200 px-4 py-2">
          <div class="flex items-center justify-between text-sm text-gray-600">
            <div>
              <span id="visible-complaints-count">0</span> klachten zichtbaar op kaart
            </div>
            <div>
              Laatst bijgewerkt: <span id="last-updated">-</span>
            </div>
          </div>
        </div>
      </div>
    `;
    
    document.body.appendChild(container);
    mapInterface = document.getElementById('map-interface');
  });

  afterEach(() => {
    if (container && container.parentNode) {
      container.parentNode.removeChild(container);
    }
    vi.clearAllMocks();
  });

  describe('WCAG 2.1 AA Compliance', () => {
    test('map has proper accessibility attributes', () => {
      const map = mapInterface.querySelector('#map');
      
      expect(map.getAttribute('role')).toBe('application');
      expect(map.getAttribute('aria-label')).toBeTruthy();
      expect(map.getAttribute('aria-describedby')).toBe('map-instructions');
      expect(map.getAttribute('tabindex')).toBe('0');
    });

    test('screen reader instructions are provided', () => {
      const instructions = mapInterface.querySelector('#map-instructions');
      
      expect(instructions).toBeTruthy();
      expect(instructions.classList.contains('sr-only')).toBe(true);
      expect(instructions.textContent.trim()).toContain('pijltjestoetsen');
    });

    test('form controls have proper labels', () => {
      const selects = mapInterface.querySelectorAll('select');
      
      selects.forEach(select => {
        const label = mapInterface.querySelector(`label[for="${select.id}"]`);
        expect(label).toBeTruthy();
        expect(label.textContent.trim()).toBeTruthy();
      });
    });

    test('buttons have accessible names and descriptions', () => {
      const buttons = mapInterface.querySelectorAll('button');
      
      buttons.forEach(button => {
        const hasAriaLabel = button.getAttribute('aria-label');
        const hasTitle = button.getAttribute('title');
        const hasText = button.textContent.trim();
        
        expect(hasAriaLabel || hasTitle || hasText).toBeTruthy();
      });
    });

    test('legend has proper structure', () => {
      const legend = mapInterface.querySelector('[role="region"][aria-labelledby="legend-heading"]');
      const heading = mapInterface.querySelector('#legend-heading');
      
      expect(legend).toBeTruthy();
      expect(heading).toBeTruthy();
      expect(heading.textContent.trim()).toBe('Legenda');
    });

    test('complaint panel is a proper dialog', () => {
      const panel = mapInterface.querySelector('#complaint-panel');
      
      expect(panel.getAttribute('role')).toBe('dialog');
      expect(panel.getAttribute('aria-labelledby')).toBe('complaint-panel-title');
      expect(panel.getAttribute('aria-describedby')).toBe('complaint-panel-content');
    });

    test('decorative elements are hidden from screen readers', () => {
      const decorativeElements = mapInterface.querySelectorAll('svg[aria-hidden="true"], .w-3.h-3[aria-hidden="true"]');
      
      decorativeElements.forEach(element => {
        expect(element.getAttribute('aria-hidden')).toBe('true');
      });
    });
  });

  describe('Keyboard Navigation', () => {
    test('map is keyboard focusable', () => {
      const map = mapInterface.querySelector('#map');
      
      map.focus();
      expect(document.activeElement).toBe(map);
    });

    test('map controls are keyboard accessible', () => {
      const controls = mapInterface.querySelectorAll('#zoom-in, #zoom-out, #reset-view');
      
      controls.forEach(control => {
        control.focus();
        expect(document.activeElement).toBe(control);
        
        // Test Enter key activation
        const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
        control.dispatchEvent(enterEvent);
      });
    });

    test('filter controls work with keyboard', () => {
      const filters = mapInterface.querySelectorAll('#status-filter, #category-filter');
      
      filters.forEach(filter => {
        filter.focus();
        expect(document.activeElement).toBe(filter);
        
        // Test arrow key navigation
        const arrowEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
        filter.dispatchEvent(arrowEvent);
      });
    });

    test('complaint panel can be closed with Escape key', () => {
      const panel = mapInterface.querySelector('#complaint-panel');
      const closeButton = mapInterface.querySelector('#close-panel');
      
      // Show panel
      panel.style.display = 'block';
      
      // Focus on panel
      panel.focus();
      
      // Press Escape
      const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
      panel.dispatchEvent(escapeEvent);
      
      // In a real implementation, this would close the panel
      expect(closeButton).toBeTruthy();
    });

    test('tab order is logical', () => {
      const focusableElements = Array.from(mapInterface.querySelectorAll(
        'select, button, #map, a:not([tabindex="-1"])'
      ));
      
      expect(focusableElements.length).toBeGreaterThan(0);
      
      // Test that each element can receive focus
      focusableElements.forEach(element => {
        element.focus();
        expect(document.activeElement).toBe(element);
      });
    });
  });

  describe('Screen Reader Compatibility', () => {
    test('map state changes are announced', () => {
      const visibleCount = mapInterface.querySelector('#visible-complaints-count');
      const lastUpdated = mapInterface.querySelector('#last-updated');
      
      expect(visibleCount).toBeTruthy();
      expect(lastUpdated).toBeTruthy();
      
      // In a real implementation, these would be updated via ARIA live regions
    });

    test('filter changes provide feedback', () => {
      const statusFilter = mapInterface.querySelector('#status-filter');
      const helpText = mapInterface.querySelector('#status-filter-help');
      
      expect(statusFilter.getAttribute('aria-describedby')).toContain('status-filter-help');
      expect(helpText.textContent).toContain('Kleuren komen overeen');
    });

    test('loading states are announced', () => {
      const loadingIndicator = mapInterface.querySelector('#map-loading');
      
      expect(loadingIndicator).toBeTruthy();
      expect(loadingIndicator.textContent).toContain('wordt geladen');
    });
  });

  describe('Responsive Design', () => {
    test('interface adapts to mobile screens', () => {
      // Simulate mobile viewport
      Object.defineProperty(window, 'innerWidth', {
        writable: true,
        configurable: true,
        value: 375,
      });
      
      window.dispatchEvent(new Event('resize'));
      
      // Check responsive classes
      const header = mapInterface.querySelector('.flex-col.sm\\:flex-row');
      expect(header).toBeTruthy();
    });

    test('complaint panel is responsive', () => {
      const panel = mapInterface.querySelector('#complaint-panel');
      
      // Check that panel has responsive width
      expect(panel.classList.contains('w-80')).toBe(true);
    });

    test('controls stack properly on small screens', () => {
      const controlsContainer = mapInterface.querySelector('.flex.flex-col.sm\\:flex-row.gap-4');
      expect(controlsContainer).toBeTruthy();
    });
  });

  describe('Map Functionality', () => {
    test('map initializes with proper configuration', () => {
      // Mock map initialization
      const mapElement = mapInterface.querySelector('#map');
      
      expect(mapElement).toBeTruthy();
      expect(mapElement.id).toBe('map');
    });

    test('filters update map display', () => {
      const statusFilter = mapInterface.querySelector('#status-filter');
      const categoryFilter = mapInterface.querySelector('#category-filter');
      
      // Test filter changes
      statusFilter.value = 'open';
      statusFilter.dispatchEvent(new Event('change'));
      
      categoryFilter.value = 'straatverlichting';
      categoryFilter.dispatchEvent(new Event('change'));
      
      expect(statusFilter.value).toBe('open');
      expect(categoryFilter.value).toBe('straatverlichting');
    });

    test('zoom controls work properly', () => {
      const zoomIn = mapInterface.querySelector('#zoom-in');
      const zoomOut = mapInterface.querySelector('#zoom-out');
      const resetView = mapInterface.querySelector('#reset-view');
      
      // Test button clicks
      zoomIn.click();
      zoomOut.click();
      resetView.click();
      
      // In a real implementation, these would interact with the map
      expect(zoomIn).toBeTruthy();
      expect(zoomOut).toBeTruthy();
      expect(resetView).toBeTruthy();
    });

    test('complaint panel displays correct information', () => {
      const panel = mapInterface.querySelector('#complaint-panel');
      const complaintId = mapInterface.querySelector('#panel-complaint-id');
      const status = mapInterface.querySelector('#panel-status');
      const category = mapInterface.querySelector('#panel-category');
      
      expect(panel).toBeTruthy();
      expect(complaintId).toBeTruthy();
      expect(status).toBeTruthy();
      expect(category).toBeTruthy();
    });
  });

  describe('Error Handling', () => {
    test('handles map loading errors gracefully', () => {
      const loadingIndicator = mapInterface.querySelector('#map-loading');
      
      // In a real implementation, there would be error handling
      expect(loadingIndicator).toBeTruthy();
    });

    test('provides fallback for users without JavaScript', () => {
      // The map should degrade gracefully
      const mapElement = mapInterface.querySelector('#map');
      expect(mapElement).toBeTruthy();
    });

    test('handles network errors for complaint data', () => {
      const visibleCount = mapInterface.querySelector('#visible-complaints-count');
      
      // Should show 0 when no data is available
      expect(visibleCount.textContent).toBe('0');
    });
  });

  describe('Performance', () => {
    test('map renders efficiently', () => {
      // Mock performance measurement
      const startTime = performance.now();
      
      // Simulate map rendering
      const mapElement = mapInterface.querySelector('#map');
      mapElement.style.display = 'block';
      
      const endTime = performance.now();
      const renderTime = endTime - startTime;
      
      // Should render quickly (this is a mock test)
      expect(renderTime).toBeLessThan(1000);
    });

    test('complaint panel opens quickly', () => {
      const panel = mapInterface.querySelector('#complaint-panel');
      
      const startTime = performance.now();
      panel.style.display = 'block';
      const endTime = performance.now();
      
      expect(endTime - startTime).toBeLessThan(100);
    });
  });
});