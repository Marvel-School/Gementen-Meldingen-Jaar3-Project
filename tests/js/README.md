# Accessibility and Browser Compatibility Tests

This directory contains comprehensive tests for the Gemeente Klachtensysteem to ensure WCAG 2.1 AA compliance, keyboard navigation, screen reader compatibility, and cross-browser functionality.

## Test Structure

```
tests/js/
├── integration/
│   ├── complaint-form.test.js      # Complaint form accessibility tests
│   ├── admin-dashboard.test.js     # Admin interface accessibility tests
│   ├── map-interface.test.js       # Map interface accessibility tests
│   └── browser-compatibility.test.js # Cross-browser compatibility tests
├── setup.js                        # Test setup and global mocks
├── vitest.config.js                # Vitest configuration
├── package.json                    # Test dependencies
└── README.md                       # This file
```

## Requirements Covered

### Task 13.3: Implement accessibility and browser tests

This implementation covers all requirements from the gemeente-klachtensysteem specification:

- **WCAG 2.1 AA compliance** (Requirement 9.6)
- **Keyboard navigation tests** (Requirement 9.8)
- **Screen reader compatibility** (Requirement 9.8)
- **Responsive design validation** (Requirement 9.2, 9.4)
- **Cross-browser compatibility** (Requirements 10.4)

## Test Categories

### 1. Accessibility Tests

#### WCAG 2.1 AA Compliance
- Semantic HTML structure
- Proper heading hierarchy
- Form labels and associations
- ARIA attributes and roles
- Color contrast validation
- Focus management
- Error handling and announcements

#### Keyboard Navigation
- Tab order validation
- Keyboard shortcuts
- Focus indicators
- Skip links functionality
- Modal and dropdown navigation

#### Screen Reader Compatibility
- Alternative text for images
- Live regions for dynamic content
- Proper form announcements
- Navigation landmarks
- Content structure

### 2. Browser Compatibility Tests

#### Modern Browsers
- Chrome/Chromium (latest)
- Firefox (latest)
- Safari (latest)
- Microsoft Edge (latest)

#### Mobile Browsers
- iOS Safari
- Android Chrome
- Mobile-specific features

#### Feature Detection
- Geolocation API
- File API
- Fetch API / XMLHttpRequest fallback
- Local Storage
- CSS Grid and Flexbox
- ES6+ JavaScript features

### 3. Responsive Design Tests

#### Viewport Testing
- Mobile (320px - 768px)
- Tablet (768px - 1024px)
- Desktop (1024px+)

#### Touch Interface
- Touch target sizes (minimum 44x44px)
- Touch gestures
- Mobile navigation patterns

## Installation

1. Navigate to the test directory:
```bash
cd tests/js
```

2. Install dependencies:
```bash
npm install
```

## Running Tests

### All Tests
```bash
npm test
```

### Specific Test Categories
```bash
# Accessibility tests only
npm run test:accessibility

# Browser compatibility tests only
npm run test:browser-compat

# Integration tests only
npm run test:integration
```

### Test Modes
```bash
# Run tests once
npm run test:run

# Run tests with coverage
npm run test:coverage

# Run tests in watch mode
npm run test:watch

# Run tests with UI
npm run test:ui
```

## Test Configuration

### Vitest Configuration
The `vitest.config.js` file configures:
- JSDOM environment for browser simulation
- Coverage thresholds (80% minimum)
- Test file patterns
- Global setup and teardown
- Path aliases for imports

### Global Setup
The `setup.js` file provides:
- Browser API mocks (geolocation, localStorage, etc.)
- Leaflet.js mocks for map testing
- Custom test utilities
- Accessibility testing helpers
- Global cleanup functions

## Writing New Tests

### Test Structure
```javascript
import { describe, test, expect, beforeEach, afterEach, vi } from 'vitest';

describe('Component Name Tests', () => {
  let container;

  beforeEach(() => {
    // Setup test environment
    container = document.createElement('div');
    // Add your HTML structure
    document.body.appendChild(container);
  });

  afterEach(() => {
    // Cleanup
    if (container && container.parentNode) {
      container.parentNode.removeChild(container);
    }
    vi.clearAllMocks();
  });

  describe('Accessibility', () => {
    test('has proper ARIA attributes', () => {
      // Your test implementation
    });
  });
});
```

### Using Test Utilities
```javascript
// Create mock form
const form = global.testUtils.createMockForm({
  naam: { label: 'Naam', type: 'text', required: true },
  email: { label: 'E-mail', type: 'email', required: true }
});

// Simulate user input
global.testUtils.simulateUserInput(input, 'test value');

// Simulate keyboard interaction
global.testUtils.simulateKeyPress(element, 'Enter');

// Wait for async operations
await global.testUtils.waitFor(() => condition);
```

### Custom Matchers
```javascript
// Check if element is accessible
expect(element).toBeAccessible();

// Check color contrast
expect(element).toHaveValidColorContrast();
```

## Coverage Reports

Test coverage reports are generated in the `coverage/` directory:
- `coverage/index.html` - HTML coverage report
- `coverage/coverage-final.json` - JSON coverage data
- `coverage/test-results.html` - Test results report

## Continuous Integration

These tests are designed to run in CI/CD pipelines. The configuration supports:
- GitHub Actions
- GitLab CI
- Jenkins
- Other CI systems with Node.js support

### Example CI Configuration
```yaml
# .github/workflows/accessibility-tests.yml
name: Accessibility Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with:
          node-version: '18'
      - run: cd tests/js && npm install
      - run: cd tests/js && npm run test:coverage
      - uses: actions/upload-artifact@v4
        with:
          name: coverage-report
          path: tests/js/coverage/
```

## Troubleshooting

### Common Issues

1. **JSDOM Environment Issues**
   - Ensure all browser APIs are properly mocked
   - Check that DOM elements are created correctly

2. **Async Test Failures**
   - Use `await` for async operations
   - Increase test timeout if needed
   - Use `waitFor` utility for dynamic content

3. **Mock Issues**
   - Clear mocks between tests with `vi.clearAllMocks()`
   - Reset DOM state in `afterEach`

### Debug Mode
```bash
# Run tests with debug output
DEBUG=* npm test

# Run specific test file
npm test -- complaint-form.test.js
```

## Best Practices

1. **Test Organization**
   - Group related tests in describe blocks
   - Use descriptive test names
   - Keep tests focused and atomic

2. **Accessibility Testing**
   - Test with keyboard only
   - Verify screen reader announcements
   - Check color contrast programmatically
   - Validate ARIA attributes

3. **Browser Compatibility**
   - Test feature detection, not browser detection
   - Provide graceful fallbacks
   - Test on actual devices when possible

4. **Performance**
   - Keep tests fast and focused
   - Mock external dependencies
   - Use appropriate timeouts

## Resources

- [WCAG 2.1 Guidelines](https://www.w3.org/WAI/WCAG21/quickref/)
- [Vitest Documentation](https://vitest.dev/)
- [JSDOM Documentation](https://github.com/jsdom/jsdom)
- [Accessibility Testing Guide](https://web.dev/accessibility-testing/)
- [Browser Compatibility Testing](https://developer.mozilla.org/en-US/docs/Learn/Tools_and_testing/Cross_browser_testing)