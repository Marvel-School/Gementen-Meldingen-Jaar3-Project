# Popover and Sheet Components Usage Guide

This guide demonstrates how to use the newly implemented Popover and Sheet components for map interface interactions.

## Popover Component

### Basic Usage

```blade
<x-ui.popover side="bottom" align="center">
    <x-slot name="trigger">
        <button class="px-4 py-2 bg-primary text-primary-foreground rounded">
            Show Details
        </button>
    </x-slot>
    
    <div class="space-y-2">
        <h3 class="font-semibold">Complaint Details</h3>
        <p class="text-sm text-muted-foreground">
            This is the popover content with complaint information.
        </p>
    </div>
</x-ui.popover>
```

### Advanced Usage with Custom Content

```blade
<x-ui.popover 
    side="top" 
    align="start" 
    :side-offset="8"
    class="complaint-popover"
>
    <x-slot name="trigger">
        <div class="marker-trigger">
            <svg class="w-6 h-6"><!-- marker icon --></svg>
        </div>
    </x-slot>
    
    <div class="w-80 space-y-3">
        <div class="flex items-start justify-between">
            <h3 class="font-semibold text-sm">Klacht #{{ $complaint->id }}</h3>
            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                {{ $complaint->status }}
            </span>
        </div>
        
        <div class="space-y-2 text-sm">
            <p><strong>Categorie:</strong> {{ $complaint->categorie }}</p>
            <p><strong>Beschrijving:</strong> {{ Str::limit($complaint->beschrijving, 100) }}</p>
            <p><strong>Datum:</strong> {{ $complaint->created_at->format('d-m-Y') }}</p>
        </div>
        
        <div class="flex gap-2 pt-2 border-t">
            <button class="flex-1 px-3 py-2 text-xs bg-primary text-primary-foreground rounded">
                Details bekijken
            </button>
        </div>
    </div>
</x-ui.popover>
```

## Sheet Component

### Basic Usage

```blade
<x-ui.sheet 
    side="right" 
    size="lg"
    title="Complaint Details"
    description="View complete information about this complaint"
>
    <div class="space-y-6">
        <div class="space-y-4">
            <div>
                <h4 class="font-medium mb-2">Description</h4>
                <p class="text-sm text-muted-foreground">
                    {{ $complaint->beschrijving }}
                </p>
            </div>
            
            <div>
                <h4 class="font-medium mb-2">Location</h4>
                <p class="text-sm text-muted-foreground">
                    {{ $complaint->adres }}
                </p>
            </div>
        </div>
    </div>
</x-ui.sheet>
```

### Sheet with Trigger Button

```blade
<!-- Trigger Button -->
<button 
    data-sheet-trigger="complaint-detail-sheet"
    class="px-4 py-2 bg-primary text-primary-foreground rounded"
>
    Open Details
</button>

<!-- Sheet Component -->
<x-ui.sheet 
    id="complaint-detail-sheet"
    side="right" 
    size="xl"
    title="Klacht #{{ $complaint->id }}"
    description="Volledige informatie over deze klacht"
>
    <div class="space-y-6">
        <!-- Status Badge -->
        <div class="flex items-center gap-3">
            <span class="px-3 py-1 rounded-full text-sm font-medium text-white bg-red-500">
                {{ $complaint->status }}
            </span>
            <span class="text-sm text-muted-foreground">
                Ingediend op {{ $complaint->created_at->format('d F Y') }}
            </span>
        </div>

        <!-- Content sections -->
        <div class="space-y-4">
            <div>
                <h4 class="font-medium mb-2">Categorie</h4>
                <p class="text-sm text-muted-foreground">{{ $complaint->categorie }}</p>
            </div>

            <div>
                <h4 class="font-medium mb-2">Beschrijving</h4>
                <p class="text-sm leading-relaxed">{{ $complaint->beschrijving }}</p>
            </div>

            @if($complaint->adres)
            <div>
                <h4 class="font-medium mb-2">Locatie</h4>
                <p class="text-sm text-muted-foreground">{{ $complaint->adres }}</p>
            </div>
            @endif

            @if($complaint->fotos->count() > 0)
            <div>
                <h4 class="font-medium mb-3">Foto's</h4>
                <div class="grid grid-cols-2 gap-3">
                    @foreach($complaint->fotos as $foto)
                    <div class="aspect-square rounded-lg overflow-hidden bg-muted">
                        <img 
                            src="{{ $foto->url }}" 
                            alt="Foto van klacht"
                            class="w-full h-full object-cover"
                        />
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex gap-3 pt-4 border-t">
            <button class="flex-1 px-4 py-2 bg-primary text-primary-foreground rounded">
                Bewerken
            </button>
            <button class="px-4 py-2 bg-secondary text-secondary-foreground rounded">
                Status wijzigen
            </button>
        </div>
    </div>
</x-ui.sheet>
```

## Map Integration

### Automatic Integration

The components are automatically integrated with the map when the map loads. The integration provides:

1. **Enhanced Markers**: Clicking on complaint markers shows a popover with basic information
2. **Detailed View**: Clicking "Details bekijken" in the popover opens a sheet with complete information
3. **Keyboard Navigation**: Full keyboard support for accessibility
4. **Screen Reader Support**: Proper ARIA labels and announcements

### Manual Integration

```javascript
// Initialize map popover integration
import { MapPopoverIntegration } from './components/compound/map-popover-integration.js';

const mapInstance = new ComplaintMap('map');
const integration = new MapPopoverIntegration(mapInstance, {
    usePopover: true,
    useSheet: true,
    sheetSide: 'right',
    sheetSize: 'lg'
});

// Show complaint details programmatically
integration.showComplaintDetails(123);
```

### Accessibility Features

The components include comprehensive accessibility features:

- **Keyboard Navigation**: Tab, Enter, Escape, Arrow keys
- **Screen Reader Support**: Proper ARIA labels and live regions
- **Focus Management**: Automatic focus trapping and restoration
- **High Contrast Support**: Adapts to user preferences
- **Reduced Motion**: Respects user motion preferences

### Customization

#### Popover Options

- `side`: 'top' | 'bottom' | 'left' | 'right'
- `align`: 'start' | 'center' | 'end'
- `sideOffset`: Number (default: 4)
- `alignOffset`: Number (default: 0)
- `collisionPadding`: Number (default: 8)

#### Sheet Options

- `side`: 'top' | 'bottom' | 'left' | 'right'
- `size`: 'sm' | 'default' | 'lg' | 'xl' | 'full'
- `modal`: Boolean (default: true)
- `closeOnOverlayClick`: Boolean (default: true)
- `closeOnEscape`: Boolean (default: true)

## Testing

The components include comprehensive unit tests:

```bash
# Run popover tests
npm test tests/js/components/ui/popover.test.js

# Run sheet tests
npm test tests/js/components/ui/sheet.test.js

# Run integration tests
npm test tests/js/components/compound/map-popover-integration.test.js
```

## Browser Support

- Modern browsers with ES6+ support
- Progressive enhancement for older browsers
- Graceful degradation when JavaScript is disabled
- Full accessibility support across all browsers