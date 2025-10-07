/**
 * Complaint Form JavaScript functionality
 * Handles GPS location, geocoding, form validation, and photo uploads
 */

import LocationManager from './location.js';
import FormValidator from './form-validation.js';

class ComplaintForm {
    constructor() {
        this.locationManager = new LocationManager();
        this.selectedFiles = [];
        this.maxFiles = 3;
        this.maxFileSize = 5 * 1024 * 1024; // 5MB
        this.allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        this.validator = null;
        
        this.initializeElements();
        this.bindEvents();
        this.initializeValidation();
    }

    initializeElements() {
        // Form elements
        this.form = document.getElementById('klacht-form');
        this.getLocationBtn = document.getElementById('get-location-btn');
        this.locationStatus = document.getElementById('location-status');
        this.adresInput = document.getElementById('adres');
        this.latitudeInput = document.getElementById('latitude');
        this.longitudeInput = document.getElementById('longitude');
        
        // Form fields
        this.naamInput = document.getElementById('naam');
        this.emailInput = document.getElementById('email');
        this.categorieSelect = document.querySelector('[data-select] [name="categorie"]') || document.getElementById('categorie');
        this.beschrijvingTextarea = document.getElementById('beschrijving');
        this.beschrijvingCounter = document.getElementById('beschrijving-counter');
        
        // Photo elements
        this.fotosInput = document.getElementById('fotos');
        this.previewContainer = document.getElementById('photo-preview-container');
        
        // Submit button
        this.submitBtn = document.getElementById('submit-btn');
    }

