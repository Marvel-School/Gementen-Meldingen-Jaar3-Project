import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest';
import { 
  Alert, 
  initializeAlerts, 
  showSuccess, 
  showError, 
  showWarning, 
  showInfo,
  showToast,
  dismissAllToasts,
  initializeToasts,
  alertVariants 
} from '../../../../resources/js/components/ui/alert.js';

// Mock Notyf
vi.mock('notyf', () => {
  const mockNotyf = {
    success: vi.fn().mockReturnValue('success-id'),
    error: vi.fn().mockReturnValue('error-id'),
    open: vi.fn().mockReturnValue('open-id'),
    dismiss: vi.fn(),
    dismissAll: vi.fn()
  };
  
  return {
    Notyf: vi.fn(() => mockNotyf)
  };
});

// Mock CSS import
vi.mock('notyf/notyf.min.css', () => ({}));

describe('Alert Component (Notyf)', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
    
    // Clear mocks
    vi.clearAllMocks();
  });

  afterEach(() => {
    // Clean up DOM
    if (container.parentNode) {
      container.parentNode.removeChild(container);
    }
  });

  describe('Toast Functions', () => {
    it('shows success toast', () => {
      const result = showSuccess('Success message');
      expect(result).toBe('success-id');
    });

    it('shows error toast', () => {
      const result = showError('Error message');
      expect(result).toBe('error-id');
    });

    it('shows warning toast', () => {
      const result = showWarning('Warning message');
      expect(result).toBe('open-id');
    });

    it('shows info toast', () => {
      const result = showInfo('Info message');
      expect(result).toBe('open-id');
    });

    it('shows default toast', () => {
      const result = showToast('Default message');
      expect(result).toBe('open-id');
    });
  });

  describe('Alert Class (Legacy Compatibility)', () => {
    it('creates an alert with default properties', () => {
      const alert = new Alert();
      
      expect(alert.options.variant).toBe('default');
      expect(alert.options.message).toBe('');
      expect(alert.options.dismissible).toBe(true);
    });

    it('creates success alert', () => {
      const alert = new Alert({ 
        variant: 'success', 
        message: 'Success message' 
      });
      
      expect(alert.options.variant).toBe('success');
      expect(alert.options.message).toBe('Success message');
    });

    it('has dismiss method', () => {
      const alert = new Alert({ message: 'Test message' });
      
      expect(typeof alert.dismiss).toBe('function');
      
      // Should not throw
      alert.dismiss();
    });

    it('has show method for compatibility', () => {
      const alert = new Alert({ message: 'Test message' });
      
      const result = alert.show();
      expect(result).toBe(alert);
    });
  });

  describe('Alert Variants', () => {
    it('has all required variants', () => {
      const expectedVariants = ['default', 'destructive', 'warning', 'success'];
      
      expectedVariants.forEach(variant => {
        expect(alertVariants).toHaveProperty(variant);
        expect(typeof alertVariants[variant]).toBe('string');
      });
    });

    it('maps variants correctly', () => {
      expect(alertVariants.default).toBe('info');
      expect(alertVariants.destructive).toBe('error');
      expect(alertVariants.warning).toBe('warning');
      expect(alertVariants.success).toBe('success');
    });
  });

  describe('initializeAlerts', () => {
    it('initializes alerts with data-alert attribute', () => {
      container.innerHTML = `
        <div data-alert data-variant="success">Success message</div>
        <div data-alert data-variant="error">Error message</div>
      `;
      
      const alertElements = container.querySelectorAll('[data-alert]');
      expect(alertElements.length).toBe(2);
      
      initializeAlerts();
      
      // Elements should be removed after conversion to toasts
      const remainingElements = container.querySelectorAll('[data-alert]');
      expect(remainingElements.length).toBe(0);
    });
  });

  describe('Initialization', () => {
    it('initializes Notyf instance', () => {
      const result = initializeToasts();
      expect(result).toBeDefined();
    });
  });
});