/**
 * Accessibility audit utilities for shadcn/ui components
 * Provides automated accessibility testing and reporting
 */

import { ColorContrast, AriaUtils } from './accessibility.js';

/**
 * Accessibility audit class for automated testing
 */
export class AccessibilityAuditor {
    constructor() {
        this.issues = [];
        this.warnings = [];
        this.passes = [];
    }

    /**
     * Run complete accessibility audit
     */
    audit(container = document.body) {
        this.issues = [];
        this.warnings = [];
        this.passes = [];

        this.auditImages(container);
        this.auditButtons(container);
        this.auditInputs(container);
        this.auditHeadings(container);
        this.auditLinks(container);
        this.auditColorContrast(container);
        this.auditKeyboardNavigation(container);
        this.auditAriaAttributes(container);
        this.auditLandmarks(container);
        this.auditTouchTargets(container);

        return this.generateReport();
    }

    /**
     * Audit images for alt text
     */
    auditImages(container) {
        const images = container.querySelectorAll('img');
        
        images.forEach(img => {
            const alt = img.getAttribute('alt');
            const ariaLabel = img.getAttribute('aria-label');
            const ariaLabelledBy = img.getAttribute('aria-labelledby');
            const role = img.getAttribute('role');

            if (role === 'presentation' || role === 'none') {
                if (alt && alt.trim() !== '') {
                    this.addIssue('Image with presentation role should have empty alt text', img);
                } else {
                    this.addPass('Decorative image properly marked', img);
                }
            } else if (!alt && !ariaLabel && !ariaLabelledBy) {
                this.addIssue('Image missing alt text or aria-label', img);
            } else if (alt === '') {
                this.addWarning('Image has empty alt text - ensure it is decorative', img);
            } else {
                this.addPass('Image has appropriate alt text', img);
            }
        });
    }

    /**
     * Audit buttons for accessibility
     */
    auditButtons(container) {
        const buttons = container.querySelectorAll('button, [role="button"]');
        
        buttons.forEach(button => {
            // Check for accessible name
            const accessibleName = this.getAccessibleName(button);
            if (!accessibleName) {
                this.addIssue('Button missing accessible name', button);
            } else {
                this.addPass('Button has accessible name', button);
            }

            // Check touch target size
            const rect = button.getBoundingClientRect();
            if (rect.width < 44 || rect.height < 44) {
                this.addWarning('Button touch target smaller than 44x44px', button);
            } else {
                this.addPass('Button meets minimum touch target size', button);
            }

            // Check disabled state
            if (button.disabled || button.getAttribute('aria-disabled') === 'true') {
                if (button.tabIndex !== -1) {
                    this.addWarning('Disabled button should not be focusable', button);
                }
            }

            // Check for loading state
            if (button.getAttribute('aria-busy') === 'true') {
                const loadingText = button.querySelector('.sr-only');
                if (!loadingText) {
                    this.addWarning('Loading button should have screen reader text', button);
                }
            }
        });
    }

