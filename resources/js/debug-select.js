/**
 * Debug script for select component issues
 */

console.log('Debug select script loaded');

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, checking for select components...');
    
    // Check if select elements exist
    const selectElements = document.querySelectorAll('[data-select]');
    console.log('Found select elements:', selectElements.length);
    
    selectElements.forEach((element, index) => {
        console.log(`Select ${index}:`, element);
        console.log('- data-select:', element.dataset.select);
        console.log('- data-multiple:', element.dataset.multiple);
        console.log('- data-searchable:', element.dataset.searchable);
        
        const trigger = element.querySelector('[data-select-trigger]');
        console.log('- trigger:', trigger);
        if (trigger) {
            console.log('  - name:', trigger.getAttribute('name'));
            console.log('  - id:', trigger.id);
        }
        
        const content = element.querySelector('[data-select-content]');
        console.log('- content:', content);
        
        const items = element.querySelectorAll('[data-select-item]');
        console.log('- items:', items.length);
        
        const hiddenInputs = element.querySelectorAll('[data-select-input]');
        console.log('- hidden inputs:', hiddenInputs.length);
        
        // Check if select instance exists
        if (element._selectInstance) {
            console.log('- instance:', element._selectInstance);
        } else {
            console.log('- NO INSTANCE FOUND');
        }
    });
    
    // Try to manually initialize select components
    setTimeout(() => {
        console.log('Attempting manual initialization...');
        
        // Import and initialize select component
        import('./components/ui/select.js').then(module => {
            console.log('Select module loaded:', module);
            if (module.initializeSelects) {
                module.initializeSelects();
                console.log('Select components initialized');
                
                // Check again
                selectElements.forEach((element, index) => {
                    if (element._selectInstance) {
                        console.log(`Select ${index} now has instance:`, element._selectInstance);
                    } else {
                        console.log(`Select ${index} still has no instance`);
                    }
                });
            }
        }).catch(error => {
            console.error('Failed to load select module:', error);
        });
    }, 1000);
});