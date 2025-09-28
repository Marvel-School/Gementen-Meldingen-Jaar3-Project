/**
 * Examples of how to use the utility functions and theme system
 * These examples can be used as reference for implementing components
 */

import { cn, createVariants, themeProvider } from './utils.js';

// Example 1: Using cn() for className merging
export function exampleClassNameMerging() {
  // Basic usage
  const basicClasses = cn('px-4 py-2', 'bg-primary text-primary-foreground');
  console.log('Basic classes:', basicClasses);
  
  // Conditional classes
  const conditionalClasses = cn(
    'px-4 py-2',
    {
      'bg-destructive': false,
      'bg-primary': true,
      'text-white': true
    }
  );
  console.log('Conditional classes:', conditionalClasses);
  
  // Tailwind conflict resolution
  const conflictResolution = cn('px-2 px-4', 'py-1 py-2'); // px-4 and py-2 will win
  console.log('Conflict resolution:', conflictResolution);
}

// Example 2: Creating component variants
export function exampleComponentVariants() {
  const buttonVariants = createVariants({
    base: 'inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background',
    variants: {
      variant: {
        default: 'bg-primary text-primary-foreground hover:bg-primary/90',
        destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
        outline: 'border border-input hover:bg-accent hover:text-accent-foreground',
        secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
        ghost: 'hover:bg-accent hover:text-accent-foreground',
        link: 'underline-offset-4 hover:underline text-primary'
      },
      size: {
        default: 'h-10 py-2 px-4',
        sm: 'h-9 px-3 rounded-md',
        lg: 'h-11 px-8 rounded-md',
        icon: 'h-10 w-10'
      }
    },
    defaultVariants: {
      variant: 'default',
      size: 'default'
    }
  });
  
  // Usage examples
  const defaultButton = buttonVariants();
  const destructiveButton = buttonVariants({ variant: 'destructive', size: 'lg' });
  const customButton = buttonVariants({ variant: 'outline', className: 'w-full' });
  
  console.log('Default button classes:', defaultButton);
  console.log('Destructive button classes:', destructiveButton);
  console.log('Custom button classes:', customButton);
  
  return buttonVariants;
}

// Example 3: Theme provider usage
export function exampleThemeProvider() {
  // Get current theme
  console.log('Current theme:', themeProvider.getTheme());
  console.log('Effective theme:', themeProvider.getEffectiveTheme());
  console.log('Is dark mode:', themeProvider.isDarkMode());
  
  // Listen for theme changes
  const cleanup = themeProvider.onThemeChange(({ theme, effectiveTheme }) => {
    console.log('Theme changed:', { theme, effectiveTheme });
    
    // Update UI based on theme
    updateUIForTheme(effectiveTheme);
  });
  
  // Theme switching examples
  function switchToLight() {
    themeProvider.setTheme('light');
  }
  
  function switchToDark() {
    themeProvider.setTheme('dark');
  }
  
  function switchToSystem() {
    themeProvider.setTheme('system');
  }
  
  function toggleTheme() {
    themeProvider.toggleTheme();
  }
  
  return {
    switchToLight,
    switchToDark,
    switchToSystem,
    toggleTheme,
    cleanup
  };
}

// Example helper function for updating UI based on theme
function updateUIForTheme(theme) {
  // Update theme-specific elements
  const themeIndicators = document.querySelectorAll('[data-theme-indicator]');
  themeIndicators.forEach(indicator => {
    indicator.textContent = theme === 'dark' ? '🌙' : '☀️';
  });
  
  // Update theme toggle button text
  const themeButtons = document.querySelectorAll('[data-theme-toggle]');
  themeButtons.forEach(button => {
    button.setAttribute('aria-label', 
      theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
    );
  });
}

// Example 4: Creating a simple component with variants
export function createExampleButton(props = {}) {
  const buttonVariants = createVariants({
    base: 'inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none ring-offset-background',
    variants: {
      variant: {
        default: 'bg-primary text-primary-foreground hover:bg-primary/90',
        destructive: 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
        outline: 'border border-input hover:bg-accent hover:text-accent-foreground',
        secondary: 'bg-secondary text-secondary-foreground hover:bg-secondary/80',
        ghost: 'hover:bg-accent hover:text-accent-foreground',
        link: 'underline-offset-4 hover:underline text-primary'
      },
      size: {
        default: 'h-10 py-2 px-4',
        sm: 'h-9 px-3 rounded-md',
        lg: 'h-11 px-8 rounded-md',
        icon: 'h-10 w-10'
      }
    },
    defaultVariants: {
      variant: 'default',
      size: 'default'
    }
  });
  
  const button = document.createElement('button');
  button.className = buttonVariants(props);
  button.textContent = props.children || 'Button';
  
  if (props.onClick) {
    button.addEventListener('click', props.onClick);
  }
  
  if (props.disabled) {
    button.disabled = true;
  }
  
  return button;
}

// Example usage in DOM
export function initializeExamples() {
  // Only run examples if in development
  if (window.location.hostname === 'localhost') {
    console.log('=== shadcn/ui Utility Examples ===');
    
    exampleClassNameMerging();
    exampleComponentVariants();
    
    const themeControls = exampleThemeProvider();
    
    // Add example buttons to page if there's a container
    const exampleContainer = document.querySelector('#examples-container');
    if (exampleContainer) {
      const defaultBtn = createExampleButton({ children: 'Default Button' });
      const destructiveBtn = createExampleButton({ 
        variant: 'destructive', 
        children: 'Delete',
        onClick: () => alert('Delete clicked!')
      });
      const outlineBtn = createExampleButton({ 
        variant: 'outline', 
        size: 'lg',
        children: 'Large Outline'
      });
      
      exampleContainer.appendChild(defaultBtn);
      exampleContainer.appendChild(destructiveBtn);
      exampleContainer.appendChild(outlineBtn);
    }
  }
}