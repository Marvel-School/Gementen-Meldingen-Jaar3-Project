# Skeleton Component Documentation

## Overview

The Skeleton component provides loading placeholders for content that is being fetched or processed. It includes both Blade components for server-side rendering and JavaScript modules for dynamic skeleton generation.

## Features

- Multiple skeleton variants (text, avatar, card, button, input, table)
- Accessibility compliant with ARIA attributes and screen reader support
- Respects user preferences for reduced motion
- Smooth animations with performance optimizations
- Map-specific skeleton components for loading states
- Dynamic skeleton generation with JavaScript
- Responsive design with mobile-friendly layouts

## Basic Usage

### Blade Components

#### Simple Skeleton
```blade
<x-ui.skeleton />
<x-ui.skeleton variant="text" />
<x-ui.skeleton variant="avatar" width="40px" height="40px" />
```

#### Skeleton Groups
```blade
<!-- Text lines -->
<x-ui.skeleton-group type="text" :count="3" />

<!-- Card skeleton -->
<x-ui.skeleton-group type="card" />

<!-- Table skeleton -->
<x-ui.skeleton-group type="table" :count="5" />

<!-- Form skeleton -->
<x-ui.skeleton-group type="form" :count="3" />
```

#### Map-specific Skeletons
```blade
<!-- Map controls -->
<x-ui.skeleton-group type="map-controls" />

<!-- Map legend -->
<x-ui.skeleton-group type="map-legend" />

<!-- Complaint popup -->
<x-ui.skeleton-group type="complaint-popup" />
```

### JavaScript Usage

#### Basic Skeleton Creation
```javascript
import { Skeleton } from './components/ui/skeleton.js';

// Create a simple skeleton
const skeleton = new Skeleton({
    variant: 'text',
    width: '200px',
    animate: true
});

// Append to container
skeleton.appendTo(document.getElementById('container'));
```

#### Skeleton Generator
```javascript
import { SkeletonGenerator } from './components/ui/skeleton.js';

// Generate text skeletons
const textSkeletons = SkeletonGenerator.text({
    lines: 3,
    lastLineWidth: '75%'
});

// Generate card skeleton
const cardSkeleton = SkeletonGenerator.card({
    showAvatar: true,
    showTitle: true,
    showDescription: true
});

// Generate table skeleton
const tableSkeleton = SkeletonGenerator.table({
    rows: 5,
    columns: 4,
    showHeader: true
});
```

#### Map Loading Manager
```javascript
import { MapLoadingManager } from './components/compound/map-skeleton.js';

const container = document.getElementById('map-container');
const loadingManager = new MapLoadingManager(container);

// Show map loading
loadingManager.showMapLoading({
    height: '400px',
    showControls: true,
    showLegend: true
});

// Show loading overlay
loadingManager.showLoadingOverlay({
    message: 'Loading map data...',
    showSpinner: true
});

// Hide all loading states
loadingManager.hideAll();
```

## Component Props

### Skeleton Blade Component

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | string | 'default' | Skeleton variant (default, text, avatar, card, button, input, table-row, table-cell) |
| `class` | string | '' | Additional CSS classes |
| `width` | string | null | Custom width (e.g., '200px', '50%') |
| `height` | string | null | Custom height (e.g., '40px', '2rem') |
| `rounded` | string | null | Custom border radius (sm, md, lg, full) |
| `animate` | boolean | true | Enable/disable pulse animation |

### Skeleton JavaScript Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `variant` | string | 'default' | Skeleton variant |
| `width` | string | null | Custom width |
| `height` | string | null | Custom height |
| `rounded` | string | null | Custom border radius |
| `animate` | boolean | true | Enable/disable animation |
| `className` | string | '' | Additional CSS classes |
| `count` | number | 1 | Number of skeleton elements to create |

## Variants

### Available Variants

- **default**: Basic rectangular skeleton with rounded corners
- **text**: Text line skeleton with appropriate height
- **avatar**: Circular skeleton for profile pictures
- **card**: Larger rectangular skeleton for card containers
- **button**: Button-shaped skeleton with standard button height
- **input**: Input field skeleton with standard input height
- **table-row**: Table row skeleton with appropriate height
- **table-cell**: Table cell skeleton for individual cells

### Variant Examples

```blade
<!-- Text line -->
<x-ui.skeleton variant="text" />

<!-- Avatar -->
<x-ui.skeleton variant="avatar" width="40px" height="40px" />

<!-- Button -->
<x-ui.skeleton variant="button" width="120px" />

<!-- Input field -->
<x-ui.skeleton variant="input" class="w-full" />
```

## Map Integration

### Map Loading States

The Skeleton component integrates with the existing map functionality to provide loading states:

```javascript
// In your map initialization
class ComplaintMap {
    async initializeMapAsync() {
        // Show skeleton loading
        this.showSkeletonLoading();
        
        try {
            // Initialize map...
            
            // Hide loading when complete
            this.hideSkeletonLoading();
        } catch (error) {
            this.hideSkeletonLoading();
            this.showErrorMessage();
        }
    }
    
    showSkeletonLoading() {
        if (this.loadingManager) {
            this.loadingManager
                .showMapLoading({
                    height: '400px',
                    showControls: true,
                    showLegend: true
                })
                .showLoadingOverlay({
                    message: 'Kaart laden...',
                    showSpinner: true
                });
        }
    }
}
```

