/**
 * Visual regression testing utilities
 * Provides tools for screenshot comparison and visual testing
 */

import { vi } from 'vitest';

export class VisualRegressionTester {
  constructor(options = {}) {
    this.baselineDir = options.baselineDir || 'tests/js/visual-baselines';
    this.outputDir = options.outputDir || 'tests/js/visual-output';
    this.threshold = options.threshold || 0.1; // 10% difference threshold
    this.mockMode = options.mockMode !== false; // Default to mock mode for unit tests
  }

  /**
   * Take a screenshot of an element or viewport
   */
  async takeScreenshot(element, name, options = {}) {
    if (this.mockMode) {
      // Mock implementation for unit tests
      return {
        name,
        width: options.width || 1024,
        height: options.height || 768,
        data: `mock-screenshot-data-${name}`,
        timestamp: Date.now()
      };
    }

    // In a real implementation, this would use a headless browser
    // For now, we'll simulate the screenshot process
    const rect = element.getBoundingClientRect();
    
    return {
      name,
      width: rect.width,
      height: rect.height,
      data: `screenshot-data-${name}-${Date.now()}`,
      element: element.outerHTML,
      styles: this.captureStyles(element)
    };
  }

  /**
   * Compare two screenshots
   */
  async compareScreenshots(baseline, current, options = {}) {
    if (this.mockMode) {
      // Mock comparison - return success for identical names
      return {
        match: baseline.name === current.name,
        difference: baseline.name === current.name ? 0 : 0.5,
        threshold: this.threshold
      };
    }

    // Simulate image comparison
    const difference = this.calculateDifference(baseline, current);
    
    return {
      match: difference <= this.threshold,
      difference,
      threshold: this.threshold,
      baseline: baseline.name,
      current: current.name
    };
  }

  /**
   * Test component visual appearance
   */
  async testComponentVisual(component, testName, options = {}) {
    const screenshot = await this.takeScreenshot(component.element, testName, options);
    
    // In a real implementation, this would load baseline from disk
    const baseline = await this.loadBaseline(testName);
    
    if (!baseline) {
      // First run - save as baseline
      await this.saveBaseline(testName, screenshot);
      return { isBaseline: true, screenshot };
    }

    const comparison = await this.compareScreenshots(baseline, screenshot, options);
    
    if (!comparison.match) {
      await this.saveDifference(testName, baseline, screenshot, comparison);
    }

    return {
      match: comparison.match,
      difference: comparison.difference,
      screenshot,
      baseline
    };
  }

  /**
   * Capture computed styles for an element
   */
  captureStyles(element) {
    if (!element || typeof window === 'undefined') return {};

    const computedStyles = window.getComputedStyle(element);
    const relevantStyles = {};

    // Capture key visual properties
    const properties = [
      'color', 'backgroundColor', 'border', 'borderRadius',
      'fontSize', 'fontFamily', 'fontWeight', 'lineHeight',
      'padding', 'margin', 'width', 'height', 'display',
      'position', 'boxShadow', 'opacity', 'transform'
    ];

    properties.forEach(prop => {
      relevantStyles[prop] = computedStyles.getPropertyValue(prop);
    });

    return relevantStyles;
  }

  /**
   * Calculate difference between two screenshots (mock implementation)
   */
  calculateDifference(baseline, current) {
    if (baseline.name !== current.name) return 1;
    if (baseline.width !== current.width || baseline.height !== current.height) return 0.8;
    if (baseline.data !== current.data) return 0.3;
    return 0;
  }

  /**
   * Load baseline screenshot (mock implementation)
   */
  async loadBaseline(testName) {
    // In a real implementation, this would read from filesystem
    // For testing, we'll return null to simulate first run
    return null;
  }

  /**
   * Save baseline screenshot (mock implementation)
   */
  async saveBaseline(testName, screenshot) {
    // Mock save operation
    return { saved: true, testName, screenshot };
  }

  /**
   * Save difference image (mock implementation)
   */
  async saveDifference(testName, baseline, current, comparison) {
    // Mock save operation
    return { 
      saved: true, 
      testName, 
      difference: comparison.difference,
      files: {
        baseline: `${testName}-baseline.png`,
        current: `${testName}-current.png`,
        diff: `${testName}-diff.png`
      }
    };
  }

