import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { MapSkeleton, MapLoadingManager } from '../../../../resources/js/components/compound/map-skeleton.js';

// Mock DOM environment
const { JSDOM } = require('jsdom');
const dom = new JSDOM('<!DOCTYPE html><html><body></body></html>');
global.document = dom.window.document;
global.window = dom.window;

describe('MapSkeleton', () => {
    let container;
    
    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    describe('Map Container', () => {
        test('creates map container skeleton with default options', () => {
            const mapContainer = MapSkeleton.mapContainer();
            
            expect(mapContainer.tagName).toBe('DIV');
            expect(mapContainer.classList.contains('relative')).toBe(true);
            expect(mapContainer.classList.contains('bg-muted')).toBe(true);
            expect(mapContainer.classList.contains('rounded-lg')).toBe(true);
            expect(mapContainer.style.height).toBe('400px');
        });
        
        test('includes controls when specified', () => {
            const mapContainer = MapSkeleton.mapContainer({ showControls: true });
            const controls = mapContainer.querySelector('.absolute.top-4.left-4');
            
            expect(controls).toBeTruthy();
        });
        
        test('includes legend when specified', () => {
            const mapContainer = MapSkeleton.mapContainer({ showLegend: true });
            const legend = mapContainer.querySelector('.absolute.bottom-4.right-4');
            
            expect(legend).toBeTruthy();
        });
        
        test('excludes controls when not specified', () => {
            const mapContainer = MapSkeleton.mapContainer({ showControls: false });
            const controls = mapContainer.querySelector('.absolute.top-4.left-4');
            
            expect(controls).toBeFalsy();
        });
        
        test('applies custom height', () => {
            const mapContainer = MapSkeleton.mapContainer({ height: '600px' });
            
            expect(mapContainer.style.height).toBe('600px');
        });
    });
    
    describe('Map Controls', () => {
        test('creates controls skeleton with search and filters', () => {
            const controls = MapSkeleton.mapControls();
            
            expect(controls.tagName).toBe('DIV');
            expect(controls.classList.contains('bg-background/80')).toBe(true);
            expect(controls.classList.contains('backdrop-blur-sm')).toBe(true);
            expect(controls.classList.contains('rounded-lg')).toBe(true);
        });
        
        test('includes search when specified', () => {
            const controls = MapSkeleton.mapControls({ showSearch: true });
            
            // Should have search input skeleton
            const searchInput = controls.querySelector('[style*="width: 200px"]');
            expect(searchInput).toBeTruthy();
        });
        
        test('includes filters when specified', () => {
            const controls = MapSkeleton.mapControls({ showFilters: true });
            
            // Should have filter buttons
            const filterButtons = controls.querySelectorAll('[style*="width: 80px"]');
            expect(filterButtons.length).toBe(3);
        });
        
        test('excludes search when not specified', () => {
            const controls = MapSkeleton.mapControls({ showSearch: false });
            
            const searchInput = controls.querySelector('[style*="width: 200px"]');
            expect(searchInput).toBeFalsy();
        });
    });
    
    describe('Map Legend', () => {
        test('creates legend skeleton with default items', () => {
            const legend = MapSkeleton.mapLegend();
            
            expect(legend.tagName).toBe('DIV');
            expect(legend.classList.contains('bg-background/80')).toBe(true);
            expect(legend.classList.contains('rounded-lg')).toBe(true);
            
            // Should have 4 legend items by default
            const items = legend.querySelectorAll('.flex.items-center.space-x-2');
            expect(items.length).toBe(4);
        });
        
        test('creates custom number of legend items', () => {
            const legend = MapSkeleton.mapLegend({ items: 6 });
            
            const items = legend.querySelectorAll('.flex.items-center.space-x-2');
            expect(items.length).toBe(6);
        });
        
        test('each legend item has color indicator and label', () => {
            const legend = MapSkeleton.mapLegend({ items: 2 });
            const items = legend.querySelectorAll('.flex.items-center.space-x-2');
            
            items.forEach(item => {
                const colorIndicator = item.querySelector('[style*="width: 16px"]');
                const label = item.querySelector('[style*="height: 12px"]');
                
                expect(colorIndicator).toBeTruthy();
                expect(label).toBeTruthy();
            });
        });
    });
    
    describe('Complaint Marker', () => {
        test('creates marker with default size', () => {
            const marker = MapSkeleton.complaintMarker();
            
            expect(marker.tagName).toBe('DIV');
            expect(marker.classList.contains('bg-primary/20')).toBe(true);
            expect(marker.classList.contains('border-2')).toBe(true);
            expect(marker.classList.contains('rounded-full')).toBe(true);
            expect(marker.style.width).toBe('12px');
            expect(marker.style.height).toBe('12px');
        });
        
        test('creates marker with custom size', () => {
            const smallMarker = MapSkeleton.complaintMarker({ size: 'sm' });
            const largeMarker = MapSkeleton.complaintMarker({ size: 'lg' });
            
            expect(smallMarker.style.width).toBe('8px');
            expect(smallMarker.style.height).toBe('8px');
            
            expect(largeMarker.style.width).toBe('16px');
            expect(largeMarker.style.height).toBe('16px');
        });
    });
    
    describe('Complaint Popup', () => {
        test('creates popup with all sections', () => {
            const popup = MapSkeleton.complaintPopup();
            
            expect(popup.tagName).toBe('DIV');
            expect(popup.classList.contains('bg-background')).toBe(true);
            expect(popup.classList.contains('rounded-lg')).toBe(true);
            expect(popup.classList.contains('shadow-lg')).toBe(true);
            expect(popup.classList.contains('w-64')).toBe(true);
        });
        
        test('includes image when specified', () => {
            const popup = MapSkeleton.complaintPopup({ showImage: true });
            const image = popup.querySelector('.h-32');
            
            expect(image).toBeTruthy();
        });
        
        test('excludes image when not specified', () => {
            const popup = MapSkeleton.complaintPopup({ showImage: false });
            const image = popup.querySelector('.h-32');
            
            expect(image).toBeFalsy();
        });
        
        test('includes details when specified', () => {
            const popup = MapSkeleton.complaintPopup({ showDetails: true });
            const details = popup.querySelector('.space-y-2');
            
            expect(details).toBeTruthy();
        });
    });
    
    describe('Loading Overlay', () => {
        test('creates overlay with spinner and message', () => {
            const overlay = MapSkeleton.loadingOverlay();
            
            expect(overlay.tagName).toBe('DIV');
            expect(overlay.classList.contains('absolute')).toBe(true);
            expect(overlay.classList.contains('inset-0')).toBe(true);
            expect(overlay.classList.contains('bg-background/80')).toBe(true);
            expect(overlay.classList.contains('backdrop-blur-sm')).toBe(true);
        });
        
        test('includes spinner when specified', () => {
            const overlay = MapSkeleton.loadingOverlay({ showSpinner: true });
            const spinner = overlay.querySelector('.animate-spin');
            
            expect(spinner).toBeTruthy();
        });
        
        test('excludes spinner when not specified', () => {
            const overlay = MapSkeleton.loadingOverlay({ showSpinner: false });
            const spinner = overlay.querySelector('.animate-spin');
            
            expect(spinner).toBeFalsy();
        });
        
        test('displays custom message', () => {
            const customMessage = 'Loading custom data...';
            const overlay = MapSkeleton.loadingOverlay({ message: customMessage });
            const messageElement = overlay.querySelector('p');
            
            expect(messageElement.textContent).toBe(customMessage);
        });
    });
});

