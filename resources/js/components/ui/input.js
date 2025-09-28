import { cn } from '../../lib/cn.js';

/**
 * Input component class for enhanced functionality
 * Provides programmatic input creation and validation handling
 */
export class Input {
    constructor(options = {}) {
        this.options = {
            type: 'text',
            placeholder: '',
            value: '',
            disabled: false,
            required: false,
            readonly: false,
            label: null,
            description: null,
            error: null,
            id: null,
            name: null,
            maxlength: null,
            minlength: null,
            min: null,
            max: null,
            step: null,
            pattern: null,
            autocomplete: null,
            className: '',
            onChange: null,
            onInput: null,
            onFocus: null,
            onBlur: null,
            onValidate: null,
            ...options
        };
        
        this.container = null;
        this.element = null;
        this.labelElement = null;
        this.errorElement = null;
        this.descriptionElement = null;
        
        this.validationState = {
            isValid: true,
            errors: []
        };
        
        this.createElement();
        this.bindEvents();
    }
    
    /**
     * Create the complete input structure with label, input, and error elements
     */
    createElement() {
        // Generate unique ID if not provided
        const inputId = this.options.id || 'input-' + Math.random().toString(36).substr(2, 9);
        
        // Create container
        this.container = document.createElement('div');
        this.container.className = 'space-y-2';
        
        // Create label if provided
        if (this.options.label) {
            this.labelElement = document.createElement('label');
            this.labelElement.setAttribute('for', inputId);
            this.labelElement.className = 'text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70';
            this.labelElement.innerHTML = this.options.label + (this.options.required ? '<span class="text-destructive ml-1">*</span>' : '');
            this.container.appendChild(this.labelElement);
        }
        
        // Create input element
        this.element = document.createElement('input');
        this.element.id = inputId;
        this.element.type = this.options.type;
        this.element.className = this.getInputClasses();
        
        // Set input attributes
        this.updateInputAttributes();
        
        this.container.appendChild(this.element);
        
        // Create description if provided
        if (this.options.description) {
            this.descriptionElement = document.createElement('p');
            this.descriptionElement.id = inputId + '-description';
            this.descriptionElement.className = 'text-sm text-muted-foreground';
            this.descriptionElement.textContent = this.options.description;
            this.container.appendChild(this.descriptionElement);
            
            this.element.setAttribute('aria-describedby', inputId + '-description');
        }
        
        // Create error element (initially hidden)
        this.errorElement = document.createElement('p');
        this.errorElement.id = inputId + '-error';
        this.errorElement.className = 'text-sm text-destructive';
        this.errorElement.setAttribute('role', 'alert');
        this.errorElement.style.display = 'none';
        this.container.appendChild(this.errorElement);
        
        // Set initial error state if provided
        if (this.options.error) {
            this.setError(this.options.error);
        }
    }
    
    /**
     * Get computed classes for the input element
     */
    getInputClasses() {
        const baseClasses = 'flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';
        
        const errorClasses = this.validationState.isValid ? '' : 'border-destructive focus-visible:ring-destructive';
        
        return cn(
            baseClasses,
            errorClasses,
            this.options.className
        );
    }
    
    /**
     * Update input attributes based on current options
     */
    updateInputAttributes() {
        const attributes = {
            name: this.options.name,
            value: this.options.value,
            placeholder: this.options.placeholder,
            disabled: this.options.disabled,
            required: this.options.required,
            readonly: this.options.readonly,
            maxlength: this.options.maxlength,
            minlength: this.options.minlength,
            min: this.options.min,
            max: this.options.max,
            step: this.options.step,
            pattern: this.options.pattern,
            autocomplete: this.options.autocomplete
        };
        
        Object.entries(attributes).forEach(([key, value]) => {
            if (value !== null && value !== undefined && value !== false) {
                if (key === 'disabled' || key === 'required' || key === 'readonly') {
                    if (value) {
                        this.element.setAttribute(key, '');
                    } else {
                        this.element.removeAttribute(key);
                    }
                } else {
                    this.element.setAttribute(key, value);
                }
            } else {
                this.element.removeAttribute(key);
            }
        });
        
        // Set ARIA attributes
        this.element.setAttribute('aria-invalid', this.validationState.isValid ? 'false' : 'true');
    }
    
