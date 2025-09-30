/**
 * Theme Provider for managing light/dark theme switching
 * Handles theme persistence, system preference detection, and theme application
 */

class ThemeProvider {
  constructor() {
    this.storageKey = 'gemeente-theme';
    this.themes = ['light', 'dark', 'system'];
    this.currentTheme = this.getStoredTheme() || 'system';
    
    // Initialize theme on load
    this.init();
  }

  /**
   * Initialize the theme provider
   */
  init() {
    // Apply the current theme
    this.applyTheme(this.currentTheme);
    
    // Listen for system theme changes
    this.watchSystemTheme();
    
    // Dispatch theme ready event
    this.dispatchThemeEvent('theme-ready', { theme: this.currentTheme });
  }

  /**
   * Get the stored theme from localStorage
   * @returns {string|null} The stored theme or null if not found
   */
  getStoredTheme() {
    try {
      return localStorage.getItem(this.storageKey);
    } catch (error) {
      console.warn('Failed to read theme from localStorage:', error);
      return null;
    }
  }

  /**
   * Store the theme in localStorage
   * @param {string} theme - The theme to store
   */
  setStoredTheme(theme) {
    try {
      localStorage.setItem(this.storageKey, theme);
    } catch (error) {
      console.warn('Failed to store theme in localStorage:', error);
    }
  }

  /**
   * Get the system's preferred color scheme
   * @returns {string} 'light' or 'dark'
   */
  getSystemTheme() {
    if (typeof window !== 'undefined' && window.matchMedia) {
      return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    return 'light';
  }

  /**
   * Watch for system theme changes
   */
  watchSystemTheme() {
    if (typeof window !== 'undefined' && window.matchMedia) {
      const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
      
      // Modern browsers
      if (mediaQuery.addEventListener) {
        mediaQuery.addEventListener('change', () => {
          if (this.currentTheme === 'system') {
            this.applyTheme('system');
          }
        });
      } 
      // Legacy browsers
      else if (mediaQuery.addListener) {
        mediaQuery.addListener(() => {
          if (this.currentTheme === 'system') {
            this.applyTheme('system');
          }
        });
      }
    }
  }

  /**
   * Apply a theme to the document
   * @param {string} theme - The theme to apply ('light', 'dark', or 'system')
   */
  applyTheme(theme) {
    const root = document.documentElement;
    
    // Remove existing theme attributes
    root.removeAttribute('data-theme');
    
    let effectiveTheme = theme;
    
    // Resolve system theme
    if (theme === 'system') {
      effectiveTheme = this.getSystemTheme();
    }
    
    // Apply theme attribute for dark theme
    if (effectiveTheme === 'dark') {
      root.setAttribute('data-theme', 'dark');
      root.classList.add('dark');
    } else {
      root.classList.remove('dark');
    }
    
    // Update current theme
    this.currentTheme = theme;
    
    // Log theme change for debugging
    console.log(`Theme applied: ${theme} (effective: ${effectiveTheme})`);
    
    // Dispatch theme change event
    this.dispatchThemeEvent('theme-changed', { 
      theme: theme, 
      effectiveTheme: effectiveTheme 
    });
  }

  /**
   * Set the theme and persist it
   * @param {string} theme - The theme to set
   */
  setTheme(theme) {
    if (!this.themes.includes(theme)) {
      console.warn(`Invalid theme: ${theme}. Valid themes are: ${this.themes.join(', ')}`);
      return;
    }
    
    this.setStoredTheme(theme);
    this.applyTheme(theme);
  }

  /**
   * Get the current theme
   * @returns {string} The current theme
   */
  getTheme() {
    return this.currentTheme;
  }

  /**
   * Get the effective theme (resolves 'system' to actual theme)
   * @returns {string} The effective theme ('light' or 'dark')
   */
  getEffectiveTheme() {
    if (this.currentTheme === 'system') {
      return this.getSystemTheme();
    }
    return this.currentTheme;
  }

  /**
   * Toggle between light and dark themes
   */
  toggleTheme() {
    const effectiveTheme = this.getEffectiveTheme();
    const newTheme = effectiveTheme === 'light' ? 'dark' : 'light';
    this.setTheme(newTheme);
  }

  /**
   * Cycle through all available themes
   */
  cycleTheme() {
    const currentIndex = this.themes.indexOf(this.currentTheme);
    const nextIndex = (currentIndex + 1) % this.themes.length;
    this.setTheme(this.themes[nextIndex]);
  }

  /**
   * Dispatch a custom theme event
   * @param {string} eventName - The event name
   * @param {object} detail - The event detail
   */
  dispatchThemeEvent(eventName, detail) {
    if (typeof window !== 'undefined' && window.CustomEvent) {
      const event = new CustomEvent(eventName, { detail });
      document.dispatchEvent(event);
    }
  }

  /**
   * Add event listener for theme changes
   * @param {function} callback - Callback function to execute on theme change
   * @returns {function} Cleanup function to remove the listener
   */
  onThemeChange(callback) {
    const handler = (event) => callback(event.detail);
    document.addEventListener('theme-changed', handler);
    
    // Return cleanup function
    return () => document.removeEventListener('theme-changed', handler);
  }

  /**
   * Check if dark mode is currently active
   * @returns {boolean} True if dark mode is active
   */
  isDarkMode() {
    return this.getEffectiveTheme() === 'dark';
  }

  /**
   * Check if light mode is currently active
   * @returns {boolean} True if light mode is active
   */
  isLightMode() {
    return this.getEffectiveTheme() === 'light';
  }
}

// Create and export a singleton instance
const themeProvider = new ThemeProvider();

// Export both the class and the instance
export { ThemeProvider, themeProvider };

// Auto-initialize if in browser environment
if (typeof window !== 'undefined') {
  // Make theme provider globally available for debugging
  window.themeProvider = themeProvider;
}