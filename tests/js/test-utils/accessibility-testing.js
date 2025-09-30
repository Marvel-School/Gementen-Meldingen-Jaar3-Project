/**
 * Accessibility testing utilities
 * Provides automated accessibility testing tools and helpers
 */

import { vi } from 'vitest';

/**
 * Mock implementation of axe-core for accessibility testing
 * In a real implementation, you would use the actual axe-core library
 */
class MockAxeCore {
  constructor() {
    this.rules = new Map();
    this.setupDefaultRules();
  }

  setupDefaultRules() {
    // Mock common accessibility rules
    this.rules.set('color-contrast', {
      id: 'color-contrast',
      description: 'Elements must have sufficient color contrast',
      check: (element) => this.checkColorContrast(element)
    });

    this.rules.set('label', {
      id: 'label',
      description: 'Form elements must have labels',
      check: (element) => this.checkLabels(element)
    });

    this.rules.set('keyboard', {
      id: 'keyboard',
      description: 'Elements must be keyboard accessible',
      check: (element) => this.checkKeyboardAccess(element)
    });

    this.rules.set('aria-valid', {
      id: 'aria-valid',
      description: 'ARIA attributes must be valid',
      check: (element) => this.checkAriaAttributes(element)
    });

    this.rules.set('heading-order', {
      id: 'heading-order',
      description: 'Heading levels should only increase by one',
      check: (element) => this.checkHeadingOrder(element)
    });

    this.rules.set('focus-visible', {
      id: 'focus-visible',
      description: 'Elements must have visible focus indicators',
      check: (element) => this.checkFocusIndicators(element)
    });
  }

  async run(element, options = {}) {
    const violations = [];
    const passes = [];
    const incomplete = [];

    const elementsToCheck = element.querySelectorAll('*');
    const allElements = [element, ...elementsToCheck];

    for (const [ruleId, rule] of this.rules) {
      if (options.rules && !options.rules.includes(ruleId)) continue;

      try {
        const results = rule.check(allElements);
        
        if (results.violations.length > 0) {
          violations.push({
            id: ruleId,
            description: rule.description,
            impact: results.impact || 'moderate',
            nodes: results.violations
          });
        }

        if (results.passes.length > 0) {
          passes.push({
            id: ruleId,
            description: rule.description,
            nodes: results.passes
          });
        }
      } catch (error) {
        incomplete.push({
          id: ruleId,
          description: rule.description,
          error: error.message
        });
      }
    }

    return {
      violations,
      passes,
      incomplete,
      inapplicable: []
    };
  }

  checkColorContrast(elements) {
    const violations = [];
    const passes = [];

    elements.forEach(element => {
      if (element.nodeType !== Node.ELEMENT_NODE) return;

      const style = window.getComputedStyle(element);
      const hasText = element.textContent && element.textContent.trim().length > 0;
      
      if (hasText) {
        const color = style.color;
        const backgroundColor = style.backgroundColor;
        
        // Simple mock check - in reality would calculate actual contrast ratio
        const hasGoodContrast = !element.classList.contains('low-contrast') &&
                               color !== backgroundColor;

        if (hasGoodContrast) {
          passes.push({
            element,
            message: 'Element has sufficient color contrast'
          });
        } else {
          violations.push({
            element,
            message: 'Element does not have sufficient color contrast',
            impact: 'serious'
          });
        }
      }
    });

    return { violations, passes, impact: 'serious' };
  }

  checkLabels(elements) {
    const violations = [];
    const passes = [];

    elements.forEach(element => {
      if (element.nodeType !== Node.ELEMENT_NODE) return;

      const isFormControl = ['INPUT', 'TEXTAREA', 'SELECT'].includes(element.tagName) &&
                           element.type !== 'hidden';

      if (isFormControl) {
        const hasLabel = this.hasAccessibleLabel(element);
        
        if (hasLabel) {
          passes.push({
            element,
            message: 'Form element has accessible label'
          });
        } else {
          violations.push({
            element,
            message: 'Form element does not have an accessible label',
            impact: 'critical'
          });
        }
      }
    });

    return { violations, passes, impact: 'critical' };
  }

