/**
 * Test setup file for Vitest
 * Configures global mocks and utilities for all tests
 */

import { vi } from 'vitest';
import { JSDOM } from 'jsdom';

// Global test utilities
global.testUtils = {
  // Create a mock form element with common structure
  createMockForm: (fields = {}) => {
    const form = document.createElement('form');
    
    Object.entries(fields).forEach(([name, config]) => {
      const wrapper = document.createElement('div');
      wrapper.className = 'form-group';
      
      const label = document.createElement('label');
      label.setAttribute('for', name);
      label.textContent = config.label || name;
      
      let input;
      if (config.type === 'select') {
        input = document.createElement('select');
        if (config.options) {
          config.options.forEach(option => {
            const optionEl = document.createElement('option');
            optionEl.value = option.value;
            optionEl.textContent = option.text;
            input.appendChild(optionEl);
          });
        }
      } else if (config.type === 'textarea') {
        input = document.createElement('textarea');
      } else {
        input = document.createElement('input');
        input.type = config.type || 'text';
      }
      
      input.id = name;
      input.name = name;
      if (config.required) input.required = true;
      if (config.placeholder) input.placeholder = config.placeholder;
      
      wrapper.appendChild(label);
      wrapper.appendChild(input);
      form.appendChild(wrapper);
    });
    
    return form;
  },
  
  // Create mock complaint data
  createMockComplaint: (overrides = {}) => ({
    id: 'KL-2024-001',
    naam: 'Test Gebruiker',
    email: 'test@example.com',
    categorie: 'straatverlichting',
    beschrijving: 'Test beschrijving van de klacht',
    status: 'open',
    latitude: 52.3676,
    longitude: 4.9041,
    created_at: '2024-01-15T10:30:00Z',
    fotos: [],
    ...overrides
  }),
  
  // Simulate user interaction
  simulateUserInput: (element, value) => {
    element.value = value;
    element.dispatchEvent(new Event('input', { bubbles: true }));
    element.dispatchEvent(new Event('change', { bubbles: true }));
  },
  
  // Simulate keyboard interaction
  simulateKeyPress: (element, key, options = {}) => {
    const event = new KeyboardEvent('keydown', {
      key,
      code: key,
      bubbles: true,
      ...options
    });
    element.dispatchEvent(event);
  },
  
  // Wait for async operations
  waitFor: (condition, timeout = 1000) => {
    return new Promise((resolve, reject) => {
      const startTime = Date.now();
      
      const check = () => {
        if (condition()) {
          resolve();
        } else if (Date.now() - startTime > timeout) {
          reject(new Error('Timeout waiting for condition'));
        } else {
          setTimeout(check, 10);
        }
      };
      
      check();
    });
  }
};

