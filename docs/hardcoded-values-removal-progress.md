# Hard-Coded Values Removal Progress

**Date**: January 2025
**Status**: In Progress

## Overview

This document tracks the systematic removal of hard-coded color values across the entire codebase, replacing them with CSS variables from `themes.css` for consistent theming.

## Completed Replacements

### ✅ CSS Files

1. **resources/css/map.css**
   - ✅ `.map-container` box-shadow → `hsl(var(--border) / 0.3)`
   - ✅ `.marker-pin` background → `hsl(var(--destructive))`
   - ✅ `.marker-pin` border → `hsl(var(--background))`
   - ✅ `.marker-pin` box-shadow → `hsl(var(--border) / 0.5)`
   - ✅ `.marker-inner` background → `hsl(var(--background))`
   - ✅ `.complaint-popup .leaflet-popup-content-wrapper` → CSS variables
   - ✅ `.complaint-popup .leaflet-popup-close-button` color → `hsl(var(--muted-foreground))`
   - ✅ `.complaint-popup .leaflet-popup-close-button:hover` → CSS variables
   - ✅ `.complaint-popup-content` → CSS variables
   - ✅ `.popup-header` → CSS variables

2. **resources/css/components.css**
   - ✅ `.shadow-subtle` → `hsl(var(--border) / 0.1)`
   - ✅ `.shadow-soft` → `hsl(var(--border) / 0.3)`
   - ✅ `.shadow-medium` → `hsl(var(--border) / 0.3)`
   - ✅ `.shadow-strong` → `hsl(var(--border) / 0.3)`

3. **resources/css/admin-high-contrast.css**
   - ✅ All !important rules removed
   - ✅ All colors converted to CSS variables (Phase 17)

### ✅ Blade Templates

1. **resources/views/components/ui/navigation-menu.blade.php**
   - ✅ Removed `style="color: #1e3a8a"` from brand (line 47)
   - ✅ Removed `style="color: #1f2937"` from menu items (line 111)

2. **resources/views/admin/kaart.blade.php**
   - ✅ `.map-controls` → CSS variables
   - ✅ `.status-filter` → CSS variables
   - ✅ `.map-stats` → CSS variables
   - ✅ `.stat-item` → CSS variables
   - ✅ `#filter-indicator` → CSS variables
   - ✅ Button overrides → CSS variables

## Remaining Hard-Coded Values

### 🔄 CSS Files (High Priority)