    /**
     * Bind event listeners
     */
    bindEvents() {
        // Input event
        this.element.addEventListener('input', (event) => {
            this.options.value = event.target.value;
            
            // Clear previous validation errors on input
            if (!this.validationState.isValid) {
                this.clearError();
            }
            
            if (this.options.onInput) {
                this.options.onInput(event.target.value, event);
            }
        });
        
        // Change event
        this.element.addEventListener('change', (event) => {
            if (this.options.onChange) {
                this.options.onChange(event.target.value, event);
            }
            
            // Validate on change
            this.validate();
        });
        
        // Focus event
        this.element.addEventListener('focus', (event) => {
            if (this.options.onFocus) {
                this.options.onFocus(event);
            }
        });
        
        // Blur event
        this.element.addEventListener('blur', (event) => {
            // Validate on blur
            this.validate();
            
            if (this.options.onBlur) {
                this.options.onBlur(event);
            }
        });
        
        // Prevent form submission on Enter for certain input types
        if (['search'].includes(this.options.type)) {
            this.element.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    this.element.blur();
                }
            });
        }
    }
    
    /**
     * Validate the input value
     */
    validate() {
        const value = this.element.value;
        const errors = [];
        
        // Required validation
        if (this.options.required && (!value || value.trim() === '')) {
            errors.push('This field is required');
        }
        
        // Type-specific validation
        if (value && value.trim() !== '') {
            switch (this.options.type) {
                case 'email':
                    if (!this.isValidEmail(value)) {
                        errors.push('Please enter a valid email address');
                    }
                    break;
                    
                case 'tel':
                    if (!this.isValidPhone(value)) {
                        errors.push('Please enter a valid phone number');
                    }
                    break;
                    
                case 'number':
                    if (isNaN(value) || isNaN(parseFloat(value))) {
                        errors.push('Please enter a valid number');
                    } else {
                        const num = parseFloat(value);
                        if (this.options.min !== null && num < this.options.min) {
                            errors.push(`Value must be at least ${this.options.min}`);
                        }
                        if (this.options.max !== null && num > this.options.max) {
                            errors.push(`Value must be no more than ${this.options.max}`);
                        }
                    }
                    break;
            }
        } else if (this.options.type === 'number' && this.element.validity && !this.element.validity.valid) {
            // Handle case where browser cleared invalid number input
            errors.push('Please enter a valid number');
        }
        
        // Length validation (only for non-empty values)
        if (value && value.trim() !== '') {
            if (this.options.minlength && value.length < this.options.minlength) {
                errors.push(`Must be at least ${this.options.minlength} characters`);
            }
            
            if (this.options.maxlength && value.length > this.options.maxlength) {
                errors.push(`Must be no more than ${this.options.maxlength} characters`);
            }
            
            // Pattern validation
            if (this.options.pattern) {
                const regex = new RegExp(this.options.pattern);
                if (!regex.test(value)) {
                    errors.push('Please match the requested format');
                }
            }
        }
        
        // Update validation state
        this.validationState = {
            isValid: errors.length === 0,
            errors: errors
        };
        
        // Update UI
        if (this.validationState.isValid) {
            this.clearError();
        } else {
            this.setError(this.validationState.errors[0]);
        }
        
        // Call custom validation callback
        if (this.options.onValidate) {
            this.options.onValidate(this.validationState, value);
        }
        
        return this.validationState.isValid;
    }
    
    /**
     * Email validation helper
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    /**
     * Phone validation helper (basic validation)
     */
    isValidPhone(phone) {
        // Remove all non-digit characters
        const cleaned = phone.replace(/\D/g, '');
        // Check if it's a reasonable length (between 7 and 15 digits)
        return cleaned.length >= 7 && cleaned.length <= 15;
    }
    
    /**
     * Set error state and message
     */
    setError(message) {
        this.validationState.isValid = false;
        this.validationState.errors = [message];
        
        // Update input classes
        this.element.className = this.getInputClasses();
        
        // Show error message
        this.errorElement.textContent = message;
        this.errorElement.style.display = 'block';
        
        // Hide description when showing error
        if (this.descriptionElement) {
            this.descriptionElement.style.display = 'none';
        }
        
        // Update ARIA attributes
        this.element.setAttribute('aria-invalid', 'true');
        this.element.setAttribute('aria-describedby', this.errorElement.id);
    }
    
    /**
     * Clear error state
     */
    clearError() {
        this.validationState.isValid = true;
        this.validationState.errors = [];
        
        // Update input classes
        this.element.className = this.getInputClasses();
        
        // Hide error message
        this.errorElement.style.display = 'none';
        
        // Show description if it exists
        if (this.descriptionElement) {
            this.descriptionElement.style.display = 'block';
            this.element.setAttribute('aria-describedby', this.descriptionElement.id);
        } else {
            this.element.removeAttribute('aria-describedby');
        }
        
        // Update ARIA attributes
        this.element.setAttribute('aria-invalid', 'false');
    }
    
    /**
     * Get current value
     */
    getValue() {
        return this.element.value;
    }
    
    /**
     * Set value
     */
    setValue(value) {
        this.options.value = value;
        this.element.value = value;
        
        // Trigger validation
        this.validate();
    }
    
    /**
     * Focus the input
     */
    focus() {
        this.element.focus();
    }
    
    /**
     * Blur the input
     */
    blur() {
        this.element.blur();
    }
    
    /**
     * Set disabled state
     */
    setDisabled(disabled) {
        this.options.disabled = disabled;
        this.updateInputAttributes();
    }
    
    /**
     * Set required state
     */
    setRequired(required) {
        this.options.required = required;
        this.updateInputAttributes();
        
        // Update label if it exists
        if (this.labelElement) {
            const requiredSpan = this.labelElement.querySelector('.text-destructive');
            if (required && !requiredSpan) {
                this.labelElement.innerHTML += '<span class="text-destructive ml-1">*</span>';
            } else if (!required && requiredSpan) {
                requiredSpan.remove();
            }
        }
    }
    
    /**
     * Update options
     */
    updateOptions(newOptions) {
        this.options = { ...this.options, ...newOptions };
        this.updateInputAttributes();
        
        // Re-validate if value changed
        if (newOptions.hasOwnProperty('value')) {
            this.setValue(newOptions.value);
        }
    }
    
    /**
     * Get validation state
     */
    getValidationState() {
        return { ...this.validationState };
    }
    
    /**
     * Destroy the input and clean up event listeners
     */
    destroy() {
        if (this.container && this.container.parentNode) {
            this.container.parentNode.removeChild(this.container);
        }
    }
}