### Data Loading States

```javascript
// Show loading when fetching complaint data
batchAddMarkers(complaints) {
    this.showDataLoading();
    
    // Process markers...
    
    // Hide loading when complete
    this.hideDataLoading();
}
```

## Accessibility

### ARIA Attributes

All skeleton components include proper ARIA attributes:

- `role="status"` - Indicates loading status
- `aria-label="Loading..."` - Provides context for screen readers
- Screen reader text with `.sr-only` class

### Reduced Motion Support

The component respects user preferences for reduced motion:

```css
@media (prefers-reduced-motion: reduce) {
    .skeleton,
    .animate-pulse {
        animation: none !important;
    }
    
    .skeleton {
        opacity: 0.6;
    }
}
```

### Keyboard Navigation

Skeleton components are not focusable by default, but can be made interactive if needed:

```javascript
const skeleton = new Skeleton({
    className: 'focus:outline-none focus:ring-2 focus:ring-ring'
});
```

## Performance Considerations

### Optimization Features

- Uses `will-change: opacity` for smooth animations
- `backface-visibility: hidden` prevents rendering issues
- `transform: translateZ(0)` enables hardware acceleration
- Batch processing for multiple skeletons
- RequestAnimationFrame for smooth rendering

### Best Practices

1. **Limit Animation Count**: Avoid too many animated skeletons simultaneously
2. **Use Appropriate Variants**: Choose the right variant for content type
3. **Batch Operations**: Use SkeletonGenerator for multiple skeletons
4. **Clean Up**: Always remove skeletons when content loads

```javascript
// Good: Batch creation
const skeletons = SkeletonGenerator.text({ lines: 5 });

// Good: Clean up when done
skeleton.destroy();

// Good: Use loading manager for complex scenarios
loadingManager.hideAll();
```

## Styling and Theming

### CSS Custom Properties

The skeleton component uses theme variables:

```css
.skeleton {
    background-color: hsl(var(--muted));
}

[data-theme="dark"] .skeleton {
    background-color: hsl(var(--muted) / 0.5);
}
```

### Custom Styling

```blade
<!-- Custom classes -->
<x-ui.skeleton class="bg-blue-100 dark:bg-blue-900" />

<!-- Custom dimensions -->
<x-ui.skeleton width="300px" height="200px" />

<!-- Custom border radius -->
<x-ui.skeleton rounded="xl" />
```

## Testing

### Unit Tests

The component includes comprehensive unit tests:

```bash
npm test -- --run tests/js/components/ui/skeleton.test.js
npm test -- --run tests/js/components/compound/map-skeleton.test.js
```

### Test Coverage

- Basic functionality and variants
- State management and updates
- DOM manipulation and cleanup
- Accessibility features
- Performance characteristics
- Map integration scenarios

## Examples

### Loading Card Content

```blade
<div class="card">
    @if($loading)
        <x-ui.skeleton-group type="card" />
    @else
        <div class="card-header">
            <img src="{{ $user->avatar }}" alt="Avatar">
            <h3>{{ $user->name }}</h3>
        </div>
        <div class="card-content">
            <p>{{ $content }}</p>
        </div>
    @endif
</div>
```

### Dynamic Loading with JavaScript

```javascript
async function loadUserData(userId) {
    const container = document.getElementById('user-container');
    
    // Show skeleton
    const skeleton = SkeletonGenerator.card({
        showAvatar: true,
        showTitle: true,
        showDescription: true
    });
    container.appendChild(skeleton);
    
    try {
        const userData = await fetchUser(userId);
        
        // Remove skeleton and show content
        container.removeChild(skeleton);
        renderUserCard(userData, container);
    } catch (error) {
        container.removeChild(skeleton);
        showErrorMessage(container);
    }
}
```

### Map Loading Integration

```javascript
// Initialize map with skeleton loading
const map = new ComplaintMap('map-container', {
    center: [52.3676, 4.9041],
    zoom: 12
});

// Load complaints with loading states
async function loadComplaints() {
    try {
        const complaints = await ComplaintMap.loadComplaints('api/klachten', map);
        map.addComplaints(complaints);
    } catch (error) {
        console.error('Failed to load complaints:', error);
    }
}
```

## Browser Support

- Modern browsers with CSS Grid and Flexbox support
- Progressive enhancement for older browsers
- Graceful degradation when JavaScript is disabled
- Responsive design for mobile devices

## Migration Guide

### From Custom Loading Indicators

Replace existing loading indicators with skeleton components:

```blade
<!-- Before -->
<div class="loading-spinner">Loading...</div>

<!-- After -->
<x-ui.skeleton-group type="card" />
```

### From Static Placeholders

Replace static placeholders with animated skeletons:

```blade
<!-- Before -->
<div class="placeholder-box"></div>

<!-- After -->
<x-ui.skeleton variant="card" width="300px" height="200px" />
```