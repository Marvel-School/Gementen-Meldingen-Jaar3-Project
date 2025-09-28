/**
 * @vitest-environment jsdom
 */

import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';
import { Input, inputValidation, initializeInputs } from '../../resources/js/components/ui/input.js';

// Mock the cn function
vi.mock('../../resources/js/lib/cn.js', () => ({
    cn: (...classes) => classes.filter(Boolean).join(' ')
}));

describe('Input Component', () => {
    let container;
    
    beforeEach(() => {
        // Set up DOM
        document.body.innerHTML = '';
        container = document.createElement('div');
        document.body.appendChild(container);
    });
    
    afterEach(() => {
        document.body.innerHTML = '';
    });
    
    describe('Basic Functionality', () => {
        test('creates input with default options', () => {
            const input = new Input();
            expect(input.element).toBeInstanceOf(HTMLInputElement);
            expect(input.element.type).toBe('text');
            expect(input.container).toBeInstanceOf(HTMLDivElement);
        });
        
        test('creates input with custom options', () => {
            const options = {
                type: 'email',
                placeholder: 'Enter email',
                value: 'test@example.com',
                required: true,
                label: 'Email Address'
            };
            
            const input = new Input(options);
            
            expect(input.element.type).toBe('email');
            expect(input.element.placeholder).toBe('Enter email');
            expect(input.element.value).toBe('test@example.com');
            expect(input.element.required).toBe(true);
            expect(input.labelElement.textContent).toContain('Email Address');
            expect(input.labelElement.textContent).toContain('*');
        });
        
        test('generates unique ID when not provided', () => {
            const input1 = new Input();
            const input2 = new Input();
            
            expect(input1.element.id).toBeTruthy();
            expect(input2.element.id).toBeTruthy();
            expect(input1.element.id).not.toBe(input2.element.id);
        });
        
        test('uses provided ID', () => {
            const input = new Input({ id: 'custom-id' });
            expect(input.element.id).toBe('custom-id');
        });
    });
    
    describe('Label and Description', () => {
        test('creates label when provided', () => {
            const input = new Input({ 
                label: 'Test Label',
                id: 'test-input'
            });
            
            expect(input.labelElement).toBeInstanceOf(HTMLLabelElement);
            expect(input.labelElement.textContent).toBe('Test Label');
            expect(input.labelElement.getAttribute('for')).toBe('test-input');
        });
        
        test('adds required asterisk to label', () => {
            const input = new Input({ 
                label: 'Required Field',
                required: true
            });
            
            expect(input.labelElement.innerHTML).toContain('<span class="text-destructive ml-1">*</span>');
        });
        
        test('creates description when provided', () => {
            const input = new Input({ 
                description: 'This is a helpful description',
                id: 'test-input'
            });
            
            expect(input.descriptionElement).toBeInstanceOf(HTMLParagraphElement);
            expect(input.descriptionElement.textContent).toBe('This is a helpful description');
            expect(input.element.getAttribute('aria-describedby')).toBe('test-input-description');
        });
    });
    
    describe('Validation', () => {
        test('validates required fields', () => {
            const input = new Input({ required: true });
            
            // Empty value should be invalid
            input.setValue('');
            expect(input.validate()).toBe(false);
            expect(input.validationState.isValid).toBe(false);
            expect(input.validationState.errors).toContain('This field is required');
            
            // Non-empty value should be valid
            input.setValue('test');
            expect(input.validate()).toBe(true);
            expect(input.validationState.isValid).toBe(true);
        });
        
        test('validates email format', () => {
            const input = new Input({ type: 'email' });
            
            // Invalid email
            input.setValue('invalid-email');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Please enter a valid email address');
            
            // Valid email
            input.setValue('test@example.com');
            expect(input.validate()).toBe(true);
            expect(input.validationState.isValid).toBe(true);
        });
        
        test('validates phone numbers', () => {
            const input = new Input({ type: 'tel' });
            
            // Invalid phone (too short)
            input.setValue('123');
            expect(input.validate()).toBe(false);
            
            // Valid phone
            input.setValue('1234567890');
            expect(input.validate()).toBe(true);
            
            // Valid phone with formatting
            input.setValue('(123) 456-7890');
            expect(input.validate()).toBe(true);
        });
        
        test('validates numbers', () => {
            const input = new Input({ 
                type: 'number',
                min: 0,
                max: 100
            });
            
            // Test with a valid number first
            input.setValue('50');
            expect(input.validate()).toBe(true);
            
            // Test with invalid number by setting element value directly
            // and mocking the validity API
            input.element.value = '';
            Object.defineProperty(input.element, 'validity', {
                value: { valid: false },
                writable: true
            });
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Please enter a valid number');
            
            // Number below minimum
            input.setValue('-5');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Value must be at least 0');
            
            // Number above maximum
            input.setValue('150');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Value must be no more than 100');
            
            // Valid number
            input.setValue('50');
            expect(input.validate()).toBe(true);
        });
        
        test('validates length constraints', () => {
            const input = new Input({ 
                minlength: 3,
                maxlength: 10
            });
            
            // Too short
            input.setValue('ab');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Must be at least 3 characters');
            
            // Too long
            input.setValue('this is too long');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Must be no more than 10 characters');
            
            // Valid length
            input.setValue('valid');
            expect(input.validate()).toBe(true);
        });
        
        test('validates pattern', () => {
            const input = new Input({ 
                pattern: '^[A-Z]{2}\\d{4}$' // Two letters followed by four digits
            });
            
            // Invalid pattern
            input.setValue('abc123');
            expect(input.validate()).toBe(false);
            expect(input.validationState.errors).toContain('Please match the requested format');
            
            // Valid pattern
            input.setValue('AB1234');
            expect(input.validate()).toBe(true);
        });
    });
    
    describe('Error Handling', () => {
        test('displays error message', () => {
            const input = new Input();
            
            input.setError('Test error message');
            
            expect(input.errorElement.textContent).toBe('Test error message');
            expect(input.errorElement.style.display).toBe('block');
            expect(input.element.getAttribute('aria-invalid')).toBe('true');
            expect(input.element.getAttribute('aria-describedby')).toBe(input.errorElement.id);
        });
        
        test('clears error message', () => {
            const input = new Input();
            
            input.setError('Test error');
            input.clearError();
            
            expect(input.errorElement.style.display).toBe('none');
            expect(input.element.getAttribute('aria-invalid')).toBe('false');
            expect(input.validationState.isValid).toBe(true);
        });
        
        test('hides description when showing error', () => {
            const input = new Input({ 
                description: 'Test description'
            });
            
            input.setError('Test error');
            
            expect(input.descriptionElement.style.display).toBe('none');
            expect(input.errorElement.style.display).toBe('block');
        });
        
        test('shows description when clearing error', () => {
            const input = new Input({ 
                description: 'Test description'
            });
            
            input.setError('Test error');
            input.clearError();
            
            expect(input.descriptionElement.style.display).toBe('block');
            expect(input.errorElement.style.display).toBe('none');
        });
    });
    
    describe('Event Handling', () => {
        test('triggers onChange callback', () => {
            const onChange = vi.fn();
            const input = new Input({ onChange });
            
            // Simulate change event
            input.element.value = 'new value';
            input.element.dispatchEvent(new Event('change'));
            
            expect(onChange).toHaveBeenCalledWith('new value', expect.any(Event));
        });
        
        test('triggers onInput callback', () => {
            const onInput = vi.fn();
            const input = new Input({ onInput });
            
            // Simulate input event
            input.element.value = 'typing...';
            input.element.dispatchEvent(new Event('input'));
            
            expect(onInput).toHaveBeenCalledWith('typing...', expect.any(Event));
        });
        
        test('triggers onFocus and onBlur callbacks', () => {
            const onFocus = vi.fn();
            const onBlur = vi.fn();
            const input = new Input({ onFocus, onBlur });
            
            input.element.dispatchEvent(new Event('focus'));
            expect(onFocus).toHaveBeenCalled();
            
            input.element.dispatchEvent(new Event('blur'));
            expect(onBlur).toHaveBeenCalled();
        });
        
        test('clears error on input when invalid', () => {
            const input = new Input({ required: true });
            
            // Make invalid
            input.setValue('');
            expect(input.validationState.isValid).toBe(false);
            
            // Simulate typing
            input.element.value = 'a';
            input.element.dispatchEvent(new Event('input'));
            
            expect(input.validationState.isValid).toBe(true);
        });
    });
    
    describe('State Management', () => {
        test('updates value', () => {
            const input = new Input();
            
            input.setValue('new value');
            
            expect(input.element.value).toBe('new value');
            expect(input.options.value).toBe('new value');
        });
        
        test('gets current value', () => {
            const input = new Input({ value: 'initial' });
            
            expect(input.getValue()).toBe('initial');
            
            input.element.value = 'changed';
            expect(input.getValue()).toBe('changed');
        });
        
        test('updates disabled state', () => {
            const input = new Input();
            
            input.setDisabled(true);
            expect(input.element.disabled).toBe(true);
            
            input.setDisabled(false);
            expect(input.element.disabled).toBe(false);
        });
        
        test('updates required state', () => {
            const input = new Input({ label: 'Test' });
            
            input.setRequired(true);
            expect(input.element.required).toBe(true);
            expect(input.labelElement.innerHTML).toContain('*');
            
            input.setRequired(false);
            expect(input.element.required).toBe(false);
            expect(input.labelElement.innerHTML).not.toContain('*');
        });
    });
    
    describe('Input Types', () => {
        test('supports text input', () => {
            const input = new Input({ type: 'text' });
            expect(input.element.type).toBe('text');
        });
        
        test('supports email input', () => {
            const input = new Input({ type: 'email' });
            expect(input.element.type).toBe('email');
        });
        
        test('supports password input', () => {
            const input = new Input({ type: 'password' });
            expect(input.element.type).toBe('password');
        });
        
        test('supports number input', () => {
            const input = new Input({ type: 'number' });
            expect(input.element.type).toBe('number');
        });
        
        test('supports tel input', () => {
            const input = new Input({ type: 'tel' });
            expect(input.element.type).toBe('tel');
        });
    });
});