  checkKeyboardAccess(elements) {
    const violations = [];
    const passes = [];

    elements.forEach(element => {
      if (element.nodeType !== Node.ELEMENT_NODE) return;

      const isInteractive = this.isInteractiveElement(element);
      
      if (isInteractive) {
        const isKeyboardAccessible = this.isKeyboardAccessible(element);
        
        if (isKeyboardAccessible) {
          passes.push({
            element,
            message: 'Element is keyboard accessible'
          });
        } else {
          violations.push({
            element,
            message: 'Interactive element is not keyboard accessible',
            impact: 'serious'
          });
        }
      }
    });

    return { violations, passes, impact: 'serious' };
  }

  checkAriaAttributes(elements) {
    const violations = [];
    const passes = [];

    elements.forEach(element => {
      if (element.nodeType !== Node.ELEMENT_NODE) return;

      const ariaAttributes = Array.from(element.attributes)
        .filter(attr => attr.name.startsWith('aria-'));

      ariaAttributes.forEach(attr => {
        const isValid = this.isValidAriaAttribute(attr.name, attr.value, element);
        
        if (isValid) {
          passes.push({
            element,
            message: `Valid ARIA attribute: ${attr.name}`
          });
        } else {
          violations.push({
            element,
            message: `Invalid ARIA attribute: ${attr.name}="${attr.value}"`,
            impact: 'moderate'
          });
        }
      });
    });

    return { violations, passes, impact: 'moderate' };
  }

  checkHeadingOrder(elements) {
    const violations = [];
    const passes = [];
    
    const headings = elements.filter(el => 
      el.nodeType === Node.ELEMENT_NODE && 
      /^H[1-6]$/.test(el.tagName)
    );

    let previousLevel = 0;
    
    headings.forEach(heading => {
      const level = parseInt(heading.tagName.charAt(1));
      
      if (previousLevel === 0 || level <= previousLevel + 1) {
        passes.push({
          element: heading,
          message: 'Heading level is appropriate'
        });
      } else {
        violations.push({
          element: heading,
          message: `Heading level ${level} skips levels (previous was ${previousLevel})`,
          impact: 'moderate'
        });
      }
      
      previousLevel = level;
    });

    return { violations, passes, impact: 'moderate' };
  }

  checkFocusIndicators(elements) {
    const violations = [];
    const passes = [];

    elements.forEach(element => {
      if (element.nodeType !== Node.ELEMENT_NODE) return;

      const isInteractive = this.isInteractiveElement(element);
      
      if (isInteractive) {
        const hasFocusIndicator = this.hasFocusIndicator(element);
        
        if (hasFocusIndicator) {
          passes.push({
            element,
            message: 'Element has visible focus indicator'
          });
        } else {
          violations.push({
            element,
            message: 'Interactive element lacks visible focus indicator',
            impact: 'serious'
          });
        }
      }
    });

    return { violations, passes, impact: 'serious' };
  }

  // Helper methods
  hasAccessibleLabel(element) {
    // Check for various labeling methods
    const hasAriaLabel = element.getAttribute('aria-label');
    const hasAriaLabelledBy = element.getAttribute('aria-labelledby');
    const hasAssociatedLabel = document.querySelector(`label[for="${element.id}"]`);
    const hasTitle = element.getAttribute('title');
    
    return !!(hasAriaLabel || hasAriaLabelledBy || hasAssociatedLabel || hasTitle);
  }

  isInteractiveElement(element) {
    const interactiveTags = ['BUTTON', 'A', 'INPUT', 'TEXTAREA', 'SELECT'];
    const hasTabIndex = element.hasAttribute('tabindex') && element.tabIndex >= 0;
    const hasClickHandler = element.onclick || element.addEventListener;
    
    return interactiveTags.includes(element.tagName) || hasTabIndex || hasClickHandler;
  }

  isKeyboardAccessible(element) {
    const tabIndex = element.tabIndex;
    const isNativelyFocusable = ['BUTTON', 'A', 'INPUT', 'TEXTAREA', 'SELECT'].includes(element.tagName);
    
    return isNativelyFocusable || tabIndex >= 0;
  }

  isValidAriaAttribute(name, value, element) {
    // Simplified validation - in reality would check against ARIA spec
    const validAttributes = [
      'aria-label', 'aria-labelledby', 'aria-describedby', 'aria-expanded',
      'aria-hidden', 'aria-live', 'aria-atomic', 'aria-relevant',
      'aria-busy', 'aria-disabled', 'aria-invalid', 'aria-required',
      'aria-pressed', 'aria-checked', 'aria-selected', 'aria-current'
    ];

    if (!validAttributes.includes(name)) return false;

    // Check boolean attributes
    const booleanAttributes = ['aria-hidden', 'aria-expanded', 'aria-disabled', 'aria-invalid', 'aria-required'];
    if (booleanAttributes.includes(name)) {
      return ['true', 'false'].includes(value);
    }

    return true;
  }

