# Select Component Integration Guide

This document explains how to integrate the shadcn/ui Select component with existing category selection and filter controls in the Gemeente Klachtensysteem.

## Overview

The Select component provides enhanced dropdown functionality with:
- Search/filter capabilities
- Single and multi-select support
- Keyboard navigation
- Accessibility features (ARIA attributes, screen reader support)
- Integration with Laravel Blade templates
- Form validation support

## Basic Usage

### Single Select

```blade
<x-ui.select
    name="categorie"
    label="Categorie"
    placeholder="Selecteer een categorie"
    required="true"
    :options="[
        ['value' => 'afval', 'label' => 'Afval en Reiniging'],
        ['value' => 'verkeer', 'label' => 'Verkeer en Vervoer'],
        ['value' => 'openbare_ruimte', 'label' => 'Openbare Ruimte'],
    ]"
/>
```

### Multi-Select

```blade
<x-ui.select
    name="tags"
    label="Tags"
    placeholder="Selecteer tags..."
    :multiple="true"
    :options="[
        ['value' => 'urgent', 'label' => 'Urgent'],
        ['value' => 'safety', 'label' => 'Safety Issue'],
        ['value' => 'maintenance', 'label' => 'Maintenance'],
    ]"
/>
```

## Integration with Existing Systems

### 1. Complaint Form Category Selection

**Before (Traditional Select):**
```blade
<select id="categorie" name="categorie" class="..." required>
    <option value="">Selecteer een categorie</option>
    @foreach($categories as $value => $label)
        <option value="{{ $value }}">{{ $label }}</option>
    @endforeach
</select>
```

**After (Enhanced Select):**
```blade
<x-ui.select
    name="categorie"
    label="Categorie"
    placeholder="Selecteer een categorie"
    required="true"
    :options="collect($categories)->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()->toArray()"
/>
```

### 2. Map Filter Controls

```blade
<div class="filter-controls grid grid-cols-1 md:grid-cols-3 gap-4">
    <!-- Status Filter -->
    <x-ui.select
        name="status_filter"
        label="Status"
        placeholder="Alle statussen"
        :options="[
            ['value' => 'open', 'label' => 'Open'],
            ['value' => 'in_progress', 'label' => 'In behandeling'],
            ['value' => 'resolved', 'label' => 'Opgelost'],
            ['value' => 'closed', 'label' => 'Gesloten'],
        ]"
    />
    
    <!-- Category Filter -->
    <x-ui.select
        name="category_filter"
        label="Categorie"
        placeholder="Alle categorieën"
        :options="$categoryOptions"
    />
    
    <!-- Priority Filter -->
    <x-ui.select
        name="priority_filter"
        label="Prioriteit"
        placeholder="Alle prioriteiten"
        :options="[
            ['value' => 'low', 'label' => 'Laag'],
            ['value' => 'medium', 'label' => 'Normaal'],
            ['value' => 'high', 'label' => 'Hoog'],
            ['value' => 'urgent', 'label' => 'Urgent'],
        ]"
    />
</div>
```

### 3. Admin Dashboard Filters

```blade
<!-- In admin dashboard for complaint management -->
<div class="admin-filters mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <x-ui.select
            name="status"
            label="Status"
            placeholder="Filter op status"
            :options="$statusOptions"
        />
        
        <x-ui.select
            name="assigned_to"
            label="Toegewezen aan"
            placeholder="Filter op medewerker"
            :options="$employeeOptions"
        />
        
        <x-ui.select
            name="date_range"
            label="Periode"
            placeholder="Selecteer periode"
            :options="[
                ['value' => 'today', 'label' => 'Vandaag'],
                ['value' => 'week', 'label' => 'Deze week'],
                ['value' => 'month', 'label' => 'Deze maand'],
                ['value' => 'quarter', 'label' => 'Dit kwartaal'],
            ]"
        />
        
        <x-ui.select
            name="district"
            label="Wijk"
            placeholder="Filter op wijk"
            :multiple="true"
            :options="$districtOptions"
        />
    </div>
</div>
```

## JavaScript Integration

### Getting Select Instance

```javascript
import { getSelectInstance } from '/resources/js/components/ui/select.js';

const selectElement = document.getElementById('my-select');
const selectInstance = getSelectInstance(selectElement);
```

### Programmatic Control

```javascript
// Set value
selectInstance.setValue('option1');

// Clear selection
selectInstance.clear();

// Enable/disable
selectInstance.enable();
selectInstance.disable();

// Get current value
const currentValue = selectInstance.getValue();
```

### Event Handling

