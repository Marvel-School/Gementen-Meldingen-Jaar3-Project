/**
 * Dark Mode Initialization - DARK MODE ONLY
 * Forces dark mode permanently, no theme switching
 */

// Force dark mode immediately to prevent FOUC
(function() {
  const root = document.documentElement;
  root.setAttribute('data-theme', 'dark');
  root.classList.add('dark');
})();

document.addEventListener('DOMContentLoaded', () => {
  console.log('Dark mode permanently enabled');
});