/**
 * Unit tests for Select component
 */

import { describe, it, expect, beforeEach, vi } from 'vitest';
import { Select } from '@/components/ui/select.js';

describe('Select Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Initialization', () => {
    it('should create select with options', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' },
        { value: 'option3', label: 'Option 3' }
      ];

      const select = new Select(container, {
        options,
        placeholder: 'Select an option'
      });

      expect(select.element.classList.contains('select')).toBe(true);
      
      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger).toBeTruthy();
      expect(trigger.textContent.trim()).toBe('Select an option');
    });

    it('should create select with label', () => {
      const select = new Select(container, {
        label: 'Choose Option',
        options: [{ value: 'test', label: 'Test' }]
      });

      const label = container.querySelector('label');
      expect(label).toBeTruthy();
      expect(label.textContent).toBe('Choose Option');
    });

    it('should create select with default value', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' }
      ];

      const select = new Select(container, {
        options,
        value: 'option2'
      });

      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger.textContent.trim()).toBe('Option 2');
    });
  });

  describe('Dropdown Functionality', () => {
    it('should open dropdown when trigger is clicked', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const dropdown = select.element.querySelector('.select-content');
      expect(dropdown.classList.contains('select-open')).toBe(true);
      expect(select.element.getAttribute('aria-expanded')).toBe('true');
    });

    it('should close dropdown when clicking outside', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      // Simulate click outside
      document.body.click();

      const dropdown = select.element.querySelector('.select-content');
      expect(dropdown.classList.contains('select-open')).toBe(false);
      expect(select.element.getAttribute('aria-expanded')).toBe('false');
    });

    it('should close dropdown when escape key is pressed', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
      select.element.dispatchEvent(escapeEvent);

      const dropdown = select.element.querySelector('.select-content');
      expect(dropdown.classList.contains('select-open')).toBe(false);
    });
  });

  describe('Option Selection', () => {
    it('should select option when clicked', () => {
      const mockChange = vi.fn();
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' }
      ];

      const select = new Select(container, {
        options,
        onChange: mockChange
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const optionElements = select.element.querySelectorAll('.select-item');
      optionElements[1].click();

      expect(mockChange).toHaveBeenCalledWith('option2', options[1]);
      expect(trigger.textContent.trim()).toBe('Option 2');
    });

    it('should handle multiple selection', () => {
      const mockChange = vi.fn();
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' },
        { value: 'option3', label: 'Option 3' }
      ];

      const select = new Select(container, {
        options,
        multiple: true,
        onChange: mockChange
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const optionElements = select.element.querySelectorAll('.select-item');
      optionElements[0].click();
      optionElements[2].click();

      expect(mockChange).toHaveBeenCalledWith(['option1', 'option3'], [options[0], options[2]]);
    });

    it('should show selected count for multiple selection', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' }
      ];

      const select = new Select(container, {
        options,
        multiple: true,
        value: ['option1', 'option2']
      });

      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger.textContent.trim()).toBe('2 items selected');
    });
  });

  describe('Search Functionality', () => {
    it('should show search input when searchable', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }],
        searchable: true
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const searchInput = select.element.querySelector('.select-search');
      expect(searchInput).toBeTruthy();
    });

    it('should filter options based on search', () => {
      const options = [
        { value: 'apple', label: 'Apple' },
        { value: 'banana', label: 'Banana' },
        { value: 'cherry', label: 'Cherry' }
      ];

      const select = new Select(container, {
        options,
        searchable: true
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const searchInput = select.element.querySelector('.select-search');
      global.testUtils.simulateUserInput(searchInput, 'app');

      const visibleOptions = select.element.querySelectorAll('.select-item:not(.select-item-hidden)');
      expect(visibleOptions).toHaveLength(1);
      expect(visibleOptions[0].textContent.trim()).toBe('Apple');
    });

    it('should show no results message when no matches', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }],
        searchable: true
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const searchInput = select.element.querySelector('.select-search');
      global.testUtils.simulateUserInput(searchInput, 'nonexistent');

      const noResults = select.element.querySelector('.select-no-results');
      expect(noResults).toBeTruthy();
      expect(noResults.textContent.trim()).toBe('No results found');
    });
  });

  describe('Keyboard Navigation', () => {
    it('should navigate options with arrow keys', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' },
        { value: 'option3', label: 'Option 3' }
      ];

      const select = new Select(container, {
        options
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      // Arrow down should highlight first option
      const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
      select.element.dispatchEvent(arrowDownEvent);

      const highlightedOption = select.element.querySelector('.select-item-highlighted');
      expect(highlightedOption.textContent.trim()).toBe('Option 1');

      // Arrow down again should highlight second option
      select.element.dispatchEvent(arrowDownEvent);
      const newHighlighted = select.element.querySelector('.select-item-highlighted');
      expect(newHighlighted.textContent.trim()).toBe('Option 2');
    });

    it('should select highlighted option with Enter key', () => {
      const mockChange = vi.fn();
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' }
      ];

      const select = new Select(container, {
        options,
        onChange: mockChange
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      // Navigate to second option
      const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
      select.element.dispatchEvent(arrowDownEvent);
      select.element.dispatchEvent(arrowDownEvent);

      // Select with Enter
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      select.element.dispatchEvent(enterEvent);

      expect(mockChange).toHaveBeenCalledWith('option2', options[1]);
    });

    it('should handle Home and End keys', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' },
        { value: 'option3', label: 'Option 3' }
      ];

      const select = new Select(container, {
        options
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      // End key should highlight last option
      const endEvent = new KeyboardEvent('keydown', { key: 'End' });
      select.element.dispatchEvent(endEvent);

      let highlighted = select.element.querySelector('.select-item-highlighted');
      expect(highlighted.textContent.trim()).toBe('Option 3');

      // Home key should highlight first option
      const homeEvent = new KeyboardEvent('keydown', { key: 'Home' });
      select.element.dispatchEvent(homeEvent);

      highlighted = select.element.querySelector('.select-item-highlighted');
      expect(highlighted.textContent.trim()).toBe('Option 1');
    });
  });

  describe('Accessibility', () => {
    it('should have proper ARIA attributes', () => {
      const select = new Select(container, {
        label: 'Accessible Select',
        options: [{ value: 'test', label: 'Test' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger.getAttribute('role')).toBe('combobox');
      expect(trigger.getAttribute('aria-haspopup')).toBe('listbox');
      expect(trigger.getAttribute('aria-expanded')).toBe('false');

      const dropdown = select.element.querySelector('.select-content');
      expect(dropdown.getAttribute('role')).toBe('listbox');
    });

    it('should associate label correctly', () => {
      const select = new Select(container, {
        label: 'Test Label',
        options: [{ value: 'test', label: 'Test' }]
      });

      const label = container.querySelector('label');
      const trigger = select.element.querySelector('.select-trigger');
      
      expect(label.getAttribute('for')).toBe(trigger.id);
      expect(trigger.getAttribute('aria-labelledby')).toBe(label.id);
    });

    it('should announce selection changes to screen readers', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test Option' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const option = select.element.querySelector('.select-item');
      option.click();

      const liveRegion = select.element.querySelector('.select-live-region');
      expect(liveRegion.textContent).toBe('Test Option selected');
    });

    it('should handle focus management correctly', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      const trigger = select.element.querySelector('.select-trigger');
      
      // Focus should be on trigger initially
      trigger.focus();
      expect(document.activeElement).toBe(trigger);

      // When opened, focus should remain on trigger
      trigger.click();
      expect(document.activeElement).toBe(trigger);
    });
  });

  describe('Validation States', () => {
    it('should show error state', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }],
        error: 'Please select an option'
      });

      expect(select.element.classList.contains('select-error')).toBe(true);
      
      const errorMessage = container.querySelector('.select-error-message');
      expect(errorMessage).toBeTruthy();
      expect(errorMessage.textContent).toBe('Please select an option');
    });

    it('should handle required validation', () => {
      const select = new Select(container, {
        label: 'Required Select',
        options: [{ value: 'test', label: 'Test' }],
        required: true
      });

      expect(select.element.getAttribute('aria-required')).toBe('true');
      
      const label = container.querySelector('label');
      expect(label.textContent).toContain('*');
    });
  });

  describe('Dynamic Updates', () => {
    it('should update options dynamically', () => {
      const select = new Select(container, {
        options: [{ value: 'old', label: 'Old Option' }]
      });

      const newOptions = [
        { value: 'new1', label: 'New Option 1' },
        { value: 'new2', label: 'New Option 2' }
      ];

      select.setOptions(newOptions);

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      const optionElements = select.element.querySelectorAll('.select-item');
      expect(optionElements).toHaveLength(2);
      expect(optionElements[0].textContent.trim()).toBe('New Option 1');
      expect(optionElements[1].textContent.trim()).toBe('New Option 2');
    });

    it('should update value programmatically', () => {
      const options = [
        { value: 'option1', label: 'Option 1' },
        { value: 'option2', label: 'Option 2' }
      ];

      const select = new Select(container, {
        options
      });

      select.setValue('option2');

      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger.textContent.trim()).toBe('Option 2');
    });

    it('should update disabled state dynamically', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      select.setDisabled(true);

      const trigger = select.element.querySelector('.select-trigger');
      expect(trigger.getAttribute('aria-disabled')).toBe('true');
      expect(select.element.classList.contains('select-disabled')).toBe(true);
    });
  });

  describe('Cleanup', () => {
    it('should remove event listeners on destroy', () => {
      const mockChange = vi.fn();
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }],
        onChange: mockChange
      });

      select.destroy();

      const trigger = select.element.querySelector('.select-trigger');
      trigger.click();

      expect(mockChange).not.toHaveBeenCalled();
    });

    it('should remove element from DOM on destroy', () => {
      const select = new Select(container, {
        options: [{ value: 'test', label: 'Test' }]
      });

      const wrapper = container.querySelector('.select-wrapper');
      expect(wrapper).toBeTruthy();

      select.destroy();

      expect(container.querySelector('.select-wrapper')).toBeFalsy();
    });
  });
});