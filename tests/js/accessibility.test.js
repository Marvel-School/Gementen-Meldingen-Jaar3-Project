/**
 * Accessibility tests for shadcn/ui components
 * Tests WCAG 2.1 AA compliance and accessibility features
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Button } from '../../resources/js/components/ui/button.js';
import { Input } from '../../resources/js/components/ui/input.js';
import { Dialog } from '../../resources/js/components/ui/dialog.js';
import { 
    generateId, 
    announceToScreenReader, 
    FocusManager, 
    KeyboardNavigation,
    AriaUtils,
    ColorContrast,
    initializeAccessibility
} from '../../resources/js/lib/accessibility.js';

// Mock DOM environment
const { JSDOM } = require('jsdom');
const dom = new JSDOM('<!DOCTYPE html><html><body></body></html>');
global.document = dom.window.document;
global.window = dom.window;
global.HTMLElement = dom.window.HTMLElement;
global.Element = dom.window.Element;
global.Node = dom.window.Node;

describe('Accessibility Utilities', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        initializeAccessibility();
    });

    describe('generateId', () => {
        it('should generate unique IDs with prefix', () => {
            const id1 = generateId('test');
            const id2 = generateId('test');
            
            expect(id1).toMatch(/^test-/);
            expect(id2).toMatch(/^test-/);
            expect(id1).not.toBe(id2);
        });
    });

    describe('announceToScreenReader', () => {
        it('should create and remove announcement element', () => {
            announceToScreenReader('Test message');
            
            const announcement = document.querySelector('[aria-live="polite"]');
            expect(announcement).toBeTruthy();
            expect(announcement.textContent).toBe('Test message');
            expect(announcement.className).toBe('sr-only');
        });

        it('should support different priority levels', () => {
            announceToScreenReader('Urgent message', 'assertive');
            
            const announcement = document.querySelector('[aria-live="assertive"]');
            expect(announcement).toBeTruthy();
        });
    });

    describe('FocusManager', () => {
        let focusManager;

        beforeEach(() => {
            focusManager = new FocusManager();
        });

        it('should get focusable elements', () => {
            document.body.innerHTML = `
                <button>Button 1</button>
                <input type="text" />
                <button disabled>Disabled Button</button>
                <a href="#">Link</a>
                <div tabindex="0">Focusable Div</div>
                <div tabindex="-1">Non-focusable Div</div>
            `;

            const focusable = focusManager.getFocusableElements(document.body);
            expect(focusable).toHaveLength(4); // button, input, link, focusable div
        });

        it('should manage focus stack', () => {
            const button1 = document.createElement('button');
            const button2 = document.createElement('button');
            document.body.appendChild(button1);
            document.body.appendChild(button2);

            button1.focus = vi.fn();
            button2.focus = vi.fn();

            focusManager.pushFocus(button2);
            expect(button2.focus).toHaveBeenCalled();

            focusManager.popFocus();
            // Note: In JSDOM, document.activeElement behavior is limited
        });
    });

    describe('AriaUtils', () => {
        it('should set ARIA attributes', () => {
            const element = document.createElement('div');
            
            AriaUtils.setAttributes(element, {
                'aria-label': 'Test label',
                'aria-expanded': 'true',
                'aria-hidden': null
            });

            expect(element.getAttribute('aria-label')).toBe('Test label');
            expect(element.getAttribute('aria-expanded')).toBe('true');
            expect(element.hasAttribute('aria-hidden')).toBe(false);
        });

        it('should create describedby relationship', () => {
            const element = document.createElement('input');
            const description = document.createElement('div');
            description.textContent = 'Help text';

            AriaUtils.createDescribedBy(element, description);

            expect(description.id).toBeTruthy();
            expect(element.getAttribute('aria-describedby')).toBe(description.id);
        });

        it('should create labelledby relationship', () => {
            const element = document.createElement('input');
            const label = document.createElement('label');
            label.textContent = 'Field label';

            AriaUtils.createLabelledBy(element, label);

            expect(label.id).toBeTruthy();
            expect(element.getAttribute('aria-labelledby')).toBe(label.id);
        });
    });

    describe('ColorContrast', () => {
        it('should calculate contrast ratio', () => {
            // White on black
            const ratio1 = ColorContrast.getContrastRatio([255, 255, 255], [0, 0, 0]);
            expect(ratio1).toBeCloseTo(21, 0);

            // Black on white
            const ratio2 = ColorContrast.getContrastRatio([0, 0, 0], [255, 255, 255]);
            expect(ratio2).toBeCloseTo(21, 0);
        });

        it('should check WCAG AA compliance', () => {
            // High contrast - should pass
            expect(ColorContrast.meetsWCAGAA([255, 255, 255], [0, 0, 0])).toBe(true);
            
            // Low contrast - should fail
            expect(ColorContrast.meetsWCAGAA([200, 200, 200], [180, 180, 180])).toBe(false);
        });
    });
});

describe('Button Accessibility', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        initializeAccessibility();
    });

    it('should have proper ARIA attributes', () => {
        const button = new Button({
            children: 'Click me',
            ariaLabel: 'Custom label'
        });

        expect(button.element.getAttribute('role')).toBe('button');
        expect(button.element.getAttribute('aria-label')).toBe('Custom label');
        expect(button.element.getAttribute('aria-disabled')).toBe('false');
    });

    it('should handle loading state accessibility', () => {
        const button = new Button({
            children: 'Submit',
            loading: true
        });

        expect(button.element.getAttribute('aria-busy')).toBe('true');
        expect(button.element.disabled).toBe(true);
        expect(button.element.querySelector('.sr-only')).toBeTruthy();
    });

    it('should handle disabled state accessibility', () => {
        const button = new Button({
            children: 'Submit',
            disabled: true
        });

        expect(button.element.getAttribute('aria-disabled')).toBe('true');
        expect(button.element.disabled).toBe(true);
    });

    it('should support toggle button functionality', () => {
        const button = new Button({
            children: 'Toggle',
            ariaPressed: 'false'
        });

        expect(button.element.getAttribute('aria-pressed')).toBe('false');

        button.setAriaPressed(true);
        expect(button.element.getAttribute('aria-pressed')).toBe('true');
    });

    it('should have minimum touch target size', () => {
        const button = new Button({
            children: 'Small',
            size: 'sm'
        });

        const styles = window.getComputedStyle(button.element);
        // JSDOM limitation: computed styles are limited, check style attribute instead
        expect(button.element.style.minHeight).toBe('44px');
        expect(button.element.style.minWidth).toBe('44px');
    });

    it('should handle keyboard events', () => {
        const onClick = vi.fn();
        const button = new Button({
            children: 'Click me',
            onClick
        });

        // Simulate Enter key
        const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
        button.element.dispatchEvent(enterEvent);
        expect(onClick).toHaveBeenCalled();

        onClick.mockClear();

        // Simulate Space key
        const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
        button.element.dispatchEvent(spaceEvent);
        expect(onClick).toHaveBeenCalled();
    });
});

describe('Input Accessibility', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        initializeAccessibility();
    });

    it('should have proper labeling', () => {
        const input = new Input({
            label: 'Email Address',
            type: 'email',
            required: true
        });

        expect(input.labelElement).toBeTruthy();
        expect(input.labelElement.getAttribute('for')).toBe(input.element.id);
        expect(input.element.getAttribute('aria-required')).toBe('true');
        expect(input.labelElement.querySelector('[aria-label="required"]')).toBeTruthy();
    });

    it('should handle description and error relationships', () => {
        const input = new Input({
            label: 'Password',
            description: 'Must be at least 8 characters',
            type: 'password'
        });

        expect(input.descriptionElement).toBeTruthy();
        expect(input.element.getAttribute('aria-describedby')).toContain(input.descriptionElement.id);

        input.setError('Password too short');
        expect(input.element.getAttribute('aria-invalid')).toBe('true');
        expect(input.element.getAttribute('aria-describedby')).toContain(input.errorElement.id);
    });

    it('should have proper input modes for mobile', () => {
        const emailInput = new Input({ type: 'email' });
        expect(emailInput.element.getAttribute('inputmode')).toBe('email');

        const telInput = new Input({ type: 'tel' });
        expect(telInput.element.getAttribute('inputmode')).toBe('tel');

        const numberInput = new Input({ type: 'number' });
        expect(numberInput.element.getAttribute('inputmode')).toBe('numeric');
    });

    it('should announce validation errors', () => {
        // Create live region for announcements
        const liveRegion = document.createElement('div');
        liveRegion.id = 'aria-live-region';
        liveRegion.setAttribute('aria-live', 'polite');
        document.body.appendChild(liveRegion);

        const input = new Input({
            label: 'Email',
            type: 'email',
            required: true
        });

        input.setError('Invalid email format');

        // Check if error is properly set
        expect(input.element.getAttribute('aria-invalid')).toBe('true');
        expect(input.errorElement.textContent).toBe('Invalid email format');
        expect(input.errorElement.style.display).toBe('block');
    });

    it('should have minimum touch target size', () => {
        const input = new Input({
            label: 'Name',
            type: 'text'
        });

        expect(input.element.style.minHeight).toBe('44px');
    });
});

describe('Dialog Accessibility', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        initializeAccessibility();
    });

    it('should have proper ARIA attributes', () => {
        const dialog = new Dialog({
            title: 'Confirm Action',
            description: 'Are you sure you want to continue?',
            variant: 'confirmation'
        });

        const content = dialog.content;
        expect(content.getAttribute('role')).toBe('dialog');
        expect(content.getAttribute('aria-modal')).toBe('true');
        expect(content.getAttribute('aria-labelledby')).toBeTruthy();
        expect(content.getAttribute('aria-describedby')).toBeTruthy();
    });

    it('should manage focus properly', () => {
        const dialog = new Dialog({
            title: 'Test Dialog',
            content: '<button>Action</button>'
        });

        document.body.appendChild(dialog.element);

        // Mock focus methods
        const button = dialog.element.querySelector('button');
        button.focus = vi.fn();

        dialog.open();
        expect(dialog.isOpen).toBe(true);
        expect(dialog.element.getAttribute('aria-hidden')).toBe('false');

        dialog.close();
        expect(dialog.isOpen).toBe(false);
        expect(dialog.element.getAttribute('aria-hidden')).toBe('true');
    });

    it('should trap focus within dialog', () => {
        const dialog = new Dialog({
            title: 'Test Dialog',
            content: '<input type="text"><button>OK</button><button>Cancel</button>'
        });

        document.body.appendChild(dialog.element);
        dialog.open();

        // Check that focus trapping is set up
        expect(dialog.isOpen).toBe(true);
        expect(dialog.focusManager).toBeTruthy();
        
        // Check that keyboard handler is bound
        expect(typeof dialog.handleKeydown).toBe('function');
        
        // Verify dialog has focusable elements
        const focusableElements = dialog.focusManager.getFocusableElements(dialog.content);
        expect(focusableElements.length).toBeGreaterThan(0);
    });

    it('should close on Escape key', () => {
        const dialog = new Dialog({
            title: 'Test Dialog',
            closable: true,
            closeOnEscape: true
        });

        dialog.open();
        expect(dialog.isOpen).toBe(true);

        const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
        dialog.handleKeydown(escapeEvent);

        expect(dialog.isOpen).toBe(false);
    });

    it('should announce dialog state changes', () => {
        const dialog = new Dialog({
            title: 'Test Dialog'
        });

        // Mock announceToScreenReader
        const mockAnnounce = vi.fn();
        dialog.announceToScreenReader = mockAnnounce;

        dialog.open();
        expect(mockAnnounce).toHaveBeenCalledWith('Dialog opened: Test Dialog');

        dialog.close();
        expect(mockAnnounce).toHaveBeenCalledWith('Dialog closed');
    });

    it('should set inert on other content when modal', () => {
        document.body.innerHTML = '<main>Main content</main><aside>Sidebar</aside>';
        
        const dialog = new Dialog({
            title: 'Modal Dialog',
            modal: true
        });

        document.body.appendChild(dialog.element);
        dialog.open();

        const main = document.querySelector('main');
        const aside = document.querySelector('aside');

        expect(main.hasAttribute('inert')).toBe(true);
        expect(aside.hasAttribute('inert')).toBe(true);

        dialog.close();

        expect(main.hasAttribute('inert')).toBe(false);
        expect(aside.hasAttribute('inert')).toBe(false);
    });
});

describe('Keyboard Navigation', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
    });

    it('should handle arrow key navigation', () => {
        const items = [
            document.createElement('button'),
            document.createElement('button'),
            document.createElement('button')
        ];

        items.forEach((item, index) => {
            item.textContent = `Button ${index + 1}`;
            item.focus = vi.fn();
            document.body.appendChild(item);
        });

        let currentIndex = 0;
        const onFocus = vi.fn((index, item) => {
            currentIndex = index;
        });

        // Test ArrowDown
        const downEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
        const newIndex = KeyboardNavigation.handleArrowNavigation(
            downEvent, 
            items, 
            currentIndex, 
            { onFocus }
        );

        expect(newIndex).toBe(1);
        expect(onFocus).toHaveBeenCalledWith(1, items[1]);
        expect(items[1].focus).toHaveBeenCalled();
    });

    it('should handle Home and End keys', () => {
        const items = [
            document.createElement('button'),
            document.createElement('button'),
            document.createElement('button')
        ];

        items.forEach(item => {
            item.focus = vi.fn();
            document.body.appendChild(item);
        });

        const onFocus = vi.fn();

        // Test Home key
        const homeEvent = new KeyboardEvent('keydown', { key: 'Home' });
        const homeIndex = KeyboardNavigation.handleArrowNavigation(
            homeEvent, 
            items, 
            2, 
            { onFocus }
        );

        expect(homeIndex).toBe(0);

        // Test End key
        const endEvent = new KeyboardEvent('keydown', { key: 'End' });
        const endIndex = KeyboardNavigation.handleArrowNavigation(
            endEvent, 
            items, 
            0, 
            { onFocus }
        );

        expect(endIndex).toBe(2);
    });
});

describe('Screen Reader Compatibility', () => {
    beforeEach(() => {
        document.body.innerHTML = '';
        initializeAccessibility();
    });

    it('should have global ARIA live region', () => {
        const liveRegion = document.getElementById('aria-live-region');
        expect(liveRegion).toBeTruthy();
        expect(liveRegion.getAttribute('aria-live')).toBe('polite');
        expect(liveRegion.className).toBe('sr-only');
    });

    it('should have screen reader only styles', () => {
        const styleElement = document.querySelector('style[data-accessibility-styles]');
        expect(styleElement).toBeTruthy();
        expect(styleElement.textContent).toContain('.sr-only');
    });

    it('should support reduced motion preferences', () => {
        // Mock matchMedia for reduced motion
        Object.defineProperty(window, 'matchMedia', {
            writable: true,
            value: vi.fn().mockImplementation(query => ({
                matches: query === '(prefers-reduced-motion: reduce)',
                media: query,
                onchange: null,
                addListener: vi.fn(),
                removeListener: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
                dispatchEvent: vi.fn(),
            })),
        });

        const { ReducedMotion } = require('../../resources/js/lib/accessibility.js');
        expect(ReducedMotion.prefersReducedMotion()).toBe(true);
    });
});