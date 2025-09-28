import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Select, initializeSelects, getSelectInstance } from '../../../../resources/js/components/ui/select.js';

// Mock DOM environment
const createSelectHTML = (options = {}) => {
    const {
        multiple = false,
        searchable = true,
        options: selectOptions = [
            { value: 'option1', label: 'Option 1' },
            { value: 'option2', label: 'Option 2' },
            { value: 'option3', label: 'Option 3' }
        ],
        selectedValues = []
    } = options;
    
    const optionsHTML = selectOptions.map(option => {
        const isSelected = selectedValues.includes(option.value);
        return `
            <div
                class="relative flex w-full cursor-default select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none focus:bg-accent focus:text-accent-foreground"
                role="option"
                aria-selected="${isSelected ? 'true' : 'false'}"
                data-value="${option.value}"
                data-label="${option.label}"
                data-select-item
                tabindex="-1"
            >
                ${isSelected ? `
                    <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                ` : ''}
                <span class="block truncate">${option.label}</span>
            </div>
        `;
    }).join('');
    
    return `
        <div class="relative" data-select data-multiple="${multiple}" data-searchable="${searchable}">
            ${selectedValues.map(value => `
                <input type="hidden" name="test[]" value="${value}" data-select-input>
            `).join('')}
            
            <button
                type="button"
                id="select-trigger"
                class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm"
                role="combobox"
                aria-expanded="false"
                aria-haspopup="listbox"
                data-select-trigger
            >
                <span data-select-value class="block truncate">
                    <span class="text-muted-foreground">Select an option...</span>
                </span>
                
                <svg class="h-4 w-4 opacity-50 transition-transform duration-200" data-select-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            
            <div
                id="select-content"
                class="relative z-50 max-h-96 min-w-[8rem] overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md hidden absolute top-full left-0 right-0 mt-1"
                role="listbox"
                ${multiple ? 'aria-multiselectable="true"' : ''}
                data-select-content
            >
                ${searchable ? `
                    <div class="flex items-center border-b px-3">
                        <svg class="mr-2 h-4 w-4 shrink-0 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            id="select-search"
                            class="flex h-11 w-full rounded-md bg-transparent py-3 text-sm outline-none placeholder:text-muted-foreground"
                            placeholder="Search..."
                            type="text"
                            data-select-search
                            autocomplete="off"
                        >
                    </div>
                ` : ''}
                
                <div class="max-h-[200px] overflow-auto p-1" data-select-viewport>
                    ${optionsHTML}
                </div>
            </div>
        </div>
    `;
};

