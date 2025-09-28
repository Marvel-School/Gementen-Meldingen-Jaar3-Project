/**
 * Performance Monitoring Utility
 * Tracks and reports performance metrics for optimization
 */

class PerformanceMonitor {
    constructor() {
        this.metrics = {};
        this.observers = {};
        this.init();
    }

    init() {
        // Only run in browsers that support the APIs
        if (!window.performance || !window.PerformanceObserver) {
            return;
        }

        this.observePageLoad();
        this.observeResourceLoading();
        this.observeLargestContentfulPaint();
        this.observeFirstInputDelay();
        this.observeCumulativeLayoutShift();
    }

    observePageLoad() {
        // Measure page load performance
        window.addEventListener('load', () => {
            const navigation = performance.getEntriesByType('navigation')[0];
            
            this.metrics.pageLoad = {
                domContentLoaded: navigation.domContentLoadedEventEnd - navigation.domContentLoadedEventStart,
                loadComplete: navigation.loadEventEnd - navigation.loadEventStart,
                totalTime: navigation.loadEventEnd - navigation.fetchStart,
                dnsLookup: navigation.domainLookupEnd - navigation.domainLookupStart,
                tcpConnect: navigation.connectEnd - navigation.connectStart,
                serverResponse: navigation.responseEnd - navigation.requestStart,
                domProcessing: navigation.domComplete - navigation.domLoading
            };

            this.reportMetrics('pageLoad', this.metrics.pageLoad);
        });
    }

    observeResourceLoading() {
        // Monitor resource loading performance
        if (window.PerformanceObserver) {
            const observer = new PerformanceObserver((list) => {
                const entries = list.getEntries();
                
                entries.forEach(entry => {
                    if (entry.initiatorType === 'img') {
                        this.trackImageLoad(entry);
                    } else if (entry.initiatorType === 'script') {
                        this.trackScriptLoad(entry);
                    } else if (entry.initiatorType === 'css') {
                        this.trackStyleLoad(entry);
                    }
                });
            });

            observer.observe({ entryTypes: ['resource'] });
            this.observers.resource = observer;
        }
    }

    observeLargestContentfulPaint() {
        // Monitor Largest Contentful Paint (LCP)
        if (window.PerformanceObserver) {
            const observer = new PerformanceObserver((list) => {
                const entries = list.getEntries();
                const lastEntry = entries[entries.length - 1];
                
                this.metrics.lcp = lastEntry.startTime;
                this.reportMetrics('lcp', this.metrics.lcp);
            });

            observer.observe({ entryTypes: ['largest-contentful-paint'] });
            this.observers.lcp = observer;
        }
    }

    observeFirstInputDelay() {
        // Monitor First Input Delay (FID)
        if (window.PerformanceObserver) {
            const observer = new PerformanceObserver((list) => {
                const entries = list.getEntries();
                
                entries.forEach(entry => {
                    this.metrics.fid = entry.processingStart - entry.startTime;
                    this.reportMetrics('fid', this.metrics.fid);
                });
            });

            observer.observe({ entryTypes: ['first-input'] });
            this.observers.fid = observer;
        }
    }

    observeCumulativeLayoutShift() {
        // Monitor Cumulative Layout Shift (CLS)
        if (window.PerformanceObserver) {
            let clsValue = 0;
            
            const observer = new PerformanceObserver((list) => {
                const entries = list.getEntries();
                
                entries.forEach(entry => {
                    if (!entry.hadRecentInput) {
                        clsValue += entry.value;
                    }
                });
                
                this.metrics.cls = clsValue;
                this.reportMetrics('cls', this.metrics.cls);
            });

            observer.observe({ entryTypes: ['layout-shift'] });
            this.observers.cls = observer;
        }
    }

