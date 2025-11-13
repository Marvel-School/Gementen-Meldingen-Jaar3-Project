/**
 * Character Counter utility for form fields
 * Provides real-time character counting with visual feedback
 */

class CharacterCounter {
    constructor(textareaElement, options = {}) {
        this.textarea = textareaElement;
        this.options = {
            maxLength: 500,
            warningThreshold: 0.8, // 80% of max length
            dangerThreshold: 0.9,  // 90% of max length
            showRemaining: false,
            counterSelector: null,
            ...options
        };
        
        this.counter = null;
        this.initialize();
    }

    initialize() {
        if (!this.textarea) {
            console.error('Textarea element not found');
            return;
        }

        // Find or create counter element
        this.findOrCreateCounter();
        
        // Bind events
        this.textarea.addEventListener('input', () => this.updateCounter());
        this.textarea.addEventListener('paste', () => {
            // Update counter after paste event is processed
            setTimeout(() => this.updateCounter(), 10);
        });
        
        // Initial update
        this.updateCounter();
    }

    findOrCreateCounter() {
        if (this.options.counterSelector) {
            this.counter = document.querySelector(this.options.counterSelector);
        }
        
        if (!this.counter) {
            // Look for existing counter by ID pattern
            const textareaId = this.textarea.id;
            if (textareaId) {
                this.counter = document.getElementById(`${textareaId}-counter`);
            }
        }
        
        if (!this.counter) {
            // Create counter element with shadcn/ui styling
            this.counter = document.createElement('span');
            this.counter.className = 'character-counter text-sm text-muted-foreground';
            
            // Insert after textarea or in a suitable location
            const container = this.textarea.closest('.space-y-2') || this.textarea.closest('.form-group') || this.textarea.parentNode;
            const existingCounter = container.querySelector('.character-counter');
            
            if (existingCounter) {
                this.counter = existingCounter;
            } else {
                // Try to insert in a flex container if it exists
                const flexContainer = container.querySelector('.flex.justify-between, .flex.justify-end');
                if (flexContainer) {
                    flexContainer.appendChild(this.counter);
                } else {
                    container.appendChild(this.counter);
                }
            }
        }
    }

    updateCounter() {
        if (!this.counter) return;

        const currentLength = this.textarea.value.length;
        const maxLength = this.options.maxLength;
        const remaining = maxLength - currentLength;
        
        // Update counter text
        if (this.options.showRemaining) {
            this.counter.textContent = `${remaining} karakters over`;
        } else {
            this.counter.textContent = `${currentLength}/${maxLength}`;
        }
        
        // Update counter styling based on thresholds
        this.updateCounterStyling(currentLength, maxLength);
        
        // Trigger custom event
        this.textarea.dispatchEvent(new CustomEvent('characterCountUpdate', {
            detail: {
                currentLength,
                maxLength,
                remaining,
                percentage: currentLength / maxLength
            }
        }));
    }

    updateCounterStyling(currentLength, maxLength) {
        const percentage = currentLength / maxLength;
        
        // Remove existing classes (using shadcn/ui color classes)
        this.counter.classList.remove('text-muted-foreground', 'text-yellow-600', 'text-destructive', 'font-semibold', 'warning', 'danger');
        
        if (percentage >= this.options.dangerThreshold) {
            // Danger state (90%+) - use shadcn/ui destructive color
            this.counter.classList.add('text-destructive', 'font-semibold', 'danger');
        } else if (percentage >= this.options.warningThreshold) {
            // Warning state (80%+)
            this.counter.classList.add('text-yellow-600', 'font-semibold', 'warning');
        } else {
            // Normal state - use shadcn/ui muted foreground
            this.counter.classList.add('text-muted-foreground');
        }
        
        // Add pulsing animation when near limit
        if (percentage >= 0.95) {
            this.counter.classList.add('animate-pulse');
        } else {
            this.counter.classList.remove('animate-pulse');
        }
    }

    // Public methods
    getCurrentLength() {
        return this.textarea.value.length;
    }

    getRemainingLength() {
        return this.options.maxLength - this.getCurrentLength();
    }

    getPercentage() {
        return this.getCurrentLength() / this.options.maxLength;
    }

    setMaxLength(newMaxLength) {
        this.options.maxLength = newMaxLength;
        this.updateCounter();
    }

    destroy() {
        // Event listener removal requires storing references
        // Current implementation: clear counter only
        if (this.counter && this.counter.parentNode) {
            this.counter.remove();
        }
    }

    // Static method to initialize all textareas with data-character-counter attribute
    static initializeAll() {
        const textareas = document.querySelectorAll('textarea[data-character-counter]');
        const counters = [];
        
        textareas.forEach(textarea => {
            const maxLength = parseInt(textarea.getAttribute('maxlength')) || 
                            parseInt(textarea.dataset.characterCounter) || 500;
            
            const options = {
                maxLength,
                warningThreshold: parseFloat(textarea.dataset.warningThreshold) || 0.8,
                dangerThreshold: parseFloat(textarea.dataset.dangerThreshold) || 0.9,
                showRemaining: textarea.dataset.showRemaining === 'true',
                counterSelector: textarea.dataset.counterSelector
            };
            
            const counter = new CharacterCounter(textarea, options);
            counters.push(counter);
        });
        
        return counters;
    }
}

// Auto-initialize on DOM load
document.addEventListener('DOMContentLoaded', () => {
    CharacterCounter.initializeAll();
});

// Export for use in other modules
export default CharacterCounter;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = CharacterCounter;
} else {
    window.CharacterCounter = CharacterCounter;
}