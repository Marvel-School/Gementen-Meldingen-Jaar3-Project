# CSS Architecture Guide

## Overview
This document defines the CSS architecture for the Gementen Meldingen application. Following this guide ensures consistency, maintainability, and prevents CSS conflicts.

## Core Principles

### 1. **Single Source of Truth**
All colors and design tokens are defined in `resources/css/themes.css` as CSS variables.

### 2. **No !important Rules**
Never use `!important`. Instead, use proper CSS specificity and cascade.

### 3. **CSS Variables Over Hard-coded Values**
Always use CSS variables instead of hard-coded colors.

### 4. **Component-Based Styling**
Use Tailwind utility classes and custom components, not inline styles.

### 5. **Proper Load Order**
CSS files load in specific order to prevent conflicts.

---

## File Structure

```
resources/css/
├── app.css                    # Main entry point, imports all others
├── themes.css                 # CSS variables (colors, spacing, etc.)
├── components.css             # Reusable component styles
├── admin-high-contrast.css    # Admin-specific overrides (no !important)
├── map.css                    # Map-specific styles
├── map-accessibility.css      # Map accessibility features
└── performance.css            # Performance optimizations
```

### Load Order
1. `themes.css` - CSS variables loaded first
2. `components.css` - Base component styles
3. `map.css` - Map styles
4. `map-accessibility.css` - Map accessibility
5. `performance.css` - Performance optimizations
6. `admin-high-contrast.css` - Admin overrides (loaded via admin layout)

---

## CSS Variables Reference

### Colors

#### Background Colors
```css
--background: 220 13% 9%;        /* Main background */
--foreground: 0 0% 95%;          /* Main text color */
```

#### Card Colors
```css
--card: 220 13% 12%;             /* Card background */
--card-foreground: 0 0% 95%;     /* Card text */
```

#### Primary (Blue)
```css
--primary: 217 91% 60%;          /* #3b82f6 */
--primary-foreground: 0 0% 100%; /* White */
```

#### Semantic Colors
```css
--success: 142 76% 45%;          /* Green #22c55e */
--warning: 38 92% 50%;           /* Orange #f59e0b */
--destructive: 0 84% 60%;        /* Red #dc2626 */
--info: 199 89% 48%;             /* Cyan #06b6d4 */
```

#### UI Elements
```css
--border: 220 13% 25%;           /* Border color */
--input: 220 13% 15%;            /* Input background */
--ring: 217 91% 60%;             /* Focus ring */
--muted: 220 13% 15%;            /* Muted backgrounds */
--muted-foreground: 0 0% 65%;    /* Muted text */
```

---

## Usage Examples

### ✅ CORRECT - Use CSS Variables

```css
/* In component CSS files */
.my-component {
  background: hsl(var(--card));
  color: hsl(var(--card-foreground));
  border: 1px solid hsl(var(--border));
}

.my-button {
  background: hsl(var(--primary));
  color: hsl(var(--primary-foreground));
}

.my-button:hover {
  background: hsl(var(--primary) / 0.9);
}
```

```html
<!-- In Blade templates - Use Tailwind classes -->
<div class="bg-card text-card-foreground border border-border">
  <button class="bg-primary text-primary-foreground">Click Me</button>
</div>
```

### ❌ WRONG - Don't Use Hard-coded Values

```css
/* DON'T DO THIS */
.my-component {
  background: #1e293b !important;  /* Hard-coded + !important */
  color: white !important;
}
```

```html
<!-- DON'T DO THIS -->
<div style="background: white; color: black;">
  <!-- Inline styles override everything -->
</div>
```

---

## Common Patterns

### Pattern 1: Cards
```html
<div class="bg-card text-card-foreground border border-border rounded-lg p-6">
  <h3 class="text-foreground font-semibold">Card Title</h3>
  <p class="text-muted-foreground">Card description</p>
</div>
```

