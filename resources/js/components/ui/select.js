import { cn } from '../../lib/cn.js';
import { 
    generateId, 
    announceToScreenReader, 
    createScreenReaderText,
    AriaUtils,
    KeyboardNavigation,
    ReducedMotion
} from '../../lib/accessibility.js';

/**
 * Select component class for enhanced dropdown functionality
 * Provides single and multi-select capabilities with search and keyboard navigation with full accessibility support
 */
export class Select {
    constructor(element, options = {}) {
        this.element = element;
        this.options = {
            multiple: element.dataset.multiple === 'true',
            searchable: element.dataset.searchable === 'true',
            closeOnSelect: true,
            ...options
        };
        
        // Get component elements
        this.trigger = element.querySelector('[data-select-trigger]');
        this.content = element.querySelector('[data-select-content]');
        this.valueDisplay = element.querySelector('[data-select-value]');
        this.searchInput = element.querySelector('[data-select-search]');
        this.viewport = element.querySelector('[data-select-viewport]');
        this.items = element.querySelectorAll('[data-select-item]');
        this.hiddenInputs = element.querySelectorAll('[data-select-input]');
        this.icon = element.querySelector('[data-select-icon]');
        
        // State
        this.isOpen = false;
        this.selectedValues = this.getInitialValues();
        this.filteredItems = Array.from(this.items);
        this.focusedIndex = -1;
        this.searchQuery = '';
        
        // Bind methods
        this.handleTriggerClick = this.handleTriggerClick.bind(this);
        this.handleItemClick = this.handleItemClick.bind(this);
        this.handleKeyDown = this.handleKeyDown.bind(this);
        this.handleSearchInput = this.handleSearchInput.bind(this);
        this.handleClickOutside = this.handleClickOutside.bind(this);
        this.handleEscape = this.handleEscape.bind(this);
        
        this.init();
    }
    
    /**
     * Set up accessibility attributes and features
     */
    setupAccessibility() {
        if (this.trigger) {
            // Generate unique IDs if not present
            if (!this.trigger.id) {
                this.trigger.id = generateId('select-trigger');
            }
            
            // Set ARIA attributes
            AriaUtils.setAttributes(this.trigger, {
                'aria-expanded': 'false',
                'aria-haspopup': 'listbox',
                'role': 'combobox',
                'aria-autocomplete': this.options.searchable ? 'list' : 'none'
            });
            
            // Ensure minimum touch target size
            this.trigger.style.minHeight = '44px';
        }
        
        if (this.content) {
            if (!this.content.id) {
                this.content.id = generateId('select-content');
            }
            
            AriaUtils.setAttributes(this.content, {
                'role': 'listbox',
                'aria-multiselectable': this.options.multiple ? 'true' : 'false'
            });
        }
        
        if (this.trigger && this.content) {
            this.trigger.setAttribute('aria-controls', this.content.id);
            this.content.setAttribute('aria-labelledby', this.trigger.id);
        }
        
        // Set up items with proper ARIA attributes
        if (this.items) {
            this.items.forEach((item, index) => {
                AriaUtils.setAttributes(item, {
                    'role': 'option',
                    'aria-selected': 'false',
                    'id': item.id || generateId(`select-option-${index}`)
                });
            });
        }
        
        // Set up search input if present
        if (this.searchInput) {
            AriaUtils.setAttributes(this.searchInput, {
                'role': 'searchbox',
                'aria-label': 'Search options',
                'aria-autocomplete': 'list',
                'aria-controls': this.content.id
            });
        }
    }
    
    /**
     * Initialize the select component
     */
    init() {
        this.bindEvents();
        this.updateDisplay();
        this.updateItems();
        
        // Set initial ARIA attributes
        this.setupAccessibility();
    }
    
    /**
     * Get initial selected values from hidden inputs
     */
    getInitialValues() {
        const values = [];
        this.hiddenInputs.forEach(input => {
            if (input.value) {
                values.push(input.value);
            }
        });
        return values;
    }
    