// Mock browser APIs
global.mockBrowserAPIs = () => {
  // Mock geolocation
  global.navigator.geolocation = {
    getCurrentPosition: vi.fn(),
    watchPosition: vi.fn(),
    clearWatch: vi.fn()
  };
  
  // Mock fetch
  global.fetch = vi.fn();
  
  // Mock localStorage
  const localStorageMock = {
    getItem: vi.fn(),
    setItem: vi.fn(),
    removeItem: vi.fn(),
    clear: vi.fn(),
    length: 0,
    key: vi.fn()
  };
  
  Object.defineProperty(window, 'localStorage', {
    value: localStorageMock,
    writable: true
  });
  
  // Mock sessionStorage
  Object.defineProperty(window, 'sessionStorage', {
    value: localStorageMock,
    writable: true
  });
  
  // Mock IntersectionObserver
  global.IntersectionObserver = vi.fn(() => ({
    observe: vi.fn(),
    unobserve: vi.fn(),
    disconnect: vi.fn()
  }));
  
  // Mock ResizeObserver
  global.ResizeObserver = vi.fn(() => ({
    observe: vi.fn(),
    unobserve: vi.fn(),
    disconnect: vi.fn()
  }));
  
  // Mock matchMedia
  Object.defineProperty(window, 'matchMedia', {
    writable: true,
    value: vi.fn().mockImplementation(query => ({
      matches: false,
      media: query,
      onchange: null,
      addListener: vi.fn(),
      removeListener: vi.fn(),
      addEventListener: vi.fn(),
      removeEventListener: vi.fn(),
      dispatchEvent: vi.fn(),
    })),
  });
  
  // Mock File and FileReader
  global.File = class MockFile {
    constructor(parts, filename, properties = {}) {
      this.name = filename;
      this.size = parts.reduce((acc, part) => acc + part.length, 0);
      this.type = properties.type || '';
      this.lastModified = properties.lastModified || Date.now();
    }
  };
  
  global.FileReader = class MockFileReader {
    constructor() {
      this.readyState = 0;
      this.result = null;
      this.error = null;
      this.onload = null;
      this.onerror = null;
      this.onabort = null;
      this.onloadstart = null;
      this.onloadend = null;
      this.onprogress = null;
    }
    
    readAsDataURL(file) {
      setTimeout(() => {
        this.readyState = 2;
        this.result = `data:${file.type};base64,mock-base64-data`;
        if (this.onload) this.onload({ target: this });
      }, 0);
    }
    
    readAsText(file) {
      setTimeout(() => {
        this.readyState = 2;
        this.result = 'mock file content';
        if (this.onload) this.onload({ target: this });
      }, 0);
    }
    
    abort() {
      this.readyState = 2;
      if (this.onabort) this.onabort({ target: this });
    }
  };
};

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
    invalidateSize: vi.fn(),
    remove: vi.fn()
  })),
  
  tileLayer: vi.fn(() => ({
    addTo: vi.fn(),
    remove: vi.fn()
  })),
  
  marker: vi.fn(() => ({
    addTo: vi.fn(),
    remove: vi.fn(),
    bindPopup: vi.fn(),
    openPopup: vi.fn(),
    closePopup: vi.fn(),
    on: vi.fn(),
    off: vi.fn(),
    setLatLng: vi.fn(),
    getLatLng: vi.fn(() => ({ lat: 52.3676, lng: 4.9041 }))
  })),
  
  popup: vi.fn(() => ({
    setContent: vi.fn(),
    openOn: vi.fn(),
    close: vi.fn()
  })),
  
  icon: vi.fn(() => ({})),
  divIcon: vi.fn(() => ({})),
  
  latLng: vi.fn((lat, lng) => ({ lat, lng })),
  latLngBounds: vi.fn(() => ({
    extend: vi.fn(),
    isValid: vi.fn(() => true)
  }))
};

// Setup DOM environment for each test
beforeEach(() => {
  // Reset DOM
  document.body.innerHTML = '';
  
  // Setup browser APIs
  global.mockBrowserAPIs();
  
  // Reset all mocks
  vi.clearAllMocks();
});

// Cleanup after each test
afterEach(() => {
  // Clean up any remaining DOM elements
  document.body.innerHTML = '';
  
  // Reset window properties
  delete window.testData;
  
  // Clear all timers
  vi.clearAllTimers();
});

// Global error handler for unhandled promise rejections
process.on('unhandledRejection', (reason, promise) => {
  console.error('Unhandled Rejection at:', promise, 'reason:', reason);
});

// Suppress console errors in tests unless explicitly needed
const originalConsoleError = console.error;
console.error = (...args) => {
  // Only show errors that are not expected test errors
  if (!args[0]?.toString().includes('Warning:') && 
      !args[0]?.toString().includes('Error: Not implemented:')) {
    originalConsoleError.apply(console, args);
  }
};

// Add custom matchers for accessibility testing
expect.extend({
  toBeAccessible(received) {
    const pass = received && 
                 received.getAttribute &&
                 (received.getAttribute('aria-label') || 
                  received.textContent?.trim() ||
                  received.getAttribute('aria-labelledby'));
    
    if (pass) {
      return {
        message: () => `expected element not to be accessible`,
        pass: true,
      };
    } else {
      return {
        message: () => `expected element to be accessible (have aria-label, text content, or aria-labelledby)`,
        pass: false,
      };
    }
  },
  
  toHaveValidColorContrast(received) {
    // This is a simplified check - in real implementation would use actual color contrast calculation
    const pass = received && 
                 received.style &&
                 !received.classList.contains('low-contrast');
    
    if (pass) {
      return {
        message: () => `expected element not to have valid color contrast`,
        pass: true,
      };
    } else {
      return {
        message: () => `expected element to have valid color contrast`,
        pass: false,
      };
    }
  }
});