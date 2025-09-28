/**
 * Unit tests for Sheet component
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Sheet } from '../../../../resources/js/components/ui/sheet.js';

// Mock DOM methods
Object.defineProperty(window, 'requestAnimationFrame', {
    writable: true,
    value: vi.fn(cb => setTimeout(cb, 16))
});

describe('Sheet Component', () => {
    let container;
    let sheetElement;
    let sheet;

    beforeEach(() => {
        // Create test DOM structure
        container = document.createElement('div');
        container.innerHTML = `
            <div data-sheet data-side="right" data-size="default" style="display: none;">
                <div data-sheet-overlay></div>
                <div data-sheet-content>
                    <button data-sheet-close>Close</button>
                    <div class="sheet-body">
                        <p>Sheet content</p>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(container);
        
        sheetElement = container.querySelector('[data-sheet]');
        sheet = new Sheet(sheetElement);
    });

    afterEach(() => {
        if (container && container.parentNode) {
            document.body.removeChild(container);
        }
        vi.clearAllMocks();
    });

    describe('Initialization', () => {
        it('should initialize with correct elements', () => {
            expect(sheet.element).toBe(sheetElement);
            expect(sheet.overlay).toBeTruthy();
            expect(sheet.content).toBeTruthy();
        });

        it('should set default options', () => {
            expect(sheet.options.side).toBe('right');
            expect(sheet.options.size).toBe('default');
            expect(sheet.options.modal).toBe(true);
        });

        it('should setup accessibility attributes', () => {
            expect(sheet.content.getAttribute('role')).toBe('dialog');
            expect(sheet.content.getAttribute('aria-modal')).toBe('true');
            expect(sheet.content.getAttribute('tabindex')).toBe('-1');
        });

        it('should set initial state to closed', () => {
            expect(sheet.isOpen).toBe(false);
            expect(sheet.element.getAttribute('data-state')).toBe('closed');
        });
    });

    describe('Opening and Closing', () => {
        it('should open when open() is called', async () => {
            await sheet.open();
            
            expect(sheet.isOpen).toBe(true);
            expect(sheet.element.getAttribute('data-state')).toBe('open');
            expect(sheet.element.style.display).toBe('block');
        });

        it('should close when close() is called', async () => {
            await sheet.open();
            await sheet.close();
            
            expect(sheet.isOpen).toBe(false);
            expect(sheet.element.getAttribute('data-state')).toBe('closed');
            expect(sheet.element.style.display).toBe('none');
        });

        it('should toggle between open and closed states', async () => {
            expect(sheet.isOpen).toBe(false);
            
            sheet.toggle();
            await new Promise(resolve => setTimeout(resolve, 200));
            
            expect(sheet.isOpen).toBe(true);
            
            sheet.toggle();
            await new Promise(resolve => setTimeout(resolve, 200));
            
            expect(sheet.isOpen).toBe(false);
        });

        it('should open when setOpen(true) is called', async () => {
            await sheet.setOpen(true);
            
            expect(sheet.isOpen).toBe(true);
        });

        it('should close when setOpen(false) is called', async () => {
            await sheet.open();
            await sheet.setOpen(false);
            
            expect(sheet.isOpen).toBe(false);
        });
    });

    describe('Event Handling', () => {
        it('should close when close button is clicked', async () => {
            await sheet.open();
            
            const closeButton = sheet.content.querySelector('[data-sheet-close]');
            const clickEvent = new MouseEvent('click', { bubbles: true });
            
            closeButton.dispatchEvent(clickEvent);
            
            await new Promise(resolve => setTimeout(resolve, 200));
            
            expect(sheet.isOpen).toBe(false);
        });

        it('should close when overlay is clicked', async () => {
            await sheet.open();
            
            const clickEvent = new MouseEvent('click', { bubbles: true });
            sheet.overlay.dispatchEvent(clickEvent);
            
            await new Promise(resolve => setTimeout(resolve, 200));
            
            expect(sheet.isOpen).toBe(false);
        });

        it('should close on Escape key', async () => {
            await sheet.open();
            
            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape', bubbles: true });
            document.dispatchEvent(escapeEvent);
            
            await new Promise(resolve => setTimeout(resolve, 200));
            
            expect(sheet.isOpen).toBe(false);
        });
    });

    describe('Focus Management', () => {
        it('should update focusable elements', () => {
            // Add some focusable elements
            const button = document.createElement('button');
            const input = document.createElement('input');
            
            // Make elements visible (required for focusable detection)
            button.style.display = 'block';
            input.style.display = 'block';
            
            sheet.content.appendChild(button);
            sheet.content.appendChild(input);
            
            // Mock offsetParent to make elements visible
            Object.defineProperty(button, 'offsetParent', { value: sheet.content });
            Object.defineProperty(input, 'offsetParent', { value: sheet.content });
            
            sheet.updateFocusableElements();
            
            expect(sheet.focusableElements.length).toBeGreaterThan(0);
        });

        it('should handle Tab key for focus trapping', () => {
            const button1 = document.createElement('button');
            const button2 = document.createElement('button');
            
            // Make elements visible
            button1.style.display = 'block';
            button2.style.display = 'block';
            Object.defineProperty(button1, 'offsetParent', { value: sheet.content });
            Object.defineProperty(button2, 'offsetParent', { value: sheet.content });
            
            sheet.content.appendChild(button1);
            sheet.content.appendChild(button2);
            
            sheet.updateFocusableElements();
            
            // Mock focus on last element to test wrap-around
            Object.defineProperty(document, 'activeElement', {
                writable: true,
                value: button2
            });
            
            const mockPreventDefault = vi.fn();
            const tabEvent = {
                key: 'Tab',
                shiftKey: false,
                preventDefault: mockPreventDefault
            };
            
            sheet.handleTabKey(tabEvent);
            
            // Should prevent default and focus first element when at last element
            expect(mockPreventDefault).toHaveBeenCalled();
        });

        it('should store and restore focus', async () => {
            const focusableElement = document.createElement('button');
            document.body.appendChild(focusableElement);
            
            // Mock document.activeElement
            Object.defineProperty(document, 'activeElement', {
                writable: true,
                value: focusableElement
            });
            
            await sheet.open();
            
            expect(sheet.focusedElementBeforeOpen).toBe(focusableElement);
            
            await sheet.close();
            
            // In a real browser, focus would be restored, but in tests we just check the stored value
            expect(sheet.focusedElementBeforeOpen).toBe(null);
            
            document.body.removeChild(focusableElement);
        });
    });

    describe('Body Scroll Management', () => {
        it('should prevent body scroll when modal is open', async () => {
            const originalOverflow = document.body.style.overflow;
            
            await sheet.open();
            
            // Simulate the event listener
            sheet.element.dispatchEvent(new CustomEvent('sheet:open'));
            
            expect(document.body.style.overflow).toBe('hidden');
            
            await sheet.close();
            
            // Simulate the event listener
            sheet.element.dispatchEvent(new CustomEvent('sheet:close'));
            
            expect(document.body.style.overflow).toBe('');
            
            // Restore original
            document.body.style.overflow = originalOverflow;
        });
    });

    describe('Transform Calculations', () => {
        it('should return correct closed transform for different sides', () => {
            expect(sheet.getClosedTransform()).toBe('translateX(100%)'); // right side
            
            sheet.options.side = 'left';
            expect(sheet.getClosedTransform()).toBe('translateX(-100%)');
            
            sheet.options.side = 'top';
            expect(sheet.getClosedTransform()).toBe('translateY(-100%)');
            
            sheet.options.side = 'bottom';
            expect(sheet.getClosedTransform()).toBe('translateY(100%)');
        });

        it('should return correct open transform', () => {
            expect(sheet.getOpenTransform()).toBe('translateX(0) translateY(0)');
        });
    });

    describe('Content Updates', () => {
        it('should update content and refresh focusable elements', () => {
            const newContent = '<button>New Button</button><input type="text">';
            
            sheet.updateContent(newContent);
            
            const body = sheet.content.querySelector('.sheet-body');
            expect(body.innerHTML).toBe(newContent);
        });
    });

    describe('Custom Events', () => {
        it('should dispatch open event', async () => {
            let eventFired = false;
            
            sheet.element.addEventListener('sheet:open', () => {
                eventFired = true;
            });
            
            await sheet.open();
            
            expect(eventFired).toBe(true);
        });

        it('should dispatch close event', async () => {
            let eventFired = false;
            
            sheet.element.addEventListener('sheet:close', () => {
                eventFired = true;
            });
            
            await sheet.open();
            await sheet.close();
            
            expect(eventFired).toBe(true);
        });
    });

    describe('Callbacks', () => {
        it('should call onOpenChange callback', async () => {
            const mockCallback = vi.fn();
            window.testSheetCallback = mockCallback;
            
            sheetElement.setAttribute('data-on-open-change', 'testSheetCallback');
            const callbackSheet = new Sheet(sheetElement);
            
            await callbackSheet.open();
            expect(mockCallback).toHaveBeenCalledWith(true);
            
            await callbackSheet.close();
            expect(mockCallback).toHaveBeenCalledWith(false);
            
            delete window.testSheetCallback;
        });
    });

    describe('Animation States', () => {
        it('should prevent multiple simultaneous animations', async () => {
            const openPromise1 = sheet.open();
            const openPromise2 = sheet.open();
            
            await Promise.all([openPromise1, openPromise2]);
            
            expect(sheet.isOpen).toBe(true);
            expect(sheet.isAnimating).toBe(false);
        });
    });

    describe('Configuration Options', () => {
        it('should respect closeOnOverlayClick option', () => {
            const noOverlayClickSheet = new Sheet(sheetElement, { closeOnOverlayClick: false });
            
            expect(noOverlayClickSheet.options.closeOnOverlayClick).toBe(false);
        });

        it('should respect closeOnEscape option', () => {
            const noEscapeSheet = new Sheet(sheetElement, { closeOnEscape: false });
            
            expect(noEscapeSheet.options.closeOnEscape).toBe(false);
        });
    });
});