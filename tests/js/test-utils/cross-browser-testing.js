/**
 * Cross-browser compatibility testing utilities
 * Provides tools for testing components across different browser environments
 */

import { vi } from 'vitest';

/**
 * Browser environment simulator
 */
export class BrowserEnvironmentSimulator {
  constructor() {
    this.originalUserAgent = navigator.userAgent;
    this.originalWindow = { ...window };
    this.currentBrowser = 'chrome';
  }

  /**
   * Simulate different browser environments
   */
  simulateBrowser(browserName, version = 'latest') {
    this.currentBrowser = browserName;
    
    const browserConfigs = {
      chrome: {
        userAgent: `Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/${version || '120.0.0.0'} Safari/537.36`,
        features: {
          webGL: true,
          webGL2: true,
          webRTC: true,
          serviceWorker: true,
          intersectionObserver: true,
          resizeObserver: true,
          customElements: true,
          shadowDOM: true,
          cssGrid: true,
          cssFlexbox: true,
          cssCustomProperties: true,
          es6Modules: true,
          fetch: true,
          promises: true,
          asyncAwait: true
        }
      },
      firefox: {
        userAgent: `Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:${version || '121.0'}) Gecko/20100101 Firefox/${version || '121.0'}`,
        features: {
          webGL: true,
          webGL2: true,
          webRTC: true,
          serviceWorker: true,
          intersectionObserver: true,
          resizeObserver: true,
          customElements: true,
          shadowDOM: true,
          cssGrid: true,
          cssFlexbox: true,
          cssCustomProperties: true,
          es6Modules: true,
          fetch: true,
          promises: true,
          asyncAwait: true
        }
      },
      safari: {
        userAgent: `Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/${version || '17.2'} Safari/605.1.15`,
        features: {
          webGL: true,
          webGL2: true,
          webRTC: true,
          serviceWorker: true,
          intersectionObserver: true,
          resizeObserver: true,
          customElements: true,
          shadowDOM: true,
          cssGrid: true,
          cssFlexbox: true,
          cssCustomProperties: true,
          es6Modules: true,
          fetch: true,
          promises: true,
          asyncAwait: true
        }
      },
      edge: {
        userAgent: `Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/${version || '120.0.0.0'} Safari/537.36 Edg/${version || '120.0.0.0'}`,
        features: {
          webGL: true,
          webGL2: true,
          webRTC: true,
          serviceWorker: true,
          intersectionObserver: true,
          resizeObserver: true,
          customElements: true,
          shadowDOM: true,
          cssGrid: true,
          cssFlexbox: true,
          cssCustomProperties: true,
          es6Modules: true,
          fetch: true,
          promises: true,
          asyncAwait: true
        }
      },
      ie11: {
        userAgent: 'Mozilla/5.0 (Windows NT 10.0; WOW64; Trident/7.0; rv:11.0) like Gecko',
        features: {
          webGL: false,
          webGL2: false,
          webRTC: false,
          serviceWorker: false,
          intersectionObserver: false,
          resizeObserver: false,
          customElements: false,
          shadowDOM: false,
          cssGrid: false,
          cssFlexbox: true,
          cssCustomProperties: false,
          es6Modules: false,
          fetch: false,
          promises: false,
          asyncAwait: false
        }
      }
    };

    const config = browserConfigs[browserName];
    if (!config) {
      throw new Error(`Unknown browser: ${browserName}`);
    }

    // Mock user agent
    Object.defineProperty(navigator, 'userAgent', {
      value: config.userAgent,
      configurable: true
    });

    // Mock browser features
    this.mockBrowserFeatures(config.features);

    return config;
  }

  /**
   * Mock browser-specific features
   */
  mockBrowserFeatures(features) {
    // Mock IntersectionObserver
    if (features.intersectionObserver) {
      global.IntersectionObserver = vi.fn(() => ({
        observe: vi.fn(),
        unobserve: vi.fn(),
        disconnect: vi.fn()
      }));
    } else {
      delete global.IntersectionObserver;
    }

    // Mock ResizeObserver
    if (features.resizeObserver) {
      global.ResizeObserver = vi.fn(() => ({
        observe: vi.fn(),
        unobserve: vi.fn(),
        disconnect: vi.fn()
      }));
    } else {
      delete global.ResizeObserver;
    }

    // Mock fetch
    if (features.fetch) {
      global.fetch = vi.fn(() => Promise.resolve({
        ok: true,
        json: () => Promise.resolve({}),
        text: () => Promise.resolve('')
      }));
    } else {
      delete global.fetch;
    }

    // Mock CSS support
    this.mockCSSSupport(features);

    // Mock JavaScript features
    this.mockJavaScriptFeatures(features);
  }

  /**
   * Mock CSS feature support
   */
  mockCSSSupport(features) {
    const mockSupports = vi.fn((property, value) => {
      const cssFeatureMap = {
        'display: grid': features.cssGrid,
        'display: flex': features.cssFlexbox,
        '--custom-property: value': features.cssCustomProperties,
        'gap: 1rem': features.cssGrid
      };

      const query = value ? `${property}: ${value}` : property;
      return cssFeatureMap[query] !== undefined ? cssFeatureMap[query] : true;
    });

    Object.defineProperty(window.CSS, 'supports', {
      value: mockSupports,
      configurable: true
    });
  }

