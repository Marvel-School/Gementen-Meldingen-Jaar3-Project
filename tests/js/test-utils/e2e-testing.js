/**
 * End-to-end testing utilities
 * Provides tools for testing complete user workflows and interactions
 */

import { vi } from 'vitest';

/**
 * User interaction simulator
 */
export class UserInteractionSimulator {
  constructor(options = {}) {
    this.delay = options.delay || 100;
    this.verbose = options.verbose || false;
  }

  /**
   * Simulate user typing
   */
  async type(element, text, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log(`Typing "${text}" into element:`, element);
    }

    element.focus();
    
    for (const char of text) {
      // Simulate keydown
      const keydownEvent = new KeyboardEvent('keydown', {
        key: char,
        code: `Key${char.toUpperCase()}`,
        bubbles: true
      });
      element.dispatchEvent(keydownEvent);

      // Update value
      element.value += char;

      // Simulate input event
      const inputEvent = new Event('input', { bubbles: true });
      element.dispatchEvent(inputEvent);

      // Simulate keyup
      const keyupEvent = new KeyboardEvent('keyup', {
        key: char,
        code: `Key${char.toUpperCase()}`,
        bubbles: true
      });
      element.dispatchEvent(keyupEvent);

      if (delay > 0) {
        await this.wait(delay);
      }
    }

    // Simulate change event
    const changeEvent = new Event('change', { bubbles: true });
    element.dispatchEvent(changeEvent);
  }

  /**
   * Simulate user clicking
   */
  async click(element, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log('Clicking element:', element);
    }

    // Simulate mousedown
    const mousedownEvent = new MouseEvent('mousedown', {
      bubbles: true,
      cancelable: true,
      view: window
    });
    element.dispatchEvent(mousedownEvent);

    if (delay > 0) {
      await this.wait(delay / 2);
    }

    // Simulate mouseup
    const mouseupEvent = new MouseEvent('mouseup', {
      bubbles: true,
      cancelable: true,
      view: window
    });
    element.dispatchEvent(mouseupEvent);

    // Simulate click
    const clickEvent = new MouseEvent('click', {
      bubbles: true,
      cancelable: true,
      view: window
    });
    element.dispatchEvent(clickEvent);

    if (delay > 0) {
      await this.wait(delay / 2);
    }
  }

  /**
   * Simulate keyboard navigation
   */
  async pressKey(element, key, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log(`Pressing key "${key}" on element:`, element);
    }

    element.focus();

    const keydownEvent = new KeyboardEvent('keydown', {
      key,
      code: this.getKeyCode(key),
      bubbles: true,
      ...options.eventOptions
    });
    element.dispatchEvent(keydownEvent);

    if (delay > 0) {
      await this.wait(delay);
    }

    const keyupEvent = new KeyboardEvent('keyup', {
      key,
      code: this.getKeyCode(key),
      bubbles: true,
      ...options.eventOptions
    });
    element.dispatchEvent(keyupEvent);
  }

  /**
   * Simulate form submission
   */
  async submitForm(form, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log('Submitting form:', form);
    }

    const submitEvent = new Event('submit', {
      bubbles: true,
      cancelable: true
    });
    
    form.dispatchEvent(submitEvent);

    if (delay > 0) {
      await this.wait(delay);
    }
  }

  /**
   * Simulate file upload
   */
  async uploadFile(fileInput, files, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log('Uploading files:', files);
    }

    // Create FileList-like object
    const fileList = {
      length: files.length,
      item: (index) => files[index],
      ...files
    };

    Object.defineProperty(fileInput, 'files', {
      value: fileList,
      writable: false
    });

    const changeEvent = new Event('change', { bubbles: true });
    fileInput.dispatchEvent(changeEvent);

    if (delay > 0) {
      await this.wait(delay);
    }
  }

  /**
   * Simulate drag and drop
   */
  async dragAndDrop(sourceElement, targetElement, options = {}) {
    const delay = options.delay || this.delay;
    
    if (this.verbose) {
      console.log('Dragging from:', sourceElement, 'to:', targetElement);
    }

    // Simulate dragstart
    const dragstartEvent = new DragEvent('dragstart', {
      bubbles: true,
      cancelable: true,
      dataTransfer: new DataTransfer()
    });
    sourceElement.dispatchEvent(dragstartEvent);

    if (delay > 0) {
      await this.wait(delay);
    }

    // Simulate dragover on target
    const dragoverEvent = new DragEvent('dragover', {
      bubbles: true,
      cancelable: true,
      dataTransfer: dragstartEvent.dataTransfer
    });
    targetElement.dispatchEvent(dragoverEvent);

    // Simulate drop
    const dropEvent = new DragEvent('drop', {
      bubbles: true,
      cancelable: true,
      dataTransfer: dragstartEvent.dataTransfer
    });
    targetElement.dispatchEvent(dropEvent);

    // Simulate dragend
    const dragendEvent = new DragEvent('dragend', {
      bubbles: true,
      cancelable: true,
      dataTransfer: dragstartEvent.dataTransfer
    });
    sourceElement.dispatchEvent(dragendEvent);

    if (delay > 0) {
      await this.wait(delay);
    }
  }

  /**
   * Wait for specified time
   */
  async wait(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
  }

  /**
   * Wait for element to appear
   */
  async waitForElement(selector, options = {}) {
    const timeout = options.timeout || 5000;
    const interval = options.interval || 100;
    const startTime = Date.now();

    while (Date.now() - startTime < timeout) {
      const element = document.querySelector(selector);
      if (element && (!options.visible || this.isVisible(element))) {
        return element;
      }
      await this.wait(interval);
    }

    throw new Error(`Element "${selector}" not found within ${timeout}ms`);
  }

  /**
   * Wait for condition to be true
   */
  async waitForCondition(condition, options = {}) {
    const timeout = options.timeout || 5000;
    const interval = options.interval || 100;
    const startTime = Date.now();

    while (Date.now() - startTime < timeout) {
      if (await condition()) {
        return true;
      }
      await this.wait(interval);
    }

    throw new Error(`Condition not met within ${timeout}ms`);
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
   * Get key code for key name
   */
  getKeyCode(key) {
    const keyCodes = {
      'Enter': 'Enter',
      'Escape': 'Escape',
      'Tab': 'Tab',
      'Space': 'Space',
      'ArrowUp': 'ArrowUp',
      'ArrowDown': 'ArrowDown',
      'ArrowLeft': 'ArrowLeft',
      'ArrowRight': 'ArrowRight',
      'Backspace': 'Backspace',
      'Delete': 'Delete'
    };

    return keyCodes[key] || `Key${key.toUpperCase()}`;
  }
}

