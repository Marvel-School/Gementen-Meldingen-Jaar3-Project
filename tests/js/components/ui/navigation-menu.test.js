import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { NavigationMenu, initializeNavigationMenus, getNavigationMenuInstance } from '../../../../resources/js/components/ui/navigation-menu.js';

// Mock DOM methods
Object.defineProperty(window, 'getComputedStyle', {
    value: () => ({
        getPropertyValue: () => '768px'
    })
});

describe('NavigationMenu', () => {
    let container;
    let navigationElement;
    let navigationMenu;

    beforeEach(() => {
        // Create a container for our tests
        container = document.createElement('div');
        document.body.appendChild(container);

        // Create a basic navigation menu structure
        container.innerHTML = `
            <nav data-navigation-menu class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <a href="/" class="flex items-center">
                                <span class="text-xl font-bold text-gemeente-blauw">Test Brand</span>
                            </a>
                        </div>
                        
                        <div class="hidden md:flex items-center space-x-8">
                            <a href="/" class="text-gray-700 hover:text-gemeente-blauw px-3 py-2 text-sm font-medium">Home</a>
                            <div data-dropdown>
                                <button data-dropdown-trigger aria-haspopup="true" aria-expanded="false">
                                    Dropdown
                                </button>
                                <div data-dropdown-menu class="hidden" role="menu">
                                    <a href="/item1" role="menuitem">Item 1</a>
                                    <a href="/item2" role="menuitem">Item 2</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="md:hidden flex items-center">
                            <button data-mobile-menu-button aria-controls="mobile-menu" aria-expanded="false">
                                <span class="sr-only">Open hoofdmenu</span>
                                <svg data-hamburger-icon class="block h-6 w-6">
                                    <path d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <svg data-close-icon class="hidden h-6 w-6">
                                    <path d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div data-mobile-menu class="hidden md:hidden">
                    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                        <a href="/" role="menuitem">Home</a>
                        <div data-mobile-dropdown>
                            <button data-mobile-dropdown-trigger aria-expanded="false">
                                Mobile Dropdown
                                <svg class="h-4 w-4"></svg>
                            </button>
                            <div data-mobile-dropdown-menu class="hidden">
                                <a href="/item1">Item 1</a>
                                <a href="/item2">Item 2</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        `;

        navigationElement = container.querySelector('[data-navigation-menu]');
        navigationMenu = new NavigationMenu(navigationElement);
    });

    afterEach(() => {
        if (navigationMenu) {
            navigationMenu.destroy();
        }
        document.body.removeChild(container);
        document.body.style.overflow = '';
    });

    describe('Initialization', () => {
        test('creates NavigationMenu instance', () => {
            expect(navigationMenu).toBeInstanceOf(NavigationMenu);
            expect(navigationMenu.element).toBe(navigationElement);
        });

        test('finds required elements', () => {
            expect(navigationMenu.mobileMenuButton).toBeTruthy();
            expect(navigationMenu.mobileMenu).toBeTruthy();
            expect(navigationMenu.hamburgerIcon).toBeTruthy();
            expect(navigationMenu.closeIcon).toBeTruthy();
            expect(navigationMenu.dropdowns.length).toBe(1);
            expect(navigationMenu.mobileDropdowns.length).toBe(1);
        });

        test('sets up accessibility attributes', () => {
            const dropdown = navigationMenu.dropdowns[0];
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            expect(menu.id).toBeTruthy();
            expect(trigger.getAttribute('aria-controls')).toBe(menu.id);
            expect(navigationMenu.mobileMenu.id).toBeTruthy();
            expect(navigationMenu.mobileMenuButton.getAttribute('aria-controls')).toBe(navigationMenu.mobileMenu.id);
        });
    });

    describe('Mobile Menu', () => {
        test('toggles mobile menu on button click', () => {
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
            
            navigationMenu.mobileMenuButton.click();
            
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            expect(navigationMenu.mobileMenu.classList.contains('hidden')).toBe(false);
            expect(navigationMenu.hamburgerIcon.classList.contains('hidden')).toBe(true);
            expect(navigationMenu.closeIcon.classList.contains('hidden')).toBe(false);
            expect(navigationMenu.mobileMenuButton.getAttribute('aria-expanded')).toBe('true');
        });

        test('closes mobile menu on second button click', () => {
            navigationMenu.openMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            navigationMenu.mobileMenuButton.click();
            
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
            expect(navigationMenu.mobileMenu.classList.contains('hidden')).toBe(true);
            expect(navigationMenu.hamburgerIcon.classList.contains('hidden')).toBe(false);
            expect(navigationMenu.closeIcon.classList.contains('hidden')).toBe(true);
            expect(navigationMenu.mobileMenuButton.getAttribute('aria-expanded')).toBe('false');
        });

        test('handles keyboard navigation on mobile menu button', () => {
            const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
            const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
            
            navigationMenu.mobileMenuButton.dispatchEvent(enterEvent);
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            navigationMenu.mobileMenuButton.dispatchEvent(spaceEvent);
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
        });

        test('prevents body scroll when mobile menu is open', () => {
            navigationMenu.openMobileMenu();
            expect(document.body.style.overflow).toBe('hidden');
            
            navigationMenu.closeMobileMenu();
            expect(document.body.style.overflow).toBe('');
        });

        test('dispatches custom events', () => {
            let openedEventFired = false;
            let closedEventFired = false;
            
            navigationElement.addEventListener('mobile-menu-opened', () => {
                openedEventFired = true;
            });
            
            navigationElement.addEventListener('mobile-menu-closed', () => {
                closedEventFired = true;
            });
            
            navigationMenu.openMobileMenu();
            expect(openedEventFired).toBe(true);
            
            navigationMenu.closeMobileMenu();
            expect(closedEventFired).toBe(true);
        });
    });

    describe('Desktop Dropdowns', () => {
        test('toggles dropdown on trigger click', () => {
            const dropdown = navigationMenu.dropdowns[0];
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            expect(menu.classList.contains('hidden')).toBe(true);
            
            trigger.click();
            
            expect(menu.classList.contains('hidden')).toBe(false);
            expect(trigger.getAttribute('aria-expanded')).toBe('true');
            expect(navigationMenu.getActiveDropdown()).toBe(dropdown);
        });

        test('closes dropdown on second click', () => {
            const dropdown = navigationMenu.dropdowns[0];
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            navigationMenu.openDropdown(dropdown);
            expect(menu.classList.contains('hidden')).toBe(false);
            
            trigger.click();
            
            expect(menu.classList.contains('hidden')).toBe(true);
            expect(trigger.getAttribute('aria-expanded')).toBe('false');
            expect(navigationMenu.getActiveDropdown()).toBe(null);
        });

        test('handles keyboard navigation on dropdown trigger', () => {
            const dropdown = navigationMenu.dropdowns[0];
            const trigger = dropdown.querySelector('[data-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            
            // Test Enter key
            const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
            trigger.dispatchEvent(enterEvent);
            expect(menu.classList.contains('hidden')).toBe(false);
            
            // Test Escape key
            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
            trigger.dispatchEvent(escapeEvent);
            expect(menu.classList.contains('hidden')).toBe(true);
            
            // Test Arrow Down key
            const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
            trigger.dispatchEvent(arrowDownEvent);
            expect(menu.classList.contains('hidden')).toBe(false);
        });

        test('handles keyboard navigation within dropdown menu', () => {
            const dropdown = navigationMenu.dropdowns[0];
            const menu = dropdown.querySelector('[data-dropdown-menu]');
            const menuItems = menu.querySelectorAll('[role="menuitem"]');
            
            navigationMenu.openDropdown(dropdown);
            
            // Focus first item and test Arrow Down
            menuItems[0].focus();
            const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
            menuItems[0].dispatchEvent(arrowDownEvent);
            expect(document.activeElement).toBe(menuItems[1]);
            
            // Test Arrow Up
            const arrowUpEvent = new KeyboardEvent('keydown', { key: 'ArrowUp' });
            menuItems[1].dispatchEvent(arrowUpEvent);
            expect(document.activeElement).toBe(menuItems[0]);
        });

        test('dispatches custom events for dropdown', () => {
            const dropdown = navigationMenu.dropdowns[0];
            let openedEventFired = false;
            let closedEventFired = false;
            
            dropdown.addEventListener('dropdown-opened', () => {
                openedEventFired = true;
            });
            
            dropdown.addEventListener('dropdown-closed', () => {
                closedEventFired = true;
            });
            
            navigationMenu.openDropdown(dropdown);
            expect(openedEventFired).toBe(true);
            
            navigationMenu.closeDropdown(dropdown);
            expect(closedEventFired).toBe(true);
        });
    });

    describe('Mobile Dropdowns', () => {
        test('toggles mobile dropdown on trigger click', () => {
            const dropdown = navigationMenu.mobileDropdowns[0];
            const trigger = dropdown.querySelector('[data-mobile-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-mobile-dropdown-menu]');
            const icon = trigger.querySelector('svg');
            
            expect(menu.classList.contains('hidden')).toBe(true);
            
            trigger.click();
            
            expect(menu.classList.contains('hidden')).toBe(false);
            expect(trigger.getAttribute('aria-expanded')).toBe('true');
            expect(icon.classList.contains('rotate-180')).toBe(true);
        });

        test('closes mobile dropdown on second click', () => {
            const dropdown = navigationMenu.mobileDropdowns[0];
            const trigger = dropdown.querySelector('[data-mobile-dropdown-trigger]');
            const menu = dropdown.querySelector('[data-mobile-dropdown-menu]');
            const icon = trigger.querySelector('svg');
            
            // Open first
            navigationMenu.toggleMobileDropdown(dropdown);
            expect(menu.classList.contains('hidden')).toBe(false);
            
            // Close
            trigger.click();
            
            expect(menu.classList.contains('hidden')).toBe(true);
            expect(trigger.getAttribute('aria-expanded')).toBe('false');
            expect(icon.classList.contains('rotate-180')).toBe(false);
        });
    });

    describe('Outside Click and Escape Key', () => {
        test('closes mobile menu on outside click', () => {
            navigationMenu.openMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            // Click outside the navigation
            document.body.click();
            
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
        });

        test('closes dropdowns on outside click', () => {
            const dropdown = navigationMenu.dropdowns[0];
            navigationMenu.openDropdown(dropdown);
            expect(navigationMenu.getActiveDropdown()).toBe(dropdown);
            
            // Click outside the navigation
            document.body.click();
            
            expect(navigationMenu.getActiveDropdown()).toBe(null);
        });

        test('closes mobile menu on escape key', () => {
            navigationMenu.openMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
            document.dispatchEvent(escapeEvent);
            
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
        });

        test('closes dropdowns on escape key', () => {
            const dropdown = navigationMenu.dropdowns[0];
            navigationMenu.openDropdown(dropdown);
            expect(navigationMenu.getActiveDropdown()).toBe(dropdown);
            
            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
            document.dispatchEvent(escapeEvent);
            
            expect(navigationMenu.getActiveDropdown()).toBe(null);
        });
    });

    describe('Responsive Behavior', () => {
        test('closes mobile menu on window resize', () => {
            navigationMenu.openMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            // Mock window resize
            Object.defineProperty(window, 'innerWidth', {
                writable: true,
                configurable: true,
                value: 1024
            });
            
            window.dispatchEvent(new Event('resize'));
            
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
        });

        test('closes all dropdowns on window resize', () => {
            const dropdown = navigationMenu.dropdowns[0];
            navigationMenu.openDropdown(dropdown);
            expect(navigationMenu.getActiveDropdown()).toBe(dropdown);
            
            window.dispatchEvent(new Event('resize'));
            
            expect(navigationMenu.getActiveDropdown()).toBe(null);
        });
    });

    describe('Public API', () => {
        test('provides programmatic control methods', () => {
            // Test showMobileMenu
            navigationMenu.showMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(true);
            
            // Test hideMobileMenu
            navigationMenu.hideMobileMenu();
            expect(navigationMenu.isMobileMenuOpen()).toBe(false);
            
            // Test getActiveDropdown
            const dropdown = navigationMenu.dropdowns[0];
            navigationMenu.openDropdown(dropdown);
            expect(navigationMenu.getActiveDropdown()).toBe(dropdown);
            
            navigationMenu.closeDropdown(dropdown);
            expect(navigationMenu.getActiveDropdown()).toBe(null);
        });
    });

    describe('Cleanup', () => {
        test('destroys instance and cleans up', () => {
            navigationMenu.openMobileMenu();
            expect(document.body.style.overflow).toBe('hidden');
            
            let destroyEventFired = false;
            navigationElement.addEventListener('navigation-menu-destroyed', () => {
                destroyEventFired = true;
            });
            
            navigationMenu.destroy();
            
            expect(document.body.style.overflow).toBe('');
            expect(destroyEventFired).toBe(true);
        });
    });
});

describe('Navigation Menu Utilities', () => {
    let container;

    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
    });

    afterEach(() => {
        document.body.removeChild(container);
    });

    describe('initializeNavigationMenus', () => {
        test('initializes all navigation menus on page', () => {
            container.innerHTML = `
                <nav data-navigation-menu id="nav1">
                    <button data-mobile-menu-button></button>
                    <div data-mobile-menu class="hidden"></div>
                </nav>
                <nav data-navigation-menu id="nav2">
                    <button data-mobile-menu-button></button>
                    <div data-mobile-menu class="hidden"></div>
                </nav>
            `;

            const instances = initializeNavigationMenus();
            
            expect(instances).toHaveLength(2);
            expect(instances[0]).toBeInstanceOf(NavigationMenu);
            expect(instances[1]).toBeInstanceOf(NavigationMenu);
            
            // Clean up
            instances.forEach(instance => instance.destroy());
        });

        test('stores instance on element', () => {
            container.innerHTML = `
                <nav data-navigation-menu>
                    <button data-mobile-menu-button></button>
                    <div data-mobile-menu class="hidden"></div>
                </nav>
            `;

            const instances = initializeNavigationMenus();
            const navElement = container.querySelector('[data-navigation-menu]');
            
            expect(navElement._navigationMenuInstance).toBe(instances[0]);
            
            // Clean up
            instances[0].destroy();
        });
    });

    describe('getNavigationMenuInstance', () => {
        test('returns stored instance from element', () => {
            container.innerHTML = `
                <nav data-navigation-menu>
                    <button data-mobile-menu-button></button>
                    <div data-mobile-menu class="hidden"></div>
                </nav>
            `;

            const navElement = container.querySelector('[data-navigation-menu]');
            const instance = new NavigationMenu(navElement);
            navElement._navigationMenuInstance = instance;
            
            expect(getNavigationMenuInstance(navElement)).toBe(instance);
            
            // Clean up
            instance.destroy();
        });

        test('returns null if no instance stored', () => {
            container.innerHTML = `<nav data-navigation-menu></nav>`;
            const navElement = container.querySelector('[data-navigation-menu]');
            
            expect(getNavigationMenuInstance(navElement)).toBe(null);
        });
    });
});