  /**
   * Mock JavaScript feature support
   */
  mockJavaScriptFeatures(features) {
    // Mock Promise support
    if (!features.promises) {
      delete global.Promise;
    }

    // Mock async/await support (would need transpilation in real scenario)
    if (!features.asyncAwait) {
      // In a real test, you'd check for syntax errors when using async/await
    }

    // Mock ES6 modules
    if (!features.es6Modules) {
      // In a real test, you'd simulate module loading failures
    }
  }

  /**
   * Reset to original browser environment
   */
  reset() {
    Object.defineProperty(navigator, 'userAgent', {
      value: this.originalUserAgent,
      configurable: true
    });

    // Reset window properties
    Object.keys(this.originalWindow).forEach(key => {
      if (key in window) {
        window[key] = this.originalWindow[key];
      }
    });

    this.currentBrowser = 'chrome';
  }

  /**
   * Get current browser info
   */
  getCurrentBrowser() {
    return {
      name: this.currentBrowser,
      userAgent: navigator.userAgent
    };
  }
}

/**
 * Cross-browser compatibility tester
 */
export class CrossBrowserTester {
  constructor(options = {}) {
    this.simulator = new BrowserEnvironmentSimulator();
    this.browsers = options.browsers || ['chrome', 'firefox', 'safari', 'edge'];
    this.skipLegacy = options.skipLegacy !== false;
  }

  /**
   * Test component across multiple browsers
   */
  async testAcrossBrowsers(testFn, options = {}) {
    const results = {};
    const browsersToTest = options.browsers || this.browsers;

    for (const browser of browsersToTest) {
      try {
        // Skip IE11 unless explicitly requested
        if (browser === 'ie11' && this.skipLegacy && !options.includeLegacy) {
          continue;
        }

        this.simulator.simulateBrowser(browser);
        
        const result = await this.runBrowserTest(testFn, browser, options);
        results[browser] = {
          success: true,
          result,
          browser: this.simulator.getCurrentBrowser()
        };
      } catch (error) {
        results[browser] = {
          success: false,
          error: error.message,
          stack: error.stack,
          browser: this.simulator.getCurrentBrowser()
        };
      } finally {
        this.simulator.reset();
      }
    }

    return {
      results,
      summary: this.createSummary(results),
      allPassed: Object.values(results).every(r => r.success)
    };
  }

  /**
   * Run test in specific browser environment
   */
  async runBrowserTest(testFn, browser, options = {}) {
    const startTime = Date.now();
    
    try {
      const result = await testFn(browser, this.simulator);
      const endTime = Date.now();
      
      return {
        result,
        duration: endTime - startTime,
        browser,
        timestamp: new Date().toISOString()
      };
    } catch (error) {
      const endTime = Date.now();
      
      throw new Error(`Test failed in ${browser}: ${error.message}`, {
        cause: error,
        duration: endTime - startTime,
        browser
      });
    }
  }

  /**
   * Test CSS feature support across browsers
   */
  async testCSSSupport(cssFeatures, options = {}) {
    const testFn = (browser, simulator) => {
      const results = {};
      
      cssFeatures.forEach(feature => {
        try {
          const isSupported = CSS.supports(feature.property, feature.value || '');
          results[feature.name || feature.property] = {
            supported: isSupported,
            property: feature.property,
            value: feature.value
          };
        } catch (error) {
          results[feature.name || feature.property] = {
            supported: false,
            error: error.message
          };
        }
      });
      
      return results;
    };

    return await this.testAcrossBrowsers(testFn, options);
  }

  /**
   * Test JavaScript API support across browsers
   */
  async testJavaScriptAPIs(apis, options = {}) {
    const testFn = (browser, simulator) => {
      const results = {};
      
      apis.forEach(api => {
        try {
          const apiPath = api.split('.');
          let current = window;
          
          for (const part of apiPath) {
            current = current[part];
            if (current === undefined) break;
          }
          
          results[api] = {
            supported: current !== undefined,
            type: typeof current
          };
        } catch (error) {
          results[api] = {
            supported: false,
            error: error.message
          };
        }
      });
      
      return results;
    };

    return await this.testAcrossBrowsers(testFn, options);
  }

  /**
   * Test component rendering across browsers
   */
  async testComponentRendering(component, options = {}) {
    const testFn = async (browser, simulator) => {
      // Create component instance
      const container = document.createElement('div');
      document.body.appendChild(container);
      
      try {
        // Initialize component
        const componentInstance = new component.constructor(container, component.props || {});
        
        // Wait for rendering
        await new Promise(resolve => setTimeout(resolve, 100));
        
        // Check if component rendered successfully
        const hasContent = container.children.length > 0;
        const hasExpectedClasses = options.expectedClasses ? 
          options.expectedClasses.every(cls => container.querySelector(`.${cls}`)) : true;
        
        return {
          rendered: hasContent,
          hasExpectedClasses,
          innerHTML: container.innerHTML,
          childCount: container.children.length
        };
      } finally {
        document.body.removeChild(container);
      }
    };

    return await this.testAcrossBrowsers(testFn, options);
  }

