/**
 * Unit tests for Card component
 */

import { describe, it, expect, beforeEach, vi } from 'vitest';
import { Card } from '@/components/ui/card.js';

describe('Card Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Initialization', () => {
    it('should create card with default variant', () => {
      const card = new Card(container, {
        children: 'Card content'
      });

      expect(card.element.classList.contains('card')).toBe(true);
      expect(card.element.classList.contains('card-default')).toBe(true);
      expect(card.element.textContent).toBe('Card content');
    });

    it('should create card with specified variant', () => {
      const card = new Card(container, {
        variant: 'elevated',
        children: 'Elevated card'
      });

      expect(card.element.classList.contains('card-elevated')).toBe(true);
    });

    it('should create card with custom className', () => {
      const card = new Card(container, {
        className: 'custom-card',
        children: 'Custom card'
      });

      expect(card.element.classList.contains('custom-card')).toBe(true);
    });
  });

  describe('Variants', () => {
    const variants = ['default', 'elevated', 'outlined'];

    variants.forEach(variant => {
      it(`should apply ${variant} variant classes correctly`, () => {
        const card = new Card(container, {
          variant,
          children: `${variant} card`
        });

        expect(card.element.classList.contains(`card-${variant}`)).toBe(true);
      });
    });
  });

  describe('Card Sections', () => {
    it('should create card with header', () => {
      const card = new Card(container, {
        header: {
          title: 'Card Title',
          subtitle: 'Card Subtitle'
        },
        children: 'Card content'
      });

      const header = card.element.querySelector('.card-header');
      expect(header).toBeTruthy();

      const title = header.querySelector('.card-title');
      expect(title.textContent).toBe('Card Title');

      const subtitle = header.querySelector('.card-subtitle');
      expect(subtitle.textContent).toBe('Card Subtitle');
    });

    it('should create card with footer', () => {
      const card = new Card(container, {
        children: 'Card content',
        footer: 'Card footer'
      });

      const footer = card.element.querySelector('.card-footer');
      expect(footer).toBeTruthy();
      expect(footer.textContent).toBe('Card footer');
    });

    it('should create card with header and footer', () => {
      const card = new Card(container, {
        header: { title: 'Title' },
        children: 'Content',
        footer: 'Footer'
      });

      expect(card.element.querySelector('.card-header')).toBeTruthy();
      expect(card.element.querySelector('.card-content')).toBeTruthy();
      expect(card.element.querySelector('.card-footer')).toBeTruthy();
    });
  });

  describe('Interactive Features', () => {
    it('should handle click events when clickable', () => {
      const mockClick = vi.fn();
      const card = new Card(container, {
        clickable: true,
        onClick: mockClick,
        children: 'Clickable card'
      });

      expect(card.element.classList.contains('card-clickable')).toBe(true);
      expect(card.element.getAttribute('role')).toBe('button');
      expect(card.element.tabIndex).toBe(0);

      card.element.click();
      expect(mockClick).toHaveBeenCalledTimes(1);
    });

    it('should handle keyboard navigation when clickable', () => {
      const mockClick = vi.fn();
      const card = new Card(container, {
        clickable: true,
        onClick: mockClick,
        children: 'Keyboard card'
      });

      // Test Enter key
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      card.element.dispatchEvent(enterEvent);
      expect(mockClick).toHaveBeenCalledTimes(1);

      // Test Space key
      const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
      card.element.dispatchEvent(spaceEvent);
      expect(mockClick).toHaveBeenCalledTimes(2);
    });

    it('should handle hover effects', () => {
      const card = new Card(container, {
        hoverable: true,
        children: 'Hoverable card'
      });

      expect(card.element.classList.contains('card-hoverable')).toBe(true);

      // Simulate mouse enter
      const mouseEnterEvent = new MouseEvent('mouseenter');
      card.element.dispatchEvent(mouseEnterEvent);
      expect(card.element.classList.contains('card-hovered')).toBe(true);

      // Simulate mouse leave
      const mouseLeaveEvent = new MouseEvent('mouseleave');
      card.element.dispatchEvent(mouseLeaveEvent);
      expect(card.element.classList.contains('card-hovered')).toBe(false);
    });
  });

  describe('Loading State', () => {
    it('should show loading state', () => {
      const card = new Card(container, {
        loading: true,
        children: 'Loading card'
      });

      expect(card.element.classList.contains('card-loading')).toBe(true);
      
      const spinner = card.element.querySelector('.card-spinner');
      expect(spinner).toBeTruthy();
    });

    it('should hide content when loading', () => {
      const card = new Card(container, {
        loading: true,
        children: 'Hidden content'
      });

      const content = card.element.querySelector('.card-content');
      expect(content.style.opacity).toBe('0.5');
    });

    it('should toggle loading state', () => {
      const card = new Card(container, {
        children: 'Toggle loading'
      });

      card.setLoading(true);
      expect(card.element.classList.contains('card-loading')).toBe(true);

      card.setLoading(false);
      expect(card.element.classList.contains('card-loading')).toBe(false);
    });
  });

  describe('Content Management', () => {
    it('should update content dynamically', () => {
      const card = new Card(container, {
        children: 'Original content'
      });

      card.setContent('Updated content');

      const content = card.element.querySelector('.card-content');
      expect(content.textContent).toBe('Updated content');
    });

    it('should update header dynamically', () => {
      const card = new Card(container, {
        header: { title: 'Original Title' },
        children: 'Content'
      });

      card.setHeader({
        title: 'Updated Title',
        subtitle: 'New Subtitle'
      });

      const title = card.element.querySelector('.card-title');
      const subtitle = card.element.querySelector('.card-subtitle');
      
      expect(title.textContent).toBe('Updated Title');
      expect(subtitle.textContent).toBe('New Subtitle');
    });

    it('should update footer dynamically', () => {
      const card = new Card(container, {
        children: 'Content',
        footer: 'Original footer'
      });

      card.setFooter('Updated footer');

      const footer = card.element.querySelector('.card-footer');
      expect(footer.textContent).toBe('Updated footer');
    });
  });

  describe('Accessibility', () => {
    it('should have proper semantic structure', () => {
      const card = new Card(container, {
        header: { title: 'Accessible Card' },
        children: 'Accessible content'
      });

      expect(card.element.getAttribute('role')).toBe('article');
    });

    it('should have proper ARIA attributes when clickable', () => {
      const card = new Card(container, {
        clickable: true,
        children: 'Clickable card'
      });

      expect(card.element.getAttribute('role')).toBe('button');
      expect(card.element.tabIndex).toBe(0);
    });

    it('should have proper focus management', () => {
      const card = new Card(container, {
        clickable: true,
        children: 'Focusable card'
      });

      card.element.focus();
      expect(document.activeElement).toBe(card.element);
    });

    it('should announce loading state to screen readers', () => {
      const card = new Card(container, {
        loading: true,
        children: 'Loading card'
      });

      expect(card.element.getAttribute('aria-busy')).toBe('true');
      expect(card.element.getAttribute('aria-live')).toBe('polite');
    });
  });

  describe('Responsive Behavior', () => {
    it('should handle responsive classes', () => {
      const card = new Card(container, {
        responsive: true,
        children: 'Responsive card'
      });

      expect(card.element.classList.contains('card-responsive')).toBe(true);
    });

    it('should adapt to container size', () => {
      const card = new Card(container, {
        adaptive: true,
        children: 'Adaptive card'
      });

      // Simulate container resize
      Object.defineProperty(container, 'offsetWidth', {
        value: 300,
        configurable: true
      });

      card.handleResize();

      expect(card.element.classList.contains('card-compact')).toBe(true);
    });
  });

  describe('Animation and Transitions', () => {
    it('should handle entrance animations', () => {
      const card = new Card(container, {
        animated: true,
        animation: 'fade-in',
        children: 'Animated card'
      });

      expect(card.element.classList.contains('card-animated')).toBe(true);
      expect(card.element.classList.contains('animate-fade-in')).toBe(true);
    });

    it('should handle exit animations', async () => {
      const card = new Card(container, {
        animated: true,
        children: 'Animated card'
      });

      const removePromise = card.remove();
      
      expect(card.element.classList.contains('animate-fade-out')).toBe(true);
      
      // Wait for animation to complete
      await removePromise;
      
      expect(container.contains(card.element)).toBe(false);
    });
  });

  describe('Cleanup', () => {
    it('should remove event listeners on destroy', () => {
      const mockClick = vi.fn();
      const card = new Card(container, {
        clickable: true,
        onClick: mockClick,
        children: 'Test card'
      });

      card.destroy();
      card.element.click();

      expect(mockClick).not.toHaveBeenCalled();
    });

    it('should remove element from DOM on destroy', () => {
      const card = new Card(container, {
        children: 'Test card'
      });

      const element = card.element;
      expect(container.contains(element)).toBe(true);

      card.destroy();

      expect(container.contains(element)).toBe(false);
    });

    it('should clean up resize observers', () => {
      const card = new Card(container, {
        adaptive: true,
        children: 'Adaptive card'
      });

      const disconnectSpy = vi.spyOn(card.resizeObserver, 'disconnect');

      card.destroy();

      expect(disconnectSpy).toHaveBeenCalled();
    });
  });
});