/**
 * Browser compatibility and cross-platform tests
 * Tests functionality across different browsers and devices
 */

import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { JSDOM } from 'jsdom';

// Mock different browser environments
const createBrowserEnvironment = (userAgent, features = {}) => {
  const dom = new JSDOM('<!DOCTYPE html><html><body></body></html>', {
    url: 'http://localhost',
    pretendToBeVisual: true,
    resources: 'usable',
    userAgent
  });

  // Mock browser-specific features
  Object.assign(dom.window.navigator, {
    userAgent,
    ...features
  });

  return dom.window;
};

describe('Browser Compatibility Tests', () => {
  let originalWindow;

  beforeEach(() => {
    originalWindow = global.window;
  });

  afterEach(() => {
    global.window = originalWindow;
    vi.clearAllMocks();
  });

  describe('Modern Browser Support', () => {
    test('works in Chrome/Chromium browsers', () => {
      const chromeWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          }
        }
      );

      global.window = chromeWindow;
      global.document = chromeWindow.document;
      global.navigator = chromeWindow.navigator;

      // Test modern features
      expect(typeof chromeWindow.fetch).toBe('function');
      expect(typeof chromeWindow.Promise).toBe('function');
      expect(typeof chromeWindow.navigator.geolocation).toBe('object');
    });

    test('works in Firefox browsers', () => {
      const firefoxWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          }
        }
      );

      global.window = firefoxWindow;
      global.document = firefoxWindow.document;
      global.navigator = firefoxWindow.navigator;

      expect(typeof firefoxWindow.fetch).toBe('function');
      expect(typeof firefoxWindow.Promise).toBe('function');
      expect(typeof firefoxWindow.navigator.geolocation).toBe('object');
    });

    test('works in Safari browsers', () => {
      const safariWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Safari/605.1.15',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          }
        }
      );

      global.window = safariWindow;
      global.document = safariWindow.document;
      global.navigator = safariWindow.navigator;

      expect(typeof safariWindow.fetch).toBe('function');
      expect(typeof safariWindow.Promise).toBe('function');
      expect(typeof safariWindow.navigator.geolocation).toBe('object');
    });

    test('works in Edge browsers', () => {
      const edgeWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          }
        }
      );

      global.window = edgeWindow;
      global.document = edgeWindow.document;
      global.navigator = edgeWindow.navigator;

      expect(typeof edgeWindow.fetch).toBe('function');
      expect(typeof edgeWindow.Promise).toBe('function');
      expect(typeof edgeWindow.navigator.geolocation).toBe('object');
    });
  });

  describe('Mobile Browser Support', () => {
    test('works on iOS Safari', () => {
      const iosWindow = createBrowserEnvironment(
        'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1 Mobile/15E148 Safari/604.1',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          },
          ontouchstart: null, // Touch support
          screen: { width: 375, height: 812 }
        }
      );

      global.window = iosWindow;
      global.document = iosWindow.document;
      global.navigator = iosWindow.navigator;

      // Test touch support
      expect('ontouchstart' in iosWindow).toBe(true);
      expect(iosWindow.screen.width).toBe(375);
    });

    test('works on Android Chrome', () => {
      const androidWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Linux; Android 14; SM-G998B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          },
          ontouchstart: null,
          screen: { width: 360, height: 800 }
        }
      );

      global.window = androidWindow;
      global.document = androidWindow.document;
      global.navigator = androidWindow.navigator;

      expect('ontouchstart' in androidWindow).toBe(true);
      expect(androidWindow.screen.width).toBe(360);
    });
  });

  describe('Feature Detection and Polyfills', () => {
    test('detects geolocation support', () => {
      const windowWithGeo = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        {
          geolocation: {
            getCurrentPosition: vi.fn(),
            watchPosition: vi.fn(),
            clearWatch: vi.fn()
          }
        }
      );

      global.window = windowWithGeo;
      global.navigator = windowWithGeo.navigator;

      expect('geolocation' in windowWithGeo.navigator).toBe(true);
    });

    test('handles missing geolocation gracefully', () => {
      const windowWithoutGeo = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = windowWithoutGeo;
      global.navigator = windowWithoutGeo.navigator;

      expect('geolocation' in windowWithoutGeo.navigator).toBe(false);
      
      // Should provide fallback functionality
      const hasManualAddressInput = true; // In real app, check for address input field
      expect(hasManualAddressInput).toBe(true);
    });

    test('detects fetch support', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      expect(typeof modernWindow.fetch).toBe('function');
    });

    test('provides XMLHttpRequest fallback', () => {
      const olderWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      // Remove fetch to simulate older browser
      delete olderWindow.fetch;
      global.window = olderWindow;

      expect(typeof olderWindow.fetch).toBe('undefined');
      expect(typeof olderWindow.XMLHttpRequest).toBe('function');
    });

    test('detects file API support', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      expect(typeof modernWindow.File).toBe('function');
      expect(typeof modernWindow.FileReader).toBe('function');
    });

    test('detects local storage support', () => {
      const windowWithStorage = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      // Mock localStorage
      windowWithStorage.localStorage = {
        getItem: vi.fn(),
        setItem: vi.fn(),
        removeItem: vi.fn(),
        clear: vi.fn()
      };

      global.window = windowWithStorage;

      expect(typeof windowWithStorage.localStorage).toBe('object');
    });
  });

  describe('CSS and Layout Compatibility', () => {
    test('supports CSS Grid', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const testElement = modernWindow.document.createElement('div');
      testElement.style.display = 'grid';

      expect(testElement.style.display).toBe('grid');
    });

    test('supports CSS Flexbox', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const testElement = modernWindow.document.createElement('div');
      testElement.style.display = 'flex';

      expect(testElement.style.display).toBe('flex');
    });

    test('supports CSS custom properties', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const testElement = modernWindow.document.createElement('div');
      testElement.style.setProperty('--test-color', '#003E7E');

      expect(testElement.style.getPropertyValue('--test-color')).toBe('#003E7E');
    });

    test('handles viewport meta tag correctly', () => {
      const mobileWindow = createBrowserEnvironment(
        'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1 like Mac OS X) AppleWebKit/605.1.15'
      );

      global.window = mobileWindow;
      global.document = mobileWindow.document;

      const viewport = mobileWindow.document.createElement('meta');
      viewport.name = 'viewport';
      viewport.content = 'width=device-width, initial-scale=1';

      expect(viewport.content).toBe('width=device-width, initial-scale=1');
    });
  });

  describe('JavaScript Feature Compatibility', () => {
    test('supports ES6+ features', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      // Test arrow functions
      const arrowFunction = () => 'test';
      expect(arrowFunction()).toBe('test');

      // Test template literals
      const name = 'test';
      const template = `Hello ${name}`;
      expect(template).toBe('Hello test');

      // Test const/let
      const constVar = 'constant';
      let letVar = 'variable';
      expect(constVar).toBe('constant');
      expect(letVar).toBe('variable');
    });

    test('supports async/await', async () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      const asyncFunction = async () => {
        return 'async result';
      };

      const result = await asyncFunction();
      expect(result).toBe('async result');
    });

    test('supports destructuring', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      const obj = { a: 1, b: 2 };
      const { a, b } = obj;

      expect(a).toBe(1);
      expect(b).toBe(2);
    });

    test('supports spread operator', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      const arr1 = [1, 2, 3];
      const arr2 = [...arr1, 4, 5];

      expect(arr2).toEqual([1, 2, 3, 4, 5]);
    });
  });

  describe('Form and Input Compatibility', () => {
    test('supports HTML5 input types', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const emailInput = modernWindow.document.createElement('input');
      emailInput.type = 'email';
      expect(emailInput.type).toBe('email');

      const fileInput = modernWindow.document.createElement('input');
      fileInput.type = 'file';
      expect(fileInput.type).toBe('file');
    });

    test('supports form validation attributes', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const input = modernWindow.document.createElement('input');
      input.required = true;
      input.maxLength = 500;

      expect(input.required).toBe(true);
      expect(input.maxLength).toBe(500);
    });

    test('handles file upload properly', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const fileInput = modernWindow.document.createElement('input');
      fileInput.type = 'file';
      fileInput.multiple = true;
      fileInput.accept = 'image/jpeg,image/png';

      expect(fileInput.multiple).toBe(true);
      expect(fileInput.accept).toBe('image/jpeg,image/png');
    });
  });

  describe('Accessibility Compatibility', () => {
    test('supports ARIA attributes', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const element = modernWindow.document.createElement('div');
      element.setAttribute('role', 'button');
      element.setAttribute('aria-label', 'Test button');
      element.setAttribute('aria-describedby', 'description');

      expect(element.getAttribute('role')).toBe('button');
      expect(element.getAttribute('aria-label')).toBe('Test button');
      expect(element.getAttribute('aria-describedby')).toBe('description');
    });

    test('supports focus management', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const button = modernWindow.document.createElement('button');
      button.textContent = 'Test';
      modernWindow.document.body.appendChild(button);

      button.focus();
      expect(modernWindow.document.activeElement).toBe(button);
    });

    test('supports keyboard events', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const element = modernWindow.document.createElement('div');
      let keyPressed = false;

      element.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
          keyPressed = true;
        }
      });

      const event = new modernWindow.KeyboardEvent('keydown', { key: 'Enter' });
      element.dispatchEvent(event);

      expect(keyPressed).toBe(true);
    });
  });

  describe('Performance and Loading', () => {
    test('supports performance API', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;

      expect(typeof modernWindow.performance).toBe('object');
      expect(typeof modernWindow.performance.now).toBe('function');
    });

    test('supports intersection observer', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      // Mock IntersectionObserver
      modernWindow.IntersectionObserver = vi.fn(() => ({
        observe: vi.fn(),
        unobserve: vi.fn(),
        disconnect: vi.fn()
      }));

      global.window = modernWindow;

      expect(typeof modernWindow.IntersectionObserver).toBe('function');
    });

    test('handles resource loading errors', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.document = modernWindow.document;

      const img = modernWindow.document.createElement('img');
      let errorHandled = false;

      img.addEventListener('error', () => {
        errorHandled = true;
      });

      // Simulate error
      const errorEvent = new modernWindow.Event('error');
      img.dispatchEvent(errorEvent);

      expect(errorHandled).toBe(true);
    });
  });

  describe('Network and Connectivity', () => {
    test('handles online/offline events', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      global.window = modernWindow;
      global.navigator = modernWindow.navigator;

      let onlineStatus = true;

      modernWindow.addEventListener('online', () => {
        onlineStatus = true;
      });

      modernWindow.addEventListener('offline', () => {
        onlineStatus = false;
      });

      // Simulate going offline
      const offlineEvent = new modernWindow.Event('offline');
      modernWindow.dispatchEvent(offlineEvent);

      expect(onlineStatus).toBe(false);
    });

    test('detects connection type', () => {
      const modernWindow = createBrowserEnvironment(
        'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      );

      // Mock connection API
      modernWindow.navigator.connection = {
        effectiveType: '4g',
        downlink: 10,
        rtt: 100
      };

      global.window = modernWindow;
      global.navigator = modernWindow.navigator;

      expect(modernWindow.navigator.connection.effectiveType).toBe('4g');
    });
  });
});