  /**
   * Test event handling across browsers
   */
  async testEventHandling(eventTests, options = {}) {
    const testFn = (browser, simulator) => {
      const results = {};
      
      eventTests.forEach(test => {
        try {
          const element = document.createElement(test.element || 'div');
          document.body.appendChild(element);
          
          let eventFired = false;
          const handler = () => { eventFired = true; };
          
          element.addEventListener(test.event, handler);
          
          // Dispatch event
          const event = new Event(test.event, { bubbles: true });
          element.dispatchEvent(event);
          
          results[test.name || test.event] = {
            supported: eventFired,
            event: test.event,
            element: test.element
          };
          
          document.body.removeChild(element);
        } catch (error) {
          results[test.name || test.event] = {
            supported: false,
            error: error.message
          };
        }
      });
      
      return results;
    };

    return await this.testAcrossBrowsers(testFn, options);
  }

  /**
   * Create summary of cross-browser test results
   */
  createSummary(results) {
    const browsers = Object.keys(results);
    const passed = browsers.filter(b => results[b].success);
    const failed = browsers.filter(b => !results[b].success);
    
    return {
      total: browsers.length,
      passed: passed.length,
      failed: failed.length,
      passRate: (passed.length / browsers.length) * 100,
      passedBrowsers: passed,
      failedBrowsers: failed,
      failures: failed.map(b => ({
        browser: b,
        error: results[b].error
      }))
    };
  }
}

/**
 * Cross-browser testing utilities
 */
export const crossBrowserTestUtils = {
  /**
   * Create a cross-browser tester
   */
  createTester(options = {}) {
    return new CrossBrowserTester(options);
  },

  /**
   * Test component across all supported browsers
   */
  async expectToWorkAcrossBrowsers(testFn, options = {}) {
    const tester = new CrossBrowserTester(options);
    const results = await tester.testAcrossBrowsers(testFn, options);
    
    if (!results.allPassed) {
      const failedBrowsers = results.summary.failedBrowsers.join(', ');
      const failures = results.summary.failures.map(f => 
        `${f.browser}: ${f.error}`
      ).join('\n');
      
      throw new Error(
        `Cross-browser test failed in: ${failedBrowsers}\n${failures}`
      );
    }
    
    return results;
  },

  /**
   * Test CSS features across browsers
   */
  async expectCSSToBeSupported(cssFeatures, options = {}) {
    const tester = new CrossBrowserTester(options);
    const results = await tester.testCSSSupport(cssFeatures, options);
    
    const unsupportedFeatures = [];
    
    Object.entries(results.results).forEach(([browser, result]) => {
      if (result.success) {
        Object.entries(result.result).forEach(([feature, support]) => {
          if (!support.supported) {
            unsupportedFeatures.push(`${feature} in ${browser}`);
          }
        });
      }
    });
    
    if (unsupportedFeatures.length > 0 && !options.allowPartialSupport) {
      throw new Error(
        `CSS features not supported: ${unsupportedFeatures.join(', ')}`
      );
    }
    
    return results;
  },

  /**
   * Test JavaScript APIs across browsers
   */
  async expectAPIsToBeSupported(apis, options = {}) {
    const tester = new CrossBrowserTester(options);
    const results = await tester.testJavaScriptAPIs(apis, options);
    
    const unsupportedAPIs = [];
    
    Object.entries(results.results).forEach(([browser, result]) => {
      if (result.success) {
        Object.entries(result.result).forEach(([api, support]) => {
          if (!support.supported) {
            unsupportedAPIs.push(`${api} in ${browser}`);
          }
        });
      }
    });
    
    if (unsupportedAPIs.length > 0 && !options.allowPartialSupport) {
      throw new Error(
        `JavaScript APIs not supported: ${unsupportedAPIs.join(', ')}`
      );
    }
    
    return results;
  },

  /**
   * Common browser feature tests
   */
  commonFeatureTests: {
    css: [
      { name: 'CSS Grid', property: 'display', value: 'grid' },
      { name: 'CSS Flexbox', property: 'display', value: 'flex' },
      { name: 'CSS Custom Properties', property: '--test', value: 'value' },
      { name: 'CSS Gap', property: 'gap', value: '1rem' },
      { name: 'CSS Transform', property: 'transform', value: 'translateX(10px)' }
    ],
    
    javascript: [
      'fetch',
      'Promise',
      'IntersectionObserver',
      'ResizeObserver',
      'customElements',
      'localStorage',
      'sessionStorage'
    ],
    
    events: [
      { name: 'Click Event', event: 'click', element: 'button' },
      { name: 'Input Event', event: 'input', element: 'input' },
      { name: 'Focus Event', event: 'focus', element: 'input' },
      { name: 'Keyboard Event', event: 'keydown', element: 'div' },
      { name: 'Touch Event', event: 'touchstart', element: 'div' }
    ]
  }
};

export default CrossBrowserTester;