    /**
     * Bind event listeners
     */
    bindEvents() {
        // Trigger events
        if (this.trigger) {
            this.trigger.addEventListener('click', this.handleTriggerClick);
            this.trigger.addEventListener('keydown', this.handleKeyDown);
        }
        
        // Item events
        if (this.items) {
            this.items.forEach(item => {
                item.addEventListener('click', this.handleItemClick);
            });
        }
        
        // Search events
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.handleSearchInput);
            this.searchInput.addEventListener('keydown', this.handleKeyDown);
        }
        
        // Global events
        document.addEventListener('click', this.handleClickOutside);
        document.addEventListener('keydown', this.handleEscape);
    }
    
    /**
     * Handle trigger click
     */
    handleTriggerClick(event) {
        event.preventDefault();
        event.stopPropagation();
        
        if (!this.trigger || this.trigger.disabled) return;
        
        this.toggle();
    }
    
    /**
     * Handle item click
     */
    handleItemClick(event) {
        event.preventDefault();
        event.stopPropagation();
        
        const item = event.currentTarget;
        if (item.dataset.disabled === 'true') return;
        
        const value = item.dataset.value;
        this.selectValue(value);
        
        // Announce selection to screen readers
        this.announceSelection(item.dataset.label || value);
    }
    
    /**
     * Handle keyboard navigation
     */
    handleKeyDown(event) {
        const { key } = event;
        
        // Handle different contexts
        if (event.target === this.trigger) {
            this.handleTriggerKeyDown(event);
        } else if (event.target === this.searchInput) {
            this.handleSearchKeyDown(event);
        }
        
        // Global keyboard shortcuts
        if (this.isOpen) {
            const newIndex = KeyboardNavigation.handleArrowNavigation(
                event,
                this.filteredItems,
                this.focusedIndex,
                {
                    onFocus: (index, item) => {
                        this.focusedIndex = index;
                        this.updateFocus();
                        this.announceOption(item);
                    },
                    onSelect: (index, item) => {
                        this.selectFocusedItem();
                    }
                }
            );
            
            if (newIndex !== this.focusedIndex) {
                this.focusedIndex = newIndex;
            }
        }
    }
    
    /**
     * Handle trigger-specific keyboard events
     */
    handleTriggerKeyDown(event) {
        const { key } = event;
        
        switch (key) {
            case 'Enter':
            case ' ':
            case 'ArrowDown':
            case 'ArrowUp':
                event.preventDefault();
                this.open();
                break;
        }
    }
    
    /**
     * Handle search input keyboard events
     */
    handleSearchKeyDown(event) {
        const { key } = event;
        
        // Prevent certain keys from bubbling up
        if (['ArrowDown', 'ArrowUp', 'Enter', 'Escape'].includes(key)) {
            // Let the global handler manage these
            return;
        }
    }
    
    /**
     * Handle search input
     */
    handleSearchInput(event) {
        this.searchQuery = event.target.value.toLowerCase();
        this.filterItems();
        this.focusedIndex = -1; // Reset focus when searching
    }
    
    /**
     * Handle click outside to close
     */
    handleClickOutside(event) {
        if (!this.element.contains(event.target)) {
            this.close();
        }
    }
    
    /**
     * Handle escape key globally
     */
    handleEscape(event) {
        if (event.key === 'Escape' && this.isOpen) {
            event.preventDefault();
            this.close();
        }
    }
    
    /**
     * Open the select dropdown
     */
    open() {
        if (this.isOpen || !this.trigger || this.trigger.disabled) return;
        
        this.isOpen = true;
        if (this.content) {
            this.content.classList.remove('hidden');
            this.content.setAttribute('data-state', 'open');
        }
        if (this.trigger) {
            this.trigger.setAttribute('aria-expanded', 'true');
        }
        
        // Rotate chevron icon with reduced motion support
        if (this.icon) {
            if (ReducedMotion.prefersReducedMotion()) {
                this.icon.style.transform = 'rotate(180deg)';
            } else {
                this.icon.style.transition = 'transform 0.2s ease';
                this.icon.style.transform = 'rotate(180deg)';
            }
        }
        
        // Announce state change
        announceToScreenReader('Options expanded');
        
        // Focus search input if available, otherwise focus first item
        if (this.searchInput) {
            this.searchInput.focus();
        } else {
            this.focusFirstItem();
        }
        
        // Reset search
        if (this.searchInput) {
            this.searchInput.value = '';
            this.searchQuery = '';
            this.filterItems();
        }
        
        // Emit open event
        this.emit('open');
    }
    
    /**
     * Close the select dropdown
     */
    close() {
        if (!this.isOpen) return;
        
        this.isOpen = false;
        if (this.content) {
            this.content.classList.add('hidden');
            this.content.setAttribute('data-state', 'closed');
        }
        if (this.trigger) {
            this.trigger.setAttribute('aria-expanded', 'false');
        }
        this.focusedIndex = -1;
        
        // Reset chevron icon
        if (this.icon) {
            this.icon.style.transform = 'rotate(0deg)';
        }
        
        // Announce state change
        announceToScreenReader('Options collapsed');
        
        // Return focus to trigger
        if (this.trigger) {
            this.trigger.focus();
        }
        
        // Emit close event
        this.emit('close');
    }
    
    /**
     * Toggle the select dropdown
     */
    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }
    
    /**
     * Select a value
     */
    selectValue(value) {
        if (this.options.multiple) {
            const index = this.selectedValues.indexOf(value);
            if (index > -1) {
                // Deselect
                this.selectedValues.splice(index, 1);
            } else {
                // Select
                this.selectedValues.push(value);
            }
        } else {
            this.selectedValues = [value];
            if (this.options.closeOnSelect) {
                this.close();
            }
        }
        
        this.updateDisplay();
        this.updateItems();
        this.updateHiddenInputs();
        
        // Emit change event
        this.emit('change', {
            value: this.options.multiple ? this.selectedValues : this.selectedValues[0],
            selectedValues: this.selectedValues
        });
    }
    
    /**
     * Filter items based on search query
     */
    filterItems() {
        this.filteredItems = Array.from(this.items).filter(item => {
            if (!this.searchQuery) return true;
            
            const label = (item.dataset.label || item.textContent || '').toLowerCase();
            const value = (item.dataset.value || '').toLowerCase();
            
            return label.includes(this.searchQuery) || value.includes(this.searchQuery);
        });
        
        // Show/hide items
        this.items.forEach(item => {
            if (this.filteredItems.includes(item)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show empty message if no results
        const emptyElement = this.element.querySelector('[data-select-empty]');
        if (emptyElement) {
            if (this.filteredItems.length === 0 && this.searchQuery) {
                emptyElement.style.display = '';
            } else {
                emptyElement.style.display = 'none';
            }
        }
    }
    
    /**
     * Focus next item
     */
    focusNextItem() {
        if (this.filteredItems.length === 0) return;
        
        this.focusedIndex = Math.min(this.focusedIndex + 1, this.filteredItems.length - 1);
        this.updateFocus();
    }
    
    /**
     * Focus previous item
     */
    focusPreviousItem() {
        if (this.filteredItems.length === 0) return;
        
        this.focusedIndex = Math.max(this.focusedIndex - 1, 0);
        this.updateFocus();
    }
    
    /**
     * Focus first item
     */
    focusFirstItem() {
        if (this.filteredItems.length === 0) return;
        
        this.focusedIndex = 0;
        this.updateFocus();
    }
    
    /**
     * Focus last item
     */
    focusLastItem() {
        if (this.filteredItems.length === 0) return;
        
        this.focusedIndex = this.filteredItems.length - 1;
        this.updateFocus();
    }
    
    /**
     * Update focus styling
     */
    updateFocus() {
        // Remove focus from all items
        this.filteredItems.forEach(item => {
            item.classList.remove('bg-accent', 'text-accent-foreground');
        });
        
        // Add focus to current item
        if (this.focusedIndex >= 0 && this.focusedIndex < this.filteredItems.length) {
            const focusedItem = this.filteredItems[this.focusedIndex];
            focusedItem.classList.add('bg-accent', 'text-accent-foreground');
            
            // Scroll into view if method exists (not available in jsdom)
            if (typeof focusedItem.scrollIntoView === 'function') {
                focusedItem.scrollIntoView({ block: 'nearest' });
            }
        }
    }
    
    /**
     * Select the currently focused item
     */
    selectFocusedItem() {
        if (this.focusedIndex >= 0 && this.focusedIndex < this.filteredItems.length) {
            const focusedItem = this.filteredItems[this.focusedIndex];
            if (focusedItem.dataset.disabled !== 'true') {
                this.selectValue(focusedItem.dataset.value);
            }
        }
    }
    
    /**
     * Update the display text
     */
    updateDisplay() {
        if (!this.valueDisplay) return;
        
        const placeholder = this.trigger.querySelector('[data-select-value] .text-muted-foreground')?.textContent || 'Select an option...';
        
        if (this.selectedValues.length === 0) {
            this.valueDisplay.innerHTML = `<span class="text-muted-foreground">${placeholder}</span>`;
        } else if (this.options.multiple && this.selectedValues.length > 1) {
            this.valueDisplay.innerHTML = `${this.selectedValues.length} items selected`;
        } else {
            const selectedItem = Array.from(this.items).find(item => 
                item.dataset.value === this.selectedValues[0]
            );
            const label = selectedItem ? (selectedItem.dataset.label || selectedItem.textContent.trim()) : this.selectedValues[0];
            this.valueDisplay.innerHTML = `<span class="block truncate">${label}</span>`;
        }
    }
    
    /**
     * Update item selection states
     */
    updateItems() {
        this.items.forEach(item => {
            const value = item.dataset.value;
            const isSelected = this.selectedValues.includes(value);
            
            item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            
            // Update checkmark visibility
            const checkmark = item.querySelector('svg');
            if (checkmark) {
                checkmark.parentElement.style.display = isSelected ? '' : 'none';
            }
        });
    }
    
    /**
     * Update hidden form inputs
     */
    updateHiddenInputs() {
        // Remove existing hidden inputs
        this.hiddenInputs.forEach(input => input.remove());
        
        // Create new hidden inputs
        const inputsContainer = this.element;
        this.hiddenInputs = [];
        
        // Get the name from the trigger or from existing hidden inputs
        const triggerName = this.trigger ? this.trigger.getAttribute('name') : null;
        const existingInput = this.element.querySelector('[data-select-input]');
        const inputName = triggerName || (existingInput ? existingInput.name : null);
        
        if (this.options.multiple) {
            this.selectedValues.forEach(value => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = inputName ? (inputName.endsWith('[]') ? inputName : inputName + '[]') : 'select[]';
                input.value = value;
                input.setAttribute('data-select-input', '');
                inputsContainer.insertBefore(input, this.trigger);
                this.hiddenInputs.push(input);
            });
        } else {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = inputName || 'select';
            input.value = this.selectedValues[0] || '';
            input.setAttribute('data-select-input', '');
            inputsContainer.insertBefore(input, this.trigger);
            this.hiddenInputs.push(input);
        }
    }
    
    /**
     * Announce selection to screen readers
     */
    announceSelection(label) {
        const message = this.options.multiple 
            ? `${label} ${this.selectedValues.includes(this.getItemValue(label)) ? 'selected' : 'deselected'}`
            : `Selected ${label}`;
        announceToScreenReader(message);
    }
    
    /**
     * Announce option focus to screen readers
     */
    announceOption(item) {
        if (!item) return;
        
        const label = item.dataset.label || item.textContent.trim();
        const isSelected = this.selectedValues.includes(item.dataset.value);
        const position = this.filteredItems.indexOf(item) + 1;
        const total = this.filteredItems.length;
        
        let message = `${label}`;
        if (this.options.multiple) {
            message += isSelected ? ', selected' : ', not selected';
        }
        message += `, ${position} of ${total}`;
        
        announceToScreenReader(message, 'polite');
    }
    
    /**
     * Get item value from label (helper method)
     */
    getItemValue(label) {
        const item = Array.from(this.items).find(item => 
            (item.dataset.label || item.textContent.trim()) === label
        );
        return item ? item.dataset.value : null;
    }
    
    /**
     * Emit custom events
     */
    emit(eventName, detail = null) {
        const event = new CustomEvent(`select:${eventName}`, {
            detail,
            bubbles: true,
            cancelable: true
        });
        this.element.dispatchEvent(event);
    }
    
    /**
     * Get current value(s)
     */
    getValue() {
        return this.options.multiple ? this.selectedValues : this.selectedValues[0];
    }
    
    /**
     * Set value(s) programmatically
     */
    setValue(value) {
        if (this.options.multiple) {
            this.selectedValues = Array.isArray(value) ? value : [value];
        } else {
            this.selectedValues = value ? [value] : [];
        }
        
        this.updateDisplay();
        this.updateItems();
        this.updateHiddenInputs();
    }
    
    /**
     * Clear all selections
     */
    clear() {
        this.selectedValues = [];
        this.updateDisplay();
        this.updateItems();
        this.updateHiddenInputs();
        
        this.emit('change', {
            value: this.options.multiple ? [] : null,
            selectedValues: []
        });
    }
    
    /**
     * Enable the select
     */
    enable() {
        this.trigger.disabled = false;
        this.trigger.removeAttribute('disabled');
    }
    
    /**
     * Disable the select
     */
    disable() {
        this.trigger.disabled = true;
        this.trigger.setAttribute('disabled', '');
        this.close();
    }
    
    /**
     * Destroy the select and clean up
     */
    destroy() {
        // Remove event listeners
        if (this.trigger) {
            this.trigger.removeEventListener('click', this.handleTriggerClick);
            this.trigger.removeEventListener('keydown', this.handleKeyDown);
        }
        
        if (this.items) {
            this.items.forEach(item => {
                item.removeEventListener('click', this.handleItemClick);
            });
        }
        
        if (this.searchInput) {
            this.searchInput.removeEventListener('input', this.handleSearchInput);
            this.searchInput.removeEventListener('keydown', this.handleKeyDown);
        }
        
        document.removeEventListener('click', this.handleClickOutside);
        document.removeEventListener('keydown', this.handleEscape);
        
        // Remove from DOM if needed
        if (this.element) {
            this.element.removeAttribute('data-select-initialized');
        }
    }
}

/**
 * Initialize all select components on the page
 */
export function initializeSelects() {
    const selects = document.querySelectorAll('[data-select]:not([data-select-initialized])');
    
    selects.forEach(selectElement => {
        const select = new Select(selectElement);
        selectElement.setAttribute('data-select-initialized', 'true');
        
        // Store instance for external access
        selectElement._selectInstance = select;
    });
}

/**
 * Get select instance from element
 */
export function getSelectInstance(element) {
    return element._selectInstance || null;
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeSelects);
    
    // Also initialize on dynamic content
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        // Check if the added node is a select or contains selects
                        if (node.matches && node.matches('[data-select]:not([data-select-initialized])')) {
                            const select = new Select(node);
                            node.setAttribute('data-select-initialized', 'true');
                            node._selectInstance = select;
                        } else if (node.querySelectorAll) {
                            const selects = node.querySelectorAll('[data-select]:not([data-select-initialized])');
                            selects.forEach(selectElement => {
                                const select = new Select(selectElement);
                                selectElement.setAttribute('data-select-initialized', 'true');
                                selectElement._selectInstance = select;
                            });
                        }
                    }
                });
            });
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
}