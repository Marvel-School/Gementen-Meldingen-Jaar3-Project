import { describe, it, expect, vi, beforeEach } from 'vitest';
import { Button, initializeButtons, buttonVariants, buttonSizes } from '../../../../resources/js/components/ui/button.js';

describe('Button Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Button Class', () => {
    it('creates a button element with default properties', () => {
      const button = new Button();
      
      expect(button.element.tagName).toBe('BUTTON');
      expect(button.element.type).toBe('button');
      expect(button.element.disabled).toBe(false);
      expect(button.options.variant).toBe('default');
      expect(button.options.size).toBe('default');
    });

    it('applies correct variant classes', () => {
      const button = new Button({ variant: 'destructive' });
      
      expect(button.element.className).toContain('bg-destructive');
      expect(button.element.className).toContain('text-destructive-foreground');
      expect(button.element.className).toContain('hover:bg-destructive/90');
    });

    it('applies correct size classes', () => {
      const button = new Button({ size: 'lg' });
      
      expect(button.element.className).toContain('h-11');
      expect(button.element.className).toContain('px-8');
    });

    it('handles disabled state correctly', () => {
      const button = new Button({ disabled: true });
      
      expect(button.element.disabled).toBe(true);
      expect(button.element.className).toContain('disabled:pointer-events-none');
      expect(button.element.className).toContain('disabled:opacity-50');
    });

    it('handles loading state correctly', () => {
      const button = new Button({ loading: true });
      
      expect(button.element.disabled).toBe(true);
      expect(button.element.innerHTML).toContain('animate-spin');
    });

    it('sets button text content', () => {
      const button = new Button({ children: 'Click me' });
      
      expect(button.element.textContent.trim()).toBe('Click me');
    });

    it('handles click events', () => {
      const mockClick = vi.fn();
      const button = new Button({ onClick: mockClick });
      
      button.element.click();
      
      expect(mockClick).toHaveBeenCalledOnce();
    });

    it('prevents click when disabled', () => {
      const mockClick = vi.fn();
      const button = new Button({ disabled: true, onClick: mockClick });
      
      button.element.click();
      
      expect(mockClick).not.toHaveBeenCalled();
    });

    it('prevents click when loading', () => {
      const mockClick = vi.fn();
      const button = new Button({ loading: true, onClick: mockClick });
      
      button.element.click();
      
      expect(mockClick).not.toHaveBeenCalled();
    });

    it('updates state correctly', () => {
      const button = new Button();
      
      button.updateState({ variant: 'destructive', loading: true });
      
      expect(button.options.variant).toBe('destructive');
      expect(button.options.loading).toBe(true);
      expect(button.element.disabled).toBe(true);
      expect(button.element.className).toContain('bg-destructive');
    });

    it('sets loading state', () => {
      const button = new Button();
      
      button.setLoading(true);
      
      expect(button.options.loading).toBe(true);
      expect(button.element.disabled).toBe(true);
      expect(button.element.innerHTML).toContain('animate-spin');
    });

    it('sets disabled state', () => {
      const button = new Button();
      
      button.setDisabled(true);
      
      expect(button.options.disabled).toBe(true);
      expect(button.element.disabled).toBe(true);
    });

    it('sets button text', () => {
      const button = new Button();
      
      button.setText('New text');
      
      expect(button.options.children).toBe('New text');
      expect(button.element.textContent.trim()).toBe('New text');
    });

    it('focuses the button', () => {
      const button = new Button();
      container.appendChild(button.element);
      
      button.focus();
      
      expect(document.activeElement).toBe(button.element);
    });

    it('programmatically clicks when enabled', () => {
      const mockClick = vi.fn();
      const button = new Button({ onClick: mockClick });
      
      button.click();
      
      expect(mockClick).toHaveBeenCalledOnce();
    });

    it('does not programmatically click when disabled', () => {
      const mockClick = vi.fn();
      const button = new Button({ disabled: true, onClick: mockClick });
      
      button.click();
      
      expect(mockClick).not.toHaveBeenCalled();
    });

    it('destroys the button correctly', () => {
      const button = new Button();
      container.appendChild(button.element);
      
      expect(container.contains(button.element)).toBe(true);
      
      button.destroy();
      
      expect(container.contains(button.element)).toBe(false);
    });
  });

  describe('Button Variants', () => {
    it('has all required variants', () => {
      const expectedVariants = ['default', 'destructive', 'outline', 'secondary', 'ghost', 'link'];
      
      expectedVariants.forEach(variant => {
        expect(buttonVariants).toHaveProperty(variant);
        expect(typeof buttonVariants[variant]).toBe('string');
      });
    });

    it('applies variant classes correctly', () => {
      Object.keys(buttonVariants).forEach(variant => {
        const button = new Button({ variant });
        const variantClass = buttonVariants[variant];
        
        // Check if at least part of the variant class is applied
        const hasVariantClass = variantClass.split(' ').some(cls => 
          button.element.className.includes(cls)
        );
        
        expect(hasVariantClass).toBe(true);
      });
    });
  });

  describe('Button Sizes', () => {
    it('has all required sizes', () => {
      const expectedSizes = ['default', 'sm', 'lg', 'icon'];
      
      expectedSizes.forEach(size => {
        expect(buttonSizes).toHaveProperty(size);
        expect(typeof buttonSizes[size]).toBe('string');
      });
    });

    it('applies size classes correctly', () => {
      Object.keys(buttonSizes).forEach(size => {
        const button = new Button({ size });
        const sizeClass = buttonSizes[size];
        
        // Check if at least part of the size class is applied
        const hasSizeClass = sizeClass.split(' ').some(cls => 
          button.element.className.includes(cls)
        );
        
        expect(hasSizeClass).toBe(true);
      });
    });
  });

  describe('initializeButtons', () => {
    it('initializes buttons with data-button attribute', () => {
      container.innerHTML = `
        <button data-button data-variant="destructive" data-size="lg">Test Button</button>
      `;
      
      initializeButtons();
      
      const button = container.querySelector('button');
      expect(button.className).toContain('bg-destructive');
      expect(button.className).toContain('h-11');
    });

    it('preserves existing attributes', () => {
      container.innerHTML = `
        <button data-button id="test-btn" class="custom-class" data-custom="value">Test</button>
      `;
      
      initializeButtons();
      
      const button = container.querySelector('button');
      expect(button.id).toBe('test-btn');
      expect(button.dataset.custom).toBe('value');
    });

    it('handles loading state from data attribute', () => {
      container.innerHTML = `
        <button data-button data-loading="true">Loading Button</button>
      `;
      
      initializeButtons();
      
      const button = container.querySelector('button');
      expect(button.disabled).toBe(true);
      expect(button.innerHTML).toContain('animate-spin');
    });
  });

  describe('Accessibility', () => {
    it('has proper focus styles', () => {
      const button = new Button();
      
      expect(button.element.className).toContain('focus-visible:outline-none');
      expect(button.element.className).toContain('focus-visible:ring-2');
      expect(button.element.className).toContain('focus-visible:ring-ring');
    });

    it('has proper disabled styles', () => {
      const button = new Button({ disabled: true });
      
      expect(button.element.className).toContain('disabled:pointer-events-none');
      expect(button.element.className).toContain('disabled:opacity-50');
    });

    it('maintains semantic button element', () => {
      const button = new Button();
      
      expect(button.element.tagName).toBe('BUTTON');
      expect(button.element.type).toBe('button');
    });

    it('supports different button types', () => {
      const submitButton = new Button({ type: 'submit' });
      const resetButton = new Button({ type: 'reset' });
      
      expect(submitButton.element.type).toBe('submit');
      expect(resetButton.element.type).toBe('reset');
    });
  });

  describe('Loading State', () => {
    it('shows loading spinner when loading', () => {
      const button = new Button({ loading: true, children: 'Submit' });
      
      expect(button.element.innerHTML).toContain('animate-spin');
      expect(button.element.innerHTML).toContain('Submit');
    });

    it('disables button when loading', () => {
      const button = new Button({ loading: true });
      
      expect(button.element.disabled).toBe(true);
    });

    it('can toggle loading state', () => {
      const button = new Button();
      
      expect(button.element.disabled).toBe(false);
      expect(button.element.innerHTML).not.toContain('animate-spin');
      
      button.setLoading(true);
      
      expect(button.element.disabled).toBe(true);
      expect(button.element.innerHTML).toContain('animate-spin');
      
      button.setLoading(false);
      
      expect(button.element.disabled).toBe(false);
      expect(button.element.innerHTML).not.toContain('animate-spin');
    });
  });

  describe('Custom Classes', () => {
    it('applies custom classes', () => {
      const button = new Button({ className: 'custom-class another-class' });
      
      expect(button.element.className).toContain('custom-class');
      expect(button.element.className).toContain('another-class');
    });

    it('merges classes properly with cn utility', () => {
      const button = new Button({ 
        variant: 'destructive', 
        className: 'bg-blue-500' // This should be overridden by variant
      });
      
      // The cn utility should properly merge and resolve conflicts
      expect(button.element.className).toContain('bg-destructive');
    });
  });
});