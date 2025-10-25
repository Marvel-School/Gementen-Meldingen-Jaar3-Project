import { cn } from '../../lib/cn.js';

/**
 * Navigation Menu component class for enhanced navigation functionality
 * Provides responsive navigation with dropdown support and accessibility features
 */
export class NavigationMenu {
    constructor(element, options = {}) {
        this.element = element;
        this.options = {
            closeOnOutsideClick: true,
            closeOnEscape: true,
            focusManagement: true,
            ...options
        };
        
        this.mobileMenuButton = this.element.querySelector('[data-mobile-menu-button]');
        this.mobileMenu = this.element.querySelector('[data-mobile-menu]');
        this.hamburgerIcon = this.element.querySelector('[data-hamburger-icon]');
        this.closeIcon = this.element.querySelector('[data-close-icon]');
        this.dropdowns = this.element.querySelectorAll('[data-dropdown]');
        this.mobileDropdowns = this.element.querySelectorAll('[data-mobile-dropdown]');
        
        this.isOpen = false;
        this.activeDropdown = null;
        this.activeMobileDropdown = null;
        
        this.init();
    }
    
    /**
     * Initialize the navigation menu
     */
    init() {
        this.bindEvents();
        this.setupAccessibility();
        this.setupScrollBehavior();
    }
    
