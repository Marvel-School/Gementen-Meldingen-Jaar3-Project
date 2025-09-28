/**
 * Unit tests for Popover component
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Popover } from '../../../../resources/js/components/ui/popover.js';

// Mock DOM methods
Object.defineProperty(window, 'requestAnimationFrame', {
    writable: true,
    value: vi.fn(cb => setTimeout(cb, 16))
});

Object.defineProperty(Element.prototype, 'getBoundingClientRect', {
    writable: true,
    value: vi.fn(() => ({
        x: 0,
        y: 0,
        width: 100,
        height: 50,
        top: 0,
        left: 0,
        bottom: 50,
        right: 100
    }))
});

describe('Popover Component', () => {
    let container;
    let popoverElement;
    let popover;

    beforeEach(() => {
        // Create test DOM structure
        container = document.createElement('div');
        container.innerHTML = `
            <div data-popover data-side="bottom" data-align="center">
                <button data-popover-trigger>Trigger</button>
                <div data-popover-content class="hidden">
                    <button data-popover-close>Close</button>
                    <p>Popover content</p>
                </div>
            </div>
        `;
        document.body.appendChild(container);

        popoverElement = container.querySelector('[data-popover]');
        popover = new Popover(popoverElement);
    });

    afterEach(() => {
        if (container && container.parentNode) {
            document.body.removeChild(container);
        }
        vi.clearAllMocks();
    });

    describe('Initialization', () => {
        it('should initialize with correct elements', () => {
            expect(popover.element).toBe(popoverElement);
            expect(popover.trigger).toBeTruthy();
            expect(popover.content).toBeTruthy();
        });

        it('should set default options', () => {
            expect(popover.options.side).toBe('bottom');
            expect(popover.options.align).toBe('center');
            expect(popover.options.sideOffset).toBe(4);
        });

        it('should setup accessibility attributes', () => {
            expect(popover.trigger.getAttribute('aria-haspopup')).toBe('dialog');
            expect(popover.trigger.getAttribute('aria-expanded')).toBe('false');
            expect(popover.content.getAttribute('tabindex')).toBe('-1');
        });
    });

    describe('Opening and Closing', () => {
        it('should open when toggle is called on closed popover', async () => {
            expect(popover.isOpen).toBe(false);

            await popover.toggle();

            expect(popover.isOpen).toBe(true);
            expect(popover.trigger.getAttribute('aria-expanded')).toBe('true');
            expect(popover.content.classList.contains('hidden')).toBe(false);
        });

        it('should close when toggle is called on open popover', async () => {
            await popover.open();
            expect(popover.isOpen).toBe(true);

            await popover.toggle();

            expect(popover.isOpen).toBe(false);
            expect(popover.trigger.getAttribute('aria-expanded')).toBe('false');
            // Wait for animation to complete
            await new Promise(resolve => setTimeout(resolve, 150));
            expect(popover.content.classList.contains('hidden')).toBe(true);
        });

        it('should open when setOpen(true) is called', async () => {
            await popover.setOpen(true);

            expect(popover.isOpen).toBe(true);
        });

        it('should close when setOpen(false) is called', async () => {
            await popover.open();
            await popover.setOpen(false);

            expect(popover.isOpen).toBe(false);
        });
    });

    describe('Event Handling', () => {
        it('should toggle on trigger click', async () => {
            const clickEvent = new MouseEvent('click', { bubbles: true });

            popover.trigger.dispatchEvent(clickEvent);

            // Wait for async operations
            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(true);
        });

        it('should toggle on trigger Enter key', async () => {
            const keyEvent = new KeyboardEvent('keydown', { key: 'Enter', bubbles: true });

            popover.trigger.dispatchEvent(keyEvent);

            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(true);
        });

        it('should toggle on trigger Space key', async () => {
            const keyEvent = new KeyboardEvent('keydown', { key: ' ', bubbles: true });

            popover.trigger.dispatchEvent(keyEvent);

            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(true);
        });

        it('should close on Escape key', async () => {
            await popover.open();

            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape', bubbles: true });
            document.dispatchEvent(escapeEvent);

            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(false);
        });

        it('should close on outside click', async () => {
            await popover.open();

            const outsideElement = document.createElement('div');
            document.body.appendChild(outsideElement);

            const clickEvent = new MouseEvent('mousedown', { bubbles: true });
            Object.defineProperty(clickEvent, 'target', { value: outsideElement });

            document.dispatchEvent(clickEvent);

            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(false);

            document.body.removeChild(outsideElement);
        });

        it('should close when close button is clicked', async () => {
            await popover.open();

            const closeButton = popover.content.querySelector('[data-popover-close]');
            const clickEvent = new MouseEvent('click', { bubbles: true });

            closeButton.dispatchEvent(clickEvent);

            await new Promise(resolve => setTimeout(resolve, 200));

            expect(popover.isOpen).toBe(false);
        });
    });

    describe('Positioning', () => {
        it('should calculate position based on side', () => {
            const triggerRect = { left: 100, top: 100, width: 50, height: 30, bottom: 130, right: 150 };
            const contentRect = { width: 200, height: 100 };
            const viewport = { width: 1024, height: 768 };

            const position = popover.calculatePosition(triggerRect, contentRect, viewport);

            // For bottom side, should be below trigger
            expect(position.y).toBe(triggerRect.bottom + popover.options.sideOffset);
        });

        it('should handle collision detection', () => {
            const position = { x: -10, y: -10 };
            const contentRect = { width: 200, height: 100 };
            const viewport = { width: 1024, height: 768 };

            const adjustedPosition = popover.handleCollisions(position, contentRect, viewport);

            expect(adjustedPosition.x).toBeGreaterThanOrEqual(popover.options.collisionPadding);
            expect(adjustedPosition.y).toBeGreaterThanOrEqual(popover.options.collisionPadding);
        });
    });

    describe('Focus Management', () => {
        it('should store and restore focus', async () => {
            const focusableElement = document.createElement('button');
            document.body.appendChild(focusableElement);
            focusableElement.focus();

            await popover.open();

            expect(popover.focusedElementBeforeOpen).toBe(focusableElement);

            await popover.close();

            expect(document.activeElement).toBe(focusableElement);

            document.body.removeChild(focusableElement);
        });
    });

    describe('Custom Events', () => {
        it('should dispatch open event', async () => {
            let eventFired = false;

            popover.element.addEventListener('popover:open', () => {
                eventFired = true;
            });

            await popover.open();

            expect(eventFired).toBe(true);
        });

        it('should dispatch close event', async () => {
            let eventFired = false;

            popover.element.addEventListener('popover:close', () => {
                eventFired = true;
            });

            await popover.open();
            await popover.close();

            expect(eventFired).toBe(true);
        });
    });

    describe('Callbacks', () => {
        it('should call onOpenChange callback', async () => {
            const mockCallback = vi.fn();
            window.testCallback = mockCallback;

            popoverElement.setAttribute('data-on-open-change', 'testCallback');
            const callbackPopover = new Popover(popoverElement);

            await callbackPopover.open();
            expect(mockCallback).toHaveBeenCalledWith(true);

            await callbackPopover.close();
            expect(mockCallback).toHaveBeenCalledWith(false);

            delete window.testCallback;
        });
    });

    describe('Animation States', () => {
        it('should prevent multiple simultaneous animations', async () => {
            const openPromise1 = popover.open();
            const openPromise2 = popover.open();

            await Promise.all([openPromise1, openPromise2]);

            expect(popover.isOpen).toBe(true);
            expect(popover.isAnimating).toBe(false);
        });
    });
});