/**
 * Unit tests for Alert component
 */

import { describe, it, expect, beforeEach, vi } from 'vitest';
import { Alert } from '@/components/ui/alert.js';

describe('Alert Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Initialization', () => {
    it('should create alert with default variant', () => {
      const alert = new Alert(container, {
        title: 'Test Alert',
        description: 'This is a test alert'
      });

      expect(alert.element.classList.contains('alert')).toBe(true);
      expect(alert.element.classList.contains('alert-default')).toBe(true);
      
      const title = alert.element.querySelector('.alert-title');
      expect(title.textContent).toBe('Test Alert');
      
      const description = alert.element.querySelector('.alert-description');
      expect(description.textContent).toBe('This is a test alert');
    });

    it('should create alert with specified variant', () => {
      const alert = new Alert(container, {
        variant: 'destructive',
        title: 'Error Alert'
      });

      expect(alert.element.classList.contains('alert-destructive')).toBe(true);
    });

    it('should create alert without title', () => {
      const alert = new Alert(container, {
        description: 'Alert without title'
      });

      expect(alert.element.querySelector('.alert-title')).toBeFalsy();
      expect(alert.element.querySelector('.alert-description')).toBeTruthy();
    });
  });

  describe('Variants', () => {
    const variants = ['default', 'destructive', 'warning', 'success'];

    variants.forEach(variant => {
      it(`should apply ${variant} variant classes correctly`, () => {
        const alert = new Alert(container, {
          variant,
          title: `${variant} alert`,
          description: `This is a ${variant} alert`
        });

        expect(alert.element.classList.contains(`alert-${variant}`)).toBe(true);
      });
    });
  });

  describe('Icons', () => {
    it('should show default icon for each variant', () => {
      const variants = ['default', 'destructive', 'warning', 'success'];
      
      variants.forEach(variant => {
        const alert = new Alert(container, {
          variant,
          title: 'Alert with icon'
        });

        const icon = alert.element.querySelector('.alert-icon');
        expect(icon).toBeTruthy();
        expect(icon.classList.contains(`alert-icon-${variant}`)).toBe(true);
      });
    });

    it('should use custom icon when provided', () => {
      const customIcon = document.createElement('span');
      customIcon.className = 'custom-icon';
      
      const alert = new Alert(container, {
        title: 'Custom icon alert',
        icon: customIcon
      });

      const icon = alert.element.querySelector('.custom-icon');
      expect(icon).toBeTruthy();
    });

    it('should hide icon when showIcon is false', () => {
      const alert = new Alert(container, {
        title: 'No icon alert',
        showIcon: false
      });

      const icon = alert.element.querySelector('.alert-icon');
      expect(icon).toBeFalsy();
    });
  });

  describe('Dismissible Functionality', () => {
    it('should show close button when dismissible', () => {
      const alert = new Alert(container, {
        title: 'Dismissible alert',
        dismissible: true
      });

      const closeButton = alert.element.querySelector('.alert-close');
      expect(closeButton).toBeTruthy();
      expect(closeButton.getAttribute('aria-label')).toBe('Close alert');
    });

    it('should call onDismiss when close button is clicked', () => {
      const mockDismiss = vi.fn();
      const alert = new Alert(container, {
        title: 'Dismissible alert',
        dismissible: true,
        onDismiss: mockDismiss
      });

      const closeButton = alert.element.querySelector('.alert-close');
      closeButton.click();

      expect(mockDismiss).toHaveBeenCalledTimes(1);
    });

    it('should remove alert from DOM when dismissed', () => {
      const alert = new Alert(container, {
        title: 'Dismissible alert',
        dismissible: true
      });

      const closeButton = alert.element.querySelector('.alert-close');
      closeButton.click();

      // Wait for animation to complete
      setTimeout(() => {
        expect(container.contains(alert.element)).toBe(false);
      }, 300);
    });

    it('should handle keyboard dismissal', () => {
      const mockDismiss = vi.fn();
      const alert = new Alert(container, {
        title: 'Keyboard dismissible alert',
        dismissible: true,
        onDismiss: mockDismiss
      });

      const closeButton = alert.element.querySelector('.alert-close');
      
      // Test Enter key
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      closeButton.dispatchEvent(enterEvent);
      expect(mockDismiss).toHaveBeenCalledTimes(1);

      // Test Space key
      const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
      closeButton.dispatchEvent(spaceEvent);
      expect(mockDismiss).toHaveBeenCalledTimes(2);
    });
  });

  describe('Auto-dismiss Functionality', () => {
    it('should auto-dismiss after specified duration', async () => {
      const mockDismiss = vi.fn();
      const alert = new Alert(container, {
        title: 'Auto-dismiss alert',
        autoDismiss: true,
        duration: 100, // Short duration for testing
        onDismiss: mockDismiss
      });

      // Wait for auto-dismiss
      await new Promise(resolve => setTimeout(resolve, 150));

      expect(mockDismiss).toHaveBeenCalledTimes(1);
    });

    it('should pause auto-dismiss on hover', async () => {
      const mockDismiss = vi.fn();
      const alert = new Alert(container, {
        title: 'Hover pause alert',
        autoDismiss: true,
        duration: 100,
        pauseOnHover: true,
        onDismiss: mockDismiss
      });

      // Hover over alert
      const mouseEnterEvent = new MouseEvent('mouseenter');
      alert.element.dispatchEvent(mouseEnterEvent);

      // Wait longer than duration
      await new Promise(resolve => setTimeout(resolve, 150));

      expect(mockDismiss).not.toHaveBeenCalled();

      // Mouse leave to resume
      const mouseLeaveEvent = new MouseEvent('mouseleave');
      alert.element.dispatchEvent(mouseLeaveEvent);

      // Wait for auto-dismiss to complete
      await new Promise(resolve => setTimeout(resolve, 150));

      expect(mockDismiss).toHaveBeenCalledTimes(1);
    });

    it('should show progress bar when enabled', () => {
      const alert = new Alert(container, {
        title: 'Progress alert',
        autoDismiss: true,
        showProgress: true,
        duration: 1000
      });

      const progressBar = alert.element.querySelector('.alert-progress');
      expect(progressBar).toBeTruthy();
    });
  });

  describe('Actions', () => {
    it('should render action buttons', () => {
      const alert = new Alert(container, {
        title: 'Alert with actions',
        actions: [
          { text: 'Confirm', variant: 'default', onClick: vi.fn() },
          { text: 'Cancel', variant: 'outline', onClick: vi.fn() }
        ]
      });

      const actions = alert.element.querySelectorAll('.alert-action');
      expect(actions).toHaveLength(2);
      expect(actions[0].textContent).toBe('Confirm');
      expect(actions[1].textContent).toBe('Cancel');
    });

    it('should call action handlers when clicked', () => {
      const mockConfirm = vi.fn();
      const mockCancel = vi.fn();
      
      const alert = new Alert(container, {
        title: 'Alert with actions',
        actions: [
          { text: 'Confirm', onClick: mockConfirm },
          { text: 'Cancel', onClick: mockCancel }
        ]
      });

      const actions = alert.element.querySelectorAll('.alert-action');
      
      actions[0].click();
      expect(mockConfirm).toHaveBeenCalledTimes(1);
      
      actions[1].click();
      expect(mockCancel).toHaveBeenCalledTimes(1);
    });
  });

  describe('Accessibility', () => {
    it('should have proper ARIA attributes', () => {
      const alert = new Alert(container, {
        title: 'Accessible alert',
        description: 'This alert is accessible'
      });

      expect(alert.element.getAttribute('role')).toBe('alert');
      expect(alert.element.getAttribute('aria-live')).toBe('polite');
    });

    it('should use assertive live region for destructive alerts', () => {
      const alert = new Alert(container, {
        variant: 'destructive',
        title: 'Error alert'
      });

      expect(alert.element.getAttribute('aria-live')).toBe('assertive');
    });

    it('should have proper focus management for dismissible alerts', () => {
      const alert = new Alert(container, {
        title: 'Focusable alert',
        dismissible: true
      });

      const closeButton = alert.element.querySelector('.alert-close');
      expect(closeButton.tabIndex).toBe(0);
      expect(closeButton.getAttribute('aria-label')).toBe('Close alert');
    });

    it('should announce content to screen readers', () => {
      const alert = new Alert(container, {
        title: 'Screen reader alert',
        description: 'This will be announced'
      });

      const title = alert.element.querySelector('.alert-title');
      const description = alert.element.querySelector('.alert-description');
      
      expect(title.getAttribute('id')).toBeTruthy();
      expect(description.getAttribute('id')).toBeTruthy();
      expect(alert.element.getAttribute('aria-labelledby')).toBe(title.id);
      expect(alert.element.getAttribute('aria-describedby')).toBe(description.id);
    });
  });

  describe('Animation and Transitions', () => {
    it('should animate in when created', () => {
      const alert = new Alert(container, {
        title: 'Animated alert',
        animated: true
      });

      expect(alert.element.classList.contains('alert-enter')).toBe(true);
      
      // After animation completes
      setTimeout(() => {
        expect(alert.element.classList.contains('alert-enter-active')).toBe(true);
      }, 50);
    });

    it('should animate out when dismissed', () => {
      const alert = new Alert(container, {
        title: 'Animated dismiss',
        dismissible: true,
        animated: true
      });

      const closeButton = alert.element.querySelector('.alert-close');
      closeButton.click();

      expect(alert.element.classList.contains('alert-exit')).toBe(true);
    });
  });

  describe('Dynamic Updates', () => {
    it('should update content dynamically', () => {
      const alert = new Alert(container, {
        title: 'Original title',
        description: 'Original description'
      });

      alert.updateContent({
        title: 'Updated title',
        description: 'Updated description'
      });

      const title = alert.element.querySelector('.alert-title');
      const description = alert.element.querySelector('.alert-description');
      
      expect(title.textContent).toBe('Updated title');
      expect(description.textContent).toBe('Updated description');
    });

    it('should update variant dynamically', () => {
      const alert = new Alert(container, {
        title: 'Dynamic variant alert'
      });

      alert.setVariant('destructive');

      expect(alert.element.classList.contains('alert-default')).toBe(false);
      expect(alert.element.classList.contains('alert-destructive')).toBe(true);
    });
  });

  describe('Cleanup', () => {
    it('should clear auto-dismiss timer on destroy', () => {
      const alert = new Alert(container, {
        title: 'Timer alert',
        autoDismiss: true,
        duration: 1000
      });

      const clearTimeoutSpy = vi.spyOn(global, 'clearTimeout');
      
      alert.destroy();

      expect(clearTimeoutSpy).toHaveBeenCalled();
    });

    it('should remove event listeners on destroy', () => {
      const mockDismiss = vi.fn();
      const alert = new Alert(container, {
        title: 'Event alert',
        dismissible: true,
        onDismiss: mockDismiss
      });

      alert.destroy();

      const closeButton = alert.element.querySelector('.alert-close');
      closeButton?.click();

      expect(mockDismiss).not.toHaveBeenCalled();
    });

    it('should remove element from DOM on destroy', () => {
      const alert = new Alert(container, {
        title: 'Destroy alert'
      });

      const element = alert.element;
      expect(container.contains(element)).toBe(true);

      alert.destroy();

      expect(container.contains(element)).toBe(false);
    });
  });
});