1. **resources/css/map.css** (Remaining ~85 instances)
   - Lines 148-220: Popup content colors (#000000, #ffffff, #003e7e, #1e40af, #f3f4f6, etc.)
   - Lines 260-280: Legend styles (#ffffff, #e5e7eb, #111827, #374151, etc.)
   - Lines 290-420: Status badges and marker colors
   - Lines 450-580: Map cluster styles

2. **resources/css/app.css**
   - Line 12-14: Color gemeente variables (#003E7E, #E84825, #0078C8)
   - Lines 144-163: Box shadows and gradients with rgba()

3. **resources/css/design-tokens.css**
   - Multiple instances of #xxxxxx format colors throughout
   - Surface, text, and interaction color definitions

4. **resources/css/enhanced-design-system.css**
   - Lines 22, 196, 205, 428: Various rgba() and hex colors

5. **resources/css/map-accessibility.css**
   - Lines 38, 81, 151, 162, 294, 312: Box shadows and backgrounds with rgba()

### 🔄 Blade Templates (Medium Priority)

1. **resources/views/klacht/create.blade.php**
   - Line 84: `background: #ef4444`

2. **resources/views/admin/dashboard.blade.php**
   - Line 19: `background: rgba(30, 41, 59, 0.5)`

3. **resources/views/admin/klacht/show.blade.php**
   - Line 79: `background: rgba(0, 0, 0, 0.5)`
   - Line 119: `background: #f9fafb`
   - Line 131: `background: rgba(0, 0, 0, 0.9)`
   - Line 472: Modal overlay with rgba()
   - Line 487: White background with hex colors
   - Lines 490-503: Various hex colors in inline styles

4. **resources/views/examples/select-demo.blade.php**
   - Line 28: `background: #f3f4f6`

### 🔄 Other Files (Low Priority)

- Test coverage CSS files (can be ignored - auto-generated)

## CSS Variable Mapping Guide

Use these CSS variables for consistent theming:

| Hard-Coded Value Type | CSS Variable | Example |
|----------------------|--------------|---------|
| **Backgrounds** |
| White backgrounds | `hsl(var(--card))` or `hsl(var(--background))` | `background: hsl(var(--card));` |
| Dark backgrounds | `hsl(var(--background))` | `background: hsl(var(--background));` |
| Muted backgrounds | `hsl(var(--muted))` | `background: hsl(var(--muted));` |
| **Text Colors** |
| Primary text | `hsl(var(--foreground))` | `color: hsl(var(--foreground));` |
| Secondary text | `hsl(var(--muted-foreground))` | `color: hsl(var(--muted-foreground));` |
| Primary brand | `hsl(var(--primary))` | `color: hsl(var(--primary));` |
| **Interactive Elements** |
| Primary blue (#003E7E) | `hsl(var(--primary))` | `background: hsl(var(--primary));` |
| Destructive red | `hsl(var(--destructive))` | `background: hsl(var(--destructive));` |
| Success green | `hsl(var(--success))` | `background: hsl(var(--success));` |
| Warning orange | `hsl(var(--warning))` | `background: hsl(var(--warning));` |
| **Borders & Shadows** |
| Border colors | `hsl(var(--border))` | `border: 1px solid hsl(var(--border));` |
| Box shadows | `hsl(var(--border) / 0.3)` | `box-shadow: 0 4px 6px hsl(var(--border) / 0.3);` |
| Focus rings | `hsl(var(--ring))` | `ring: hsl(var(--ring));` |

## Common rgba() to CSS Variable Conversions

| rgba() Value | Purpose | CSS Variable |
|-------------|---------|--------------|
| `rgba(0, 0, 0, 0.1)` | Light shadow | `hsl(var(--border) / 0.1)` |
| `rgba(0, 0, 0, 0.3)` | Medium shadow | `hsl(var(--border) / 0.3)` |
| `rgba(0, 0, 0, 0.5)` | Dark overlay | `hsl(var(--foreground) / 0.5)` |
| `rgba(255, 255, 255, 0.9)` | Light overlay | `hsl(var(--background) / 0.9)` |
| `rgba(30, 58, 138, 0.2)` | Primary tint | `hsl(var(--primary) / 0.2)` |
| `rgba(59, 130, 246, 0.4)` | Primary hover | `hsl(var(--primary) / 0.4)` |

## Next Steps

### Phase 1: Map.css Completion (Priority: HIGH)
- [ ] Replace all popup content colors
- [ ] Update legend styles
- [ ] Convert status badge colors
- [ ] Update map cluster styles

### Phase 2: Core CSS Files (Priority: HIGH)
- [ ] Convert app.css gemeente brand colors to CSS variables
- [ ] Update design-tokens.css completely
- [ ] Clean up enhanced-design-system.css

### Phase 3: Blade Templates (Priority: MEDIUM)
- [ ] Update klacht/create.blade.php
- [ ] Fix admin/dashboard.blade.php
- [ ] Clean up admin/klacht/show.blade.php

### Phase 4: Documentation & Validation (Priority: MEDIUM)
- [ ] Update CSS architecture guide with examples
- [ ] Create migration guide for developers
- [ ] Run comprehensive visual regression tests

## Benefits Achieved So Far

1. ✅ Reduced CSS conflicts from !important rules
2. ✅ Improved maintainability with single source of truth
3. ✅ Better dark mode consistency
4. ✅ Easier theme customization
5. ✅ Reduced CSS file size overhead

## Notes

- All changes maintain backward compatibility with existing functionality
- Dark mode works consistently across converted components
- Build process validates CSS successfully (161.62 kB)
- No !important rules needed for converted components
