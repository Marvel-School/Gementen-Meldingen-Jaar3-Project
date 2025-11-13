/**
 * Form Validation Utility for Gemeente Klachtensysteem
 * Provides comprehensive client-side validation with real-time feedback
 */

class FormValidator {
    constructor(formElement, options = {}) {
        this.form = formElement;
        this.options = {
            validateOnInput: true,
            validateOnBlur: true,
            showSuccessStates: true,
            debounceDelay: 300,
            ...options
        };
        
        this.rules = new Map();
        this.errors = new Map();
        this.isValid = false;
        this.debounceTimers = new Map();
        
        this.initializeValidation();
    }

    initializeValidation() {
        if (!this.form) {
            console.error('Form element not found');
            return;
        }

        // Bind form submission
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Bind real-time validation events
        if (this.options.validateOnInput || this.options.validateOnBlur) {
            this.bindFieldEvents();
        }
    }

    bindFieldEvents() {
        const fields = this.form.querySelectorAll('input, textarea, select');
        
        fields.forEach(field => {
            if (this.options.validateOnInput) {
                field.addEventListener('input', (e) => this.handleFieldInput(e));
            }
            
            if (this.options.validateOnBlur) {
                field.addEventListener('blur', (e) => this.handleFieldBlur(e));
            }
            
            // Clear errors on focus
            field.addEventListener('focus', (e) => this.handleFieldFocus(e));
        });
    }

    handleFieldInput(event) {
        const field = event.target;
        const fieldName = field.name || field.id;
        
        if (!fieldName || !this.rules.has(fieldName)) return;

        // Debounce validation for input events
        if (this.debounceTimers.has(fieldName)) {
            clearTimeout(this.debounceTimers.get(fieldName));
        }

        const timer = setTimeout(() => {
            this.validateField(fieldName);
            this.debounceTimers.delete(fieldName);
        }, this.options.debounceDelay);

        this.debounceTimers.set(fieldName, timer);
    }

    handleFieldBlur(event) {
        const field = event.target;
        const fieldName = field.name || field.id;
        
        if (!fieldName || !this.rules.has(fieldName)) return;

        // Clear any pending debounced validation
        if (this.debounceTimers.has(fieldName)) {
            clearTimeout(this.debounceTimers.get(fieldName));
            this.debounceTimers.delete(fieldName);
        }

        this.validateField(fieldName);
    }

    handleFieldFocus(event) {
        const field = event.target;
        const fieldName = field.name || field.id;
        
        if (!fieldName) return;

        // Clear visual error state on focus (but keep the error in memory)
        this.clearFieldVisualError(fieldName);
    }

    async handleSubmit(event) {
        event.preventDefault();
        
        const isFormValid = this.validateAll();
        
        if (isFormValid) {
            // Show confirmation dialog if configured
            if (this.options.confirmSubmission) {
                const confirmed = await this.showConfirmDialog(
                    this.options.confirmationMessage || 
                    'Weet u zeker dat u deze klacht wilt indienen? Na verzending kunt u de klacht niet meer wijzigen.'
                );
                
                if (!confirmed) {
                    return false;
                }
            }
            
            // Allow form submission
            this.form.submit();
        } else {
            // Focus on first error field
            this.focusFirstErrorField();
            
            // Show general error message
            this.showGeneralError('Controleer de formuliergegevens en probeer opnieuw.');
        }
        
        return false;
    }

    async showConfirmDialog(message) {
        // Dynamically import the dialog component
        try {
            const { confirm } = await import('./components/ui/dialog.js');
            
            return await confirm({
                title: 'Klacht Indienen',
                description: message,
                confirmText: 'Ja, Indienen',
                cancelText: 'Annuleren',
                variant: 'default',
                icon: `
                    <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                `
            });
        } catch (error) {
            console.error('Failed to load dialog component:', error);
            // Fallback to native confirm
            return window.confirm(message);
        }
    }

    addRule(fieldName, rule) {
        if (!this.rules.has(fieldName)) {
            this.rules.set(fieldName, []);
        }
        this.rules.get(fieldName).push(rule);
        return this;
    }

    addRules(fieldName, rules) {
        rules.forEach(rule => this.addRule(fieldName, rule));
        return this;
    }

    validateField(fieldName) {
        const field = this.getField(fieldName);
        if (!field) return false;

        const rules = this.rules.get(fieldName) || [];
        const value = this.getFieldValue(field);
        
        // Clear previous errors for this field
        this.errors.delete(fieldName);

        // Run validation rules
        for (const rule of rules) {
            const result = this.runRule(rule, value, field);
            if (!result.isValid) {
                this.errors.set(fieldName, result.message);
                this.showFieldError(fieldName, result.message);
                return false;
            }
        }

        // Field is valid
        this.showFieldSuccess(fieldName);
        return true;
    }

