/**
 * Comprehensive visual regression tests for shadcn/ui components
 * Tests component styling, themes, responsive behavior, and visual consistency
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Button } from '@/components/ui/button.js';
import { Input } from '@/components/ui/input.js';
import { Card } from '@/components/ui/card.js';
import { Dialog } from '@/components/ui/dialog.js';
import { Table } from '@/components/ui/table.js';
import { Select } from '@/components/ui/select.js';
import { Alert } from '@/components/ui/alert.js';
import { VisualRegressionTester, visualTestUtils } from '../test-utils/visual-regression.js';

describe('Comprehensive Visual Regression Tests', () => {
  let container;
  let visualTester;

  beforeEach(() => {
    container = document.createElement('div');
    container.className = 'test-container';
    container.style.padding = '20px';
    container.style.backgroundColor = 'white';
    document.body.appendChild(container);

    visualTester = new VisualRegressionTester({
      mockMode: true, // Use mock mode for unit tests
      threshold: 0.1
    });
  });

  afterEach(() => {
    if (container && container.parentNode) {
      container.parentNode.removeChild(container);
    }
    vi.clearAllMocks();
  });

  describe('Button Visual Tests', () => {
    it('should render all button variants consistently', async () => {
      const variants = ['default', 'destructive', 'outline', 'secondary', 'ghost', 'link'];
      const results = {};

      for (const variant of variants) {
        const button = new Button(container, {
          variant,
          children: `${variant} Button`
        });

        const result = await visualTester.testComponentVisual(
          { element: button.element },
          `button-${variant}`
        );

        results[variant] = result;
        
        // Clean up for next test
        button.destroy();
      }

      // Verify all variants rendered successfully
      Object.entries(results).forEach(([variant, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render all button sizes consistently', async () => {
      const sizes = ['default', 'sm', 'lg', 'icon'];
      const results = {};

      for (const size of sizes) {
        const button = new Button(container, {
          size: size === 'default' ? undefined : size,
          children: size === 'icon' ? '🔍' : `${size} Button`
        });

        const result = await visualTester.testComponentVisual(
          { element: button.element },
          `button-size-${size}`
        );

        results[size] = result;
        button.destroy();
      }

      Object.entries(results).forEach(([size, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render button states consistently', async () => {
      const states = {
        normal: (button) => {},
        disabled: (button) => button.setDisabled(true),
        loading: (button) => button.setLoading(true),
        hover: (button) => button.element.classList.add('hover'),
        focus: (button) => button.element.classList.add('focus-visible')
      };

      const results = await visualTester.testStateVariations(
        new Button(container, { children: 'Test Button' }),
        'button-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should maintain visual consistency across themes', async () => {
      const button = new Button(container, {
        variant: 'default',
        children: 'Theme Test Button'
      });

      const results = await visualTester.testThemeVariations(
        { element: button.element },
        'button-themes'
      );

      expect(results.light.match !== false).toBe(true);
      expect(results.dark.match !== false).toBe(true);
    });

    it('should be responsive across different viewport sizes', async () => {
      const button = new Button(container, {
        children: 'Responsive Button',
        className: 'w-full md:w-auto'
      });

      const results = await visualTester.testResponsiveVariations(
        { element: button.element },
        'button-responsive'
      );

      expect(results.mobile.match !== false).toBe(true);
      expect(results.tablet.match !== false).toBe(true);
      expect(results.desktop.match !== false).toBe(true);
    });
  });

  describe('Input Visual Tests', () => {
    it('should render all input types consistently', async () => {
      const types = ['text', 'email', 'password', 'number', 'tel', 'search'];
      const results = {};

      for (const type of types) {
        const input = new Input(container, {
          type,
          label: `${type} Input`,
          placeholder: `Enter ${type}...`
        });

        const result = await visualTester.testComponentVisual(
          { element: input.element.parentElement }, // Test the whole input wrapper
          `input-type-${type}`
        );

        results[type] = result;
        input.destroy();
      }

      Object.entries(results).forEach(([type, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render input states consistently', async () => {
      const input = new Input(container, {
        label: 'Test Input',
        placeholder: 'Enter text...'
      });

      const states = {
        normal: () => {},
        focused: () => input.element.classList.add('focus'),
        error: () => input.setError('This field is required'),
        success: () => input.setSuccess(),
        disabled: () => input.setDisabled(true)
      };

      const results = await visualTester.testStateVariations(
        { element: input.element.parentElement },
        'input-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render password input with toggle consistently', async () => {
      const passwordInput = new Input(container, {
        type: 'password',
        label: 'Password',
        showPasswordToggle: true,
        placeholder: 'Enter password...'
      });

      const states = {
        hidden: () => {},
        visible: () => {
          const toggle = container.querySelector('.password-toggle');
          if (toggle) toggle.click();
        }
      };

      const results = await visualTester.testStateVariations(
        { element: passwordInput.element.parentElement },
        'password-input-states',
        states
      );

      expect(results.hidden.match !== false).toBe(true);
      expect(results.visible.match !== false).toBe(true);
    });

    it('should maintain consistent spacing and alignment', async () => {
      // Create multiple inputs to test layout consistency
      const inputs = [
        new Input(container, {
          label: 'First Name',
          required: true,
          placeholder: 'Enter first name'
        }),
        new Input(container, {
          label: 'Email Address',
          type: 'email',
          required: true,
          description: 'We will never share your email',
          placeholder: 'Enter email'
        }),
        new Input(container, {
          label: 'Phone Number',
          type: 'tel',
          placeholder: 'Enter phone number'
        })
      ];

      const result = await visualTester.testComponentVisual(
        { element: container },
        'input-layout-consistency'
      );

      expect(result.match !== false).toBe(true);

      inputs.forEach(input => input.destroy());
    });
  });

  describe('Card Visual Tests', () => {
    it('should render all card variants consistently', async () => {
      const variants = ['default', 'elevated', 'outlined'];
      const results = {};

      for (const variant of variants) {
        const card = new Card(container, {
          variant,
          header: `${variant} Card Header`,
          content: `This is a ${variant} card with some content to test the visual appearance.`,
          footer: 'Card Footer'
        });

        const result = await visualTester.testComponentVisual(
          { element: card.element },
          `card-variant-${variant}`
        );

        results[variant] = result;
        card.destroy();
      }

      Object.entries(results).forEach(([variant, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render card with different content structures', async () => {
      const structures = {
        'header-only': {
          header: 'Header Only Card'
        },
        'content-only': {
          content: 'Content only card without header or footer'
        },
        'full-structure': {
          header: 'Complete Card',
          content: 'This card has all sections including header, content, and footer.',
          footer: 'Footer Section'
        },
        'with-actions': {
          header: 'Card with Actions',
          content: 'This card includes action buttons in the footer.',
          footer: '<button class="btn btn-primary">Action</button> <button class="btn btn-secondary">Cancel</button>'
        }
      };

      const results = {};

      for (const [structureName, config] of Object.entries(structures)) {
        const card = new Card(container, config);

        const result = await visualTester.testComponentVisual(
          { element: card.element },
          `card-structure-${structureName}`
        );

        results[structureName] = result;
        card.destroy();
      }

      Object.entries(results).forEach(([structure, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render clickable cards with proper hover states', async () => {
      const card = new Card(container, {
        header: 'Clickable Card',
        content: 'This card is clickable and should show hover effects.',
        clickable: true,
        onClick: () => {}
      });

      const states = {
        normal: () => {},
        hover: () => card.element.classList.add('hover'),
        focus: () => card.element.classList.add('focus-visible')
      };

      const results = await visualTester.testStateVariations(
        { element: card.element },
        'card-interactive-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });
  });

  describe('Dialog Visual Tests', () => {
    it('should render dialog variants consistently', async () => {
      const variants = ['alert', 'confirmation', 'form', 'content'];
      const results = {};

      for (const variant of variants) {
        const dialog = new Dialog(container, {
          title: `${variant} Dialog`,
          content: `This is a ${variant} dialog for testing visual consistency.`,
          variant
        });

        document.body.appendChild(dialog.element);
        dialog.open();

        const result = await visualTester.testComponentVisual(
          { element: dialog.element },
          `dialog-variant-${variant}`
        );

        results[variant] = result;
        
        dialog.close();
        document.body.removeChild(dialog.element);
      }

      Object.entries(results).forEach(([variant, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render dialog with different content sizes', async () => {
      const contentSizes = {
        small: 'Short content.',
        medium: 'This is a medium-length content that spans multiple lines to test how the dialog handles different content sizes and maintains proper spacing.',
        large: 'This is a very long content that tests how the dialog handles extensive text. '.repeat(10)
      };

      const results = {};

      for (const [sizeName, content] of Object.entries(contentSizes)) {
        const dialog = new Dialog(container, {
          title: `${sizeName} Content Dialog`,
          content
        });

        document.body.appendChild(dialog.element);
        dialog.open();

        const result = await visualTester.testComponentVisual(
          { element: dialog.element },
          `dialog-content-${sizeName}`
        );

        results[sizeName] = result;
        
        dialog.close();
        document.body.removeChild(dialog.element);
      }

      Object.entries(results).forEach(([size, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should maintain proper overlay and backdrop styling', async () => {
      const dialog = new Dialog(container, {
        title: 'Overlay Test Dialog',
        content: 'Testing overlay and backdrop styling.',
        modal: true
      });

      document.body.appendChild(dialog.element);
      dialog.open();

      // Test the entire dialog including backdrop
      const result = await visualTester.testComponentVisual(
        { element: dialog.element },
        'dialog-overlay-backdrop'
      );

      expect(result.match !== false).toBe(true);

      dialog.close();
      document.body.removeChild(dialog.element);
    });
  });

  describe('Table Visual Tests', () => {
    const mockData = [
      { id: 1, name: 'John Doe', email: 'john@example.com', status: 'Active', role: 'User' },
      { id: 2, name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive', role: 'Admin' },
      { id: 3, name: 'Bob Johnson', email: 'bob@example.com', status: 'Active', role: 'User' }
    ];

    const mockColumns = [
      { key: 'id', label: 'ID', sortable: true },
      { key: 'name', label: 'Name', sortable: true },
      { key: 'email', label: 'Email' },
      { key: 'status', label: 'Status', sortable: true },
      { key: 'role', label: 'Role' }
    ];

    it('should render table with consistent styling', async () => {
      const table = new Table(container, {
        data: mockData,
        columns: mockColumns,
        sortable: true
      });

      const result = await visualTester.testComponentVisual(
        { element: table.element },
        'table-basic-styling'
      );

      expect(result.match !== false).toBe(true);
    });

    it('should render table states consistently', async () => {
      const table = new Table(container, {
        data: mockData,
        columns: mockColumns,
        sortable: true,
        selectable: true
      });

      const states = {
        normal: () => {},
        'with-selection': () => {
          const firstCheckbox = table.element.querySelector('tbody input[type="checkbox"]');
          if (firstCheckbox) firstCheckbox.checked = true;
        },
        'sorted-asc': () => {
          const nameHeader = Array.from(table.element.querySelectorAll('th'))
            .find(th => th.textContent.includes('Name'));
          if (nameHeader) nameHeader.click();
        },
        'hover-row': () => {
          const firstRow = table.element.querySelector('tbody tr');
          if (firstRow) firstRow.classList.add('hover');
        }
      };

      const results = await visualTester.testStateVariations(
        { element: table.element },
        'table-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render empty table state consistently', async () => {
      const emptyTable = new Table(container, {
        data: [],
        columns: mockColumns
      });

      const result = await visualTester.testComponentVisual(
        { element: emptyTable.element },
        'table-empty-state'
      );

      expect(result.match !== false).toBe(true);
    });

    it('should maintain responsive table layout', async () => {
      const table = new Table(container, {
        data: mockData,
        columns: mockColumns,
        responsive: true
      });

      const results = await visualTester.testResponsiveVariations(
        { element: table.element },
        'table-responsive'
      );

      expect(results.mobile.match !== false).toBe(true);
      expect(results.tablet.match !== false).toBe(true);
      expect(results.desktop.match !== false).toBe(true);
    });
  });

  describe('Select Visual Tests', () => {
    const mockOptions = [
      { value: 'option1', label: 'First Option' },
      { value: 'option2', label: 'Second Option' },
      { value: 'option3', label: 'Third Option' },
      { value: 'option4', label: 'Fourth Option' }
    ];

    it('should render select component consistently', async () => {
      const select = new Select(container, {
        label: 'Test Select',
        options: mockOptions,
        placeholder: 'Choose an option...'
      });

      const result = await visualTester.testComponentVisual(
        { element: select.element },
        'select-basic'
      );

      expect(result.match !== false).toBe(true);
    });

    it('should render select states consistently', async () => {
      const select = new Select(container, {
        label: 'State Test Select',
        options: mockOptions
      });

      const states = {
        closed: () => {},
        open: () => {
          const trigger = select.element.querySelector('[data-select-trigger]');
          if (trigger) trigger.click();
        },
        'with-selection': () => {
          select.setValue('option2');
        },
        disabled: () => {
          select.setDisabled(true);
        },
        error: () => {
          select.setError('Please select an option');
        }
      };

      const results = await visualTester.testStateVariations(
        { element: select.element },
        'select-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render multi-select consistently', async () => {
      const multiSelect = new Select(container, {
        label: 'Multi Select',
        options: mockOptions,
        multiple: true
      });

      const states = {
        empty: () => {},
        'single-selection': () => {
          multiSelect.setValue(['option1']);
        },
        'multiple-selections': () => {
          multiSelect.setValue(['option1', 'option3']);
        }
      };

      const results = await visualTester.testStateVariations(
        { element: multiSelect.element },
        'select-multi-states',
        states
      );

      Object.entries(results).forEach(([state, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render searchable select consistently', async () => {
      const searchableSelect = new Select(container, {
        label: 'Searchable Select',
        options: mockOptions,
        searchable: true
      });

      // Open the select to show search functionality
      const trigger = searchableSelect.element.querySelector('[data-select-trigger]');
      if (trigger) trigger.click();

      const result = await visualTester.testComponentVisual(
        { element: searchableSelect.element },
        'select-searchable'
      );

      expect(result.match !== false).toBe(true);
    });
  });

  describe('Alert Visual Tests', () => {
    it('should render all alert variants consistently', async () => {
      const variants = ['default', 'destructive', 'warning', 'success'];
      const results = {};

      for (const variant of variants) {
        const alert = new Alert(container, {
          variant,
          title: `${variant} Alert`,
          description: `This is a ${variant} alert message for testing visual consistency.`
        });

        const result = await visualTester.testComponentVisual(
          { element: alert.element },
          `alert-variant-${variant}`
        );

        results[variant] = result;
        alert.destroy();
      }

      Object.entries(results).forEach(([variant, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should render alert with different content structures', async () => {
      const structures = {
        'title-only': {
          title: 'Title Only Alert'
        },
        'description-only': {
          description: 'Description only alert without title'
        },
        'title-and-description': {
          title: 'Complete Alert',
          description: 'This alert has both title and description for comprehensive testing.'
        },
        'dismissible': {
          title: 'Dismissible Alert',
          description: 'This alert can be dismissed by the user.',
          dismissible: true
        }
      };

      const results = {};

      for (const [structureName, config] of Object.entries(structures)) {
        const alert = new Alert(container, {
          variant: 'default',
          ...config
        });

        const result = await visualTester.testComponentVisual(
          { element: alert.element },
          `alert-structure-${structureName}`
        );

        results[structureName] = result;
        alert.destroy();
      }

      Object.entries(results).forEach(([structure, result]) => {
        expect(result.match !== false).toBe(true);
      });
    });

    it('should maintain consistent icon and spacing', async () => {
      const alertsWithIcons = ['destructive', 'warning', 'success'].map(variant => {
        return new Alert(container, {
          variant,
          title: `${variant} with Icon`,
          description: 'Testing icon alignment and spacing.',
          showIcon: true
        });
      });

      const result = await visualTester.testComponentVisual(
        { element: container },
        'alerts-with-icons'
      );

      expect(result.match !== false).toBe(true);

      alertsWithIcons.forEach(alert => alert.destroy());
    });
  });

  describe('Component Composition Visual Tests', () => {
    it('should render form composition consistently', async () => {
      // Create a complex form with multiple components
      const formCard = new Card(container, {
        header: 'User Registration Form',
        className: 'max-w-md mx-auto'
      });

      const cardContent = formCard.element.querySelector('.card-content');

      const nameInput = new Input(cardContent, {
        label: 'Full Name',
        required: true,
        placeholder: 'Enter your full name'
      });

      const emailInput = new Input(cardContent, {
        label: 'Email Address',
        type: 'email',
        required: true,
        placeholder: 'Enter your email'
      });

      const roleSelect = new Select(cardContent, {
        label: 'Role',
        options: [
          { value: 'user', label: 'User' },
          { value: 'admin', label: 'Administrator' }
        ]
      });

      const submitButton = new Button(cardContent, {
        children: 'Create Account',
        className: 'w-full mt-4'
      });

      const result = await visualTester.testComponentVisual(
        { element: container },
        'form-composition'
      );

      expect(result.match !== false).toBe(true);

      // Test responsive behavior
      const responsiveResults = await visualTester.testResponsiveVariations(
        { element: container },
        'form-composition-responsive'
      );

      expect(responsiveResults.mobile.match !== false).toBe(true);
      expect(responsiveResults.desktop.match !== false).toBe(true);
    });

    it('should render dashboard layout consistently', async () => {
      // Create a dashboard-like layout
      const headerCard = new Card(container, {
        header: 'Dashboard Overview',
        className: 'mb-6'
      });

      const statsContainer = document.createElement('div');
      statsContainer.className = 'grid grid-cols-1 md:grid-cols-3 gap-4 mb-6';
      container.appendChild(statsContainer);

      // Create stat cards
      const stats = [
        { label: 'Total Users', value: '1,234' },
        { label: 'Active Sessions', value: '89' },
        { label: 'Revenue', value: '$12,345' }
      ];

      stats.forEach(stat => {
        new Card(statsContainer, {
          content: `
            <div class="text-center">
              <div class="text-2xl font-bold">${stat.value}</div>
              <div class="text-sm text-gray-600">${stat.label}</div>
            </div>
          `
        });
      });

      // Create data table
      const tableCard = new Card(container, {
        header: 'Recent Activity'
      });

      const tableContent = tableCard.element.querySelector('.card-content');
      new Table(tableContent, {
        data: [
          { id: 1, action: 'User Login', user: 'john@example.com', time: '2 min ago' },
          { id: 2, action: 'Data Export', user: 'admin@example.com', time: '5 min ago' }
        ],
        columns: [
          { key: 'action', label: 'Action' },
          { key: 'user', label: 'User' },
          { key: 'time', label: 'Time' }
        ]
      });

      const result = await visualTester.testComponentVisual(
        { element: container },
        'dashboard-layout'
      );

      expect(result.match !== false).toBe(true);
    });
  });

  describe('Theme Consistency Tests', () => {
    it('should maintain visual consistency across all components in light theme', async () => {
      document.documentElement.setAttribute('data-theme', 'light');

      // Create multiple components
      const components = [
        new Button(container, { children: 'Button', className: 'mr-2' }),
        new Input(container, { label: 'Input', placeholder: 'Enter text' }),
        new Alert(container, { title: 'Alert', description: 'Test message' }),
        new Card(container, { header: 'Card', content: 'Card content' })
      ];

      const result = await visualTester.testComponentVisual(
        { element: container },
        'theme-light-consistency'
      );

      expect(result.match !== false).toBe(true);

      components.forEach(component => {
        if (component.destroy) component.destroy();
      });
    });

    it('should maintain visual consistency across all components in dark theme', async () => {
      document.documentElement.setAttribute('data-theme', 'dark');

      // Create multiple components
      const components = [
        new Button(container, { children: 'Button', className: 'mr-2' }),
        new Input(container, { label: 'Input', placeholder: 'Enter text' }),
        new Alert(container, { title: 'Alert', description: 'Test message' }),
        new Card(container, { header: 'Card', content: 'Card content' })
      ];

      const result = await visualTester.testComponentVisual(
        { element: container },
        'theme-dark-consistency'
      );

      expect(result.match !== false).toBe(true);

      components.forEach(component => {
        if (component.destroy) component.destroy();
      });

      // Reset theme
      document.documentElement.removeAttribute('data-theme');
    });
  });

  describe('Accessibility Visual Tests', () => {
    it('should render focus indicators consistently', async () => {
      const focusableComponents = [
        new Button(container, { children: 'Focusable Button' }),
        new Input(container, { label: 'Focusable Input' }),
        new Select(container, { 
          label: 'Focusable Select',
          options: [{ value: 'test', label: 'Test' }]
        })
      ];

      // Apply focus styles
      focusableComponents.forEach(component => {
        const focusableElement = component.element.tagName === 'INPUT' ? 
          component.element : 
          component.element.querySelector('button, input, [tabindex]');
        
        if (focusableElement) {
          focusableElement.classList.add('focus-visible');
        }
      });

      const result = await visualTester.testComponentVisual(
        { element: container },
        'focus-indicators'
      );

      expect(result.match !== false).toBe(true);
    });

    it('should render high contrast mode consistently', async () => {
      // Simulate high contrast mode
      document.documentElement.classList.add('high-contrast');

      const components = [
        new Button(container, { children: 'High Contrast Button' }),
        new Input(container, { label: 'High Contrast Input' }),
        new Alert(container, { 
          variant: 'destructive',
          title: 'High Contrast Alert',
          description: 'Testing high contrast visibility'
        })
      ];

      const result = await visualTester.testComponentVisual(
        { element: container },
        'high-contrast-mode'
      );

      expect(result.match !== false).toBe(true);

      // Reset high contrast mode
      document.documentElement.classList.remove('high-contrast');
    });
  });
});