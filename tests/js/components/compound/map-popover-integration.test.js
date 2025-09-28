/**
 * Unit tests for Map Popover Integration
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { MapPopoverIntegration } from '../../../../resources/js/components/compound/map-popover-integration.js';

// Mock Leaflet
const mockLeaflet = {
    divIcon: vi.fn(() => ({ className: 'mock-icon' })),
    DomUtil: {
        create: vi.fn((tag, className) => {
            const el = document.createElement(tag);
            if (className) el.className = className;
            return el;
        })
    }
};

global.L = mockLeaflet;

// Mock fetch
global.fetch = vi.fn();

describe('MapPopoverIntegration', () => {
    let mockMap;
    let integration;
    let container;

    beforeEach(() => {
        // Create mock map instance
        mockMap = {
            map: {
                latLngToContainerPoint: vi.fn(() => ({ x: 100, y: 100 }))
            },
            markers: [],
            statusLabels: {
                'open': 'Open',
                'in_behandeling': 'In behandeling',
                'gesloten': 'Gesloten'
            },
            statusColors: {
                'open': '#ef4444',
                'in_behandeling': '#f59e0b',
                'gesloten': '#10b981'
            },
            formatCategory: vi.fn(cat => cat),
            createPopupContent: vi.fn(),
            addComplaint: vi.fn()
        };

        // Create container
        container = document.createElement('div');
        document.body.appendChild(container);

        integration = new MapPopoverIntegration(mockMap);
    });

    afterEach(() => {
        if (container && container.parentNode) {
            document.body.removeChild(container);
        }
        if (integration) {
            integration.destroy();
        }
        vi.clearAllMocks();
    });

    describe('Initialization', () => {
        it('should initialize with map instance', () => {
            expect(integration.map).toBe(mockMap);
            expect(integration.options.usePopover).toBe(true);
            expect(integration.options.useSheet).toBe(true);
        });

        it('should create sheet container', () => {
            const sheetContainer = document.getElementById('complaint-detail-sheet');
            expect(sheetContainer).toBeTruthy();
        });

        it('should override map methods', () => {
            // The methods should be overridden on the map instance
            expect(typeof integration.map.createPopupContent).toBe('function');
            expect(typeof integration.map.addComplaint).toBe('function');
        });
    });

    describe('Popover Content Creation', () => {
        it('should create popover content for complaint', () => {
            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Test beschrijving',
                created_at: '2024-01-15T10:00:00Z',
                adres: 'Test straat 1'
            };

            const content = integration.createPopoverContent(complaint);

            expect(content).toContain('Klacht #123');
            expect(content).toContain('Test beschrijving');
            expect(content).toContain('Test straat 1');
            expect(content).toContain('Open');
        });

        it('should truncate long descriptions', () => {
            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'A'.repeat(150),
                created_at: '2024-01-15T10:00:00Z'
            };

            const content = integration.createPopoverContent(complaint);

            expect(content).toContain('...');
            expect(content.indexOf('A'.repeat(150))).toBe(-1);
        });

        it('should handle missing address', () => {
            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Test beschrijving',
                created_at: '2024-01-15T10:00:00Z'
            };

            const content = integration.createPopoverContent(complaint);

            expect(content).not.toContain('Adres:');
        });
    });

    describe('Marker Enhancement', () => {
        it('should enhance marker with popover functionality', () => {
            const mockMarker = {
                unbindPopup: vi.fn(),
                on: vi.fn(),
                getLatLng: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 }))
            };

            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Test beschrijving',
                created_at: '2024-01-15T10:00:00Z'
            };

            integration.enhanceMarkerWithPopover(mockMarker, complaint);

            expect(mockMarker.unbindPopup).toHaveBeenCalled();
            expect(mockMarker.on).toHaveBeenCalledWith('click', expect.any(Function));
            expect(mockMarker.on).toHaveBeenCalledWith('mouseover', expect.any(Function));
            expect(mockMarker.on).toHaveBeenCalledWith('mouseout', expect.any(Function));
            expect(mockMarker._complaint).toBe(complaint);
        });
    });

    describe('Popover Display', () => {
        it('should show popover for marker', async () => {
            const mockMarker = {
                _complaint: {
                    id: 123,
                    status: 'open',
                    categorie: 'straatverlichting',
                    beschrijving: 'Test beschrijving',
                    created_at: '2024-01-15T10:00:00Z'
                },
                getLatLng: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 }))
            };

            const mockEvent = {};

            integration.showPopoverForMarker(mockMarker, mockEvent);

            expect(integration.activePopover).toBeTruthy();
            expect(integration.activePopover.marker).toBe(mockMarker);
        });

        it('should close existing popover before showing new one', async () => {
            const mockMarker1 = {
                _complaint: { id: 123, status: 'open', categorie: 'test', beschrijving: 'test', created_at: '2024-01-15T10:00:00Z' },
                getLatLng: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 }))
            };

            const mockMarker2 = {
                _complaint: { id: 124, status: 'open', categorie: 'test', beschrijving: 'test', created_at: '2024-01-15T10:00:00Z' },
                getLatLng: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 }))
            };

            integration.showPopoverForMarker(mockMarker1, {});
            const firstPopover = integration.activePopover;

            integration.showPopoverForMarker(mockMarker2, {});

            expect(integration.activePopover.marker).toBe(mockMarker2);
            expect(integration.activePopover).not.toBe(firstPopover);
        });
    });

    describe('Sheet Content', () => {
        it('should create detailed sheet content', () => {
            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Detailed test beschrijving',
                created_at: '2024-01-15T10:00:00Z',
                adres: 'Test straat 1',
                latitude: 52.3676,
                longitude: 4.9041,
                contactpersoon: 'John Doe',
                email: 'john@example.com',
                telefoon: '0612345678'
            };

            const content = integration.createSheetContent(complaint);

            // The ID is set in the title separately, so just check other content
            expect(content).toContain('Open'); // Status should be present
            expect(content).toContain('Detailed test beschrijving');
            expect(content).toContain('Test straat 1');
            expect(content).toContain('John Doe');
            expect(content).toContain('john@example.com');
            expect(content).toContain('0612345678');
            expect(content).toContain('52.367600, 4.904100');
        });

        it('should handle complaint with photos', () => {
            const complaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Test beschrijving',
                created_at: '2024-01-15T10:00:00Z',
                fotos: [
                    { url: '/photo1.jpg' },
                    { url: '/photo2.jpg' }
                ]
            };

            const content = integration.createSheetContent(complaint);

            expect(content).toContain('Foto\'s');
            expect(content).toContain('/photo1.jpg');
            expect(content).toContain('/photo2.jpg');
        });
    });

    describe('API Integration', () => {
        it('should load complaint details from API', async () => {
            const mockComplaint = {
                id: 123,
                status: 'open',
                categorie: 'straatverlichting',
                beschrijving: 'Test beschrijving',
                created_at: '2024-01-15T10:00:00Z'
            };

            fetch.mockResolvedValueOnce({
                ok: true,
                json: async () => mockComplaint
            });

            const result = await integration.loadComplaintDetails(123);

            expect(fetch).toHaveBeenCalledWith('/api/klachten/123', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            expect(result).toEqual(mockComplaint);
        });

        it('should handle API errors', async () => {
            fetch.mockResolvedValueOnce({
                ok: false,
                status: 404
            });

            await expect(integration.loadComplaintDetails(123)).rejects.toThrow('HTTP error! status: 404');
        });
    });

    describe('Context Detection', () => {
        it('should detect admin context from URL', () => {
            // Mock window.location
            Object.defineProperty(window, 'location', {
                value: { pathname: '/admin/dashboard' },
                writable: true
            });

            expect(integration.isAdminContext()).toBe(true);
        });

        it('should detect admin context from body class', () => {
            document.body.classList.add('admin-context');

            expect(integration.isAdminContext()).toBe(true);

            document.body.classList.remove('admin-context');
        });

        it('should return false for non-admin context', () => {
            Object.defineProperty(window, 'location', {
                value: { pathname: '/public' },
                writable: true
            });

            expect(integration.isAdminContext()).toBe(false);
        });
    });

    describe('Error Handling', () => {
        it('should show error in sheet when loading fails', () => {
            integration.sheetInstance = {
                updateContent: vi.fn(),
                open: vi.fn(),
                destroy: vi.fn()
            };

            integration.showErrorInSheet('Test error message');

            expect(integration.sheetInstance.updateContent).toHaveBeenCalled();
            expect(integration.sheetInstance.open).toHaveBeenCalled();

            const updateCall = integration.sheetInstance.updateContent.mock.calls[0][0];
            expect(updateCall).toContain('Test error message');
        });
    });

    describe('Cleanup', () => {
        it('should clean up resources on destroy', () => {
            // Set up some state
            integration.activePopover = {
                element: document.createElement('div'),
                instance: { close: vi.fn() }
            };

            integration.sheetInstance = {
                destroy: vi.fn()
            };

            document.body.appendChild(integration.activePopover.element);

            integration.destroy();

            expect(integration.sheetInstance.destroy).toHaveBeenCalled();
        });
    });
});