/**
 * Unit tests for Input component
 */

import { describe, it, expect, beforeEach, vi } from 'vitest';
import { Input } from '@/components/ui/input.js';

describe('Input Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Initialization', () => {
    it('should create input with default type', () => {
      const input = new Input(container, {
        placeholder: 'Enter text'
      });

      expect(input.element.tagName).toBe('INPUT');
      expect(input.element.type).toBe('text');
      expect(input.element.placeholder).toBe('Enter text');
      expect(input.element.classList.contains('input')).toBe(true);
    });

    it('should create input with specified type', () => {
      const input = new Input(container, {
        type: 'email',
        placeholder: 'Enter email'
      });

      expect(input.element.type).toBe('email');
    });

    it('should create input with label', () => {
      const input = new Input(container, {
        label: 'Email Address',
        type: 'email'
      });

      const label = container.querySelector('label');
      expect(label).toBeTruthy();
      expect(label.textContent).toBe('Email Address');
      expect(label.getAttribute('for')).toBe(input.element.id);
    });

    it('should create input with description', () => {
      const input = new Input(container, {
        label: 'Password',
        description: 'Must be at least 8 characters',
        type: 'password'
      });

      const description = container.querySelector('.input-description');
      expect(description).toBeTruthy();
      expect(description.textContent).toBe('Must be at least 8 characters');
    });
  });

  describe('Input Types', () => {
    const types = ['text', 'email', 'password', 'number', 'tel', 'url'];

    types.forEach(type => {
      it(`should create ${type} input correctly`, () => {
        const input = new Input(container, {
          type,
          placeholder: `Enter ${type}`
        });

        expect(input.element.type).toBe(type);
      });
    });
  });

  describe('Validation States', () => {
    it('should show error state', () => {
      const input = new Input(container, {
        label: 'Email',
        error: 'Invalid email address'
      });

      expect(input.element.classList.contains('input-error')).toBe(true);
      expect(input.element.getAttribute('aria-invalid')).toBe('true');

      const errorMessage = container.querySelector('.input-error-message');
      expect(errorMessage).toBeTruthy();
      expect(errorMessage.textContent).toBe('Invalid email address');
    });

    it('should clear error state', () => {
      const input = new Input(container, {
        label: 'Email',
        error: 'Invalid email address'
      });

      input.clearError();

      expect(input.element.classList.contains('input-error')).toBe(false);
      expect(input.element.getAttribute('aria-invalid')).toBe('false');

      const errorMessage = container.querySelector('.input-error-message');
      expect(errorMessage).toBeFalsy();
    });

    it('should show success state', () => {
      const input = new Input(container, {
        label: 'Email'
      });

      input.setSuccess();

      expect(input.element.classList.contains('input-success')).toBe(true);
    });

    it('should handle required validation', () => {
      const input = new Input(container, {
        label: 'Required Field',
        required: true
      });

      expect(input.element.required).toBe(true);
      expect(input.element.getAttribute('aria-required')).toBe('true');

      const label = container.querySelector('label');
      expect(label.textContent).toContain('*');
    });
  });

  describe('Event Handling', () => {
    it('should call onChange handler when value changes', () => {
      const mockChange = vi.fn();
      const input = new Input(container, {
        onChange: mockChange
      });

      global.testUtils.simulateUserInput(input.element, 'test value');

      expect(mockChange).toHaveBeenCalledWith('test value');
    });

    it('should call onFocus handler when focused', () => {
      const mockFocus = vi.fn();
      const input = new Input(container, {
        onFocus: mockFocus
      });

      input.element.focus();

      expect(mockFocus).toHaveBeenCalled();
    });

    it('should call onBlur handler when blurred', () => {
      const mockBlur = vi.fn();
      const input = new Input(container, {
        onBlur: mockBlur
      });

      input.element.focus();
      input.element.blur();

      expect(mockBlur).toHaveBeenCalled();
    });

    it('should validate on blur if validation is enabled', () => {
      const input = new Input(container, {
        type: 'email',
        required: true,
        validateOnBlur: true
      });

      global.testUtils.simulateUserInput(input.element, 'invalid-email');
      input.element.blur();

      expect(input.element.classList.contains('input-error')).toBe(true);
    });
  });

  describe('Validation', () => {
    it('should validate email format', () => {
      const input = new Input(container, {
        type: 'email'
      });

      expect(input.validate('invalid-email')).toBe(false);
      expect(input.validate('valid@email.com')).toBe(true);
    });

    it('should validate required fields', () => {
      const input = new Input(container, {
        required: true
      });

      expect(input.validate('')).toBe(false);
      expect(input.validate('   ')).toBe(false);
      expect(input.validate('valid input')).toBe(true);
    });

    it('should validate number inputs', () => {
      const input = new Input(container, {
        type: 'number',
        min: 0,
        max: 100
      });

      expect(input.validate('-1')).toBe(false);
      expect(input.validate('101')).toBe(false);
      expect(input.validate('50')).toBe(true);
    });

    it('should validate custom patterns', () => {
      const input = new Input(container, {
        pattern: '^[A-Z]{2}[0-9]{4}$' // Dutch postal code pattern
      });

      expect(input.validate('1234AB')).toBe(false);
      expect(input.validate('AB1234')).toBe(true);
    });
  });

  describe('Accessibility', () => {
    it('should have proper ARIA attributes', () => {
      const input = new Input(container, {
        label: 'Accessible Input',
        description: 'Help text'
      });

      expect(input.element.getAttribute('aria-labelledby')).toBeTruthy();
      expect(input.element.getAttribute('aria-describedby')).toBeTruthy();
    });

    it('should associate label correctly', () => {
      const input = new Input(container, {
        label: 'Test Label'
      });

      const label = container.querySelector('label');
      expect(label.getAttribute('for')).toBe(input.element.id);
    });

    it('should announce errors to screen readers', () => {
      const input = new Input(container, {
        label: 'Email'
      });

      input.setError('Invalid email');

      const errorMessage = container.querySelector('.input-error-message');
      expect(errorMessage.getAttribute('role')).toBe('alert');
      expect(errorMessage.getAttribute('aria-live')).toBe('polite');
    });

    it('should be keyboard navigable', () => {
      const input = new Input(container, {
        label: 'Keyboard Input'
      });

      expect(input.element.tabIndex).toBe(0);
      
      input.element.focus();
      expect(document.activeElement).toBe(input.element);
    });
  });

  describe('Dynamic Updates', () => {
    it('should update value programmatically', () => {
      const input = new Input(container, {
        label: 'Dynamic Input'
      });

      input.setValue('new value');

      expect(input.element.value).toBe('new value');
    });

    it('should update placeholder dynamically', () => {
      const input = new Input(container, {
        placeholder: 'Original placeholder'
      });

      input.setPlaceholder('New placeholder');

      expect(input.element.placeholder).toBe('New placeholder');
    });

    it('should update disabled state dynamically', () => {
      const input = new Input(container, {
        label: 'Dynamic Input'
      });

      input.setDisabled(true);

      expect(input.element.disabled).toBe(true);
      expect(input.element.classList.contains('input-disabled')).toBe(true);

      input.setDisabled(false);

      expect(input.element.disabled).toBe(false);
      expect(input.element.classList.contains('input-disabled')).toBe(false);
    });
  });

  describe('Password Input Features', () => {
    it('should create password toggle for password inputs', () => {
      const input = new Input(container, {
        type: 'password',
        label: 'Password',
        showPasswordToggle: true
      });

      const toggleButton = container.querySelector('.password-toggle');
      expect(toggleButton).toBeTruthy();
    });

    it('should toggle password visibility', () => {
      const input = new Input(container, {
        type: 'password',
        label: 'Password',
        showPasswordToggle: true
      });

      const toggleButton = container.querySelector('.password-toggle');
      
      expect(input.element.type).toBe('password');
      
      toggleButton.click();
      expect(input.element.type).toBe('text');
      
      toggleButton.click();
      expect(input.element.type).toBe('password');
    });
  });

  describe('Cleanup', () => {
    it('should remove event listeners on destroy', () => {
      const mockChange = vi.fn();
      const input = new Input(container, {
        onChange: mockChange
      });

      input.destroy();
      global.testUtils.simulateUserInput(input.element, 'test');

      expect(mockChange).not.toHaveBeenCalled();
    });

    it('should remove element from DOM on destroy', () => {
      const input = new Input(container, {
        label: 'Test Input'
      });

      const wrapper = container.querySelector('.input-wrapper');
      expect(wrapper).toBeTruthy();

      input.destroy();

      expect(container.querySelector('.input-wrapper')).toBeFalsy();
    });
  });
});