    trackImageLoad(entry) {
        const loadTime = entry.responseEnd - entry.startTime;
        
        if (!this.metrics.images) {
            this.metrics.images = [];
        }
        
        this.metrics.images.push({
            url: entry.name,
            loadTime: loadTime,
            size: entry.transferSize,
            cached: entry.transferSize === 0
        });

        // Report slow image loads
        if (loadTime > 1000) {
            console.warn(`Slow image load: ${entry.name} took ${loadTime}ms`);
        }
    }

    trackScriptLoad(entry) {
        const loadTime = entry.responseEnd - entry.startTime;
        
        if (!this.metrics.scripts) {
            this.metrics.scripts = [];
        }
        
        this.metrics.scripts.push({
            url: entry.name,
            loadTime: loadTime,
            size: entry.transferSize,
            cached: entry.transferSize === 0
        });

        // Report slow script loads
        if (loadTime > 500) {
            console.warn(`Slow script load: ${entry.name} took ${loadTime}ms`);
        }
    }

    trackStyleLoad(entry) {
        const loadTime = entry.responseEnd - entry.startTime;
        
        if (!this.metrics.styles) {
            this.metrics.styles = [];
        }
        
        this.metrics.styles.push({
            url: entry.name,
            loadTime: loadTime,
            size: entry.transferSize,
            cached: entry.transferSize === 0
        });
    }

    reportMetrics(type, data) {
        // Only report in development or when explicitly enabled
        if (window.location.hostname === 'localhost' || window.DEBUG_PERFORMANCE) {
            console.log(`Performance [${type}]:`, data);
        }

        // Send to analytics service (if configured)
        if (window.gtag && typeof window.gtag === 'function') {
            this.sendToAnalytics(type, data);
        }
    }

    sendToAnalytics(type, data) {
        try {
            switch (type) {
                case 'lcp':
                    window.gtag('event', 'timing_complete', {
                        name: 'largest_contentful_paint',
                        value: Math.round(data)
                    });
                    break;
                    
                case 'fid':
                    window.gtag('event', 'timing_complete', {
                        name: 'first_input_delay',
                        value: Math.round(data)
                    });
                    break;
                    
                case 'cls':
                    window.gtag('event', 'timing_complete', {
                        name: 'cumulative_layout_shift',
                        value: Math.round(data * 1000)
                    });
                    break;
            }
        } catch (error) {
            console.error('Failed to send analytics:', error);
        }
    }

    // Method to get current metrics
    getMetrics() {
        return { ...this.metrics };
    }

    // Method to get performance summary
    getSummary() {
        const summary = {
            pageLoadTime: this.metrics.pageLoad?.totalTime || 0,
            lcp: this.metrics.lcp || 0,
            fid: this.metrics.fid || 0,
            cls: this.metrics.cls || 0,
            imageCount: this.metrics.images?.length || 0,
            scriptCount: this.metrics.scripts?.length || 0,
            styleCount: this.metrics.styles?.length || 0
        };

        // Calculate performance score (simplified)
        let score = 100;
        
        if (summary.lcp > 2500) score -= 20;
        else if (summary.lcp > 4000) score -= 40;
        
        if (summary.fid > 100) score -= 20;
        else if (summary.fid > 300) score -= 40;
        
        if (summary.cls > 0.1) score -= 20;
        else if (summary.cls > 0.25) score -= 40;

        summary.score = Math.max(0, score);
        
        return summary;
    }

    // Cleanup method
    destroy() {
        Object.values(this.observers).forEach(observer => {
            if (observer && observer.disconnect) {
                observer.disconnect();
            }
        });
        this.observers = {};
        this.metrics = {};
    }
}

// Auto-initialize performance monitoring
let performanceMonitor = null;

document.addEventListener('DOMContentLoaded', () => {
    performanceMonitor = new PerformanceMonitor();
    
    // Expose to window for debugging
    if (window.location.hostname === 'localhost') {
        window.performanceMonitor = performanceMonitor;
    }
});

export default PerformanceMonitor;