    /**
     * Setup scroll behavior for sticky navigation
     */
    setupScrollBehavior() {
        let lastScroll = 0;
        const nav = this.element;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            // Add shadow when scrolled
            if (currentScroll > 10) {
                nav.setAttribute('data-nav-scrolled', 'true');
                nav.classList.add('shadow-md');
            } else {
                nav.setAttribute('data-nav-scrolled', 'false');
                nav.classList.remove('shadow-md');
            }
            
            lastScroll = currentScroll;
        }, { passive: true });
    }
    
    /**
     * Bind all event listeners
     */
    bindEvents() {
        // Mobile menu toggle
        if (this.mobileMenuButton) {
            this.mobileMenuButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMobileMenu();
            });
            
            this.mobileMenuButton.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleMobileMenu();
                }
            });
        }
        
        // Desktop dropdown menus
        this.dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            if (trigger && menu) {
                // Click to toggle
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleDropdown(dropdown);
                });
                
                // Keyboard navigation
                trigger.addEventListener('keydown', (e) => {
                    this.handleDropdownKeydown(e, dropdown);
                });
                
                // Menu item keyboard navigation
                const menuItems = menu.querySelectorAll('[role="menuitem"]');
                menuItems.forEach(item => {
                    item.addEventListener('keydown', (e) => {
                        this.handleMenuItemKeydown(e, dropdown, menuItems);
                    });
                });
            }
        });
        
        // Mobile dropdown menus
        this.mobileDropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('[data-mobile-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-mobile-dropdown-menu]');
            
            if (trigger && menu) {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.toggleMobileDropdown(dropdown);
                });
            }
        });
        
        // Close on outside click
        if (this.options.closeOnOutsideClick) {
            document.addEventListener('click', (e) => {
                if (!this.element.contains(e.target)) {
                    this.closeAllDropdowns();
                    this.closeMobileMenu();
                }
            });
        }
        
        // Close on escape key
        if (this.options.closeOnEscape) {
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.closeAllDropdowns();
                    this.closeMobileMenu();
                }
            });
        }
        
        // Handle window resize
        window.addEventListener('resize', () => {
            this.handleResize();
        });
    }
    
    /**
     * Setup accessibility attributes
     */
    setupAccessibility() {
        // Set up ARIA attributes for dropdowns
        this.dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            if (trigger && menu) {
                const menuId = `dropdown-menu-${Math.random().toString(36).substr(2, 9)}`;
                menu.id = menuId;
                trigger.setAttribute('aria-controls', menuId);
            }
        });
        
        // Set up mobile menu accessibility
        if (this.mobileMenuButton && this.mobileMenu) {
            const mobileMenuId = `mobile-menu-${Math.random().toString(36).substr(2, 9)}`;
            this.mobileMenu.id = mobileMenuId;
            this.mobileMenuButton.setAttribute('aria-controls', mobileMenuId);
        }
    }
    
    /**
     * Toggle mobile menu
     */
    toggleMobileMenu() {
        if (this.isOpen) {
            this.closeMobileMenu();
        } else {
            this.openMobileMenu();
        }
    }
    
    /**
     * Open mobile menu
     */
    openMobileMenu() {
        if (!this.mobileMenu) return;
        
        this.isOpen = true;
        this.mobileMenu.classList.remove('hidden');
        
        // Smooth slide-down animation
        requestAnimationFrame(() => {
            this.mobileMenu.classList.remove('opacity-0');
            this.mobileMenu.classList.add('opacity-100');
            this.mobileMenu.style.maxHeight = this.mobileMenu.scrollHeight + 'px';
        });
        
        if (this.hamburgerIcon) {
            this.hamburgerIcon.classList.add('hidden');
            this.hamburgerIcon.classList.add('rotate-90');
        }
        if (this.closeIcon) {
            this.closeIcon.classList.remove('hidden');
            this.closeIcon.classList.remove('rotate-90');
        }
        
        if (this.mobileMenuButton) {
            this.mobileMenuButton.setAttribute('aria-expanded', 'true');
            const srText = this.mobileMenuButton.querySelector('.sr-only');
            if (srText) srText.textContent = 'Sluit hoofdmenu';
        }
        
        // Focus management
        if (this.options.focusManagement) {
            const firstMenuItem = this.mobileMenu.querySelector('[role="menuitem"]');
            if (firstMenuItem) {
                firstMenuItem.focus();
            }
        }
        
        // Prevent body scroll when mobile menu is open
        document.body.style.overflow = 'hidden';
        
        this.element.dispatchEvent(new CustomEvent('mobile-menu-opened'));
    }
    
    /**
     * Close mobile menu
     */
    closeMobileMenu() {
        if (!this.mobileMenu || !this.isOpen) return;
        
        this.isOpen = false;
        
        // Smooth slide-up animation
        this.mobileMenu.classList.add('opacity-0');
        this.mobileMenu.classList.remove('opacity-100');
        this.mobileMenu.style.maxHeight = '0';
        
        setTimeout(() => {
            this.mobileMenu.classList.add('hidden');
        }, 300);
        
        if (this.hamburgerIcon) {
            this.hamburgerIcon.classList.remove('hidden');
            this.hamburgerIcon.classList.remove('rotate-90');
        }
        if (this.closeIcon) {
            this.closeIcon.classList.add('hidden');
            this.closeIcon.classList.add('rotate-90');
        }
        
        if (this.mobileMenuButton) {
            this.mobileMenuButton.setAttribute('aria-expanded', 'false');
            const srText = this.mobileMenuButton.querySelector('.sr-only');
            if (srText) srText.textContent = 'Open hoofdmenu';
        }
        
        // Close all mobile dropdowns
        this.closeAllMobileDropdowns();
        
        // Restore body scroll
        document.body.style.overflow = '';
        
        this.element.dispatchEvent(new CustomEvent('mobile-menu-closed'));
    }
    
    /**
     * Toggle desktop dropdown
     */
    toggleDropdown(dropdown) {
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        
        if (!menu || !trigger) return;
        
        const isOpen = !menu.classList.contains('hidden');
        
        // Close other dropdowns first
        this.closeAllDropdowns();
        
        if (!isOpen) {
            this.openDropdown(dropdown);
        }
    }
    
    /**
     * Open desktop dropdown
     */
    openDropdown(dropdown) {
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const icon = trigger?.querySelector('[data-dropdown-icon]');
        
        if (!menu || !trigger) return;
        
        this.activeDropdown = dropdown;
        menu.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');
        
        // Animate dropdown appearance
        requestAnimationFrame(() => {
            menu.classList.remove('opacity-0', 'scale-95');
            menu.classList.add('opacity-100', 'scale-100');
        });
        
        // Rotate arrow icon
        if (icon) {
            icon.classList.add('rotate-180');
        }
        
        // Focus management
        if (this.options.focusManagement) {
            const firstMenuItem = menu.querySelector('[role="menuitem"]');
            if (firstMenuItem) {
                firstMenuItem.setAttribute('tabindex', '0');
                firstMenuItem.focus();
            }
        }
        
        dropdown.dispatchEvent(new CustomEvent('dropdown-opened'));
    }
    
    /**
     * Close desktop dropdown
     */
    closeDropdown(dropdown) {
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const icon = trigger?.querySelector('[data-dropdown-icon]');
        
        if (!menu || !trigger) return;
        
        // Animate dropdown disappearance
        menu.classList.add('opacity-0', 'scale-95');
        menu.classList.remove('opacity-100', 'scale-100');
        
        setTimeout(() => {
            menu.classList.add('hidden');
        }, 200);
        
        trigger.setAttribute('aria-expanded', 'false');
        
        // Reset arrow icon
        if (icon) {
            icon.classList.remove('rotate-180');
        }
        
        if (this.activeDropdown === dropdown) {
            this.activeDropdown = null;
        }
        
        dropdown.dispatchEvent(new CustomEvent('dropdown-closed'));
    }
    
    /**
     * Close all desktop dropdowns
     */
    closeAllDropdowns() {
        this.dropdowns.forEach(dropdown => {
            this.closeDropdown(dropdown);
        });
    }
    
    /**
     * Toggle mobile dropdown
     */
    toggleMobileDropdown(dropdown) {
        const menu = dropdown.querySelector('[data-mobile-dropdown-menu]');
        const trigger = dropdown.querySelector('[data-mobile-dropdown-trigger]');
        const icon = trigger?.querySelector('[data-mobile-dropdown-icon]') || trigger?.querySelector('svg');
        
        if (!menu || !trigger) return;
        
        const isOpen = !menu.classList.contains('hidden');
        
        if (isOpen) {
            // Close with smooth animation
            menu.style.maxHeight = '0';
            menu.style.opacity = '0';
            
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 300);
            
            trigger.setAttribute('aria-expanded', 'false');
            if (icon) icon.classList.remove('rotate-180');
            
            if (this.activeMobileDropdown === dropdown) {
                this.activeMobileDropdown = null;
            }
        } else {
            // Close other mobile dropdowns
            this.closeAllMobileDropdowns();
            
            // Open with smooth animation
            menu.classList.remove('hidden');
            
            requestAnimationFrame(() => {
                menu.style.maxHeight = menu.scrollHeight + 'px';
                menu.style.opacity = '1';
            });
            
            trigger.setAttribute('aria-expanded', 'true');
            if (icon) icon.classList.add('rotate-180');
            
            this.activeMobileDropdown = dropdown;
        }
    }
    
    /**
     * Close all mobile dropdowns
     */
    closeAllMobileDropdowns() {
        this.mobileDropdowns.forEach(dropdown => {
            const menu = dropdown.querySelector('[data-mobile-dropdown-menu]');
            const trigger = dropdown.querySelector('[data-mobile-dropdown-trigger]');
            const icon = trigger?.querySelector('svg');
            
            if (menu && trigger) {
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                if (icon) icon.classList.remove('rotate-180');
            }
        });
        
        this.activeMobileDropdown = null;
    }
    
    /**
     * Handle dropdown trigger keydown events
     */
    handleDropdownKeydown(event, dropdown) {
        const { key } = event;
        
        switch (key) {
            case 'Enter':
            case ' ':
                event.preventDefault();
                this.toggleDropdown(dropdown);
                break;
            case 'ArrowDown':
                event.preventDefault();
                this.openDropdown(dropdown);
                break;
            case 'Escape':
                event.preventDefault();
                this.closeDropdown(dropdown);
                break;
        }
    }
    
    /**
     * Handle menu item keydown events
     */
    handleMenuItemKeydown(event, dropdown, menuItems) {
        const { key } = event;
        const currentIndex = Array.from(menuItems).indexOf(event.target);
        
        switch (key) {
            case 'ArrowDown':
                event.preventDefault();
                const nextIndex = (currentIndex + 1) % menuItems.length;
                menuItems[nextIndex].focus();
                break;
            case 'ArrowUp':
                event.preventDefault();
                const prevIndex = (currentIndex - 1 + menuItems.length) % menuItems.length;
                menuItems[prevIndex].focus();
                break;
            case 'Escape':
                event.preventDefault();
                this.closeDropdown(dropdown);
                const trigger = dropdown.querySelector('[data-dropdown-trigger]');
                if (trigger) trigger.focus();
                break;
            case 'Tab':
                // Allow natural tab behavior but close dropdown
                this.closeDropdown(dropdown);
                break;
        }
    }
    
    /**
     * Handle window resize
     */
    handleResize() {
        // Close mobile menu on desktop breakpoint
        const mobileBreakpoint = window.getComputedStyle(this.element).getPropertyValue('--mobile-breakpoint') || '768px';
        const breakpointValue = parseInt(mobileBreakpoint);
        
        if (window.innerWidth >= breakpointValue && this.isOpen) {
            this.closeMobileMenu();
        }
        
        // Close all dropdowns on resize
        this.closeAllDropdowns();
    }
    
    /**
     * Get current active dropdown
     */
    getActiveDropdown() {
        return this.activeDropdown;
    }
    
    /**
     * Get mobile menu state
     */
    isMobileMenuOpen() {
        return this.isOpen;
    }
    
    /**
     * Programmatically open mobile menu
     */
    showMobileMenu() {
        if (!this.isOpen) {
            this.openMobileMenu();
        }
    }
    
    /**
     * Programmatically close mobile menu
     */
    hideMobileMenu() {
        if (this.isOpen) {
            this.closeMobileMenu();
        }
    }
    
    /**
     * Destroy the navigation menu and clean up event listeners
     */
    destroy() {
        // Remove event listeners
        if (this.mobileMenuButton) {
            this.mobileMenuButton.removeEventListener('click', this.toggleMobileMenu);
        }
        
        // Restore body scroll if needed
        if (this.isOpen) {
            document.body.style.overflow = '';
        }
        
        // Dispatch destroy event
        this.element.dispatchEvent(new CustomEvent('navigation-menu-destroyed'));
    }
}

/**
 * Initialize all navigation menus on the page
 */
export function initializeNavigationMenus() {
    const navigationMenus = document.querySelectorAll('[data-navigation-menu]');
    const instances = [];
    
    navigationMenus.forEach(element => {
        const instance = new NavigationMenu(element);
        instances.push(instance);
        
        // Store instance on element for external access
        element._navigationMenuInstance = instance;
    });
    
    return instances;
}

/**
 * Get navigation menu instance from element
 */
export function getNavigationMenuInstance(element) {
    return element._navigationMenuInstance || null;
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeNavigationMenus);
}