describe('MapLoadingManager', () => {
    let container;
    let manager;
    
    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
        manager = new MapLoadingManager(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    describe('Basic Functionality', () => {
        test('initializes with empty state', () => {
            expect(manager.getActiveKeys()).toEqual([]);
            expect(manager.isActive('map')).toBe(false);
        });
        
        test('shows map loading skeleton', () => {
            manager.showMapLoading();
            
            expect(manager.isActive('map')).toBe(true);
            expect(container.children.length).toBe(1);
            expect(container.firstChild.classList.contains('relative')).toBe(true);
        });
        
        test('shows controls loading skeleton', () => {
            manager.showControlsLoading();
            
            expect(manager.isActive('controls')).toBe(true);
            expect(container.children.length).toBe(1);
            expect(container.firstChild.classList.contains('bg-background/80')).toBe(true);
        });
        
        test('shows loading overlay', () => {
            manager.showLoadingOverlay();
            
            expect(manager.isActive('overlay')).toBe(true);
            expect(container.children.length).toBe(1);
            expect(container.firstChild.classList.contains('absolute')).toBe(true);
        });
    });
    
    describe('State Management', () => {
        test('tracks active skeletons', () => {
            manager.showMapLoading();
            manager.showControlsLoading();
            
            const activeKeys = manager.getActiveKeys();
            expect(activeKeys).toContain('map');
            expect(activeKeys).toContain('controls');
            expect(activeKeys.length).toBe(2);
        });
        
        test('replaces existing skeleton with same key', () => {
            manager.showMapLoading();
            const firstChild = container.firstChild;
            
            manager.showMapLoading({ height: '600px' });
            const secondChild = container.firstChild;
            
            expect(container.children.length).toBe(1);
            expect(firstChild).not.toBe(secondChild);
            expect(secondChild.style.height).toBe('600px');
        });
        
        test('hides specific skeleton', () => {
            manager.showMapLoading();
            manager.showControlsLoading();
            
            manager.hideSkeleton('map');
            
            expect(manager.isActive('map')).toBe(false);
            expect(manager.isActive('controls')).toBe(true);
            expect(container.children.length).toBe(1);
        });
        
        test('hides all skeletons', () => {
            manager.showMapLoading();
            manager.showControlsLoading();
            manager.showLoadingOverlay();
            
            manager.hideAll();
            
            expect(manager.getActiveKeys()).toEqual([]);
            expect(container.children.length).toBe(0);
        });
    });
    
    describe('Method Chaining', () => {
        test('supports method chaining for show methods', () => {
            const result = manager
                .showMapLoading()
                .showControlsLoading()
                .showLoadingOverlay();
            
            expect(result).toBe(manager);
            expect(manager.getActiveKeys().length).toBe(3);
        });
        
        test('supports method chaining for hide methods', () => {
            manager.showMapLoading().showControlsLoading();
            
            const result = manager
                .hideSkeleton('map')
                .hideAll();
            
            expect(result).toBe(manager);
            expect(manager.getActiveKeys()).toEqual([]);
        });
    });
    
    describe('Error Handling', () => {
        test('handles hiding non-existent skeleton gracefully', () => {
            expect(() => {
                manager.hideSkeleton('nonexistent');
            }).not.toThrow();
            
            expect(manager.getActiveKeys()).toEqual([]);
        });
        
        test('handles multiple hide calls gracefully', () => {
            manager.showMapLoading();
            
            manager.hideSkeleton('map');
            manager.hideSkeleton('map'); // Second call should not throw
            
            expect(manager.isActive('map')).toBe(false);
        });
    });
    
    describe('Performance', () => {
        test('handles rapid show/hide operations efficiently', () => {
            const startTime = performance.now();
            
            // Rapid operations
            for (let i = 0; i < 50; i++) {
                manager.showMapLoading();
                manager.hideSkeleton('map');
            }
            
            const endTime = performance.now();
            const duration = endTime - startTime;
            
            // Should complete within reasonable time
            expect(duration).toBeLessThan(100); // 100ms threshold
            expect(manager.getActiveKeys()).toEqual([]);
        });
        
        test('manages memory efficiently with multiple skeletons', () => {
            // Show many different skeletons
            for (let i = 0; i < 20; i++) {
                manager.showSkeleton(`skeleton-${i}`, document.createElement('div'));
            }
            
            expect(manager.getActiveKeys().length).toBe(20);
            
            // Hide all
            manager.hideAll();
            
            expect(manager.getActiveKeys().length).toBe(0);
            expect(container.children.length).toBe(0);
        });
    });
});