  hasFocusIndicator(element) {
    const style = window.getComputedStyle(element);
    
    // Check for common focus indicator styles
    const hasOutline = style.outline !== 'none';
    const hasBoxShadow = style.boxShadow && style.boxShadow !== 'none';
    const hasFocusClasses = element.classList.contains('focus-visible:ring-2') ||
                           element.classList.contains('focus:outline-none');
    
    return hasOutline || hasBoxShadow || hasFocusClasses;
  }
}

/**
 * Accessibility testing utilities
 */
export class AccessibilityTester {
  constructor(options = {}) {
    this.axe = new MockAxeCore();
    this.options = {
      rules: options.rules || null,
      tags: options.tags || null,
      ...options
    };
  }

  /**
   * Run accessibility tests on an element
   */
  async testElement(element, options = {}) {
    const testOptions = { ...this.options, ...options };
    const results = await this.axe.run(element, testOptions);
    
    return {
      violations: results.violations,
      passes: results.passes,
      incomplete: results.incomplete,
      hasViolations: results.violations.length > 0,
      violationCount: results.violations.length,
      summary: this.createSummary(results)
    };
  }

  /**
   * Test keyboard navigation
   */
  async testKeyboardNavigation(container, options = {}) {
    const focusableElements = this.getFocusableElements(container);
    const results = {
      focusableElements: focusableElements.length,
      tabOrder: [],
      violations: [],
      passes: []
    };

    // Test tab order
    let currentIndex = 0;
    for (const element of focusableElements) {
      try {
        element.focus();
        
        if (document.activeElement === element) {
          results.tabOrder.push({
            element,
            index: currentIndex,
            tagName: element.tagName,
            id: element.id,
            className: element.className
          });
          results.passes.push({
            element,
            message: 'Element is focusable and receives focus correctly'
          });
        } else {
          results.violations.push({
            element,
            message: 'Element should be focusable but does not receive focus',
            impact: 'serious'
          });
        }
        
        currentIndex++;
      } catch (error) {
        results.violations.push({
          element,
          message: `Error focusing element: ${error.message}`,
          impact: 'moderate'
        });
      }
    }

    // Test keyboard event handling
    await this.testKeyboardEvents(focusableElements, results);

    return results;
  }

  /**
   * Test screen reader compatibility
   */
  async testScreenReaderCompatibility(element, options = {}) {
    const results = {
      violations: [],
      passes: [],
      warnings: []
    };

    // Test semantic markup
    this.testSemanticMarkup(element, results);
    
    // Test ARIA usage
    this.testAriaUsage(element, results);
    
    // Test live regions
    this.testLiveRegions(element, results);
    
    // Test heading structure
    this.testHeadingStructure(element, results);

    return results;
  }

  /**
   * Test color contrast
   */
  async testColorContrast(element, options = {}) {
    const results = {
      violations: [],
      passes: [],
      elements: []
    };

    const textElements = element.querySelectorAll('*');
    
    for (const el of textElements) {
      if (el.textContent && el.textContent.trim()) {
        const contrast = this.calculateColorContrast(el);
        
        results.elements.push({
          element: el,
          contrast: contrast.ratio,
          foreground: contrast.foreground,
          background: contrast.background,
          meetsAA: contrast.meetsAA,
          meetsAAA: contrast.meetsAAA
        });

        if (contrast.meetsAA) {
          results.passes.push({
            element: el,
            message: `Good color contrast: ${contrast.ratio.toFixed(2)}:1`
          });
        } else {
          results.violations.push({
            element: el,
            message: `Insufficient color contrast: ${contrast.ratio.toFixed(2)}:1 (minimum 4.5:1)`,
            impact: 'serious'
          });
        }
      }
    }

    return results;
  }

  /**
   * Get all focusable elements in container
   */
  getFocusableElements(container) {
    const selector = [
      'button:not([disabled])',
      'input:not([disabled]):not([type="hidden"])',
      'textarea:not([disabled])',
      'select:not([disabled])',
      'a[href]',
      '[tabindex]:not([tabindex="-1"])',
      '[contenteditable="true"]'
    ].join(', ');

    return Array.from(container.querySelectorAll(selector))
      .filter(el => this.isVisible(el));
  }