  /**
   * Test component in different themes
   */
  async testThemeVariations(component, testName, themes = ['light', 'dark']) {
    const results = {};

    for (const theme of themes) {
      // Apply theme
      document.documentElement.setAttribute('data-theme', theme);
      
      // Wait for theme transition
      await new Promise(resolve => setTimeout(resolve, 100));
      
      const result = await this.testComponentVisual(
        component, 
        `${testName}-${theme}`,
        { theme }
      );
      
      results[theme] = result;
    }

    // Reset theme
    document.documentElement.removeAttribute('data-theme');

    return results;
  }

  /**
   * Test component at different viewport sizes
   */
  async testResponsiveVariations(component, testName, viewports = [
    { width: 320, height: 568, name: 'mobile' },
    { width: 768, height: 1024, name: 'tablet' },
    { width: 1024, height: 768, name: 'desktop' }
  ]) {
    const results = {};

    for (const viewport of viewports) {
      // Simulate viewport change
      Object.defineProperty(window, 'innerWidth', {
        writable: true,
        configurable: true,
        value: viewport.width,
      });
      
      Object.defineProperty(window, 'innerHeight', {
        writable: true,
        configurable: true,
        value: viewport.height,
      });

      window.dispatchEvent(new Event('resize'));
      
      // Wait for responsive changes
      await new Promise(resolve => setTimeout(resolve, 100));
      
      const result = await this.testComponentVisual(
        component,
        `${testName}-${viewport.name}`,
        { viewport }
      );
      
      results[viewport.name] = result;
    }

    return results;
  }

  /**
   * Test component state variations
   */
  async testStateVariations(component, testName, states = {}) {
    const results = {};

    for (const [stateName, stateConfig] of Object.entries(states)) {
      // Apply state
      if (typeof stateConfig === 'function') {
        stateConfig(component);
      } else {
        Object.assign(component, stateConfig);
      }

      // Wait for state change
      await new Promise(resolve => setTimeout(resolve, 50));

      const result = await this.testComponentVisual(
        component,
        `${testName}-${stateName}`,
        { state: stateName }
      );

      results[stateName] = result;
    }

    return results;
  }
}

/**
 * Visual testing utilities
 */
export const visualTestUtils = {
  /**
   * Create a visual regression tester instance
   */
  createTester(options = {}) {
    return new VisualRegressionTester(options);
  },

  /**
   * Assert that two elements look the same
   */
  async expectElementsToLookSimilar(element1, element2, threshold = 0.1) {
    const tester = new VisualRegressionTester({ threshold });
    
    const screenshot1 = await tester.takeScreenshot(element1, 'element1');
    const screenshot2 = await tester.takeScreenshot(element2, 'element2');
    
    const comparison = await tester.compareScreenshots(screenshot1, screenshot2);
    
    if (!comparison.match) {
      throw new Error(
        `Elements do not look similar. Difference: ${comparison.difference}, Threshold: ${threshold}`
      );
    }

    return comparison;
  },

  /**
   * Assert that element matches expected visual state
   */
  async expectElementToMatchVisual(element, expectedState, options = {}) {
    const tester = new VisualRegressionTester(options);
    const testName = expectedState.name || 'visual-test';
    
    const result = await tester.testComponentVisual(
      { element },
      testName,
      options
    );

    if (result.isBaseline) {
      console.log(`Created baseline for ${testName}`);
      return result;
    }

    if (!result.match) {
      throw new Error(
        `Element does not match expected visual state. Difference: ${result.difference}`
      );
    }

    return result;
  },

  /**
   * Test component across multiple conditions
   */
  async testComponentVisually(component, testName, options = {}) {
    const tester = new VisualRegressionTester(options);
    const results = {};

    // Test default state
    results.default = await tester.testComponentVisual(component, testName);

    // Test themes if requested
    if (options.testThemes) {
      results.themes = await tester.testThemeVariations(component, testName, options.themes);
    }

    // Test responsive if requested
    if (options.testResponsive) {
      results.responsive = await tester.testResponsiveVariations(component, testName, options.viewports);
    }

    // Test states if provided
    if (options.testStates) {
      results.states = await tester.testStateVariations(component, testName, options.testStates);
    }

    return results;
  }
};

// Export for use in tests
export default VisualRegressionTester;