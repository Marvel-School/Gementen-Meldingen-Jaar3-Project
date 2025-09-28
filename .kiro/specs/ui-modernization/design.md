# Design Document

## Overview

This design outlines the integration of shadcn/ui components into the existing Laravel-based Gemeente Klachtensysteem. The system currently uses Tailwind CSS with custom styling and will be enhanced with shadcn/ui components to provide a more modern, accessible, and consistent user interface. The design maintains all existing functionality while improving the visual design and user experience.

## Architecture

### Technology Stack Integration

The current stack includes:
- **Backend**: Laravel 12 with PHP 8.2+
- **Frontend**: Blade templates with Tailwind CSS 4.0
- **Build Tool**: Vite with Laravel Vite Plugin
- **JavaScript**: Vanilla JS with modular imports
- **Maps**: Leaflet.js with OpenStreetMap

The shadcn/ui integration will add:
- **Component Library**: shadcn/ui components
- **Dependencies**: Radix UI primitives, class-variance-authority, clsx, tailwind-merge
- **Icons**: Lucide React (adapted for vanilla JS usage)
- **TypeScript**: Optional TypeScript support for component props

### File Structure

```
resources/
├── css/
│   ├── app.css (existing - will be enhanced)
│   ├── components.css (new - shadcn/ui component styles)
│   └── themes.css (new - theme variables)
├── js/
│   ├── components/ (new directory)
│   │   ├── ui/ (shadcn/ui components adapted for Laravel)
│   │   │   ├── button.js
│   │   │   ├── input.js
│   │   │   ├── card.js
│   │   │   ├── dialog.js
│   │   │   ├── table.js
│   │   │   ├── select.js
│   │   │   ├── alert.js
│   │   │   ├── navigation-menu.js
│   │   │   ├── sheet.js
│   │   │   ├── popover.js
│   │   │   ├── skeleton.js
│   │   │   └── theme-provider.js
│   │   └── compound/ (custom compound components)
│   │       ├── complaint-form.js
│   │       ├── admin-dashboard.js
│   │       └── map-interface.js
│   └── lib/
│       ├── utils.js (utility functions)
│       └── cn.js (className utility)
├── views/
│   ├── components/ (new directory for Blade components)
│   │   ├── ui/ (Blade wrappers for shadcn/ui)
│   │   │   ├── button.blade.php
│   │   │   ├── input.blade.php
│   │   │   ├── card.blade.php
│   │   │   ├── dialog.blade.php
│   │   │   ├── table.blade.php
│   │   │   ├── select.blade.php
│   │   │   ├── alert.blade.php
│   │   │   ├── navigation-menu.blade.php
│   │   │   ├── sheet.blade.php
│   │   │   ├── popover.blade.php
│   │   │   └── skeleton.blade.php
│   │   └── compound/
│   │       ├── complaint-card.blade.php
│   │       ├── stats-grid.blade.php
│   │       └── map-controls.blade.php
│   └── (existing structure remains)
```

## Components and Interfaces

### Core UI Components

#### 1. Button Component
- **Purpose**: Standardized button styling with variants
- **Variants**: default, destructive, outline, secondary, ghost, link
- **Sizes**: default, sm, lg, icon
- **States**: default, hover, focus, disabled, loading
- **Integration**: Replace existing button classes in Blade templates

#### 2. Input Component
- **Purpose**: Form input fields with consistent styling
- **Types**: text, email, password, number, tel
- **States**: default, focus, error, disabled
- **Features**: Built-in validation styling, accessibility attributes
- **Integration**: Replace form inputs in complaint forms and admin interfaces

#### 3. Card Component
- **Purpose**: Content containers with consistent spacing and styling
- **Variants**: default, elevated, outlined
- **Sections**: header, content, footer
- **Usage**: Complaint displays, dashboard statistics, information panels

#### 4. Table Component
- **Purpose**: Data display with sorting and filtering capabilities
- **Features**: Responsive design, sortable columns, row selection
- **Components**: Table, TableHeader, TableBody, TableRow, TableCell
- **Integration**: Admin complaint management, statistics tables

#### 5. Dialog Component
- **Purpose**: Modal dialogs for confirmations and detailed views
- **Types**: alert, confirmation, form, content
- **Features**: Keyboard navigation, focus management, backdrop click handling
- **Usage**: Complaint details, confirmations, admin actions

#### 6. Select Component
- **Purpose**: Dropdown selections with search and multi-select capabilities
- **Features**: Keyboard navigation, search filtering, custom options
- **Usage**: Category selection, status filters, admin controls

