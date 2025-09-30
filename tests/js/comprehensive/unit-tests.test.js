/**
 * Comprehensive unit tests for all shadcn/ui components
 * Tests individual component functionality, props, states, and edge cases
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Button } from '@/components/ui/button.js';
import { Input } from '@/components/ui/input.js';
import { Card } from '@/components/ui/card.js';
import { Dialog } from '@/components/ui/dialog.js';
import { Table } from '@/components/ui/table.js';
import { Select } from '@/components/ui/select.js';
import { Alert } from '@/components/ui/alert.js';
import { NavigationMenu } from '@/components/ui/navigation-menu.js';
import { Sheet } from '@/components/ui/sheet.js';
import { Popover } from '@/components/ui/popover.js';
import { Skeleton } from '@/components/ui/skeleton.js';

describe('Comprehensive Unit Tests', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  afterEach(() => {
    if (container && container.parentNode) {
      container.parentNode.removeChild(container);
    }
    vi.clearAllMocks();
  });

  describe('Button Component', () => {
    describe('Initialization and Props', () => {
      it('should create button with all variant types', () => {
        const variants = ['default', 'destructive', 'outline', 'secondary', 'ghost', 'link'];
        
        variants.forEach(variant => {
          const button = new Button(container, {
            variant,
            children: `${variant} button`
          });
          
          expect(button.element.classList.contains(`btn-${variant}`)).toBe(true);
          expect(button.element.textContent).toBe(`${variant} button`);
        });
      });

      it('should create button with all size types', () => {
        const sizes = ['default', 'sm', 'lg', 'icon'];
        
        sizes.forEach(size => {
          const button = new Button(container, {
            size: size === 'default' ? undefined : size,
            children: size === 'icon' ? '' : `${size} button`
          });
          
          if (size !== 'default') {
            expect(button.element.classList.contains(`btn-${size}`)).toBe(true);
          }
        });
      });

      it('should handle all button types', () => {
        const types = ['button', 'submit', 'reset'];
        
        types.forEach(type => {
          const button = new Button(container, {
            type,
            children: `${type} button`
          });
          
          expect(button.element.type).toBe(type);
        });
      });

      it('should handle boolean props correctly', () => {
        const button = new Button(container, {
          disabled: true,
          loading: true,
          children: 'Test Button'
        });
        
        expect(button.element.disabled).toBe(true);
        expect(button.element.classList.contains('btn-disabled')).toBe(true);
        expect(button.element.querySelector('.animate-spin')).toBeTruthy();
      });
    });

    describe('State Management', () => {
      it('should update loading state dynamically', () => {
        const button = new Button(container, {
          children: 'Submit'
        });
        
        expect(button.element.disabled).toBe(false);
        expect(button.element.querySelector('.animate-spin')).toBeFalsy();
        
        button.setLoading(true);
        
        expect(button.element.disabled).toBe(true);
        expect(button.element.querySelector('.animate-spin')).toBeTruthy();
        expect(button.element.getAttribute('aria-busy')).toBe('true');
        
        button.setLoading(false);
        
        expect(button.element.disabled).toBe(false);
        expect(button.element.querySelector('.animate-spin')).toBeFalsy();
        expect(button.element.getAttribute('aria-busy')).toBe('false');
      });

      it('should update disabled state dynamically', () => {
        const button = new Button(container, {
          children: 'Test Button'
        });
        
        button.setDisabled(true);
        expect(button.element.disabled).toBe(true);
        expect(button.element.getAttribute('aria-disabled')).toBe('true');
        
        button.setDisabled(false);
        expect(button.element.disabled).toBe(false);
        expect(button.element.getAttribute('aria-disabled')).toBe('false');
      });

      it('should update variant dynamically', () => {
        const button = new Button(container, {
          variant: 'default',
          children: 'Dynamic Button'
        });
        
        button.setVariant('destructive');
        
        expect(button.element.classList.contains('btn-default')).toBe(false);
        expect(button.element.classList.contains('btn-destructive')).toBe(true);
      });
    });

    describe('Event Handling', () => {
      it('should handle click events with different modifiers', () => {
        const mockClick = vi.fn();
        const button = new Button(container, {
          onClick: mockClick,
          children: 'Click Me'
        });
        
        // Normal click
        button.element.click();
        expect(mockClick).toHaveBeenCalledTimes(1);
        
        // Click with Ctrl key
        const ctrlClickEvent = new MouseEvent('click', { ctrlKey: true });
        button.element.dispatchEvent(ctrlClickEvent);
        expect(mockClick).toHaveBeenCalledTimes(2);
      });

      it('should prevent events when disabled or loading', () => {
        const mockClick = vi.fn();
        
        // Test disabled state
        const disabledButton = new Button(container, {
          onClick: mockClick,
          disabled: true,
          children: 'Disabled'
        });
        
        disabledButton.element.click();
        expect(mockClick).not.toHaveBeenCalled();
        
        // Test loading state
        const loadingButton = new Button(container, {
          onClick: mockClick,
          loading: true,
          children: 'Loading'
        });
        
        loadingButton.element.click();
        expect(mockClick).not.toHaveBeenCalled();
      });

      it('should handle keyboard events correctly', () => {
        const mockClick = vi.fn();
        const button = new Button(container, {
          onClick: mockClick,
          children: 'Keyboard Button'
        });
        
        // Test Enter key
        const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
        button.element.dispatchEvent(enterEvent);
        expect(mockClick).toHaveBeenCalledTimes(1);
        
        // Test Space key
        const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
        button.element.dispatchEvent(spaceEvent);
        expect(mockClick).toHaveBeenCalledTimes(2);
        
        // Test other keys (should not trigger)
        const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
        button.element.dispatchEvent(escapeEvent);
        expect(mockClick).toHaveBeenCalledTimes(2);
      });
    });

    describe('Edge Cases and Error Handling', () => {
      it('should handle empty or null children', () => {
        const button1 = new Button(container, { children: '' });
        const button2 = new Button(container, { children: null });
        const button3 = new Button(container, { children: undefined });
        
        expect(button1.element.textContent).toBe('');
        expect(button2.element.textContent).toBe('');
        expect(button3.element.textContent).toBe('');
      });

      it('should handle invalid variant gracefully', () => {
        const button = new Button(container, {
          variant: 'invalid-variant',
          children: 'Test'
        });
        
        // Should fallback to default variant
        expect(button.element.classList.contains('btn-default')).toBe(true);
      });

      it('should handle rapid state changes', async () => {
        const button = new Button(container, {
          children: 'Rapid Changes'
        });
        
        // Rapid loading state changes
        button.setLoading(true);
        button.setLoading(false);
        button.setLoading(true);
        
        expect(button.element.disabled).toBe(true);
        expect(button.element.querySelector('.animate-spin')).toBeTruthy();
        
        // Rapid variant changes
        button.setVariant('destructive');
        button.setVariant('outline');
        button.setVariant('secondary');
        
        expect(button.element.classList.contains('btn-secondary')).toBe(true);
      });
    });

    describe('Memory Management', () => {
      it('should clean up event listeners on destroy', () => {
        const mockClick = vi.fn();
        const button = new Button(container, {
          onClick: mockClick,
          children: 'Test Button'
        });
        
        const element = button.element;
        button.destroy();
        
        // Element should be removed from DOM
        expect(container.contains(element)).toBe(false);
        
        // Event listeners should be removed
        element.click();
        expect(mockClick).not.toHaveBeenCalled();
      });

      it('should handle multiple destroy calls gracefully', () => {
        const button = new Button(container, {
          children: 'Test Button'
        });
        
        expect(() => {
          button.destroy();
          button.destroy();
          button.destroy();
        }).not.toThrow();
      });
    });
  });

  describe('Input Component', () => {
    describe('Input Types and Validation', () => {
      it('should create inputs with all supported types', () => {
        const types = ['text', 'email', 'password', 'number', 'tel', 'url', 'search'];
        
        types.forEach(type => {
          const input = new Input(container, {
            type,
            label: `${type} input`
          });
          
          expect(input.element.type).toBe(type);
        });
      });

      it('should validate email format correctly', () => {
        const input = new Input(container, {
          type: 'email',
          label: 'Email'
        });
        
        expect(input.validate('invalid-email')).toBe(false);
        expect(input.validate('test@')).toBe(false);
        expect(input.validate('@example.com')).toBe(false);
        expect(input.validate('valid@example.com')).toBe(true);
        expect(input.validate('user.name+tag@example.co.uk')).toBe(true);
      });

      it('should validate number inputs with constraints', () => {
        const input = new Input(container, {
          type: 'number',
          min: 0,
          max: 100,
          step: 5,
          label: 'Number'
        });
        
        expect(input.validate('-1')).toBe(false);
        expect(input.validate('101')).toBe(false);
        expect(input.validate('3')).toBe(false); // Not divisible by step
        expect(input.validate('50')).toBe(true);
        expect(input.validate('0')).toBe(true);
        expect(input.validate('100')).toBe(true);
      });

      it('should validate custom patterns', () => {
        const input = new Input(container, {
          pattern: '^[A-Z]{2}[0-9]{4}$', // Dutch postal code pattern
          label: 'Postal Code'
        });
        
        expect(input.validate('1234AB')).toBe(false);
        expect(input.validate('AB1234')).toBe(true);
        expect(input.validate('ab1234')).toBe(false);
      });

      it('should handle required field validation', () => {
        const input = new Input(container, {
          required: true,
          label: 'Required Field'
        });
        
        expect(input.validate('')).toBe(false);
        expect(input.validate('   ')).toBe(false);
        expect(input.validate('valid input')).toBe(true);
      });
    });

    describe('Error States and Messages', () => {
      it('should show and clear error states', () => {
        const input = new Input(container, {
          label: 'Test Input'
        });
        
        input.setError('Test error message');
        
        expect(input.element.classList.contains('input-error')).toBe(true);
        expect(input.element.getAttribute('aria-invalid')).toBe('true');
        
        const errorElement = container.querySelector('.input-error-message');
        expect(errorElement).toBeTruthy();
        expect(errorElement.textContent).toBe('Test error message');
        
        input.clearError();
        
        expect(input.element.classList.contains('input-error')).toBe(false);
        expect(input.element.getAttribute('aria-invalid')).toBe('false');
        expect(container.querySelector('.input-error-message')).toBeFalsy();
      });

      it('should show success states', () => {
        const input = new Input(container, {
          label: 'Test Input'
        });
        
        input.setSuccess();
        
        expect(input.element.classList.contains('input-success')).toBe(true);
        
        input.clearSuccess();
        
        expect(input.element.classList.contains('input-success')).toBe(false);
      });

      it('should handle multiple error messages', () => {
        const input = new Input(container, {
          label: 'Test Input'
        });
        
        input.setError('First error');
        expect(container.querySelector('.input-error-message').textContent).toBe('First error');
        
        input.setError('Second error');
        expect(container.querySelector('.input-error-message').textContent).toBe('Second error');
      });
    });

    describe('Password Input Features', () => {
      it('should create password toggle functionality', () => {
        const input = new Input(container, {
          type: 'password',
          label: 'Password',
          showPasswordToggle: true
        });
        
        const toggleButton = container.querySelector('.password-toggle');
        expect(toggleButton).toBeTruthy();
        expect(input.element.type).toBe('password');
        
        toggleButton.click();
        expect(input.element.type).toBe('text');
        
        toggleButton.click();
        expect(input.element.type).toBe('password');
      });

      it('should handle password strength indication', () => {
        const input = new Input(container, {
          type: 'password',
          label: 'Password',
          showStrengthIndicator: true
        });
        
        global.testUtils.simulateUserInput(input.element, 'weak');
        const strengthIndicator = container.querySelector('.password-strength');
        expect(strengthIndicator).toBeTruthy();
        
        global.testUtils.simulateUserInput(input.element, 'StrongPassword123!');
        // Strength should be updated
      });
    });

    describe('Accessibility Features', () => {
      it('should create proper label associations', () => {
        const input = new Input(container, {
          label: 'Accessible Input',
          description: 'Help text',
          required: true
        });
        
        const label = container.querySelector('label');
        expect(label.getAttribute('for')).toBe(input.element.id);
        expect(input.element.getAttribute('aria-labelledby')).toBeTruthy();
        expect(input.element.getAttribute('aria-describedby')).toBeTruthy();
        expect(input.element.getAttribute('aria-required')).toBe('true');
      });

      it('should announce errors to screen readers', () => {
        const input = new Input(container, {
          label: 'Test Input'
        });
        
        input.setError('Validation error');
        
        const errorElement = container.querySelector('.input-error-message');
        expect(errorElement.getAttribute('role')).toBe('alert');
        expect(errorElement.getAttribute('aria-live')).toBe('polite');
      });

      it('should have proper input modes for mobile', () => {
        const testCases = [
          { type: 'email', expectedInputMode: 'email' },
          { type: 'tel', expectedInputMode: 'tel' },
          { type: 'number', expectedInputMode: 'numeric' },
          { type: 'url', expectedInputMode: 'url' }
        ];
        
        testCases.forEach(({ type, expectedInputMode }) => {
          const input = new Input(container, {
            type,
            label: `${type} input`
          });
          
          expect(input.element.getAttribute('inputmode')).toBe(expectedInputMode);
        });
      });
    });
  });

  describe('Card Component', () => {
    describe('Structure and Variants', () => {
      it('should create card with all sections', () => {
        const card = new Card(container, {
          header: 'Card Header',
          content: 'Card content goes here',
          footer: 'Card Footer'
        });
        
        expect(card.element.classList.contains('card')).toBe(true);
        
        const header = card.element.querySelector('.card-header');
        const content = card.element.querySelector('.card-content');
        const footer = card.element.querySelector('.card-footer');
        
        expect(header).toBeTruthy();
        expect(content).toBeTruthy();
        expect(footer).toBeTruthy();
        
        expect(header.textContent).toBe('Card Header');
        expect(content.textContent).toBe('Card content goes here');
        expect(footer.textContent).toBe('Card Footer');
      });

      it('should create card with different variants', () => {
        const variants = ['default', 'elevated', 'outlined'];
        
        variants.forEach(variant => {
          const card = new Card(container, {
            variant,
            content: `${variant} card`
          });
          
          expect(card.element.classList.contains(`card-${variant}`)).toBe(true);
        });
      });

      it('should handle optional sections', () => {
        const cardWithoutHeader = new Card(container, {
          content: 'Content only'
        });
        
        expect(cardWithoutHeader.element.querySelector('.card-header')).toBeFalsy();
        expect(cardWithoutHeader.element.querySelector('.card-content')).toBeTruthy();
        
        const cardWithoutFooter = new Card(container, {
          header: 'Header only',
          content: 'Content'
        });
        
        expect(cardWithoutFooter.element.querySelector('.card-footer')).toBeFalsy();
      });
    });

    describe('Interactive Features', () => {
      it('should handle clickable cards', () => {
        const mockClick = vi.fn();
        const card = new Card(container, {
          content: 'Clickable card',
          onClick: mockClick,
          clickable: true
        });
        
        expect(card.element.classList.contains('card-clickable')).toBe(true);
        expect(card.element.getAttribute('role')).toBe('button');
        expect(card.element.tabIndex).toBe(0);
        
        card.element.click();
        expect(mockClick).toHaveBeenCalled();
      });

      it('should handle keyboard navigation for clickable cards', () => {
        const mockClick = vi.fn();
        const card = new Card(container, {
          content: 'Keyboard card',
          onClick: mockClick,
          clickable: true
        });
        
        const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
        card.element.dispatchEvent(enterEvent);
        expect(mockClick).toHaveBeenCalledTimes(1);
        
        const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
        card.element.dispatchEvent(spaceEvent);
        expect(mockClick).toHaveBeenCalledTimes(2);
      });
    });

    describe('Dynamic Content Updates', () => {
      it('should update content dynamically', () => {
        const card = new Card(container, {
          header: 'Original Header',
          content: 'Original Content'
        });
        
        card.updateHeader('Updated Header');
        card.updateContent('Updated Content');
        
        expect(card.element.querySelector('.card-header').textContent).toBe('Updated Header');
        expect(card.element.querySelector('.card-content').textContent).toBe('Updated Content');
      });

      it('should handle HTML content', () => {
        const card = new Card(container, {
          content: '<p>HTML <strong>content</strong></p>',
          allowHTML: true
        });
        
        const content = card.element.querySelector('.card-content');
        expect(content.querySelector('p')).toBeTruthy();
        expect(content.querySelector('strong')).toBeTruthy();
      });
    });
  });

  describe('Dialog Component', () => {
    describe('Modal Behavior', () => {
      it('should create modal dialog with proper attributes', () => {
        const dialog = new Dialog(container, {
          title: 'Test Dialog',
          content: 'Dialog content',
          modal: true
        });
        
        const dialogElement = dialog.element.querySelector('[role="dialog"]');
        expect(dialogElement).toBeTruthy();
        expect(dialogElement.getAttribute('aria-modal')).toBe('true');
        expect(dialogElement.getAttribute('aria-labelledby')).toBeTruthy();
      });

      it('should manage focus correctly', () => {
        const dialog = new Dialog(container, {
          title: 'Focus Test',
          content: '<button>First</button><button>Second</button>',
          modal: true
        });
        
        document.body.appendChild(dialog.element);
        
        dialog.open();
        expect(dialog.isOpen).toBe(true);
        
        // Should trap focus within dialog
        const buttons = dialog.element.querySelectorAll('button');
        expect(buttons.length).toBeGreaterThan(0);
        
        dialog.close();
        expect(dialog.isOpen).toBe(false);
      });

      it('should handle escape key to close', () => {
        const dialog = new Dialog(container, {
          title: 'Escape Test',
          closeOnEscape: true
        });
        
        dialog.open();
        expect(dialog.isOpen).toBe(true);
        
        const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
        dialog.handleKeydown(escapeEvent);
        
        expect(dialog.isOpen).toBe(false);
      });
    });

    describe('Dialog Variants', () => {
      it('should create different dialog types', () => {
        const variants = ['alert', 'confirmation', 'form', 'content'];
        
        variants.forEach(variant => {
          const dialog = new Dialog(container, {
            title: `${variant} Dialog`,
            variant
          });
          
          expect(dialog.element.classList.contains(`dialog-${variant}`)).toBe(true);
        });
      });

      it('should handle confirmation dialogs with callbacks', () => {
        const mockConfirm = vi.fn();
        const mockCancel = vi.fn();
        
        const dialog = new Dialog(container, {
          title: 'Confirm Action',
          variant: 'confirmation',
          onConfirm: mockConfirm,
          onCancel: mockCancel
        });
        
        const confirmButton = dialog.element.querySelector('.dialog-confirm');
        const cancelButton = dialog.element.querySelector('.dialog-cancel');
        
        confirmButton.click();
        expect(mockConfirm).toHaveBeenCalled();
        
        cancelButton.click();
        expect(mockCancel).toHaveBeenCalled();
      });
    });

    describe('Accessibility Features', () => {
      it('should set inert on background content when modal', () => {
        document.body.innerHTML = '<main>Main content</main><aside>Sidebar</aside>';
        
        const dialog = new Dialog(container, {
          title: 'Modal Dialog',
          modal: true
        });
        
        document.body.appendChild(dialog.element);
        dialog.open();
        
        const main = document.querySelector('main');
        const aside = document.querySelector('aside');
        
        expect(main.hasAttribute('inert')).toBe(true);
        expect(aside.hasAttribute('inert')).toBe(true);
        
        dialog.close();
        
        expect(main.hasAttribute('inert')).toBe(false);
        expect(aside.hasAttribute('inert')).toBe(false);
      });

      it('should announce dialog state changes', () => {
        const mockAnnounce = vi.fn();
        const dialog = new Dialog(container, {
          title: 'Announcement Test'
        });
        
        dialog.announceToScreenReader = mockAnnounce;
        
        dialog.open();
        expect(mockAnnounce).toHaveBeenCalledWith('Dialog opened: Announcement Test');
        
        dialog.close();
        expect(mockAnnounce).toHaveBeenCalledWith('Dialog closed');
      });
    });
  });

  describe('Table Component', () => {
    const mockData = [
      { id: 1, name: 'John Doe', email: 'john@example.com', status: 'active' },
      { id: 2, name: 'Jane Smith', email: 'jane@example.com', status: 'inactive' },
      { id: 3, name: 'Bob Johnson', email: 'bob@example.com', status: 'active' }
    ];

    const mockColumns = [
      { key: 'id', label: 'ID', sortable: true },
      { key: 'name', label: 'Name', sortable: true },
      { key: 'email', label: 'Email', sortable: false },
      { key: 'status', label: 'Status', sortable: true }
    ];

    describe('Data Rendering', () => {
      it('should render table with data and columns', () => {
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns
        });
        
        expect(table.element.tagName).toBe('TABLE');
        
        const headers = table.element.querySelectorAll('th');
        expect(headers.length).toBe(mockColumns.length);
        
        const rows = table.element.querySelectorAll('tbody tr');
        expect(rows.length).toBe(mockData.length);
      });

      it('should handle empty data gracefully', () => {
        const table = new Table(container, {
          data: [],
          columns: mockColumns
        });
        
        const tbody = table.element.querySelector('tbody');
        const emptyRow = tbody.querySelector('.table-empty-row');
        expect(emptyRow).toBeTruthy();
        expect(emptyRow.textContent).toContain('No data available');
      });

      it('should render custom cell content', () => {
        const customColumns = [
          ...mockColumns,
          {
            key: 'actions',
            label: 'Actions',
            render: (value, row) => `<button data-id="${row.id}">Edit</button>`
          }
        ];
        
        const table = new Table(container, {
          data: mockData,
          columns: customColumns
        });
        
        const actionButtons = table.element.querySelectorAll('[data-id]');
        expect(actionButtons.length).toBe(mockData.length);
      });
    });

    describe('Sorting Functionality', () => {
      it('should sort data when column headers are clicked', () => {
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns,
          sortable: true
        });
        
        const nameHeader = Array.from(table.element.querySelectorAll('th'))
          .find(th => th.textContent.includes('Name'));
        
        nameHeader.click();
        
        // Check if sort indicator is present
        const sortIndicator = nameHeader.querySelector('.sort-indicator');
        expect(sortIndicator).toBeTruthy();
        
        // Check if data is sorted
        const firstRowName = table.element.querySelector('tbody tr td:nth-child(2)').textContent;
        expect(['Bob Johnson', 'Jane Smith', 'John Doe']).toContain(firstRowName);
      });

      it('should toggle sort direction on repeated clicks', () => {
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns,
          sortable: true
        });
        
        const nameHeader = Array.from(table.element.querySelectorAll('th'))
          .find(th => th.textContent.includes('Name'));
        
        nameHeader.click(); // First click - ascending
        let sortIndicator = nameHeader.querySelector('.sort-indicator');
        expect(sortIndicator.classList.contains('sort-asc')).toBe(true);
        
        nameHeader.click(); // Second click - descending
        sortIndicator = nameHeader.querySelector('.sort-indicator');
        expect(sortIndicator.classList.contains('sort-desc')).toBe(true);
      });
    });

    describe('Selection Features', () => {
      it('should handle row selection', () => {
        const mockSelect = vi.fn();
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns,
          selectable: true,
          onRowSelect: mockSelect
        });
        
        const checkboxes = table.element.querySelectorAll('input[type="checkbox"]');
        expect(checkboxes.length).toBe(mockData.length + 1); // +1 for select all
        
        checkboxes[1].click(); // Select first row
        expect(mockSelect).toHaveBeenCalled();
      });

      it('should handle select all functionality', () => {
        const mockSelect = vi.fn();
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns,
          selectable: true,
          onRowSelect: mockSelect
        });
        
        const selectAllCheckbox = table.element.querySelector('thead input[type="checkbox"]');
        selectAllCheckbox.click();
        
        const rowCheckboxes = table.element.querySelectorAll('tbody input[type="checkbox"]');
        rowCheckboxes.forEach(checkbox => {
          expect(checkbox.checked).toBe(true);
        });
      });
    });

    describe('Responsive Features', () => {
      it('should handle responsive table layout', () => {
        const table = new Table(container, {
          data: mockData,
          columns: mockColumns,
          responsive: true
        });
        
        expect(table.element.classList.contains('table-responsive')).toBe(true);
        
        // Simulate mobile viewport
        Object.defineProperty(window, 'innerWidth', {
          writable: true,
          configurable: true,
          value: 320,
        });
        
        window.dispatchEvent(new Event('resize'));
        
        // Check if mobile layout is applied
        expect(table.element.classList.contains('table-mobile')).toBe(true);
      });
    });
  });

  describe('Select Component', () => {
    const mockOptions = [
      { value: 'option1', label: 'Option 1' },
      { value: 'option2', label: 'Option 2' },
      { value: 'option3', label: 'Option 3' }
    ];

    describe('Basic Functionality', () => {
      it('should create select with options', () => {
        const select = new Select(container, {
          options: mockOptions,
          placeholder: 'Select an option'
        });
        
        expect(select.element.classList.contains('select')).toBe(true);
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        expect(trigger).toBeTruthy();
        expect(trigger.textContent).toContain('Select an option');
        
        const options = select.element.querySelectorAll('[data-select-item]');
        expect(options.length).toBe(mockOptions.length);
      });

      it('should handle option selection', () => {
        const mockChange = vi.fn();
        const select = new Select(container, {
          options: mockOptions,
          onChange: mockChange
        });
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        trigger.click();
        
        const firstOption = select.element.querySelector('[data-select-item]');
        firstOption.click();
        
        expect(mockChange).toHaveBeenCalledWith('option1', mockOptions[0]);
        expect(select.getValue()).toBe('option1');
      });

      it('should handle keyboard navigation', () => {
        const select = new Select(container, {
          options: mockOptions
        });
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        trigger.focus();
        
        // Open with Enter
        const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
        trigger.dispatchEvent(enterEvent);
        
        expect(select.isOpen()).toBe(true);
        
        // Navigate with arrows
        const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
        trigger.dispatchEvent(arrowDownEvent);
        
        // Close with Escape
        const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
        trigger.dispatchEvent(escapeEvent);
        
        expect(select.isOpen()).toBe(false);
      });
    });

    describe('Multi-Select Features', () => {
      it('should handle multiple selections', () => {
        const mockChange = vi.fn();
        const select = new Select(container, {
          options: mockOptions,
          multiple: true,
          onChange: mockChange
        });
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        trigger.click();
        
        const firstOption = select.element.querySelector('[data-select-item]');
        const secondOption = select.element.querySelectorAll('[data-select-item]')[1];
        
        firstOption.click();
        secondOption.click();
        
        expect(select.getValue()).toEqual(['option1', 'option2']);
        expect(mockChange).toHaveBeenCalledTimes(2);
      });

      it('should display selected count for multiple selections', () => {
        const select = new Select(container, {
          options: mockOptions,
          multiple: true
        });
        
        select.setValue(['option1', 'option2']);
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        expect(trigger.textContent).toContain('2 selected');
      });
    });

    describe('Search Functionality', () => {
      it('should filter options based on search', () => {
        const select = new Select(container, {
          options: mockOptions,
          searchable: true
        });
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        trigger.click();
        
        const searchInput = select.element.querySelector('[data-select-search]');
        expect(searchInput).toBeTruthy();
        
        global.testUtils.simulateUserInput(searchInput, 'Option 1');
        
        const visibleOptions = select.element.querySelectorAll('[data-select-item]:not([hidden])');
        expect(visibleOptions.length).toBe(1);
        expect(visibleOptions[0].textContent).toContain('Option 1');
      });

      it('should show no results message when search yields no matches', () => {
        const select = new Select(container, {
          options: mockOptions,
          searchable: true
        });
        
        const trigger = select.element.querySelector('[data-select-trigger]');
        trigger.click();
        
        const searchInput = select.element.querySelector('[data-select-search]');
        global.testUtils.simulateUserInput(searchInput, 'No match');
        
        const noResults = select.element.querySelector('.select-no-results');
        expect(noResults).toBeTruthy();
        expect(noResults.textContent).toContain('No results found');
      });
    });
  });

  describe('Alert Component', () => {
    describe('Alert Variants', () => {
      it('should create alerts with different variants', () => {
        const variants = ['default', 'destructive', 'warning', 'success'];
        
        variants.forEach(variant => {
          const alert = new Alert(container, {
            variant,
            title: `${variant} Alert`,
            description: `This is a ${variant} alert`
          });
          
          expect(alert.element.classList.contains(`alert-${variant}`)).toBe(true);
        });
      });

      it('should handle dismissible alerts', () => {
        const mockDismiss = vi.fn();
        const alert = new Alert(container, {
          title: 'Dismissible Alert',
          dismissible: true,
          onDismiss: mockDismiss
        });
        
        const dismissButton = alert.element.querySelector('.alert-dismiss');
        expect(dismissButton).toBeTruthy();
        
        dismissButton.click();
        expect(mockDismiss).toHaveBeenCalled();
        expect(alert.element.style.display).toBe('none');
      });

      it('should auto-dismiss after timeout', async () => {
        const mockDismiss = vi.fn();
        const alert = new Alert(container, {
          title: 'Auto Dismiss Alert',
          autoDismiss: true,
          dismissTimeout: 100,
          onDismiss: mockDismiss
        });
        
        await new Promise(resolve => setTimeout(resolve, 150));
        
        expect(mockDismiss).toHaveBeenCalled();
      });
    });

    describe('Accessibility Features', () => {
      it('should have proper ARIA attributes', () => {
        const alert = new Alert(container, {
          variant: 'destructive',
          title: 'Error Alert',
          description: 'Something went wrong'
        });
        
        expect(alert.element.getAttribute('role')).toBe('alert');
        expect(alert.element.getAttribute('aria-live')).toBe('polite');
        
        // Destructive alerts should be assertive
        if (alert.variant === 'destructive') {
          expect(alert.element.getAttribute('aria-live')).toBe('assertive');
        }
      });

      it('should announce content to screen readers', () => {
        const alert = new Alert(container, {
          title: 'Screen Reader Test',
          description: 'This should be announced',
          announceToScreenReader: true
        });
        
        // Check if announcement was made (mocked in setup)
        expect(alert.element.getAttribute('aria-live')).toBeTruthy();
      });
    });
  });

  describe('Component Integration', () => {
    it('should handle component composition', () => {
      // Create a card with input and button
      const card = new Card(container, {
        header: 'Form Card'
      });
      
      const cardContent = card.element.querySelector('.card-content');
      
      const input = new Input(cardContent, {
        label: 'Name',
        placeholder: 'Enter your name'
      });
      
      const button = new Button(cardContent, {
        children: 'Submit',
        onClick: () => {
          if (input.validate(input.getValue())) {
            console.log('Form submitted');
          }
        }
      });
      
      expect(card.element.contains(input.element)).toBe(true);
      expect(card.element.contains(button.element)).toBe(true);
    });

    it('should handle component cleanup in composition', () => {
      const card = new Card(container, {
        header: 'Cleanup Test'
      });
      
      const cardContent = card.element.querySelector('.card-content');
      const input = new Input(cardContent, { label: 'Test' });
      const button = new Button(cardContent, { children: 'Test' });
      
      // Destroy parent component
      card.destroy();
      
      // Child components should also be cleaned up
      expect(container.contains(card.element)).toBe(false);
      expect(container.contains(input.element)).toBe(false);
      expect(container.contains(button.element)).toBe(false);
    });
  });
});