  /**
   * Test keyboard events on elements
   */
  async testKeyboardEvents(elements, results) {
    const keyEvents = ['Enter', ' ', 'Escape', 'ArrowDown', 'ArrowUp', 'Tab'];
    
    for (const element of elements) {
      for (const key of keyEvents) {
        try {
          const event = new KeyboardEvent('keydown', { key, bubbles: true });
          element.dispatchEvent(event);
          
          // In a real test, you would check if the event was handled appropriately
          results.passes.push({
            element,
            message: `Keyboard event '${key}' dispatched successfully`
          });
        } catch (error) {
          results.violations.push({
            element,
            message: `Error handling keyboard event '${key}': ${error.message}`,
            impact: 'moderate'
          });
        }
      }
    }
  }

  /**
   * Test semantic markup
   */
  testSemanticMarkup(element, results) {
    // Check for semantic HTML elements
    const semanticElements = element.querySelectorAll('main, nav, header, footer, section, article, aside, h1, h2, h3, h4, h5, h6');
    
    if (semanticElements.length > 0) {
      results.passes.push({
        element,
        message: `Found ${semanticElements.length} semantic HTML elements`
      });
    } else {
      results.warnings.push({
        element,
        message: 'No semantic HTML elements found - consider using semantic markup'
      });
    }

    // Check for proper form structure
    const forms = element.querySelectorAll('form');
    forms.forEach(form => {
      const inputs = form.querySelectorAll('input, textarea, select');
      const labels = form.querySelectorAll('label');
      
      if (inputs.length > 0 && labels.length === 0) {
        results.violations.push({
          element: form,
          message: 'Form contains inputs but no labels',
          impact: 'serious'
        });
      }
    });
  }

  /**
   * Test ARIA usage
   */
  testAriaUsage(element, results) {
    const ariaElements = element.querySelectorAll('[role], [aria-label], [aria-labelledby], [aria-describedby]');
    
    ariaElements.forEach(el => {
      const role = el.getAttribute('role');
      const ariaLabel = el.getAttribute('aria-label');
      const ariaLabelledBy = el.getAttribute('aria-labelledby');
      
      if (role && this.isValidRole(role)) {
        results.passes.push({
          element: el,
          message: `Valid ARIA role: ${role}`
        });
      } else if (role) {
        results.violations.push({
          element: el,
          message: `Invalid ARIA role: ${role}`,
          impact: 'moderate'
        });
      }

      if (ariaLabelledBy) {
        const referencedElement = document.getElementById(ariaLabelledBy);
        if (!referencedElement) {
          results.violations.push({
            element: el,
            message: `aria-labelledby references non-existent element: ${ariaLabelledBy}`,
            impact: 'serious'
          });
        }
      }
    });
  }

  /**
   * Test live regions
   */
  testLiveRegions(element, results) {
    const liveRegions = element.querySelectorAll('[aria-live]');
    
    liveRegions.forEach(region => {
      const liveValue = region.getAttribute('aria-live');
      const validValues = ['off', 'polite', 'assertive'];
      
      if (validValues.includes(liveValue)) {
        results.passes.push({
          element: region,
          message: `Valid aria-live value: ${liveValue}`
        });
      } else {
        results.violations.push({
          element: region,
          message: `Invalid aria-live value: ${liveValue}`,
          impact: 'moderate'
        });
      }
    });
  }

  /**
   * Test heading structure
   */
  testHeadingStructure(element, results) {
    const headings = Array.from(element.querySelectorAll('h1, h2, h3, h4, h5, h6'))
      .map(h => ({
        element: h,
        level: parseInt(h.tagName.charAt(1)),
        text: h.textContent.trim()
      }));

    if (headings.length === 0) {
      results.warnings.push({
        element,
        message: 'No headings found - consider adding headings for better structure'
      });
      return;
    }

    let previousLevel = 0;
    headings.forEach((heading, index) => {
      if (index === 0 && heading.level !== 1) {
        results.violations.push({
          element: heading.element,
          message: 'First heading should be h1',
          impact: 'moderate'
        });
      }

      if (heading.level > previousLevel + 1) {
        results.violations.push({
          element: heading.element,
          message: `Heading level ${heading.level} skips levels (previous was ${previousLevel})`,
          impact: 'moderate'
        });
      } else {
        results.passes.push({
          element: heading.element,
          message: 'Heading level is appropriate'
        });
      }

      previousLevel = heading.level;
    });
  }