#### 7. Alert Component
- **Purpose**: Status messages and notifications
- **Variants**: default, destructive, warning, success
- **Features**: Dismissible, auto-hide, accessibility announcements
- **Integration**: Replace existing flash message styling

#### 8. Navigation Menu Component
- **Purpose**: Consistent navigation across the application
- **Features**: Responsive design, keyboard navigation, active states
- **Usage**: Main navigation, admin sidebar, mobile menu

### Compound Components

#### 1. Complaint Form Component
- **Purpose**: Complete form for submitting complaints
- **Features**: Multi-step form, file upload, location selection, validation
- **Components**: Uses Input, Select, Button, Card, Alert components
- **Integration**: Replaces existing complaint form with enhanced UX

#### 2. Admin Dashboard Component
- **Purpose**: Statistics and overview for administrators
- **Features**: Real-time data, interactive charts, quick actions
- **Components**: Uses Card, Table, Button, Dialog components
- **Integration**: Enhances existing admin dashboard

#### 3. Map Interface Component
- **Purpose**: Interactive map with complaint markers and controls
- **Features**: Marker clustering, filter controls, popup details
- **Components**: Uses Popover, Sheet, Select, Button components
- **Integration**: Enhances existing Leaflet.js implementation

## Data Models

### Component Props Interface

```typescript
// Button Component Props
interface ButtonProps {
  variant?: 'default' | 'destructive' | 'outline' | 'secondary' | 'ghost' | 'link'
  size?: 'default' | 'sm' | 'lg' | 'icon'
  disabled?: boolean
  loading?: boolean
  type?: 'button' | 'submit' | 'reset'
  onClick?: () => void
  children: string | HTMLElement
}

// Input Component Props
interface InputProps {
  type?: 'text' | 'email' | 'password' | 'number' | 'tel'
  placeholder?: string
  value?: string
  disabled?: boolean
  required?: boolean
  error?: string
  label?: string
  description?: string
  onChange?: (value: string) => void
}

// Card Component Props
interface CardProps {
  variant?: 'default' | 'elevated' | 'outlined'
  className?: string
  children: HTMLElement
}

// Table Component Props
interface TableProps {
  data: Array<Record<string, any>>
  columns: Array<{
    key: string
    label: string
    sortable?: boolean
    render?: (value: any, row: any) => string | HTMLElement
  }>
  sortable?: boolean
  selectable?: boolean
  onRowSelect?: (selectedRows: any[]) => void
  onSort?: (column: string, direction: 'asc' | 'desc') => void
}
```

### Theme Configuration

```css
/* CSS Custom Properties for theming */
:root {
  /* Existing gemeente colors */
  --color-gemeente-blauw: #003E7E;
  
  /* shadcn/ui theme variables */
  --background: 0 0% 100%;
  --foreground: 222.2 84% 4.9%;
  --card: 0 0% 100%;
  --card-foreground: 222.2 84% 4.9%;
  --popover: 0 0% 100%;
  --popover-foreground: 222.2 84% 4.9%;
  --primary: 210 100% 25%; /* gemeente-blauw */
  --primary-foreground: 210 40% 98%;
  --secondary: 210 40% 96%;
  --secondary-foreground: 222.2 84% 4.9%;
  --muted: 210 40% 96%;
  --muted-foreground: 215.4 16.3% 46.9%;
  --accent: 210 40% 96%;
  --accent-foreground: 222.2 84% 4.9%;
  --destructive: 0 84.2% 60.2%;
  --destructive-foreground: 210 40% 98%;
  --border: 214.3 31.8% 91.4%;
  --input: 214.3 31.8% 91.4%;
  --ring: 210 100% 25%; /* gemeente-blauw */
  --radius: 0.5rem;
}

[data-theme="dark"] {
  --background: 222.2 84% 4.9%;
  --foreground: 210 40% 98%;
  --card: 222.2 84% 4.9%;
  --card-foreground: 210 40% 98%;
  --popover: 222.2 84% 4.9%;
  --popover-foreground: 210 40% 98%;
  --primary: 210 40% 98%;
  --primary-foreground: 222.2 84% 4.9%;
  --secondary: 217.2 32.6% 17.5%;
  --secondary-foreground: 210 40% 98%;
  --muted: 217.2 32.6% 17.5%;
  --muted-foreground: 215 20.2% 65.1%;
  --accent: 217.2 32.6% 17.5%;
  --accent-foreground: 210 40% 98%;
  --destructive: 0 62.8% 30.6%;
  --destructive-foreground: 210 40% 98%;
  --border: 217.2 32.6% 17.5%;
  --input: 217.2 32.6% 17.5%;
  --ring: 212.7 26.8% 83.9%;
}
```