/**
 * End-to-end test scenario runner
 */
export class E2ETestRunner {
  constructor(options = {}) {
    this.simulator = new UserInteractionSimulator(options);
    this.scenarios = new Map();
    this.verbose = options.verbose || false;
  }

  /**
   * Register a test scenario
   */
  registerScenario(name, scenario) {
    this.scenarios.set(name, scenario);
  }

  /**
   * Run a specific scenario
   */
  async runScenario(name, context = {}) {
    const scenario = this.scenarios.get(name);
    if (!scenario) {
      throw new Error(`Scenario "${name}" not found`);
    }

    if (this.verbose) {
      console.log(`Running scenario: ${name}`);
    }

    const startTime = Date.now();
    
    try {
      const result = await scenario.run(this.simulator, context);
      const endTime = Date.now();
      
      return {
        name,
        success: true,
        result,
        duration: endTime - startTime,
        timestamp: new Date().toISOString()
      };
    } catch (error) {
      const endTime = Date.now();
      
      return {
        name,
        success: false,
        error: error.message,
        stack: error.stack,
        duration: endTime - startTime,
        timestamp: new Date().toISOString()
      };
    }
  }

  /**
   * Run multiple scenarios
   */
  async runScenarios(scenarioNames, context = {}) {
    const results = {};
    
    for (const name of scenarioNames) {
      results[name] = await this.runScenario(name, context);
    }
    
    return {
      results,
      summary: this.createSummary(results),
      allPassed: Object.values(results).every(r => r.success)
    };
  }

  /**
   * Create summary of test results
   */
  createSummary(results) {
    const scenarios = Object.keys(results);
    const passed = scenarios.filter(s => results[s].success);
    const failed = scenarios.filter(s => !results[s].success);
    const totalDuration = Object.values(results).reduce((sum, r) => sum + r.duration, 0);
    
    return {
      total: scenarios.length,
      passed: passed.length,
      failed: failed.length,
      passRate: (passed.length / scenarios.length) * 100,
      totalDuration,
      averageDuration: totalDuration / scenarios.length,
      passedScenarios: passed,
      failedScenarios: failed,
      failures: failed.map(s => ({
        scenario: s,
        error: results[s].error
      }))
    };
  }
}

/**
 * Common E2E test scenarios
 */