    bindEvents() {
        // GPS location button
        if (this.getLocationBtn) {
            this.getLocationBtn.addEventListener('click', () => this.handleGetLocation());
        }

        // Address input for geocoding
        if (this.adresInput) {
            let geocodeTimeout;
            this.adresInput.addEventListener('input', (e) => {
                clearTimeout(geocodeTimeout);
                geocodeTimeout = setTimeout(() => {
                    this.handleAddressInput(e.target.value);
                }, 1000); // Debounce geocoding requests
            });
        }

        // Character counter for description
        if (this.beschrijvingTextarea && this.beschrijvingCounter) {
            this.beschrijvingTextarea.addEventListener('input', () => this.updateCharacterCounter());
            this.updateCharacterCounter(); // Initial count
        }

        // Photo upload handling
        if (this.fotosInput) {
            this.fotosInput.addEventListener('change', (e) => this.handlePhotoUpload(e));
        }

        // Form submission
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.handleFormSubmit(e));
        }

        // Note: Real-time validation is handled by FormValidator
    }



    initializeValidation() {
        if (!this.form) return;

        // Initialize FormValidator
        this.validator = new FormValidator(this.form, {
            validateOnInput: true,
            validateOnBlur: true,
            showSuccessStates: true,
            debounceDelay: 500,
            confirmSubmission: true,
            confirmationMessage: 'Weet u zeker dat u deze klacht wilt indienen? Na verzending kunt u de klacht niet meer wijzigen.'
        });

        // Add validation rules
        this.setupValidationRules();
    }

    setupValidationRules() {
        // Name validation
        this.validator
            .addRule('naam', {
                type: 'required',
                message: 'Naam is verplicht'
            })
            .addRule('naam', {
                type: 'maxLength',
                max: 100,
                message: 'Naam mag maximaal 100 karakters bevatten'
            })
            .addRule('naam', {
                type: 'pattern',
                pattern: '^[a-zA-ZÀ-ÿ0-9\\s\\-\'\\.\u00C0-\u017F]+$',
                message: 'Naam mag alleen letters, cijfers, spaties en leestekens bevatten'
            });

        // Email validation
        this.validator
            .addRule('email', {
                type: 'required',
                message: 'E-mailadres is verplicht'
            })
            .addRule('email', {
                type: 'email',
                message: 'Voer een geldig e-mailadres in'
            })
            .addRule('email', {
                type: 'maxLength',
                max: 255,
                message: 'E-mailadres mag maximaal 255 karakters bevatten'
            });

        // Category validation
        this.validator.addRule('categorie', {
            type: 'required',
            message: 'Selecteer een categorie'
        });

        // Description validation
        this.validator
            .addRule('beschrijving', {
                type: 'required',
                message: 'Beschrijving is verplicht'
            })
            .addRule('beschrijving', {
                type: 'minLength',
                min: 10,
                message: 'Beschrijving moet minimaal 10 karakters bevatten'
            })
            .addRule('beschrijving', {
                type: 'maxLength',
                max: 500,
                message: 'Beschrijving mag maximaal 500 karakters bevatten'
            });

        // File validation
        if (this.fotosInput) {
            this.validator
                .addRule('fotos[]', {
                    type: 'fileCount',
                    max: this.maxFiles,
                    message: `Maximaal ${this.maxFiles} foto's toegestaan`
                })
                .addRule('fotos[]', {
                    type: 'fileSize',
                    maxSize: this.maxFileSize,
                    message: 'Foto mag maximaal 5MB groot zijn'
                })
                .addRule('fotos[]', {
                    type: 'fileType',
                    types: this.allowedTypes,
                    message: 'Alleen JPG en PNG bestanden zijn toegestaan'
                });
        }

        // Address validation (custom rule)
        this.validator.addRule('adres', {
            type: 'custom',
            validator: (value, field) => {
                const hasCoordinates = this.latitudeInput.value && this.longitudeInput.value;
                const hasAddress = value && value.trim().length > 0;
                
                if (!hasCoordinates && !hasAddress) {
                    return {
                        isValid: false,
                        message: 'Geef een adres op of sta locatietoegang toe'
                    };
                }
                
                return { isValid: true };
            }
        });

        // Coordinates validation (custom rule)
        this.validator.addRule('latitude', {
            type: 'custom',
            validator: (value) => {
                if (!value) return { isValid: true }; // Optional if address is provided
                
                const lat = parseFloat(value);
                if (isNaN(lat) || lat < -90 || lat > 90) {
                    return {
                        isValid: false,
                        message: 'Ongeldige breedtegraad'
                    };
                }
                
                return { isValid: true };
            }
        });

        this.validator.addRule('longitude', {
            type: 'custom',
            validator: (value) => {
                if (!value) return { isValid: true }; // Optional if address is provided
                
                const lng = parseFloat(value);
                if (isNaN(lng) || lng < -180 || lng > 180) {
                    return {
                        isValid: false,
                        message: 'Ongeldige lengtegraad'
                    };
                }
                
                return { isValid: true };
            }
        });
    }

    async handleGetLocation() {
        if (!this.getLocationBtn) return;

        try {
            this.showLocationStatus('loading', 'Locatie wordt opgehaald...');
            this.getLocationBtn.disabled = true;
            this.getLocationBtn.innerHTML = `
                <svg class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Locatie ophalen...
            `;

            const position = await this.locationManager.getCurrentLocation({
                timeout: 15000,
                maximumAge: 300000
            });

            // Set coordinates
            this.latitudeInput.value = position.latitude.toFixed(8);
            this.longitudeInput.value = position.longitude.toFixed(8);

            // Show accuracy warning if location is not very accurate
            const accuracy = Math.round(position.accuracy);
            let statusMessage = `Locatie succesvol opgehaald! Nauwkeurigheid: ${accuracy}m`;
            let statusType = 'success';
            
            if (accuracy > 100) {
                statusMessage += ' (Lage nauwkeurigheid - overweeg handmatig adres in te voeren)';
                statusType = 'warning';
            } else if (accuracy > 50) {
                statusMessage += ' (Matige nauwkeurigheid)';
            }
            
            this.showLocationStatus(statusType, statusMessage);

            // Try to get address from coordinates
            try {
                const addressResult = await this.locationManager.reverseGeocode(
                    position.latitude, 
                    position.longitude
                );
                
                if (addressResult && !this.adresInput.value) {
                    const formattedAddress = this.locationManager.formatAddress(addressResult.address);
                    if (formattedAddress) {
                        this.adresInput.value = formattedAddress;
                        this.showLocationStatus('success', 
                            `Locatie en adres succesvol opgehaald: ${formattedAddress}`
                        );
                    }
                }
            } catch (reverseGeocodeError) {
                console.warn('Reverse geocoding failed (expected in some environments):', reverseGeocodeError);
                // Don't show error to user, GPS coordinates are sufficient
                // Show a subtle message that coordinates were captured
                const accuracy = Math.round(position.accuracy);
                let message = `Locatie succesvol opgehaald! Nauwkeurigheid: ${accuracy}m`;
                let type = 'success';
                
                if (accuracy > 100) {
                    message += ' (Lage nauwkeurigheid - voer handmatig het adres in voor betere precisie)';
                    type = 'warning';
                } else if (accuracy > 50) {
                    message += ' (Matige nauwkeurigheid - voer handmatig het adres in indien nodig)';
                    type = 'warning';
                }
                
                this.showLocationStatus(type, message);
            }

        } catch (error) {
            this.handleLocationError(error);
        } finally {
            this.getLocationBtn.disabled = false;
            this.getLocationBtn.innerHTML = `
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Gebruik mijn locatie
            `;
        }
    }

    handleLocationError(error) {
        let message = 'Kon locatie niet ophalen. ';
        
        switch (error.message) {
            case 'GEOLOCATION_NOT_SUPPORTED':
                message += 'Uw browser ondersteunt geen locatieservices.';
                break;
            case 'PERMISSION_DENIED':
                message += 'Locatietoegang geweigerd. Sta locatietoegang toe in uw browser.';
                break;
            case 'POSITION_UNAVAILABLE':
                message += 'Locatie niet beschikbaar. Controleer uw GPS-instellingen.';
                break;
            case 'TIMEOUT':
                message += 'Timeout bij ophalen locatie. Probeer het opnieuw.';
                break;
            default:
                message += 'Onbekende fout opgetreden.';
                break;
        }
        
        this.showLocationStatus('error', message);
    }

    async handleAddressInput(address) {
        if (!address || address.trim().length < 3) {
            return;
        }

        try {
            const results = await this.locationManager.geocodeAddress(address);
            
            if (results && results.length > 0) {
                const bestResult = results[0]; // Take the first (most relevant) result
                
                // Set coordinates from geocoding
                this.latitudeInput.value = bestResult.latitude.toFixed(8);
                this.longitudeInput.value = bestResult.longitude.toFixed(8);
                
                // Optionally update address field with formatted address
                if (bestResult.displayName && address !== bestResult.displayName) {
                    const formattedAddress = this.locationManager.formatAddress(bestResult.address);
                    if (formattedAddress && formattedAddress !== address) {
                        // Show suggestion but don't auto-replace
                        this.showLocationStatus('success', 
                            `Adres gevonden: ${formattedAddress}`
                        );
                    }
                }
            }
        } catch (error) {
            console.warn('Address geocoding failed (expected in some environments):', error);
            // Don't show error for failed geocoding, manual address is still valid
            // Clear any coordinates if geocoding fails
            this.latitudeInput.value = '';
            this.longitudeInput.value = '';
        }
    }

    showLocationStatus(type, message) {
        if (!this.locationStatus) {
            // Create location status using shadcn/ui Alert component
            this.locationStatus = document.createElement('div');
            this.locationStatus.id = 'location-status';
            
            // Insert before the GPS button
            if (this.getLocationBtn && this.getLocationBtn.parentNode) {
                this.getLocationBtn.parentNode.insertBefore(this.locationStatus, this.getLocationBtn);
            }
        }

        // Map types to shadcn/ui alert variants
        const variantMap = {
            'loading': 'default',
            'success': 'success', 
            'error': 'destructive'
        };

        const variant = variantMap[type] || 'default';
        
        this.locationStatus.innerHTML = `
            <div class="relative w-full rounded-lg border p-4 mb-4 ${this.getAlertClasses(variant)}" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        ${this.getAlertIcon(variant)}
                    </div>
                    <div class="ml-3">
                        <div class="text-sm">
                            ${message}
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        this.locationStatus.style.display = 'block';

        if (type === 'success') {
            setTimeout(() => {
                if (this.locationStatus) {
                    this.locationStatus.style.display = 'none';
                }
            }, 5000);
        }
    }

    getAlertClasses(variant) {
        const classes = {
            'default': 'bg-blue-50 border-blue-200 text-blue-800 dark:bg-blue-950/20 dark:border-blue-800 dark:text-blue-200',
            'success': 'bg-green-50 border-green-200 text-green-800 dark:bg-green-950/20 dark:border-green-800 dark:text-green-200',
            'warning': 'bg-yellow-50 border-yellow-200 text-yellow-900 dark:bg-yellow-950/20 dark:border-yellow-800 dark:text-yellow-200',
            'destructive': 'bg-red-600 border-red-700 text-white dark:bg-red-600 dark:border-red-700 dark:text-white'
        };
        return classes[variant] || classes.default;
    }

    getAlertIcon(variant) {
        const icons = {
            'default': '<svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>',
            'success': '<svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>',
            'warning': '<svg class="h-5 w-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>',
            'destructive': '<svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>'
        };
        return icons[variant] || icons.default;
    }

    updateCharacterCounter() {
        if (!this.beschrijvingTextarea || !this.beschrijvingCounter) return;

        const length = this.beschrijvingTextarea.value.length;
        this.beschrijvingCounter.textContent = `${length}/500`;

        this.beschrijvingCounter.classList.remove('warning', 'danger');
        if (length > 450) {
            this.beschrijvingCounter.classList.add('danger');
        } else if (length > 400) {
            this.beschrijvingCounter.classList.add('warning');
        }
    }

    handlePhotoUpload(event) {
        const files = Array.from(event.target.files);
        
        // Validate file count
        if (files.length > this.maxFiles) {
            this.showError(`U kunt maximaal ${this.maxFiles} foto's uploaden.`);
            event.target.value = '';
            return;
        }

        // Validate each file
        const validFiles = [];
        for (const file of files) {
            if (this.validateFile(file)) {
                validFiles.push(file);
            } else {
                event.target.value = '';
                return;
            }
        }

        this.selectedFiles = validFiles;
        this.updatePhotoPreview();
    }

    validateFile(file) {
        // Check file type
        if (!this.allowedTypes.includes(file.type)) {
            this.showError(`Bestandstype ${file.type} is niet toegestaan. Gebruik JPG of PNG.`);
            return false;
        }

        // Check file size
        if (file.size > this.maxFileSize) {
            this.showError(`Bestand ${file.name} is te groot. Maximaal 5MB toegestaan.`);
            return false;
        }

        return true;
    }

    updatePhotoPreview() {
        if (!this.previewContainer) return;

        this.previewContainer.innerHTML = '';

        this.selectedFiles.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const preview = document.createElement('div');
                    preview.className = 'photo-preview';
                    preview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${index + 1}">
                        <button type="button" class="remove-photo" data-index="${index}">&times;</button>
                    `;
                    
                    // Add remove functionality
                    const removeBtn = preview.querySelector('.remove-photo');
                    removeBtn.addEventListener('click', () => this.removePhoto(index));
                    
                    this.previewContainer.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    removePhoto(index) {
        this.selectedFiles.splice(index, 1);
        this.updatePhotoPreview();
        this.updateFileInput();
    }

    updateFileInput() {
        if (!this.fotosInput) return;

        const dt = new DataTransfer();
        this.selectedFiles.forEach(file => dt.items.add(file));
        this.fotosInput.files = dt.files;
    }

    handleFormSubmit(event) {
        // The FormValidator will handle validation and submission
        // We just need to show loading state if validation passes
        
        if (this.validator && !this.validator.hasErrors()) {
            if (this.submitBtn) {
                // Use shadcn/ui button loading state
                this.submitBtn.disabled = true;
                this.submitBtn.innerHTML = `
                    <svg class="mr-2 h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Klacht wordt ingediend...
                `;
            }
        }
    }

    showError(message) {
        // Create or update error message element using shadcn/ui Alert
        let errorElement = document.getElementById('form-error-message');
        
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.id = 'form-error-message';
            errorElement.className = 'mb-6';
            
            // Insert at the top of the form
            this.form.insertBefore(errorElement, this.form.firstChild);
        }

        errorElement.innerHTML = `
            <div class="relative w-full rounded-lg border p-4 bg-red-600 border-red-700 text-white dark:bg-red-600 dark:border-red-700 dark:text-white" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-semibold">
                            ${message}
                        </div>
                    </div>
                </div>
            </div>
        `;

        // Scroll to error message
        errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

        // Auto-hide after 10 seconds
        setTimeout(() => {
            if (errorElement && errorElement.parentNode) {
                errorElement.remove();
            }
        }, 10000);
    }
}

// Export for use in other modules
export default ComplaintForm;

// Also make available globally for debugging
if (typeof window !== 'undefined') {
    window.ComplaintForm = ComplaintForm;
}

if (typeof module !== 'undefined' && module.exports) {
    module.exports = ComplaintForm;
}