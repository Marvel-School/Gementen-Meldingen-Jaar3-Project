/**
 * Theme initialization script
 * This script should be loaded early to prevent theme flashing
 */

import { themeProvider } from './lib/theme-provider.js';

// Initialize theme system as early as possible
document.addEventListener('DOMContentLoaded', () => {
  // Theme provider is already initialized in its constructor
  console.log('Theme system initialized:', themeProvider.getTheme());
  
  // Add theme toggle functionality to any existing theme toggle buttons
  const themeToggleButtons = document.querySelectorAll('[data-theme-toggle]');
  themeToggleButtons.forEach(button => {
    button.addEventListener('click', () => {
      themeProvider.toggleTheme();
    });
  });
  
  // Add theme cycle functionality to any theme cycle buttons
  const themeCycleButtons = document.querySelectorAll('[data-theme-cycle]');
  themeCycleButtons.forEach(button => {
    button.addEventListener('click', () => {
      themeProvider.cycleTheme();
    });
  });
  
  // Update theme toggle button text/icons when theme changes
  themeProvider.onThemeChange(({ theme, effectiveTheme }) => {
    themeToggleButtons.forEach(button => {
      // Update button text or icon based on current theme
      const lightIcon = button.querySelector('[data-theme-icon="light"]');
      const darkIcon = button.querySelector('[data-theme-icon="dark"]');
      
      if (lightIcon && darkIcon) {
        if (effectiveTheme === 'dark') {
          lightIcon.style.display = 'inline';
          darkIcon.style.display = 'none';
        } else {
          lightIcon.style.display = 'none';
          darkIcon.style.display = 'inline';
        }
      }
      
      // Update aria-label for accessibility
      button.setAttribute('aria-label', 
        effectiveTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
      );
    });
    
    // Update theme cycle button text
    themeCycleButtons.forEach(button => {
      const themeText = button.querySelector('[data-theme-text]');
      if (themeText) {
        themeText.textContent = theme.charAt(0).toUpperCase() + theme.slice(1);
      }
    });
  });
});

// Export theme provider for use in other modules
export { themeProvider };