export const commonScenarios = {
  /**
   * Complaint form submission scenario
   */
  complaintFormSubmission: {
    name: 'Complaint Form Submission',
    description: 'Complete workflow for submitting a complaint',
    
    async run(simulator, context = {}) {
      const steps = [];
      
      // Step 1: Fill in personal information
      steps.push('Filling personal information');
      const nameInput = await simulator.waitForElement('#naam');
      await simulator.type(nameInput, context.name || 'Test Gebruiker');
      
      const emailInput = await simulator.waitForElement('#email');
      await simulator.type(emailInput, context.email || 'test@example.com');
      
      // Step 2: Select category
      steps.push('Selecting category');
      const categoryTrigger = await simulator.waitForElement('[data-select-trigger]');
      await simulator.click(categoryTrigger);
      
      const categoryOption = await simulator.waitForElement('[data-value="straatverlichting"]');
      await simulator.click(categoryOption);
      
      // Step 3: Fill description
      steps.push('Filling description');
      const descriptionTextarea = await simulator.waitForElement('#beschrijving');
      await simulator.type(descriptionTextarea, context.description || 'Test beschrijving van het probleem');
      
      // Step 4: Add location (optional)
      if (context.address) {
        steps.push('Adding address');
        const addressInput = await simulator.waitForElement('#adres');
        await simulator.type(addressInput, context.address);
      }
      
      // Step 5: Upload photos (optional)
      if (context.photos) {
        steps.push('Uploading photos');
        const fileInput = await simulator.waitForElement('#fotos');
        await simulator.uploadFile(fileInput, context.photos);
      }
      
      // Step 6: Submit form
      steps.push('Submitting form');
      const submitButton = await simulator.waitForElement('#submit-btn');
      await simulator.click(submitButton);
      
      // Step 7: Wait for success message or redirect
      steps.push('Waiting for confirmation');
      await simulator.waitForCondition(
        () => {
          const successMessage = document.querySelector('.alert-success, .bg-green-50');
          const errorMessage = document.querySelector('.alert-error, .bg-red-50');
          return successMessage || errorMessage;
        },
        { timeout: 5000 }
      );
      
      return {
        steps,
        completed: true,
        formData: {
          name: nameInput.value,
          email: emailInput.value,
          description: descriptionTextarea.value,
          address: context.address || ''
        }
      };
    }
  },

  /**
   * Admin dashboard navigation scenario
   */
  adminDashboardNavigation: {
    name: 'Admin Dashboard Navigation',
    description: 'Navigate through admin dashboard features',
    
    async run(simulator, context = {}) {
      const steps = [];
      const visitedPages = [];
      
      // Step 1: Navigate to complaints list
      steps.push('Navigating to complaints list');
      const complaintsLink = await simulator.waitForElement('a[href*="admin/klachten"]');
      await simulator.click(complaintsLink);
      visitedPages.push('complaints-list');
      
      // Step 2: Filter complaints
      steps.push('Filtering complaints');
      const statusFilter = await simulator.waitForElement('#status-filter');
      await simulator.click(statusFilter);
      
      const openOption = await simulator.waitForElement('[data-value="open"]');
      await simulator.click(openOption);
      visitedPages.push('filtered-complaints');
      
      // Step 3: View complaint details
      steps.push('Viewing complaint details');
      const firstComplaint = await simulator.waitForElement('.complaint-row:first-child .view-btn');
      await simulator.click(firstComplaint);
      visitedPages.push('complaint-details');
      
      // Step 4: Update complaint status
      steps.push('Updating complaint status');
      const statusSelect = await simulator.waitForElement('#complaint-status');
      await simulator.click(statusSelect);
      
      const inProgressOption = await simulator.waitForElement('[data-value="in_behandeling"]');
      await simulator.click(inProgressOption);
      
      const saveButton = await simulator.waitForElement('#save-status-btn');
      await simulator.click(saveButton);
      
      // Step 5: Navigate to statistics
      steps.push('Navigating to statistics');
      const statsLink = await simulator.waitForElement('a[href*="admin/statistieken"]');
      await simulator.click(statsLink);
      visitedPages.push('statistics');
      
      return {
        steps,
        visitedPages,
        completed: true
      };
    }
  },

  /**
   * Map interface interaction scenario
   */
  mapInterfaceInteraction: {
    name: 'Map Interface Interaction',
    description: 'Interact with map features and complaint markers',
    
    async run(simulator, context = {}) {
      const steps = [];
      const interactions = [];
      
      // Step 1: Wait for map to load
      steps.push('Waiting for map to load');
      await simulator.waitForElement('#map');
      await simulator.waitForCondition(
        () => document.querySelector('#map .leaflet-container'),
        { timeout: 5000 }
      );
      
      // Step 2: Apply filters
      steps.push('Applying map filters');
      const categoryFilter = await simulator.waitForElement('#map-category-filter');
      await simulator.click(categoryFilter);
      
      const streetLightingOption = await simulator.waitForElement('[data-value="straatverlichting"]');
      await simulator.click(streetLightingOption);
      interactions.push('filter-applied');
      
      // Step 3: Click on complaint marker
      steps.push('Clicking complaint marker');
      const marker = await simulator.waitForElement('.leaflet-marker-icon');
      await simulator.click(marker);
      interactions.push('marker-clicked');
      
      // Step 4: View complaint popup
      steps.push('Viewing complaint popup');
      const popup = await simulator.waitForElement('.leaflet-popup-content');
      interactions.push('popup-viewed');
      
      // Step 5: Open detailed view
      steps.push('Opening detailed view');
      const detailsButton = popup.querySelector('.view-details-btn');
      if (detailsButton) {
        await simulator.click(detailsButton);
        interactions.push('details-opened');
      }
      
      // Step 6: Close popup
      steps.push('Closing popup');
      await simulator.pressKey(document.body, 'Escape');
      interactions.push('popup-closed');
      
      return {
        steps,
        interactions,
        completed: true
      };
    }
  },

  /**
   * Accessibility navigation scenario
   */
  accessibilityNavigation: {
    name: 'Accessibility Navigation',
    description: 'Navigate using keyboard and screen reader patterns',
    
    async run(simulator, context = {}) {
      const steps = [];
      const focusedElements = [];
      
      // Step 1: Tab through main navigation
      steps.push('Tabbing through main navigation');
      const navLinks = document.querySelectorAll('nav a, nav button');
      
      for (let i = 0; i < navLinks.length; i++) {
        await simulator.pressKey(document.body, 'Tab');
        const focused = document.activeElement;
        focusedElements.push({
          element: focused.tagName,
          text: focused.textContent?.trim(),
          id: focused.id,
          className: focused.className
        });
      }
      
      // Step 2: Navigate to form and fill using keyboard
      steps.push('Keyboard form navigation');
      const form = await simulator.waitForElement('form');
      const firstInput = form.querySelector('input, textarea, select');
      
      if (firstInput) {
        firstInput.focus();
        await simulator.type(firstInput, 'Keyboard input test');
        
        // Tab to next field
        await simulator.pressKey(firstInput, 'Tab');
        const secondInput = document.activeElement;
        
        if (secondInput && secondInput !== firstInput) {
          await simulator.type(secondInput, 'test@keyboard.com');
        }
      }
      
      // Step 3: Test skip links
      steps.push('Testing skip links');
      const skipLink = document.querySelector('a[href="#main-content"], .skip-link');
      if (skipLink) {
        await simulator.click(skipLink);
        focusedElements.push({
          element: 'skip-link',
          target: skipLink.getAttribute('href')
        });
      }
      
      // Step 4: Test ARIA live regions
      steps.push('Testing ARIA live regions');
      const liveRegion = document.querySelector('[aria-live]');
      if (liveRegion) {
        liveRegion.textContent = 'Test announcement for screen readers';
      }
      
      return {
        steps,
        focusedElements,
        completed: true,
        accessibilityFeatures: {
          skipLinks: !!skipLink,
          liveRegions: !!liveRegion,
          keyboardNavigation: focusedElements.length > 0
        }
      };
    }
  }
};

