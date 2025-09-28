import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { Skeleton, SkeletonGenerator, initializeSkeletons, skeletonVariants } from '../../../../resources/js/components/ui/skeleton.js';

// Mock DOM environment
const { JSDOM } = require('jsdom');
const dom = new JSDOM('<!DOCTYPE html><html><body></body></html>');
global.document = dom.window.document;
global.window = dom.window;

describe('Skeleton Component', () => {
    let container;
    
    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    describe('Basic Functionality', () => {
        test('creates skeleton with default options', () => {
            const skeleton = new Skeleton();
            const element = skeleton.getElement();
            
            expect(element.tagName).toBe('DIV');
            expect(element.getAttribute('role')).toBe('status');
            expect(element.getAttribute('aria-label')).toBe('Loading...');
            expect(element.classList.contains('bg-muted')).toBe(true);
            expect(element.classList.contains('animate-pulse')).toBe(true);
            expect(element.classList.contains('rounded-md')).toBe(true);
        });
        
        test('creates skeleton with custom variant', () => {
            const skeleton = new Skeleton({ variant: 'text' });
            const element = skeleton.getElement();
            
            expect(element.classList.contains('rounded')).toBe(true);
            expect(element.classList.contains('h-4')).toBe(true);
        });
        
        test('creates skeleton with custom dimensions', () => {
            const skeleton = new Skeleton({ 
                width: '200px', 
                height: '50px' 
            });
            const element = skeleton.getElement();
            
            expect(element.style.width).toBe('200px');
            expect(element.style.height).toBe('50px');
        });
        
        test('creates skeleton without animation', () => {
            const skeleton = new Skeleton({ animate: false });
            const element = skeleton.getElement();
            
            expect(element.classList.contains('animate-pulse')).toBe(false);
        });
        
        test('creates multiple skeleton elements', () => {
            const skeleton = new Skeleton({ count: 3 });
            const elements = skeleton.getElement();
            
            expect(Array.isArray(elements)).toBe(true);
            expect(elements.length).toBe(3);
            elements.forEach(element => {
                expect(element.tagName).toBe('DIV');
                expect(element.getAttribute('role')).toBe('status');
            });
        });
    });
    
    describe('Variants', () => {
        test('applies correct classes for each variant', () => {
            Object.keys(skeletonVariants).forEach(variant => {
                const skeleton = new Skeleton({ variant });
                const element = skeleton.getElement();
                const expectedClass = skeletonVariants[variant];
                
                // Check if the expected class or its parts are present
                if (expectedClass.includes(' ')) {
                    expectedClass.split(' ').forEach(cls => {
                        expect(element.classList.contains(cls)).toBe(true);
                    });
                } else {
                    expect(element.classList.contains(expectedClass)).toBe(true);
                }
            });
        });
        
        test('avatar variant creates circular skeleton', () => {
            const skeleton = new Skeleton({ variant: 'avatar' });
            const element = skeleton.getElement();
            
            expect(element.classList.contains('rounded-full')).toBe(true);
        });
        
        test('button variant has correct height', () => {
            const skeleton = new Skeleton({ variant: 'button' });
            const element = skeleton.getElement();
            
            expect(element.classList.contains('h-10')).toBe(true);
        });
    });
    
    describe('State Management', () => {
        test('updates state correctly', () => {
            const skeleton = new Skeleton({ variant: 'default' });
            
            skeleton.updateState({ variant: 'text', animate: false });
            const element = skeleton.getElement();
            
            expect(element.classList.contains('h-4')).toBe(true);
            expect(element.classList.contains('animate-pulse')).toBe(false);
        });
        
        test('sets animation state', () => {
            const skeleton = new Skeleton({ animate: true });
            
            skeleton.setAnimate(false);
            const element = skeleton.getElement();
            
            expect(element.classList.contains('animate-pulse')).toBe(false);
        });
        
        test('sets variant', () => {
            const skeleton = new Skeleton({ variant: 'default' });
            
            skeleton.setVariant('avatar');
            const element = skeleton.getElement();
            
            expect(element.classList.contains('rounded-full')).toBe(true);
        });
        
        test('sets dimensions', () => {
            const skeleton = new Skeleton();
            
            skeleton.setDimensions('100px', '50px');
            const element = skeleton.getElement();
            
            expect(element.style.width).toBe('100px');
            expect(element.style.height).toBe('50px');
        });
    });
    
    describe('DOM Manipulation', () => {
        test('appends to container', () => {
            const skeleton = new Skeleton();
            
            skeleton.appendTo(container);
            
            expect(container.children.length).toBe(1);
            expect(container.firstChild).toBe(skeleton.getElement());
        });
        
        test('removes from DOM', () => {
            const skeleton = new Skeleton();
            skeleton.appendTo(container);
            
            skeleton.remove();
            
            expect(container.children.length).toBe(0);
        });
        
        test('destroys skeleton', () => {
            const skeleton = new Skeleton({ count: 2 });
            skeleton.appendTo(container);
            
            skeleton.destroy();
            
            expect(container.children.length).toBe(0);
            expect(skeleton.elements.length).toBe(0);
        });
    });
    
    describe('Accessibility', () => {
        test('includes proper ARIA attributes', () => {
            const skeleton = new Skeleton();
            const element = skeleton.getElement();
            
            expect(element.getAttribute('role')).toBe('status');
            expect(element.getAttribute('aria-label')).toBe('Loading...');
        });
        
        test('includes screen reader text', () => {
            const skeleton = new Skeleton();
            const element = skeleton.getElement();
            const srText = element.querySelector('.sr-only');
            
            expect(srText).toBeTruthy();
            expect(srText.textContent).toBe('Loading...');
        });
    });
});