/**
 * Initialize inputs with enhanced functionality
 * Automatically enhances existing inputs with data-input attributes
 */
export function initializeInputs() {
    const inputs = document.querySelectorAll('[data-input]');
    
    inputs.forEach(inputElement => {
        const options = {
            type: inputElement.type || 'text',
            value: inputElement.value,
            placeholder: inputElement.placeholder,
            disabled: inputElement.disabled,
            required: inputElement.required,
            readonly: inputElement.readOnly,
            name: inputElement.name,
            id: inputElement.id,
            maxlength: inputElement.maxLength > 0 ? inputElement.maxLength : null,
            minlength: inputElement.minLength > 0 ? inputElement.minLength : null,
            min: inputElement.min || null,
            max: inputElement.max || null,
            step: inputElement.step || null,
            pattern: inputElement.pattern || null,
            autocomplete: inputElement.autocomplete || null,
            label: inputElement.dataset.label || null,
            description: inputElement.dataset.description || null,
            error: inputElement.dataset.error || null
        };
        
        // Create enhanced input
        const input = new Input(options);
        
        // Replace existing input with enhanced version
        if (inputElement.parentNode) {
            inputElement.parentNode.replaceChild(input.container, inputElement);
        }
    });
}

/**
 * Input validation utilities
 */
export const inputValidation = {
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    phone: (value) => {
        const cleaned = value.replace(/\D/g, '');
        return cleaned.length >= 7 && cleaned.length <= 15;
    },
    number: (value) => !isNaN(value) && !isNaN(parseFloat(value)),
    required: (value) => !!(value && value.trim() !== ''),
    minLength: (value, min) => value.length >= min,
    maxLength: (value, max) => value.length <= max,
    pattern: (value, pattern) => new RegExp(pattern).test(value)
};

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeInputs);
}