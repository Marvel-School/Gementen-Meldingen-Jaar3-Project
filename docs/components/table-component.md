# Table Component

The Table component provides enhanced functionality for displaying tabular data with sorting, filtering, searching, and row selection capabilities.

## Features

- **Sorting**: Click column headers to sort data ascending/descending
- **Row Selection**: Select individual rows or all rows with checkboxes
- **Search/Filter**: Filter table data based on search terms
- **Responsive Design**: Mobile-friendly table layouts
- **Pagination**: Built-in pagination support
- **Accessibility**: Full keyboard navigation and screen reader support

## Basic Usage

### Using the Blade Component

```blade
<x-ui.table 
    :data="$complaints" 
    :columns="[
        ['key' => 'id', 'label' => 'ID'],
        ['key' => 'title', 'label' => 'Title'],
        ['key' => 'status', 'label' => 'Status'],
        ['key' => 'created_at', 'label' => 'Created']
    ]"
    sortable
    selectable
/>
```

### Using Manual HTML Structure

```blade
<x-ui.table id="complaints-table" sortable selectable>
    <x-slot name="header">
        <x-ui.table-cell header data-column="id">ID</x-ui.table-cell>
        <x-ui.table-cell header data-column="title">Title</x-ui.table-cell>
        <x-ui.table-cell header data-column="status">Status</x-ui.table-cell>
        <x-ui.table-cell header data-column="created_at">Created</x-ui.table-cell>
    </x-slot>
    
    <x-slot name="body">
        @foreach($complaints as $complaint)
            <x-ui.table-row>
                <x-ui.table-cell>{{ $complaint->id }}</x-ui.table-cell>
                <x-ui.table-cell>{{ $complaint->title }}</x-ui.table-cell>
                <x-ui.table-cell>
                    <span class="px-2 py-1 rounded-full text-xs 
                        {{ $complaint->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($complaint->status) }}
                    </span>
                </x-ui.table-cell>
                <x-ui.table-cell>{{ $complaint->created_at->format('M j, Y') }}</x-ui.table-cell>
            </x-ui.table-row>
        @endforeach
    </x-slot>
</x-ui.table>
```

### JavaScript API

```javascript
import { Table } from '/resources/js/components/ui/table.js';

// Initialize table
const table = new Table('#my-table', {
    sortable: true,
    selectable: true,
    searchable: true,
    pageSize: 20
});

// Set data programmatically
table.setData([
    { id: 1, name: 'John Doe', email: 'john@example.com' },
    { id: 2, name: 'Jane Smith', email: 'jane@example.com' }
]);

// Add event listeners
table.element.addEventListener('table:sort', (e) => {
    console.log('Sorted by:', e.detail.column, e.detail.direction);
});

table.element.addEventListener('table:rowSelect', (e) => {
    console.log('Selected rows:', e.detail.selectedData);
});

// Programmatic operations
table.sort('name');
table.search('john');
table.clearSelection();
```

## Component Props

### Table Component

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `id` | string | auto-generated | Unique identifier for the table |
| `data` | array | `[]` | Array of data objects to display |
| `columns` | array | `[]` | Column definitions with key, label, and options |
| `sortable` | boolean | `true` | Enable column sorting |
| `selectable` | boolean | `false` | Enable row selection with checkboxes |
| `searchable` | boolean | `false` | Enable search/filtering |
| `responsive` | boolean | `true` | Enable responsive design |
| `pageSize` | number | `10` | Number of rows per page |
| `class` | string | `''` | Additional CSS classes |

### Column Definition

```php
[
    'key' => 'column_name',        // Data key to display
    'label' => 'Display Name',     // Column header text
    'sortable' => true,            // Enable sorting for this column
    'render' => function($value, $row) {  // Custom render function
        return "<strong>{$value}</strong>";
    }
]
```

## Events

The Table component emits the following custom events:

- `table:sort` - Fired when a column is sorted
- `table:search` - Fired when search/filter is applied
- `table:rowSelect` - Fired when row selection changes

## Styling

The component uses Tailwind CSS classes and follows the shadcn/ui design system. Key classes:

- `.w-full.caption-bottom.text-sm` - Base table styling
- `.border-b.transition-colors.hover:bg-muted/50` - Row styling
- `.h-12.px-4.text-left.align-middle.font-medium` - Header cell styling
- `.p-4.align-middle` - Body cell styling

## Accessibility

- Full keyboard navigation support
- ARIA attributes for screen readers
- Focus management for interactive elements
- Semantic HTML structure
- High contrast focus indicators

## Integration with Admin Dashboard

For the gemeente klachtensysteem admin dashboard:

```blade
<x-ui.table 
    :data="$complaints" 
    :columns="[
        ['key' => 'id', 'label' => 'ID'],
        ['key' => 'title', 'label' => 'Complaint Title'],
        ['key' => 'category', 'label' => 'Category'],
        ['key' => 'status', 'label' => 'Status', 'render' => function($value) {
            return view('components.status-badge', ['status' => $value]);
        }],
        ['key' => 'created_at', 'label' => 'Submitted', 'render' => function($value) {
            return $value->diffForHumans();
        }],
        ['key' => 'actions', 'label' => 'Actions', 'sortable' => false, 'render' => function($value, $row) {
            return view('components.complaint-actions', ['complaint' => $row]);
        }]
    ]"
    sortable
    selectable
    class="admin-complaints-table"
/>
```

This provides a fully functional, accessible table component that integrates seamlessly with the existing Laravel application while providing modern UI/UX patterns.