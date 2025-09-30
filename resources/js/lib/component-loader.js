/**
 * Component Loader - Safe dynamic component loading
 * 
 * This module provides safe loading of components to prevent
 * "Class constructor cannot be invoked without 'new'" errors
 */

/**
 * Safely load and instantiate a component class
 * @param {Function} ComponentClass - The component class to instantiate
 * @param {Object} options - Options to pass to the constructor
 * @returns {Object} The instantiated component
 */
export function safeInstantiate(ComponentClass, options = {}) {
  try {
    // Ensure we're dealing with a constructor function
    if (typeof ComponentClass !== 'function') {
      throw new Error('ComponentClass must be a function');
    }
    
    // Check if it's a class constructor
    if (ComponentClass.prototype && ComponentClass.prototype.constructor === ComponentClass) {
      return new ComponentClass(options);
    }
    
    // If it's a regular function, call it directly
    return ComponentClass(options);
  } catch (error) {
    console.error('Error instantiating component:', error);
    console.warn('Falling back to direct function call');
    
    // Fallback: try calling as a regular function
    try {
      return ComponentClass(options);
    } catch (fallbackError) {
      console.error('Fallback also failed:', fallbackError);
      return null;
    }
  }
}

/**
 * Safely load a component module and instantiate it
 * @param {string} modulePath - Path to the module
 * @param {Object} options - Options to pass to the constructor
 * @returns {Promise<Object|null>} The instantiated component or null
 */
export async function safeLoadComponent(modulePath, options = {}) {
  try {
    const module = await import(modulePath);
    
    // Try different export patterns
    let ComponentClass = null;
    
    if (module.default) {
      ComponentClass = module.default;
    } else if (module[Object.keys(module)[0]]) {
      ComponentClass = module[Object.keys(module)[0]];
    } else {
      throw new Error('No valid export found in module');
    }
    
    return safeInstantiate(ComponentClass, options);
  } catch (error) {
    console.error(`Error loading component from ${modulePath}:`, error);
    return null;
  }
}

/**
 * Initialize components with error handling
 * @param {Array} componentConfigs - Array of component configurations
 */
export async function initializeComponents(componentConfigs) {
  const results = [];
  
  for (const config of componentConfigs) {
    const { selector, modulePath, options = {} } = config;
    
    // Check if elements exist before loading
    const elements = document.querySelectorAll(selector);
    if (elements.length === 0) {
      continue;
    }
    
    try {
      const component = await safeLoadComponent(modulePath, options);
      if (component) {
        results.push({ selector, component, elements });
      }
    } catch (error) {
      console.error(`Failed to initialize component for ${selector}:`, error);
    }
  }
  
  return results;
}

/**
 * Enhanced component initialization with retry logic
 * @param {string} selector - CSS selector for elements
 * @param {string} modulePath - Path to the component module
 * @param {Object} options - Options for the component
 * @param {number} maxRetries - Maximum number of retry attempts
 */
export async function initializeComponentWithRetry(selector, modulePath, options = {}, maxRetries = 3) {
  let attempts = 0;
  
  while (attempts < maxRetries) {
    try {
      const elements = document.querySelectorAll(selector);
      if (elements.length === 0) {
        return null;
      }
      
      const component = await safeLoadComponent(modulePath, options);
      if (component) {
        return { component, elements };
      }
      
      throw new Error('Component instantiation returned null');
    } catch (error) {
      attempts++;
      console.warn(`Component initialization attempt ${attempts} failed:`, error);
      
      if (attempts >= maxRetries) {
        console.error(`Failed to initialize component after ${maxRetries} attempts`);
        return null;
      }
      
      // Wait before retrying (exponential backoff)
      await new Promise(resolve => setTimeout(resolve, Math.pow(2, attempts) * 100));
    }
  }
}

/**
 * Check if a function is a class constructor
 * @param {Function} func - Function to check
 * @returns {boolean} True if it's a class constructor
 */
export function isClass(func) {
  return typeof func === 'function' && 
         func.prototype && 
         func.prototype.constructor === func &&
         /^class\s/.test(Function.prototype.toString.call(func));
}

/**
 * Safe event listener attachment with error handling
 * @param {Element} element - Element to attach listener to
 * @param {string} event - Event name
 * @param {Function} handler - Event handler
 * @param {Object} options - Event listener options
 */
export function safeAddEventListener(element, event, handler, options = {}) {
  try {
    if (!element || typeof element.addEventListener !== 'function') {
      throw new Error('Invalid element provided');
    }
    
    if (typeof handler !== 'function') {
      throw new Error('Handler must be a function');
    }
    
    element.addEventListener(event, handler, options);
  } catch (error) {
    console.error('Error adding event listener:', error);
  }
}

/**
 * Debounced function execution
 * @param {Function} func - Function to debounce
 * @param {number} wait - Wait time in milliseconds
 * @returns {Function} Debounced function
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
 * Throttled function execution
 * @param {Function} func - Function to throttle
 * @param {number} limit - Time limit in milliseconds
 * @returns {Function} Throttled function
 */
export function throttle(func, limit) {
  let inThrottle;
  return function executedFunction(...args) {
    if (!inThrottle) {
      func.apply(this, args);
      inThrottle = true;
      setTimeout(() => inThrottle = false, limit);
    }
  };
}