### Pattern 2: Buttons
```html
<!-- Primary button -->
<button class="bg-primary text-primary-foreground hover:bg-primary/90">
  Primary Action
</button>

<!-- Success button -->
<button class="bg-success text-success-foreground hover:bg-success/90">
  Success Action
</button>

<!-- Destructive button -->
<button class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
  Delete
</button>
```

### Pattern 3: Form Inputs
```html
<input 
  type="text" 
  class="bg-input text-foreground border-2 border-border focus:border-ring focus:ring-2 focus:ring-ring/20 rounded-md"
/>
```

### Pattern 4: Status Badges
```html
<!-- Use semantic color variables -->
<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-success/20 text-success border-2 border-success">
  Active
</span>

<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-warning/20 text-warning border-2 border-warning">
  Pending
</span>
```

---

## Admin-Specific Styling

Admin pages use `admin-high-contrast.css` which:
- Applies to elements with `.admin-layout` or `[data-admin-dashboard]`
- Uses the SAME CSS variables from `themes.css`
- NO `!important` rules
- Increases specificity through class nesting instead

### Example:
```css
/* admin-high-contrast.css */
.admin-layout button {
  /* Uses same variables as rest of app */
  color: hsl(var(--foreground));
  font-weight: 500;
}
```

---

## Adding New Styles

### Step 1: Check if CSS Variable Exists
Look in `themes.css` for existing color variables.

### Step 2: Add to Appropriate File
- **Component styles** → `components.css`
- **Page-specific styles** → Add `<style>` in Blade template using CSS variables
- **Admin overrides** → `admin-high-contrast.css`

### Step 3: Use CSS Variables
Never hard-code colors. Always use:
```css
background: hsl(var(--variable-name));
color: hsl(var(--variable-name));
```

### Step 4: Test Across Pages
Verify your styles work on:
- Home page
- User dashboard
- Admin dashboard
- Map page
- Forms

---

## Debugging CSS Issues

### Issue: Style Not Applying

1. **Check specificity** - Use browser DevTools to see which rule wins
2. **Check load order** - Ensure CSS file is imported in `app.css`
3. **Check for typos** - Verify CSS variable names match `themes.css`
4. **Avoid !important** - Remove all `!important` and fix with proper specificity

### Issue: Colors Look Wrong

1. **Verify CSS variable** - Check `themes.css` has correct HSL value
2. **Check syntax** - Must use `hsl(var(--variable-name))`
3. **Check opacity** - Use `/` for alpha: `hsl(var(--primary) / 0.5)`

### Issue: Admin Pages Different from User Pages

1. **Check admin-high-contrast.css** - Should use same CSS variables
2. **Verify no inline styles** - Remove `style=""` attributes
3. **Check for hard-coded colors** - Replace with CSS variables

---

## Migration Checklist

When converting existing code:

- [ ] Replace all hard-coded colors with CSS variables
- [ ] Remove all `!important` declarations
- [ ] Remove inline `style=""` attributes
- [ ] Use Tailwind utility classes where possible
- [ ] Test on all pages (user + admin)
- [ ] Verify responsive behavior
- [ ] Check accessibility (contrast ratios)

---

## Quick Reference

### Most Common Variables
```css
/* Backgrounds */
bg-background          → Main page background
bg-card               → Card background
bg-input              → Form input background

/* Text */
text-foreground       → Main text
text-muted-foreground → Secondary text
text-card-foreground  → Text on cards

/* Borders */
border-border         → Standard border
focus:border-ring     → Focus state border

/* Interactive */
bg-primary            → Primary button
bg-success            → Success state
bg-warning            → Warning state
bg-destructive        → Error/delete state
```

---

## Questions?

If you're unsure about styling:
1. Check this guide first
2. Look at similar components in the codebase
3. Use CSS variables from `themes.css`
4. Never use `!important`
5. Test on multiple pages

---

**Last Updated:** October 25, 2025  
**Maintained By:** Development Team