describe('Select Component', () => {
    let container;
    let selectElement;
    let select;
    
    beforeEach(() => {
        // Create container
        container = document.createElement('div');
        document.body.appendChild(container);
        
        // Create select HTML
        container.innerHTML = createSelectHTML();
        selectElement = container.querySelector('[data-select]');
        
        // Initialize select
        select = new Select(selectElement);
    });
    
    afterEach(() => {
        if (select) {
            select.destroy();
        }
        if (container && container.parentNode) {
            container.parentNode.removeChild(container);
        }
    });
    
    describe('Initialization', () => {
        it('should initialize with correct default state', () => {
            expect(select.isOpen).toBe(false);
            expect(select.selectedValues).toEqual([]);
            expect(select.options.multiple).toBe(false);
            expect(select.options.searchable).toBe(true);
        });
        
        it('should set up ARIA attributes correctly', () => {
            expect(select.trigger.getAttribute('aria-expanded')).toBe('false');
            expect(select.trigger.getAttribute('role')).toBe('combobox');
            expect(select.content.getAttribute('role')).toBe('listbox');
        });
        
        it('should initialize with multiple selection when specified', () => {
            container.innerHTML = createSelectHTML({ multiple: true });
            const multiSelectElement = container.querySelector('[data-select]');
            const multiSelect = new Select(multiSelectElement);
            
            expect(multiSelect.options.multiple).toBe(true);
            
            multiSelect.destroy();
        });
    });
    
    describe('Opening and Closing', () => {
        it('should open when trigger is clicked', () => {
            select.trigger.click();
            
            expect(select.isOpen).toBe(true);
            expect(select.content.classList.contains('hidden')).toBe(false);
            expect(select.trigger.getAttribute('aria-expanded')).toBe('true');
        });
        
        it('should close when clicking outside', () => {
            select.open();
            
            // Simulate click outside
            const outsideElement = document.createElement('div');
            document.body.appendChild(outsideElement);
            outsideElement.click();
            
            expect(select.isOpen).toBe(false);
            expect(select.content.classList.contains('hidden')).toBe(true);
            
            document.body.removeChild(outsideElement);
        });
        
        it('should close when pressing Escape', () => {
            select.open();
            
            const escapeEvent = new KeyboardEvent('keydown', { key: 'Escape' });
            document.dispatchEvent(escapeEvent);
            
            expect(select.isOpen).toBe(false);
        });
        
        it('should toggle open/close state', () => {
            expect(select.isOpen).toBe(false);
            
            select.toggle();
            expect(select.isOpen).toBe(true);
            
            select.toggle();
            expect(select.isOpen).toBe(false);
        });
    });
    
    describe('Selection', () => {
        it('should select single value', () => {
            const item = selectElement.querySelector('[data-value="option1"]');
            item.click();
            
            expect(select.selectedValues).toEqual(['option1']);
            expect(item.getAttribute('aria-selected')).toBe('true');
        });
        
        it('should update display when value is selected', () => {
            select.selectValue('option1');
            
            const valueDisplay = select.valueDisplay;
            expect(valueDisplay.textContent.trim()).toBe('Option 1');
        });
        
        it('should handle multiple selection', () => {
            container.innerHTML = createSelectHTML({ multiple: true });
            const multiSelectElement = container.querySelector('[data-select]');
            const multiSelect = new Select(multiSelectElement);
            
            multiSelect.selectValue('option1');
            multiSelect.selectValue('option2');
            
            expect(multiSelect.selectedValues).toEqual(['option1', 'option2']);
            
            multiSelect.destroy();
        });
        
        it('should deselect value in multiple mode', () => {
            container.innerHTML = createSelectHTML({ multiple: true });
            const multiSelectElement = container.querySelector('[data-select]');
            const multiSelect = new Select(multiSelectElement);
            
            multiSelect.selectValue('option1');
            multiSelect.selectValue('option1'); // Select again to deselect
            
            expect(multiSelect.selectedValues).toEqual([]);
            
            multiSelect.destroy();
        });
        
        it('should emit change event on selection', () => {
            const changeHandler = vi.fn();
            selectElement.addEventListener('select:change', changeHandler);
            
            select.selectValue('option1');
            
            expect(changeHandler).toHaveBeenCalledWith(
                expect.objectContaining({
                    detail: {
                        value: 'option1',
                        selectedValues: ['option1']
                    }
                })
            );
        });
    });
    
    describe('Keyboard Navigation', () => {
        beforeEach(() => {
            select.open();
        });
        
        it('should focus next item on ArrowDown', () => {
            const arrowDownEvent = new KeyboardEvent('keydown', { key: 'ArrowDown' });
            select.trigger.dispatchEvent(arrowDownEvent);
            
            expect(select.focusedIndex).toBe(0);
        });
        
        it('should focus previous item on ArrowUp', () => {
            select.focusedIndex = 1;
            
            const arrowUpEvent = new KeyboardEvent('keydown', { key: 'ArrowUp' });
            select.trigger.dispatchEvent(arrowUpEvent);
            
            expect(select.focusedIndex).toBe(0);
        });
        
        it('should select focused item on Enter', () => {
            select.focusedIndex = 0;
            
            const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
            select.trigger.dispatchEvent(enterEvent);
            
            expect(select.selectedValues).toEqual(['option1']);
        });
        
        it('should focus first item on Home', () => {
            select.focusedIndex = 2;
            
            const homeEvent = new KeyboardEvent('keydown', { key: 'Home' });
            select.trigger.dispatchEvent(homeEvent);
            
            expect(select.focusedIndex).toBe(0);
        });
        
        it('should focus last item on End', () => {
            const endEvent = new KeyboardEvent('keydown', { key: 'End' });
            select.trigger.dispatchEvent(endEvent);
            
            expect(select.focusedIndex).toBe(2); // 3 items, so index 2 is last
        });
    });
    
    describe('Search Functionality', () => {
        beforeEach(() => {
            select.open();
        });
        
        it('should filter items based on search query', () => {
            const searchInput = select.searchInput;
            searchInput.value = 'Option 1';
            searchInput.dispatchEvent(new Event('input'));
            
            expect(select.filteredItems.length).toBe(1);
            expect(select.filteredItems[0].dataset.value).toBe('option1');
        });
        
        it('should show all items when search is cleared', () => {
            const searchInput = select.searchInput;
            
            // First filter
            searchInput.value = 'Option 1';
            searchInput.dispatchEvent(new Event('input'));
            expect(select.filteredItems.length).toBe(1);
            
            // Clear search
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            expect(select.filteredItems.length).toBe(3);
        });
        
        it('should handle case-insensitive search', () => {
            const searchInput = select.searchInput;
            searchInput.value = 'option 1';
            searchInput.dispatchEvent(new Event('input'));
            
            expect(select.filteredItems.length).toBe(1);
            expect(select.filteredItems[0].dataset.value).toBe('option1');
        });
    });
    
    describe('Programmatic API', () => {
        it('should set value programmatically', () => {
            select.setValue('option2');
            
            expect(select.selectedValues).toEqual(['option2']);
            expect(select.valueDisplay.textContent.trim()).toBe('Option 2');
        });
        
        it('should get current value', () => {
            select.selectValue('option1');
            
            expect(select.getValue()).toBe('option1');
        });
        
        it('should clear selection', () => {
            select.selectValue('option1');
            select.clear();
            
            expect(select.selectedValues).toEqual([]);
            expect(select.getValue()).toBeUndefined();
        });
        
        it('should enable and disable', () => {
            select.disable();
            expect(select.trigger.disabled).toBe(true);
            
            select.enable();
            expect(select.trigger.disabled).toBe(false);
        });
    });
    
    describe('Hidden Input Management', () => {
        it('should update hidden inputs on selection', () => {
            select.selectValue('option1');
            
            const hiddenInputs = selectElement.querySelectorAll('[data-select-input]');
            expect(hiddenInputs.length).toBe(1);
            expect(hiddenInputs[0].value).toBe('option1');
        });
        
        it('should handle multiple hidden inputs for multiple selection', () => {
            container.innerHTML = createSelectHTML({ multiple: true });
            const multiSelectElement = container.querySelector('[data-select]');
            const multiSelect = new Select(multiSelectElement);
            
            multiSelect.selectValue('option1');
            multiSelect.selectValue('option2');
            
            const hiddenInputs = multiSelectElement.querySelectorAll('[data-select-input]');
            expect(hiddenInputs.length).toBe(2);
            expect(Array.from(hiddenInputs).map(input => input.value)).toEqual(['option1', 'option2']);
            
            multiSelect.destroy();
        });
    });
    
    describe('Accessibility', () => {
        it('should have proper ARIA attributes', () => {
            expect(select.trigger.getAttribute('role')).toBe('combobox');
            expect(select.trigger.getAttribute('aria-haspopup')).toBe('listbox');
            expect(select.content.getAttribute('role')).toBe('listbox');
        });
        
        it('should update aria-selected on items', () => {
            select.selectValue('option1');
            
            const selectedItem = selectElement.querySelector('[data-value="option1"]');
            const unselectedItem = selectElement.querySelector('[data-value="option2"]');
            
            expect(selectedItem.getAttribute('aria-selected')).toBe('true');
            expect(unselectedItem.getAttribute('aria-selected')).toBe('false');
        });
        
        it('should announce selections to screen readers', () => {
            const announceSelection = vi.spyOn(select, 'announceSelection');
            
            const item = selectElement.querySelector('[data-value="option1"]');
            item.click();
            
            expect(announceSelection).toHaveBeenCalledWith('Option 1');
        });
    });
    
    describe('Initialization Functions', () => {
        it('should initialize all selects on page', () => {
            // Create multiple selects
            const container2 = document.createElement('div');
            container2.innerHTML = createSelectHTML();
            document.body.appendChild(container2);
            
            initializeSelects();
            
            const selects = document.querySelectorAll('[data-select-initialized]');
            expect(selects.length).toBeGreaterThan(0);
            
            document.body.removeChild(container2);
        });
        
        it('should get select instance from element', () => {
            selectElement._selectInstance = select;
            
            const instance = getSelectInstance(selectElement);
            expect(instance).toBe(select);
        });
        
        it('should return null for element without instance', () => {
            const newElement = document.createElement('div');
            const instance = getSelectInstance(newElement);
            expect(instance).toBeNull();
        });
    });
    
    describe('Error Handling', () => {
        it('should handle missing elements gracefully', () => {
            const emptyElement = document.createElement('div');
            emptyElement.setAttribute('data-select', '');
            
            let select;
            expect(() => {
                select = new Select(emptyElement);
            }).not.toThrow();
            
            // Should not crash when trying to open
            expect(() => {
                select.open();
            }).not.toThrow();
            
            // Should not crash when trying to close
            expect(() => {
                select.close();
            }).not.toThrow();
        });
        
        it('should handle disabled items', () => {
            // Add disabled item
            const disabledItem = selectElement.querySelector('[data-value="option2"]');
            disabledItem.setAttribute('data-disabled', 'true');
            
            disabledItem.click();
            
            // Should not select disabled item
            expect(select.selectedValues).toEqual([]);
        });
    });
});