describe('Input Validation Utilities', () => {
    test('validates email addresses', () => {
        expect(inputValidation.email('test@example.com')).toBe(true);
        expect(inputValidation.email('invalid-email')).toBe(false);
        expect(inputValidation.email('test@')).toBe(false);
        expect(inputValidation.email('@example.com')).toBe(false);
    });
    
    test('validates phone numbers', () => {
        expect(inputValidation.phone('1234567890')).toBe(true);
        expect(inputValidation.phone('(123) 456-7890')).toBe(true);
        expect(inputValidation.phone('123-456-7890')).toBe(true);
        expect(inputValidation.phone('123')).toBe(false);
        expect(inputValidation.phone('12345678901234567890')).toBe(false);
    });
    
    test('validates numbers', () => {
        expect(inputValidation.number('123')).toBe(true);
        expect(inputValidation.number('123.45')).toBe(true);
        expect(inputValidation.number('-123')).toBe(true);
        expect(inputValidation.number('not-a-number')).toBe(false);
    });
    
    test('validates required fields', () => {
        expect(inputValidation.required('test')).toBe(true);
        expect(inputValidation.required('')).toBe(false);
        expect(inputValidation.required('   ')).toBe(false);
        expect(inputValidation.required(null)).toBe(false);
        expect(inputValidation.required(undefined)).toBe(false);
    });
    
    test('validates length constraints', () => {
        expect(inputValidation.minLength('test', 3)).toBe(true);
        expect(inputValidation.minLength('te', 3)).toBe(false);
        
        expect(inputValidation.maxLength('test', 5)).toBe(true);
        expect(inputValidation.maxLength('testing', 5)).toBe(false);
    });
    
    test('validates patterns', () => {
        expect(inputValidation.pattern('ABC123', '^[A-Z]{3}\\d{3}$')).toBe(true);
        expect(inputValidation.pattern('abc123', '^[A-Z]{3}\\d{3}$')).toBe(false);
    });
});

describe('Input Initialization', () => {
    test('initializes inputs with data-input attribute', () => {
        document.body.innerHTML = `
            <input data-input type="email" data-label="Email" data-description="Enter your email" />
            <input data-input type="text" data-label="Name" required />
        `;
        
        initializeInputs();
        
        // Check that inputs were replaced with enhanced versions
        const containers = document.querySelectorAll('.space-y-2');
        expect(containers.length).toBe(2);
        
        // Check that labels were created
        const labels = document.querySelectorAll('label');
        expect(labels.length).toBe(2);
        expect(labels[0].textContent).toBe('Email');
        expect(labels[1].textContent).toContain('Name');
        expect(labels[1].textContent).toContain('*');
    });
});