/**
 * E2E testing utilities
 */
export const e2eTestUtils = {
  /**
   * Create an E2E test runner
   */
  createRunner(options = {}) {
    const runner = new E2ETestRunner(options);
    
    // Register common scenarios
    Object.entries(commonScenarios).forEach(([name, scenario]) => {
      runner.registerScenario(name, scenario);
    });
    
    return runner;
  },

  /**
   * Run a complete user workflow test
   */
  async expectWorkflowToComplete(scenarioName, context = {}, options = {}) {
    const runner = this.createRunner(options);
    const result = await runner.runScenario(scenarioName, context);
    
    if (!result.success) {
      throw new Error(`E2E scenario "${scenarioName}" failed: ${result.error}`);
    }
    
    return result;
  },

  /**
   * Test multiple workflows
   */
  async expectWorkflowsToComplete(scenarioNames, context = {}, options = {}) {
    const runner = this.createRunner(options);
    const results = await runner.runScenarios(scenarioNames, context);
    
    if (!results.allPassed) {
      const failedScenarios = results.summary.failedScenarios.join(', ');
      const failures = results.summary.failures.map(f => 
        `${f.scenario}: ${f.error}`
      ).join('\n');
      
      throw new Error(
        `E2E scenarios failed: ${failedScenarios}\n${failures}`
      );
    }
    
    return results;
  },

  /**
   * Create mock files for testing file uploads
   */
  createMockFiles(count = 1, options = {}) {
    const files = [];
    
    for (let i = 0; i < count; i++) {
      const file = new File(
        [options.content || `Mock file content ${i + 1}`],
        options.name || `test-file-${i + 1}.jpg`,
        {
          type: options.type || 'image/jpeg',
          lastModified: Date.now()
        }
      );
      files.push(file);
    }
    
    return files;
  },

  /**
   * Common test scenarios
   */
  scenarios: commonScenarios
};

export default E2ETestRunner;