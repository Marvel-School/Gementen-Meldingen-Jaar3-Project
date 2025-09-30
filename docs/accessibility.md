# Accessibility Guide for shadcn/ui Components

This document outlines the accessibility features and compliance standards implemented in the shadcn/ui component library for the Gemeente Klachtensysteem.

## Overview

All components in this library are designed to meet WCAG 2.1 AA accessibility standards and provide an inclusive user experience for all users, including those using assistive technologies.

## Accessibility Features

### 1. Keyboard Navigation

All interactive components support full keyboard navigation:

- **Tab/Shift+Tab**: Navigate between focusable elements
- **Enter/Space**: Activate buttons and controls
- **Arrow Keys**: Navigate within component groups (lists, menus, tables)
- **Escape**: Close dialogs, dropdowns, and other overlays
- **Home/End**: Jump to first/last items in lists

### 2. Screen Reader Support

Components provide comprehensive screen reader support through:

- Proper semantic HTML elements
- ARIA labels and descriptions
- Live regions for dynamic content updates
- Screen reader-only text for additional context

### 3. Focus Management

- Visible focus indicators on all interactive elements
- Focus trapping in modal dialogs
- Logical focus order throughout the interface
- Focus restoration when closing overlays

### 4. Color and Contrast

- WCAG AA compliant color contrast ratios (4.5:1 for normal text, 3:1 for large text)
- Information not conveyed by color alone
- Support for high contrast mode

### 5. Touch and Mobile Accessibility

- Minimum 44x44px touch targets
- Appropriate input modes for mobile keyboards
- Responsive design that works across devices

## Component-Specific Accessibility

### Button Component

**Features:**
- Proper `button` role and semantic HTML
- ARIA attributes for state (disabled, pressed, busy)
- Loading state announcements
- Minimum touch target size
- Keyboard activation support

**Usage:**
```javascript
const button = new Button({
    children: 'Submit Form',
    ariaLabel: 'Submit the contact form',
    loading: false,
    disabled: false
});
```

**ARIA Attributes:**
- `aria-label`: Custom accessible name
- `aria-pressed`: For toggle buttons
- `aria-disabled`: Disabled state
- `aria-busy`: Loading state

### Input Component

**Features:**
- Associated labels with `for` attribute
- Error message association via `aria-describedby`
- Required field indicators
- Input mode attributes for mobile keyboards
- Validation state announcements

**Usage:**
```javascript
const input = new Input({
    label: 'Email Address',
    type: 'email',
    required: true,
    description: 'We will never share your email',
    error: null
});
```

**ARIA Attributes:**
- `aria-required`: Required fields
- `aria-invalid`: Validation state
- `aria-describedby`: Help text and error messages
- `aria-label`: Alternative labeling

### Dialog Component

**Features:**
- Modal behavior with focus trapping
- Proper dialog role and ARIA attributes
- Background content made inert
- Escape key to close
- Focus restoration on close

**Usage:**
```javascript
const dialog = new Dialog({
    title: 'Confirm Action',
    description: 'Are you sure you want to delete this item?',
    modal: true,
    closable: true
});
```

**ARIA Attributes:**
- `role="dialog"`
- `aria-modal="true"`
- `aria-labelledby`: Title reference
- `aria-describedby`: Description reference

### Select Component

**Features:**
- Combobox pattern implementation
- Keyboard navigation through options
- Search functionality with live results
- Multi-select support
- Option announcements

**Usage:**
```javascript
const select = new Select(element, {
    multiple: false,
    searchable: true
});
```

**ARIA Attributes:**
- `role="combobox"`
- `aria-expanded`: Dropdown state
- `aria-haspopup="listbox"`
- `aria-controls`: Content reference

### Table Component

**Features:**
- Proper table semantics with headers
- Sortable column announcements
- Row selection with accessible checkboxes
- Keyboard navigation between cells
- Search result announcements

**Usage:**
```javascript
const table = new Table(element, {
    sortable: true,
    selectable: true,
    searchable: true
});
```

**ARIA Attributes:**
- `role="table"`
- `aria-sort`: Column sort state
- `aria-selected`: Row selection state
- `scope="col"`: Column headers

## Accessibility Utilities

### Focus Management

```javascript
import { globalFocusManager } from './lib/accessibility.js';

// Store and restore focus
globalFocusManager.pushFocus(newElement);
globalFocusManager.popFocus();

// Get focusable elements
const focusable = globalFocusManager.getFocusableElements(container);
```

### Screen Reader Announcements

```javascript
import { announceToScreenReader } from './lib/accessibility.js';

// Announce messages
announceToScreenReader('Form submitted successfully');
announceToScreenReader('Error occurred', 'assertive');
```

### ARIA Utilities

```javascript
import { AriaUtils } from './lib/accessibility.js';

// Set multiple ARIA attributes
AriaUtils.setAttributes(element, {
    'aria-label': 'Close dialog',
    'aria-expanded': 'true'
});

// Create relationships
AriaUtils.createDescribedBy(input, helpText);
AriaUtils.createLabelledBy(input, label);
```