  /**
   * Calculate color contrast (simplified implementation)
   */
  calculateColorContrast(element) {
    // This is a simplified mock implementation
    // In reality, you would extract actual RGB values and calculate luminance
    
    const style = window.getComputedStyle(element);
    const hasGoodContrast = !element.classList.contains('low-contrast');
    
    return {
      ratio: hasGoodContrast ? 7.5 : 2.1, // Mock values
      foreground: style.color,
      background: style.backgroundColor,
      meetsAA: hasGoodContrast,
      meetsAAA: hasGoodContrast
    };
  }

  /**
   * Check if element is visible
   */
  isVisible(element) {
    const style = window.getComputedStyle(element);
    return style.display !== 'none' && 
           style.visibility !== 'hidden' && 
           style.opacity !== '0';
  }

  /**
   * Check if ARIA role is valid
   */
  isValidRole(role) {
    const validRoles = [
      'alert', 'alertdialog', 'application', 'article', 'banner', 'button',
      'cell', 'checkbox', 'columnheader', 'combobox', 'complementary',
      'contentinfo', 'definition', 'dialog', 'directory', 'document',
      'feed', 'figure', 'form', 'grid', 'gridcell', 'group', 'heading',
      'img', 'link', 'list', 'listbox', 'listitem', 'log', 'main',
      'marquee', 'math', 'menu', 'menubar', 'menuitem', 'menuitemcheckbox',
      'menuitemradio', 'navigation', 'none', 'note', 'option', 'presentation',
      'progressbar', 'radio', 'radiogroup', 'region', 'row', 'rowgroup',
      'rowheader', 'scrollbar', 'search', 'searchbox', 'separator',
      'slider', 'spinbutton', 'status', 'switch', 'tab', 'table',
      'tablist', 'tabpanel', 'term', 'textbox', 'timer', 'toolbar',
      'tooltip', 'tree', 'treegrid', 'treeitem'
    ];
    
    return validRoles.includes(role);
  }

  /**
   * Create summary of test results
   */
  createSummary(results) {
    const totalViolations = results.violations.length;
    const criticalViolations = results.violations.filter(v => v.impact === 'critical').length;
    const seriousViolations = results.violations.filter(v => v.impact === 'serious').length;
    
    return {
      totalViolations,
      criticalViolations,
      seriousViolations,
      passes: results.passes.length,
      incomplete: results.incomplete.length,
      status: totalViolations === 0 ? 'pass' : 'fail'
    };
  }
}

/**
 * Accessibility test utilities
 */
export const accessibilityTestUtils = {
  /**
   * Create an accessibility tester
   */
  createTester(options = {}) {
    return new AccessibilityTester(options);
  },

  /**
   * Quick accessibility check
   */
  async expectToBeAccessible(element, options = {}) {
    const tester = new AccessibilityTester(options);
    const results = await tester.testElement(element, options);
    
    if (results.hasViolations) {
      const violationMessages = results.violations.map(v => 
        `${v.description}: ${v.nodes.map(n => n.message).join(', ')}`
      ).join('\n');
      
      throw new Error(`Accessibility violations found:\n${violationMessages}`);
    }
    
    return results;
  },

  /**
   * Test keyboard navigation
   */
  async expectToBeKeyboardAccessible(element, options = {}) {
    const tester = new AccessibilityTester(options);
    const results = await tester.testKeyboardNavigation(element, options);
    
    if (results.violations.length > 0) {
      const violationMessages = results.violations.map(v => v.message).join('\n');
      throw new Error(`Keyboard accessibility violations found:\n${violationMessages}`);
    }
    
    return results;
  },

  /**
   * Test color contrast
   */
  async expectToHaveGoodColorContrast(element, options = {}) {
    const tester = new AccessibilityTester(options);
    const results = await tester.testColorContrast(element, options);
    
    if (results.violations.length > 0) {
      const violationMessages = results.violations.map(v => v.message).join('\n');
      throw new Error(`Color contrast violations found:\n${violationMessages}`);
    }
    
    return results;
  }
};

export default AccessibilityTester;