## Error Handling

### Component Error States

1. **Form Validation Errors**
   - Input components display error states with red borders and error messages
   - Alert components show form-level validation errors
   - Error messages are accessible via ARIA attributes

2. **Loading States**
   - Skeleton components show during data loading
   - Button components display loading spinners
   - Table components show loading overlays

3. **Network Errors**
   - Alert components display connection errors
   - Retry mechanisms with exponential backoff
   - Graceful degradation for offline scenarios

4. **Component Fallbacks**
   - Progressive enhancement ensures functionality without JavaScript
   - CSS-only fallbacks for critical components
   - Server-side rendering maintains accessibility

### Error Recovery Patterns

```javascript
// Example error boundary for component initialization
class ComponentErrorBoundary {
  constructor(componentName) {
    this.componentName = componentName;
    this.retryCount = 0;
    this.maxRetries = 3;
  }

  async initializeComponent(initFunction) {
    try {
      await initFunction();
    } catch (error) {
      console.error(`Error initializing ${this.componentName}:`, error);
      
      if (this.retryCount < this.maxRetries) {
        this.retryCount++;
        setTimeout(() => this.initializeComponent(initFunction), 1000 * this.retryCount);
      } else {
        this.fallbackToBasicFunctionality();
      }
    }
  }

  fallbackToBasicFunctionality() {
    // Ensure basic functionality works without enhanced components
    console.warn(`${this.componentName} falling back to basic functionality`);
  }
}
```

## Testing Strategy

### Component Testing

1. **Unit Tests**
   - Test individual component functionality
   - Validate prop handling and state management
   - Test accessibility features (ARIA attributes, keyboard navigation)
   - Test responsive behavior

2. **Integration Tests**
   - Test component interactions within forms and layouts
   - Validate data flow between components
   - Test theme switching functionality
   - Test error handling and recovery

3. **Visual Regression Tests**
   - Screenshot comparisons for component styling
   - Cross-browser compatibility testing
   - Mobile responsiveness validation
   - Theme consistency checks

4. **Accessibility Tests**
   - Screen reader compatibility
   - Keyboard navigation testing
   - Color contrast validation
   - Focus management testing

### Testing Tools and Framework

```javascript
// Example test structure for Button component
describe('Button Component', () => {
  test('renders with correct variant classes', () => {
    const button = new Button({ variant: 'destructive' });
    expect(button.element.classList.contains('bg-destructive')).toBe(true);
  });

  test('handles click events', () => {
    const mockClick = jest.fn();
    const button = new Button({ onClick: mockClick });
    button.element.click();
    expect(mockClick).toHaveBeenCalled();
  });

  test('shows loading state', () => {
    const button = new Button({ loading: true });
    expect(button.element.querySelector('.animate-spin')).toBeTruthy();
    expect(button.element.disabled).toBe(true);
  });

  test('is accessible', () => {
    const button = new Button({ children: 'Submit' });
    expect(button.element.getAttribute('role')).toBe('button');
    expect(button.element.textContent).toBe('Submit');
  });
});
```

### Performance Testing

1. **Bundle Size Analysis**
   - Monitor JavaScript bundle size impact
   - Analyze CSS size changes
   - Test lazy loading effectiveness

2. **Runtime Performance**
   - Component initialization time
   - Rendering performance metrics
   - Memory usage monitoring

3. **User Experience Metrics**
   - First Contentful Paint (FCP)
   - Largest Contentful Paint (LCP)
   - Cumulative Layout Shift (CLS)
   - First Input Delay (FID)

## Migration Strategy

### Phase 1: Foundation Setup
- Install shadcn/ui dependencies
- Configure components.json
- Set up build process integration
- Create utility functions and theme configuration

### Phase 2: Core Components
- Implement Button, Input, Card, Alert components
- Update existing forms to use new components
- Migrate flash messages to Alert components

### Phase 3: Complex Components
- Implement Table, Dialog, Select components
- Migrate admin interfaces
- Add navigation enhancements

### Phase 4: Advanced Features
- Implement theme switching
- Add compound components
- Enhance map interface integration

### Phase 5: Optimization and Testing
- Performance optimization
- Comprehensive testing
- Documentation and training