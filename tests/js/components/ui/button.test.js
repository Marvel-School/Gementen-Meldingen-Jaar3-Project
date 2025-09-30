/**
 * Unit tests for Button component
 */

import { describe, it, expect, beforeEach, vi } from 'vitest';
import { Button } from '@/components/ui/button.js';

describe('Button Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Initialization', () => {
    it('should create button with default variant', () => {
      const button = new Button(container, {
        children: 'Test Button'
      });

      expect(button.element.tagName).toBe('BUTTON');
      expect(button.element.textContent).toBe('Test Button');
      expect(button.element.classList.contains('btn')).toBe(true);
      expect(button.element.classList.contains('btn-default')).toBe(true);
    });

    it('should create button with specified variant', () => {
      const button = new Button(container, {
        variant: 'destructive',
        children: 'Delete'
      });

      expect(button.element.classList.contains('btn-destructive')).toBe(true);
    });

    it('should create button with specified size', () => {
      const button = new Button(container, {
        size: 'lg',
        children: 'Large Button'
      });

      expect(button.element.classList.contains('btn-lg')).toBe(true);
    });

    it('should handle disabled state', () => {
      const button = new Button(container, {
        disabled: true,
        children: 'Disabled Button'
      });

      expect(button.element.disabled).toBe(true);
      expect(button.element.classList.contains('btn-disabled')).toBe(true);
    });
  });

  describe('Variants', () => {
    const variants = ['default', 'destructive', 'outline', 'secondary', 'ghost', 'link'];

    variants.forEach(variant => {
      it(`should apply ${variant} variant classes correctly`, () => {
        const button = new Button(container, {
          variant,
          children: `${variant} button`
        });

        expect(button.element.classList.contains(`btn-${variant}`)).toBe(true);
      });
    });
  });

  describe('Sizes', () => {
    const sizes = ['default', 'sm', 'lg', 'icon'];

    sizes.forEach(size => {
      it(`should apply ${size} size classes correctly`, () => {
        const button = new Button(container, {
          size: size === 'default' ? undefined : size,
          children: size === 'icon' ? '' : `${size} button`
        });

        if (size !== 'default') {
          expect(button.element.classList.contains(`btn-${size}`)).toBe(true);
        }
      });
    });
  });

  describe('Loading State', () => {
    it('should show loading spinner when loading is true', () => {
      const button = new Button(container, {
        loading: true,
        children: 'Loading Button'
      });

      expect(button.element.disabled).toBe(true);
      expect(button.element.querySelector('.animate-spin')).toBeTruthy();
    });

    it('should hide original content when loading', () => {
      const button = new Button(container, {
        loading: true,
        children: 'Submit'
      });

      const textSpan = button.element.querySelector('.btn-text');
      expect(textSpan.style.opacity).toBe('0');
    });

    it('should restore content when loading is disabled', () => {
      const button = new Button(container, {
        loading: true,
        children: 'Submit'
      });

      button.setLoading(false);

      expect(button.element.disabled).toBe(false);
      expect(button.element.querySelector('.animate-spin')).toBeFalsy();
      
      const textSpan = button.element.querySelector('.btn-text');
      expect(textSpan.style.opacity).toBe('1');
    });
  });

  describe('Event Handling', () => {
    it('should call onClick handler when clicked', () => {
      const mockClick = vi.fn();
      const button = new Button(container, {
        onClick: mockClick,
        children: 'Click Me'
      });

      button.element.click();

      expect(mockClick).toHaveBeenCalledTimes(1);
    });

    it('should not call onClick when disabled', () => {
      const mockClick = vi.fn();
      const button = new Button(container, {
        onClick: mockClick,
        disabled: true,
        children: 'Disabled'
      });

      button.element.click();

      expect(mockClick).not.toHaveBeenCalled();
    });

    it('should not call onClick when loading', () => {
      const mockClick = vi.fn();
      const button = new Button(container, {
        onClick: mockClick,
        loading: true,
        children: 'Loading'
      });

      button.element.click();

      expect(mockClick).not.toHaveBeenCalled();
    });
  });

  describe('Accessibility', () => {
    it('should have proper button role', () => {
      const button = new Button(container, {
        children: 'Accessible Button'
      });

      expect(button.element.getAttribute('role')).toBe('button');
      expect(button.element.tagName).toBe('BUTTON');
    });

    it('should be keyboard accessible', () => {
      const mockClick = vi.fn();
      const button = new Button(container, {
        onClick: mockClick,
        children: 'Keyboard Button'
      });

      // Simulate Enter key press
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      button.element.dispatchEvent(enterEvent);

      expect(mockClick).toHaveBeenCalledTimes(1);

      // Simulate Space key press
      const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
      button.element.dispatchEvent(spaceEvent);

      expect(mockClick).toHaveBeenCalledTimes(2);
    });

    it('should have proper ARIA attributes when loading', () => {
      const button = new Button(container, {
        loading: true,
        children: 'Loading Button'
      });

      expect(button.element.getAttribute('aria-disabled')).toBe('true');
      expect(button.element.getAttribute('aria-busy')).toBe('true');
    });

    it('should be focusable when not disabled', () => {
      const button = new Button(container, {
        children: 'Focusable Button'
      });

      expect(button.element.tabIndex).toBe(0);
    });

    it('should not be focusable when disabled', () => {
      const button = new Button(container, {
        disabled: true,
        children: 'Disabled Button'
      });

      expect(button.element.tabIndex).toBe(-1);
    });
  });

  describe('Dynamic Updates', () => {
    it('should update variant dynamically', () => {
      const button = new Button(container, {
        variant: 'default',
        children: 'Dynamic Button'
      });

      button.setVariant('destructive');

      expect(button.element.classList.contains('btn-default')).toBe(false);
      expect(button.element.classList.contains('btn-destructive')).toBe(true);
    });

    it('should update disabled state dynamically', () => {
      const button = new Button(container, {
        children: 'Dynamic Button'
      });

      button.setDisabled(true);

      expect(button.element.disabled).toBe(true);
      expect(button.element.classList.contains('btn-disabled')).toBe(true);

      button.setDisabled(false);

      expect(button.element.disabled).toBe(false);
      expect(button.element.classList.contains('btn-disabled')).toBe(false);
    });

    it('should update text content dynamically', () => {
      const button = new Button(container, {
        children: 'Original Text'
      });

      button.setText('Updated Text');

      expect(button.element.textContent).toBe('Updated Text');
    });
  });

  describe('Cleanup', () => {
    it('should remove event listeners on destroy', () => {
      const mockClick = vi.fn();
      const button = new Button(container, {
        onClick: mockClick,
        children: 'Test Button'
      });

      button.destroy();
      button.element.click();

      expect(mockClick).not.toHaveBeenCalled();
    });

    it('should remove element from DOM on destroy', () => {
      const button = new Button(container, {
        children: 'Test Button'
      });

      const element = button.element;
      expect(container.contains(element)).toBe(true);

      button.destroy();

      expect(container.contains(element)).toBe(false);
    });
  });
});