    validateAll() {
        let isFormValid = true;
        
        // Clear all errors
        this.errors.clear();
        
        // Validate each field with rules
        for (const [fieldName] of this.rules) {
            if (!this.validateField(fieldName)) {
                isFormValid = false;
            }
        }
        
        this.isValid = isFormValid;
        return isFormValid;
    }

    runRule(rule, value, field) {
        switch (rule.type) {
            case 'required':
                return this.validateRequired(value, rule);
            
            case 'email':
                return this.validateEmail(value, rule);
            
            case 'minLength':
                return this.validateMinLength(value, rule);
            
            case 'maxLength':
                return this.validateMaxLength(value, rule);
            
            case 'pattern':
                return this.validatePattern(value, rule);
            
            case 'numeric':
                return this.validateNumeric(value, rule);
            
            case 'range':
                return this.validateRange(value, rule);
            
            case 'fileSize':
                return this.validateFileSize(field, rule);
            
            case 'fileType':
                return this.validateFileType(field, rule);
            
            case 'fileCount':
                return this.validateFileCount(field, rule);
            
            case 'custom':
                return rule.validator(value, field, rule);
            
            default:
                console.warn(`Unknown validation rule type: ${rule.type}`);
                return { isValid: true };
        }
    }

    validateRequired(value, rule) {
        const isValid = value !== null && value !== undefined && value.toString().trim() !== '';
        return {
            isValid,
            message: rule.message || 'Dit veld is verplicht'
        };
    }

    validateEmail(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty (use required rule for that)
        
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailPattern.test(value);
        
        return {
            isValid,
            message: rule.message || 'Voer een geldig e-mailadres in'
        };
    }

    validateMinLength(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty
        
        const isValid = value.toString().length >= rule.min;
        return {
            isValid,
            message: rule.message || `Minimaal ${rule.min} karakters vereist`
        };
    }

    validateMaxLength(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty
        
        const isValid = value.toString().length <= rule.max;
        return {
            isValid,
            message: rule.message || `Maximaal ${rule.max} karakters toegestaan`
        };
    }

    validatePattern(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty
        
        const pattern = new RegExp(rule.pattern);
        const isValid = pattern.test(value);
        
        return {
            isValid,
            message: rule.message || 'Ongeldige invoer'
        };
    }

    validateNumeric(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty
        
        const numValue = parseFloat(value);
        const isValid = !isNaN(numValue) && isFinite(numValue);
        
        return {
            isValid,
            message: rule.message || 'Voer een geldig getal in'
        };
    }

    validateRange(value, rule) {
        if (!value) return { isValid: true }; // Skip if empty
        
        const numValue = parseFloat(value);
        if (isNaN(numValue)) {
            return {
                isValid: false,
                message: rule.message || 'Voer een geldig getal in'
            };
        }
        
        const min = rule.min !== undefined ? rule.min : -Infinity;
        const max = rule.max !== undefined ? rule.max : Infinity;
        const isValid = numValue >= min && numValue <= max;
        
        return {
            isValid,
            message: rule.message || `Waarde moet tussen ${min} en ${max} liggen`
        };
    }

    validateFileSize(field, rule) {
        if (!field.files || field.files.length === 0) {
            return { isValid: true }; // Skip if no files
        }
        
        const maxSize = rule.maxSize; // in bytes
        
        for (const file of field.files) {
            if (file.size > maxSize) {
                return {
                    isValid: false,
                    message: rule.message || `Bestand te groot. Maximaal ${this.formatFileSize(maxSize)} toegestaan`
                };
            }
        }
        
        return { isValid: true };
    }

    validateFileType(field, rule) {
        if (!field.files || field.files.length === 0) {
            return { isValid: true }; // Skip if no files
        }
        
        const allowedTypes = rule.types || [];
        
        for (const file of field.files) {
            if (!allowedTypes.includes(file.type)) {
                return {
                    isValid: false,
                    message: rule.message || `Bestandstype niet toegestaan. Toegestaan: ${allowedTypes.join(', ')}`
                };
            }
        }
        
        return { isValid: true };
    }

    validateFileCount(field, rule) {
        if (!field.files) {
            return { isValid: true }; // Skip if not a file field
        }
        
        const fileCount = field.files.length;
        const maxCount = rule.max || Infinity;
        const minCount = rule.min || 0;
        
        if (fileCount < minCount) {
            return {
                isValid: false,
                message: rule.message || `Minimaal ${minCount} bestand(en) vereist`
            };
        }
        
        if (fileCount > maxCount) {
            return {
                isValid: false,
                message: rule.message || `Maximaal ${maxCount} bestand(en) toegestaan`
            };
        }
        
        return { isValid: true };
    }

