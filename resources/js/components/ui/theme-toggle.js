/**
 * Theme Toggle Component
 * Handles theme switching functionality with proper accessibility
 */

import { themeProvider } from '../../lib/theme-provider.js';

class ThemeToggle {
  constructor(element) {
    this.element = element;
    this.themeProvider = themeProvider;
    
    this.init();
  }

  /**
   * Initialize the theme toggle
   */
  init() {
    // Set initial state
    this.updateToggleState();
    
    // Add click event listener
    this.element.addEventListener('click', this.handleToggle.bind(this));
    
    // Listen for theme changes from other sources
    this.themeProvider.onThemeChange(this.updateToggleState.bind(this));
    
    // Add keyboard support
    this.element.addEventListener('keydown', this.handleKeydown.bind(this));
  }

  /**
   * Handle toggle click
   */
  handleToggle(event) {
    event.preventDefault();
    this.themeProvider.toggleTheme();
  }

  /**
   * Handle keyboard navigation
   */
  handleKeydown(event) {
    // Space or Enter key
    if (event.key === ' ' || event.key === 'Enter') {
      event.preventDefault();
      this.handleToggle(event);
    }
  }

  /**
   * Update the toggle button state based on current theme
   */
  updateToggleState() {
    const effectiveTheme = this.themeProvider.getEffectiveTheme();
    const currentTheme = this.themeProvider.getTheme();
    
    // Update aria-label based on current state
    if (effectiveTheme === 'dark') {
      this.element.setAttribute('aria-label', 'Schakel naar licht thema');
      this.element.setAttribute('title', 'Schakel naar licht thema');
    } else {
      this.element.setAttribute('aria-label', 'Schakel naar donker thema');
      this.element.setAttribute('title', 'Schakel naar donker thema');
    }
    
    // Add data attribute for current theme
    this.element.setAttribute('data-current-theme', currentTheme);
    this.element.setAttribute('data-effective-theme', effectiveTheme);
  }

  /**
   * Destroy the theme toggle (cleanup)
   */
  destroy() {
    this.element.removeEventListener('click', this.handleToggle.bind(this));
    this.element.removeEventListener('keydown', this.handleKeydown.bind(this));
  }
}

/**
 * Initialize all theme toggle buttons on the page
 */
function initializeThemeToggles() {
  const toggles = document.querySelectorAll('[data-theme-toggle]');
  const instances = [];
  
  toggles.forEach(toggle => {
    const instance = new ThemeToggle(toggle);
    instances.push(instance);
  });
  
  return instances;
}

/**
 * Auto-initialize when DOM is ready
 */
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeThemeToggles);
} else {
  initializeThemeToggles();
}

export { ThemeToggle, initializeThemeToggles };