describe('SkeletonGenerator', () => {
    let container;
    
    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    describe('Text Generator', () => {
        test('generates multiple text lines', () => {
            const skeletons = SkeletonGenerator.text({ lines: 3 });
            
            expect(skeletons.length).toBe(3);
            skeletons.forEach(skeleton => {
                expect(skeleton instanceof Skeleton).toBe(true);
            });
        });
        
        test('applies last line width correctly', () => {
            const skeletons = SkeletonGenerator.text({ 
                lines: 2, 
                lastLineWidth: '50%' 
            });
            
            const lastSkeleton = skeletons[skeletons.length - 1];
            expect(lastSkeleton.options.width).toBe('50%');
        });
    });
    
    describe('Card Generator', () => {
        test('generates card skeleton structure', () => {
            const card = SkeletonGenerator.card();
            
            expect(card.tagName).toBe('DIV');
            expect(card.classList.contains('p-6')).toBe(true);
            expect(card.classList.contains('space-y-4')).toBe(true);
        });
        
        test('includes avatar when specified', () => {
            const card = SkeletonGenerator.card({ showAvatar: true });
            const avatar = card.querySelector('.rounded-full');
            
            expect(avatar).toBeTruthy();
        });
        
        test('excludes avatar when not specified', () => {
            const card = SkeletonGenerator.card({ showAvatar: false });
            const avatar = card.querySelector('.rounded-full');
            
            expect(avatar).toBeFalsy();
        });
    });
    
    describe('Table Generator', () => {
        test('generates table skeleton structure', () => {
            const table = SkeletonGenerator.table({ rows: 3, columns: 4 });
            
            expect(table.tagName).toBe('DIV');
            expect(table.classList.contains('space-y-2')).toBe(true);
            
            // Should have header + 3 data rows = 4 total rows
            const rows = table.children;
            expect(rows.length).toBe(4);
            
            // Each row should have 4 columns
            Array.from(rows).forEach(row => {
                expect(row.children.length).toBe(4);
            });
        });
        
        test('excludes header when specified', () => {
            const table = SkeletonGenerator.table({ 
                rows: 2, 
                columns: 3, 
                showHeader: false 
            });
            
            // Should have only 2 data rows
            expect(table.children.length).toBe(2);
        });
    });
    
    describe('Form Generator', () => {
        test('generates form skeleton structure', () => {
            const form = SkeletonGenerator.form({ fields: 2 });
            
            expect(form.tagName).toBe('DIV');
            expect(form.classList.contains('space-y-4')).toBe(true);
            
            // Should have 2 field containers + submit button = 3 children
            expect(form.children.length).toBe(3);
        });
        
        test('excludes submit button when specified', () => {
            const form = SkeletonGenerator.form({ 
                fields: 2, 
                showSubmitButton: false 
            });
            
            // Should have only 2 field containers
            expect(form.children.length).toBe(2);
        });
    });
});

describe('Skeleton Initialization', () => {
    let container;
    
    beforeEach(() => {
        container = document.createElement('div');
        document.body.appendChild(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    test('initializes skeletons with data attributes', () => {
        const skeletonElement = document.createElement('div');
        skeletonElement.setAttribute('data-skeleton', '');
        skeletonElement.setAttribute('data-variant', 'text');
        skeletonElement.setAttribute('data-animate', 'false');
        container.appendChild(skeletonElement);
        
        initializeSkeletons();
        
        const enhancedSkeleton = container.firstChild;
        expect(enhancedSkeleton.classList.contains('h-4')).toBe(true);
        expect(enhancedSkeleton.classList.contains('animate-pulse')).toBe(false);
    });
    
    test('preserves existing attributes during initialization', () => {
        const skeletonElement = document.createElement('div');
        skeletonElement.setAttribute('data-skeleton', '');
        skeletonElement.setAttribute('id', 'test-skeleton');
        skeletonElement.setAttribute('class', 'custom-class');
        container.appendChild(skeletonElement);
        
        initializeSkeletons();
        
        const enhancedSkeleton = container.firstChild;
        expect(enhancedSkeleton.getAttribute('id')).toBe('test-skeleton');
        expect(enhancedSkeleton.classList.contains('custom-class')).toBe(true);
    });
});

describe('Performance and Animation', () => {
    test('respects reduced motion preferences', () => {
        // Mock prefers-reduced-motion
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
        
        const skeleton = new Skeleton({ animate: true });
        const element = skeleton.getElement();
        
        // Animation should still be applied (CSS will handle the reduced motion)
        expect(element.classList.contains('animate-pulse')).toBe(true);
    });
    
    test('handles multiple skeleton creation efficiently', () => {
        const startTime = performance.now();
        
        // Create many skeletons
        const skeletons = [];
        for (let i = 0; i < 100; i++) {
            skeletons.push(new Skeleton({ variant: 'text' }));
        }
        
        const endTime = performance.now();
        const duration = endTime - startTime;
        
        // Should complete within reasonable time (adjust threshold as needed)
        expect(duration).toBeLessThan(100); // 100ms threshold
        expect(skeletons.length).toBe(100);
    });
});