```javascript
// Listen for changes
selectElement.addEventListener('select:change', function(event) {
    console.log('Selected:', event.detail.value);
    console.log('All selected:', event.detail.selectedValues);
});

// Listen for open/close events
selectElement.addEventListener('select:open', function() {
    console.log('Select opened');
});

selectElement.addEventListener('select:close', function() {
    console.log('Select closed');
});
```

### Dynamic Options

```javascript
// Update options dynamically (requires re-initialization)
function updateSelectOptions(selectElement, newOptions) {
    const selectInstance = getSelectInstance(selectElement);
    
    // Clear current selection
    selectInstance.clear();
    
    // Update the DOM with new options
    const viewport = selectElement.querySelector('[data-select-viewport]');
    viewport.innerHTML = newOptions.map(option => `
        <div class="..." role="option" data-value="${option.value}" data-label="${option.label}" data-select-item>
            <span class="block truncate">${option.label}</span>
        </div>
    `).join('');
    
    // Re-initialize the select
    selectInstance.destroy();
    new Select(selectElement);
}
```

## Form Validation Integration

### Laravel Validation

```php
// In your controller
public function store(Request $request)
{
    $validated = $request->validate([
        'categorie' => 'required|in:afval,verkeer,openbare_ruimte,overlast',
        'tags' => 'array',
        'tags.*' => 'string|in:urgent,safety,maintenance',
        'priority' => 'required|in:low,medium,high,urgent',
    ]);
    
    // Process the validated data
}
```

### Client-side Validation

```javascript
function validateSelectField(selectElement, required = false) {
    const selectInstance = getSelectInstance(selectElement);
    const value = selectInstance.getValue();
    
    if (required && (!value || (Array.isArray(value) && value.length === 0))) {
        // Show error state
        selectElement.classList.add('border-red-500');
        return false;
    }
    
    // Remove error state
    selectElement.classList.remove('border-red-500');
    return true;
}
```

## Accessibility Features

The Select component includes comprehensive accessibility support:

### ARIA Attributes
- `role="combobox"` on trigger
- `role="listbox"` on content
- `role="option"` on items
- `aria-expanded` state management
- `aria-selected` on options
- `aria-labelledby` and `aria-controls` relationships

### Keyboard Navigation
- **Tab**: Focus trigger
- **Enter/Space**: Open dropdown
- **Arrow Up/Down**: Navigate options
- **Home/End**: Jump to first/last option
- **Escape**: Close dropdown
- **Type to search**: Filter options

### Screen Reader Support
- Proper semantic markup
- Live region announcements for selections
- Descriptive labels and help text

## Performance Considerations

### Lazy Loading
The Select component is automatically loaded only when needed:

```javascript
// In app.js - only loads when [data-select] elements exist
if (document.querySelector('[data-select]')) {
    import('./components/ui/select.js').then(module => {
        module.initializeSelects();
    });
}
```

### Large Option Lists
For large datasets, consider:

1. **Server-side filtering**: Implement search on the backend
2. **Virtual scrolling**: For 1000+ options
3. **Pagination**: Load options in chunks

```blade
<!-- Example with search endpoint -->
<x-ui.select
    name="employee"
    label="Medewerker"
    placeholder="Zoek medewerker..."
    data-search-url="/api/employees/search"
    data-min-search-length="2"
/>
```

## Migration Guide

### Step 1: Update Blade Templates
Replace existing `<select>` elements with `<x-ui.select>` components.

### Step 2: Update JavaScript
Replace jQuery or vanilla JS select handling with the new Select component API.

### Step 3: Update Styling
Remove custom select styling as the component includes comprehensive theming.

### Step 4: Test Accessibility
Verify keyboard navigation and screen reader compatibility.

### Step 5: Update Tests
Update any existing tests to work with the new component structure.

## Examples

See the following example pages:
- `/examples/select` - Basic Select component demonstrations
- `/examples/complaint-form` - Enhanced complaint form with Select components

## Troubleshooting

### Common Issues

1. **Select not initializing**: Ensure the element has `data-select` attribute
2. **Options not showing**: Check the options array format
3. **Form submission issues**: Verify hidden input generation
4. **Styling conflicts**: Check for CSS conflicts with existing styles

### Debug Mode

```javascript
// Enable debug logging
window.SELECT_DEBUG = true;

// Check if select is initialized
const selectElement = document.getElementById('my-select');
console.log('Initialized:', selectElement.hasAttribute('data-select-initialized'));
console.log('Instance:', getSelectInstance(selectElement));
```

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

For older browsers, the component gracefully degrades to basic functionality.