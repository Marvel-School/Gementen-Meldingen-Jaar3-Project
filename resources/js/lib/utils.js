/**
 * Utility functions for the shadcn/ui integration
 * Exports commonly used utilities for components
 */

// Export the cn function for className merging
export { cn } from './cn.js';

// Export theme provider functionality
export { ThemeProvider, themeProvider } from './theme-provider.js';

/**
 * Utility function to format class names for component variants
 * @param {string} base - Base class names
 * @param {object} variants - Variant class mappings
 * @param {object} props - Component props
 * @returns {string} Formatted class string
 */
export function cva(base, variants = {}) {
  return function(props = {}) {
    let classes = base;
    
    Object.entries(variants).forEach(([key, variantClasses]) => {
      if (props[key] && variantClasses[props[key]]) {
        classes += ' ' + variantClasses[props[key]];
      }
    });
    
    return classes;
  };
}

/**
 * Utility function to create component class variants (simplified version of class-variance-authority)
 * @param {object} config - Configuration object with base, variants, and defaultVariants
 * @returns {function} Function that generates classes based on props
 */
export function createVariants(config) {
  const { base = '', variants = {}, defaultVariants = {} } = config;
  
  return function(props = {}) {
    // Merge default variants with provided props
    const mergedProps = { ...defaultVariants, ...props };
    
    let classes = base;
    
    // Apply variant classes
    Object.entries(variants).forEach(([variantKey, variantOptions]) => {
      const selectedVariant = mergedProps[variantKey];
      if (selectedVariant && variantOptions[selectedVariant]) {
        classes += ' ' + variantOptions[selectedVariant];
      }
    });
    
    // Add any additional className
    if (props.className) {
      classes += ' ' + props.className;
    }
    
    return classes.trim();
  };
}

/**
 * Utility function to safely access nested object properties
 * @param {object} obj - Object to access
 * @param {string} path - Dot-separated path to property
 * @param {any} defaultValue - Default value if property doesn't exist
 * @returns {any} Property value or default
 */
export function get(obj, path, defaultValue = undefined) {
  const keys = path.split('.');
  let result = obj;
  
  for (const key of keys) {
    if (result == null || typeof result !== 'object') {
      return defaultValue;
    }
    result = result[key];
  }
  
  return result !== undefined ? result : defaultValue;
}

/**
 * Utility function to debounce function calls
 * @param {function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {function} Debounced function
 */
export function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

/**
 * Utility function to throttle function calls
 * @param {function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @returns {function} Throttled function
 */
export function throttle(func, limit) {
  let inThrottle;
  return function(...args) {
    if (!inThrottle) {
      func.apply(this, args);
      inThrottle = true;
      setTimeout(() => inThrottle = false, limit);
    }
  };
}