    /**
     * Audit form inputs
     */
    auditInputs(container) {
        const inputs = container.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            // Check for labels
            const label = this.getAssociatedLabel(input);
            const ariaLabel = input.getAttribute('aria-label');
            const ariaLabelledBy = input.getAttribute('aria-labelledby');

            if (!label && !ariaLabel && !ariaLabelledBy) {
                this.addIssue('Form input missing label', input);
            } else {
                this.addPass('Form input has proper labeling', input);
            }

            // Check required fields
            if (input.required || input.getAttribute('aria-required') === 'true') {
                const requiredIndicator = this.findRequiredIndicator(input);
                if (!requiredIndicator) {
                    this.addWarning('Required field should have visual indicator', input);
                }
            }

            // Check error states
            if (input.getAttribute('aria-invalid') === 'true') {
                const errorMessage = this.getErrorMessage(input);
                if (!errorMessage) {
                    this.addIssue('Invalid input missing error message', input);
                }
            }

            // Check input types
            if (input.type === 'email' && !input.getAttribute('inputmode')) {
                this.addWarning('Email input should have inputmode="email"', input);
            }
            if (input.type === 'tel' && !input.getAttribute('inputmode')) {
                this.addWarning('Tel input should have inputmode="tel"', input);
            }
        });
    }

    /**
     * Audit heading structure
     */
    auditHeadings(container) {
        const headings = container.querySelectorAll('h1, h2, h3, h4, h5, h6, [role="heading"]');
        let previousLevel = 0;
        let hasH1 = false;

        headings.forEach(heading => {
            const level = this.getHeadingLevel(heading);
            
            if (level === 1) {
                hasH1 = true;
            }

            if (previousLevel > 0 && level > previousLevel + 1) {
                this.addWarning(`Heading level skipped from h${previousLevel} to h${level}`, heading);
            }

            if (!heading.textContent.trim()) {
                this.addIssue('Empty heading found', heading);
            }

            previousLevel = level;
        });

        if (headings.length > 0 && !hasH1) {
            this.addWarning('Page should have an h1 heading');
        }
    }

    /**
     * Audit links
     */
    auditLinks(container) {
        const links = container.querySelectorAll('a, [role="link"]');
        
        links.forEach(link => {
            const accessibleName = this.getAccessibleName(link);
            
            if (!accessibleName) {
                this.addIssue('Link missing accessible name', link);
            } else if (this.isGenericLinkText(accessibleName)) {
                this.addWarning('Link has generic text that may not be descriptive', link);
            } else {
                this.addPass('Link has descriptive text', link);
            }

            // Check for href
            if (link.tagName === 'A' && !link.getAttribute('href')) {
                this.addWarning('Link missing href attribute', link);
            }

            // Check for target="_blank"
            if (link.target === '_blank') {
                const hasWarning = link.textContent.includes('opens in new') || 
                                 link.getAttribute('aria-label')?.includes('opens in new') ||
                                 link.querySelector('[aria-label*="opens in new"]');
                
                if (!hasWarning) {
                    this.addWarning('Link opening in new window should indicate this to users', link);
                }
            }
        });
    }

    /**
     * Audit color contrast
     */
    auditColorContrast(container) {
        const textElements = container.querySelectorAll('p, span, div, button, a, label, h1, h2, h3, h4, h5, h6');
        
        textElements.forEach(element => {
            if (!element.textContent.trim()) return;

            const styles = window.getComputedStyle(element);
            const fontSize = parseFloat(styles.fontSize);
            const fontWeight = styles.fontWeight;
            
            // Determine if text is large (18pt+ or 14pt+ bold)
            const isLargeText = fontSize >= 18 || (fontSize >= 14 && (fontWeight === 'bold' || parseInt(fontWeight) >= 700));
            
            try {
                const textColor = this.parseColor(styles.color);
                const backgroundColor = this.getBackgroundColor(element);
                
                if (textColor && backgroundColor) {
                    const ratio = ColorContrast.getContrastRatio(textColor, backgroundColor);
                    const meetsAA = ColorContrast.meetsWCAGAA(textColor, backgroundColor, isLargeText);
                    
                    if (!meetsAA) {
                        this.addIssue(`Text contrast ratio ${ratio.toFixed(2)}:1 does not meet WCAG AA standards`, element);
                    } else {
                        this.addPass(`Text contrast ratio ${ratio.toFixed(2)}:1 meets WCAG AA standards`, element);
                    }
                }
            } catch (error) {
                // Skip elements where color parsing fails
            }
        });
    }

    /**
     * Audit keyboard navigation
     */
    auditKeyboardNavigation(container) {
        const interactiveElements = container.querySelectorAll(
            'button, a, input, select, textarea, [tabindex], [role="button"], [role="link"], [role="menuitem"]'
        );
        
        interactiveElements.forEach(element => {
            const tabIndex = element.tabIndex;
            
            // Check for positive tabindex (anti-pattern)
            if (tabIndex > 0) {
                this.addWarning('Positive tabindex values should be avoided', element);
            }

            // Check if focusable elements are visible
            const styles = window.getComputedStyle(element);
            if (styles.display === 'none' || styles.visibility === 'hidden') {
                if (tabIndex !== -1) {
                    this.addWarning('Hidden element should not be focusable', element);
                }
            }

            // Check for focus indicators
            if (!this.hasFocusIndicator(element)) {
                this.addWarning('Interactive element may lack visible focus indicator', element);
            }
        });
    }

    /**
     * Audit ARIA attributes
     */
    auditAriaAttributes(container) {
        const elementsWithAria = container.querySelectorAll('[aria-labelledby], [aria-describedby]');
        
        elementsWithAria.forEach(element => {
            // Check aria-labelledby references
            const labelledBy = element.getAttribute('aria-labelledby');
            if (labelledBy) {
                const ids = labelledBy.split(' ');
                ids.forEach(id => {
                    if (!document.getElementById(id)) {
                        this.addIssue(`aria-labelledby references non-existent ID: ${id}`, element);
                    }
                });
            }

            // Check aria-describedby references
            const describedBy = element.getAttribute('aria-describedby');
            if (describedBy) {
                const ids = describedBy.split(' ');
                ids.forEach(id => {
                    if (!document.getElementById(id)) {
                        this.addIssue(`aria-describedby references non-existent ID: ${id}`, element);
                    }
                });
            }
        });

        // Check for invalid ARIA attributes
        const allElements = container.querySelectorAll('*');
        allElements.forEach(element => {
            Array.from(element.attributes).forEach(attr => {
                if (attr.name.startsWith('aria-')) {
                    if (!this.isValidAriaAttribute(attr.name)) {
                        this.addWarning(`Invalid ARIA attribute: ${attr.name}`, element);
                    }
                }
            });
        });
    }

    /**
     * Audit landmarks and page structure
     */
    auditLandmarks(container) {
        const landmarks = container.querySelectorAll('main, nav, aside, header, footer, [role="main"], [role="navigation"], [role="complementary"], [role="banner"], [role="contentinfo"]');
        
        const mainElements = container.querySelectorAll('main, [role="main"]');
        if (mainElements.length === 0) {
            this.addWarning('Page should have a main landmark');
        } else if (mainElements.length > 1) {
            this.addWarning('Page should have only one main landmark');
        }

        // Check for landmark labels when multiple of same type
        const landmarkTypes = {};
        landmarks.forEach(landmark => {
            const role = landmark.getAttribute('role') || landmark.tagName.toLowerCase();
            landmarkTypes[role] = (landmarkTypes[role] || 0) + 1;
        });

        Object.entries(landmarkTypes).forEach(([type, count]) => {
            if (count > 1) {
                const elements = container.querySelectorAll(`${type}, [role="${type}"]`);
                elements.forEach(element => {
                    const label = element.getAttribute('aria-label') || element.getAttribute('aria-labelledby');
                    if (!label) {
                        this.addWarning(`Multiple ${type} landmarks should have unique labels`, element);
                    }
                });
            }
        });
    }

    /**
     * Audit touch target sizes
     */
    auditTouchTargets(container) {
        const interactiveElements = container.querySelectorAll('button, a, input[type="button"], input[type="submit"], [role="button"]');
        
        interactiveElements.forEach(element => {
            const rect = element.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                if (rect.width < 44 || rect.height < 44) {
                    this.addWarning(`Touch target ${rect.width}x${rect.height}px is smaller than recommended 44x44px`, element);
                }
            }
        });
    }

    /**
     * Helper methods
     */
    getAccessibleName(element) {
        const ariaLabel = element.getAttribute('aria-label');
        if (ariaLabel) return ariaLabel.trim();

        const ariaLabelledBy = element.getAttribute('aria-labelledby');
        if (ariaLabelledBy) {
            const labelElement = document.getElementById(ariaLabelledBy);
            if (labelElement) return labelElement.textContent.trim();
        }

        const textContent = element.textContent.trim();
        if (textContent) return textContent;

        // For images, check alt text
        if (element.tagName === 'IMG') {
            return element.getAttribute('alt') || '';
        }

        return '';
    }

    getAssociatedLabel(input) {
        // Check for explicit label
        const id = input.id;
        if (id) {
            const label = document.querySelector(`label[for="${id}"]`);
            if (label) return label;
        }

        // Check for implicit label (input inside label)
        const parentLabel = input.closest('label');
        return parentLabel;
    }

    findRequiredIndicator(input) {
        const label = this.getAssociatedLabel(input);
        if (label) {
            return label.querySelector('*[aria-label="required"], .required, [title*="required"]');
        }
        return null;
    }

    getErrorMessage(input) {
        const describedBy = input.getAttribute('aria-describedby');
        if (describedBy) {
            const ids = describedBy.split(' ');
            for (const id of ids) {
                const element = document.getElementById(id);
                if (element && element.getAttribute('role') === 'alert') {
                    return element;
                }
            }
        }
        return null;
    }

    getHeadingLevel(heading) {
        if (heading.tagName.match(/^H[1-6]$/)) {
            return parseInt(heading.tagName.charAt(1));
        }
        
        const ariaLevel = heading.getAttribute('aria-level');
        return ariaLevel ? parseInt(ariaLevel) : 1;
    }

    isGenericLinkText(text) {
        const genericTexts = ['click here', 'read more', 'more', 'link', 'here', 'continue'];
        return genericTexts.includes(text.toLowerCase().trim());
    }

    parseColor(colorString) {
        // Simple RGB parser - production implementation should handle more formats
        const match = colorString.match(/rgb\((\d+),\s*(\d+),\s*(\d+)\)/);
        if (match) {
            return [parseInt(match[1]), parseInt(match[2]), parseInt(match[3])];
        }
        return null;
    }

    getBackgroundColor(element) {
        let current = element;
        while (current && current !== document.body) {
            const styles = window.getComputedStyle(current);
            const bgColor = styles.backgroundColor;
            
            if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                return this.parseColor(bgColor);
            }
            
            current = current.parentElement;
        }
        
        // Default to white background
        return [255, 255, 255];
    }

    hasFocusIndicator(element) {
        // Check if element has focus-visible styles or custom focus styles
        const styles = window.getComputedStyle(element, ':focus');
        return styles.outline !== 'none' || 
               styles.boxShadow !== 'none' || 
               element.classList.contains('focus-visible') ||
               element.hasAttribute('data-focus-visible');
    }

    isValidAriaAttribute(attrName) {
        const validAriaAttributes = [
            'aria-label', 'aria-labelledby', 'aria-describedby', 'aria-hidden',
            'aria-expanded', 'aria-pressed', 'aria-checked', 'aria-selected',
            'aria-disabled', 'aria-readonly', 'aria-required', 'aria-invalid',
            'aria-live', 'aria-atomic', 'aria-busy', 'aria-controls',
            'aria-owns', 'aria-flowto', 'aria-haspopup', 'aria-level',
            'aria-multiline', 'aria-multiselectable', 'aria-orientation',
            'aria-placeholder', 'aria-posinset', 'aria-setsize', 'aria-sort',
            'aria-valuemax', 'aria-valuemin', 'aria-valuenow', 'aria-valuetext'
        ];
        
        return validAriaAttributes.includes(attrName);
    }

    addIssue(message, element = null) {
        this.issues.push({ type: 'error', message, element });
    }

    addWarning(message, element = null) {
        this.warnings.push({ type: 'warning', message, element });
    }

    addPass(message, element = null) {
        this.passes.push({ type: 'pass', message, element });
    }

    generateReport() {
        const total = this.issues.length + this.warnings.length + this.passes.length;
        const score = total > 0 ? Math.round(((this.passes.length) / total) * 100) : 100;

        return {
            score,
            total,
            issues: this.issues,
            warnings: this.warnings,
            passes: this.passes,
            summary: {
                errors: this.issues.length,
                warnings: this.warnings.length,
                passes: this.passes.length
            }
        };
    }
}