## Testing Accessibility

### Automated Testing

Run the accessibility audit tool:

```javascript
import { runAccessibilityAudit } from './lib/accessibility-audit.js';

// Audit entire page
const report = runAccessibilityAudit();

// Audit specific component
const report = runAccessibilityAudit(componentElement);
```

### Manual Testing Checklist

#### Keyboard Navigation
- [ ] All interactive elements are focusable
- [ ] Focus order is logical
- [ ] Focus indicators are visible
- [ ] No keyboard traps exist
- [ ] All functionality available via keyboard

#### Screen Reader Testing
- [ ] Content is announced correctly
- [ ] Headings provide proper structure
- [ ] Form labels are associated
- [ ] Error messages are announced
- [ ] Dynamic content updates are announced

#### Visual Testing
- [ ] Text contrast meets WCAG AA standards
- [ ] Focus indicators are clearly visible
- [ ] Content is readable at 200% zoom
- [ ] Information is not conveyed by color alone

### Testing Tools

**Automated Tools:**
- Built-in accessibility auditor
- axe-core browser extension
- Lighthouse accessibility audit

**Screen Readers:**
- NVDA (Windows)
- JAWS (Windows)
- VoiceOver (macOS/iOS)
- TalkBack (Android)

**Browser Testing:**
- Chrome DevTools Accessibility panel
- Firefox Accessibility Inspector
- Safari Web Inspector

## Common Accessibility Patterns

### Error Handling

```javascript
// Show error with proper ARIA
input.setError('Please enter a valid email address');

// Error is announced via aria-live region
// Input gets aria-invalid="true"
// Error message linked via aria-describedby
```

### Loading States

```javascript
// Button loading state
button.setLoading(true);

// Announces "Button is loading" to screen readers
// Sets aria-busy="true"
// Disables interaction
```

### Dynamic Content

```javascript
// Announce dynamic updates
announceToScreenReader('5 new messages received');

// Use live regions for status updates
AriaUtils.updateLiveRegion('Search completed: 12 results found');
```

## Reduced Motion Support

Components respect the `prefers-reduced-motion` media query:

```javascript
import { ReducedMotion } from './lib/accessibility.js';

if (ReducedMotion.prefersReducedMotion()) {
    // Disable animations
    element.classList.add('no-animation');
} else {
    // Enable animations
    element.classList.add('animate-fade-in');
}
```

## Color Contrast Validation

```javascript
import { ColorContrast } from './lib/accessibility.js';

// Check if colors meet WCAG AA standards
const textColor = [0, 0, 0]; // RGB values
const backgroundColor = [255, 255, 255];
const isLargeText = false;

const meetsAA = ColorContrast.meetsWCAGAA(textColor, backgroundColor, isLargeText);
const ratio = ColorContrast.getContrastRatio(textColor, backgroundColor);
```

## Best Practices

### 1. Always Provide Labels
- Use explicit labels for form controls
- Provide `aria-label` for icon-only buttons
- Use `aria-labelledby` for complex labeling

### 2. Manage Focus Properly
- Set focus to appropriate elements when opening dialogs
- Restore focus when closing overlays
- Ensure focus is visible and logical

### 3. Announce Changes
- Use live regions for dynamic content
- Announce state changes (loading, errors, success)
- Provide feedback for user actions

### 4. Use Semantic HTML
- Choose appropriate HTML elements
- Use headings to structure content
- Implement proper form markup

### 5. Test with Real Users
- Include users with disabilities in testing
- Test with actual assistive technologies
- Validate with automated tools

## Compliance Standards

This component library meets the following accessibility standards:

- **WCAG 2.1 AA**: Web Content Accessibility Guidelines Level AA
- **Section 508**: US Federal accessibility requirements
- **EN 301 549**: European accessibility standard
- **ADA**: Americans with Disabilities Act compliance

## Resources

### Documentation
- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [ARIA Authoring Practices Guide](https://www.w3.org/WAI/ARIA/apg/)
- [WebAIM Accessibility Resources](https://webaim.org/)

### Testing Tools
- [axe DevTools](https://www.deque.com/axe/devtools/)
- [WAVE Web Accessibility Evaluator](https://wave.webaim.org/)
- [Colour Contrast Analyser](https://www.tpgi.com/color-contrast-checker/)

### Screen Readers
- [NVDA Download](https://www.nvaccess.org/download/)
- [JAWS Information](https://www.freedomscientific.com/products/software/jaws/)
- [VoiceOver Guide](https://support.apple.com/guide/voiceover/)

## Support

For accessibility questions or issues:

1. Check this documentation first
2. Run the automated accessibility audit
3. Test with screen readers
4. Consult WCAG guidelines
5. Contact the development team for assistance

Remember: Accessibility is not a feature to be added later—it should be considered from the beginning of the design and development process.