    getField(fieldName) {
        // Escape CSS selector special characters
        const escapedFieldName = fieldName.replace(/[\[\]]/g, '\\$&');
        return this.form.querySelector(`[name="${escapedFieldName}"], #${escapedFieldName}`);
    }

    getFieldValue(field) {
        if (!field) return '';
        
        switch (field.type) {
            case 'checkbox':
                return field.checked;
            case 'radio':
                const escapedName = field.name.replace(/[\[\]]/g, '\\$&');
                const checkedRadio = this.form.querySelector(`[name="${escapedName}"]:checked`);
                return checkedRadio ? checkedRadio.value : '';
            case 'file':
                return field.files;
            default:
                return field.value;
        }
    }

    showFieldError(fieldName, message) {
        const field = this.getField(fieldName);
        if (!field) return;

        // Remove success styling
        field.classList.remove('border-green-500', 'focus:border-green-500');
        
        // Add error styling
        field.classList.add('border-red-500', 'focus:border-red-500');
        
        // Remove existing error message
        this.removeFieldMessage(fieldName);
        
        // Add error message
        const errorElement = document.createElement('p');
        errorElement.className = 'validation-message validation-error mt-1 text-sm text-red-600';
        errorElement.textContent = message;
        errorElement.dataset.field = fieldName;
        
        // Insert after field or field container
        const container = field.closest('.form-group') || field.parentNode;
        container.appendChild(errorElement);
    }

    showFieldSuccess(fieldName) {
        const field = this.getField(fieldName);
        if (!field || !this.options.showSuccessStates) return;

        // Only show success if field has content
        const value = this.getFieldValue(field);
        if (!value || (typeof value === 'string' && value.trim() === '')) return;

        // Remove error styling
        field.classList.remove('border-red-500', 'focus:border-red-500');
        
        // Add success styling
        field.classList.add('border-green-500', 'focus:border-green-500');
        
        // Remove existing messages
        this.removeFieldMessage(fieldName);
    }

    clearFieldVisualError(fieldName) {
        const field = this.getField(fieldName);
        if (!field) return;

        // Remove error styling
        field.classList.remove('border-red-500', 'focus:border-red-500');
        
        // Remove error message
        this.removeFieldMessage(fieldName);
    }

    removeFieldMessage(fieldName) {
        // Escape CSS selector special characters for data attribute
        const escapedFieldName = fieldName.replace(/[\[\]]/g, '\\$&');
        const existingMessage = this.form.querySelector(`[data-field="${escapedFieldName}"].validation-message`);
        if (existingMessage) {
            existingMessage.remove();
        }
    }

    showGeneralError(message) {
        // Remove existing general error
        const existingError = this.form.querySelector('.form-general-error');
        if (existingError) {
            existingError.remove();
        }

        // Create new error element
        const errorElement = document.createElement('div');
        errorElement.className = 'form-general-error mb-6 p-4 bg-red-50 border border-red-200 rounded-md';
        errorElement.innerHTML = `
            <div class="flex">
                <svg class="w-5 h-5 text-red-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-red-700">${message}</p>
            </div>
        `;

        // Insert at the top of the form
        this.form.insertBefore(errorElement, this.form.firstChild);

        // Scroll to error
        errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Auto-hide after 10 seconds
        setTimeout(() => {
            if (errorElement && errorElement.parentNode) {
                errorElement.remove();
            }
        }, 10000);
    }

    focusFirstErrorField() {
        for (const [fieldName] of this.errors) {
            const field = this.getField(fieldName);
            if (field) {
                field.focus();
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                break;
            }
        }
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Public methods
    getErrors() {
        return new Map(this.errors);
    }

    hasErrors() {
        return this.errors.size > 0;
    }

    clearErrors() {
        this.errors.clear();
        
        // Clear visual errors
        const errorElements = this.form.querySelectorAll('.validation-error');
        errorElements.forEach(el => el.remove());
        
        // Clear error styling
        const errorFields = this.form.querySelectorAll('.border-red-500');
        errorFields.forEach(field => {
            field.classList.remove('border-red-500', 'focus:border-red-500');
        });
    }

    destroy() {
        // Clear all timers
        for (const timer of this.debounceTimers.values()) {
            clearTimeout(timer);
        }
        this.debounceTimers.clear();
        
        // Clear errors
        this.clearErrors();
        
        // Event listener removal requires storing references
        // Current implementation: clear internal state only
        this.rules.clear();
        this.errors.clear();
    }
}

// Export for use in other modules
export default FormValidator;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = FormValidator;
} else {
    window.FormValidator = FormValidator;
}