/**
 * Run accessibility audit and display results
 */
export function runAccessibilityAudit(container = document.body, options = {}) {
    const auditor = new AccessibilityAuditor();
    const report = auditor.audit(container);
    
    if (options.console !== false) {
        console.group('🔍 Accessibility Audit Results');
        console.log(`Score: ${report.score}% (${report.summary.passes} passes, ${report.summary.warnings} warnings, ${report.summary.errors} errors)`);
        
        if (report.issues.length > 0) {
            console.group('❌ Issues (must fix)');
            report.issues.forEach(issue => {
                console.error(issue.message, issue.element);
            });
            console.groupEnd();
        }
        
        if (report.warnings.length > 0) {
            console.group('⚠️ Warnings (should fix)');
            report.warnings.forEach(warning => {
                console.warn(warning.message, warning.element);
            });
            console.groupEnd();
        }
        
        if (options.showPasses && report.passes.length > 0) {
            console.group('✅ Passes');
            report.passes.forEach(pass => {
                console.log(pass.message, pass.element);
            });
            console.groupEnd();
        }
        
        console.groupEnd();
    }
    
    return report;
}

/**
 * Initialize accessibility monitoring
 */
export function initializeAccessibilityMonitoring(options = {}) {
    const { 
        autoAudit = false, 
        auditInterval = 30000, 
        auditOnMutation = true 
    } = options;
    
    if (autoAudit) {
        // Run initial audit
        setTimeout(() => runAccessibilityAudit(), 1000);
        
        // Run periodic audits
        setInterval(() => runAccessibilityAudit(), auditInterval);
    }
    
    if (auditOnMutation && typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver((mutations) => {
            let shouldAudit = false;
            
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                    shouldAudit = true;
                }
            });
            
            if (shouldAudit) {
                // Debounce audit calls
                clearTimeout(observer.auditTimeout);
                observer.auditTimeout = setTimeout(() => {
                    runAccessibilityAudit();
                }, 1000);
            }
        });
        
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
}

// Export for global access
if (typeof window !== 'undefined') {
    window.runAccessibilityAudit = runAccessibilityAudit;
    window.AccessibilityAuditor = AccessibilityAuditor;
}