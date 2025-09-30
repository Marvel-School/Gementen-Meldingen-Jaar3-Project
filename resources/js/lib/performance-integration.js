/**
 * Performance Integration Module
 * Integrates performance monitoring with the main application
 */

import performanceOptimizer from './performance-optimizer.js';
import PerformanceMonitor from '../performance-monitor.js';

class PerformanceIntegration {
    constructor() {
        this.optimizer = performanceOptimizer;
        this.monitor = null;
        this.metrics = {
            componentLoadTimes: new Map(),
            bundleMetrics: {},
            userInteractions: [],
        };

        this.init();
    }

    /**
     * Initialize performance integration
     */
    async init() {
        // Initialize performance monitor
        this.monitor = new PerformanceMonitor();

        // Setup component performance tracking
        this.setupComponentTracking();

        // Setup bundle analysis
        this.setupBundleAnalysis();

        // Setup user interaction tracking
        this.setupInteractionTracking();

        // Setup periodic reporting
        this.setupPeriodicReporting();

        // Setup service worker communication
        this.setupServiceWorkerCommunication();
    }

    /**
     * Setup component performance tracking
     */
    setupComponentTracking() {
        // Track component initialization times
        const originalImport = window.import || (() => { });

        // Override dynamic imports to track loading times
        if (typeof window !== 'undefined') {
            const originalFetch = window.fetch;
            window.fetch = async (...args) => {
                const url = args[0];
                const startTime = performance.now();

                try {
                    const response = await originalFetch(...args);
                    const endTime = performance.now();

                    // Track component loading times
                    if (typeof url === 'string' && url.includes('/components/')) {
                        const componentName = this.extractComponentName(url);
                        this.metrics.componentLoadTimes.set(componentName, endTime - startTime);
                    }

                    return response;
                } catch (error) {
                    const endTime = performance.now();
                    console.warn(`Failed to load ${url} in ${endTime - startTime}ms:`, error);
                    throw error;
                }
            };
        }
    }

    /**
     * Setup bundle analysis
     */
    setupBundleAnalysis() {
        // Analyze loaded scripts
        const scripts = document.querySelectorAll('script[src]');
        const styles = document.querySelectorAll('link[rel="stylesheet"]');

        this.metrics.bundleMetrics = {
            scriptCount: scripts.length,
            styleCount: styles.length,
            totalScripts: Array.from(scripts).map(script => ({
                src: script.src,
                async: script.async,
                defer: script.defer,
            })),
            totalStyles: Array.from(styles).map(style => ({
                href: style.href,
                media: style.media,
            })),
        };
    }

    /**
     * Setup user interaction tracking
     */
    setupInteractionTracking() {
        const interactionEvents = ['click', 'keydown', 'scroll', 'resize'];

        interactionEvents.forEach(eventType => {
            document.addEventListener(eventType, (event) => {
                this.trackInteraction(eventType, event);
            }, { passive: true });
        });
    }

    /**
     * Track user interaction performance
     */
    trackInteraction(type, event) {
        const timestamp = performance.now();

        // Throttle interaction tracking to avoid performance impact
        if (this.metrics.userInteractions.length > 100) {
            this.metrics.userInteractions.shift(); // Remove oldest
        }

        this.metrics.userInteractions.push({
            type,
            timestamp,
            target: event.target?.tagName || 'unknown',
            className: event.target?.className || '',
        });

        // Track specific component interactions
        if (event.target?.closest('[data-component]')) {
            const component = event.target.closest('[data-component]');
            const componentName = component.dataset.component;

            this.trackComponentInteraction(componentName, type, timestamp);
        }
    }

    /**
     * Track component-specific interactions
     */
    trackComponentInteraction(componentName, interactionType, timestamp) {
        const key = `${componentName}-${interactionType}`;

        if (!this.metrics.componentInteractions) {
            this.metrics.componentInteractions = new Map();
        }

        const existing = this.metrics.componentInteractions.get(key) || [];
        existing.push(timestamp);

        // Keep only last 50 interactions per component
        if (existing.length > 50) {
            existing.splice(0, existing.length - 50);
        }

        this.metrics.componentInteractions.set(key, existing);
    }

    /**
     * Setup periodic performance reporting
     */
    setupPeriodicReporting() {
        // Report metrics every 30 seconds
        setInterval(() => {
            this.reportMetrics();
        }, 30000);

        // Report on page unload
        window.addEventListener('beforeunload', () => {
            this.reportMetrics(true);
        });

        // Report on visibility change
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') {
                this.reportMetrics();
            }
        });
    }

    /**
     * Setup service worker communication
     */
    setupServiceWorkerCommunication() {
        if ('serviceWorker' in navigator && navigator.serviceWorker.controller) {
            // Get cache statistics from service worker
            this.getCacheStats().then(stats => {
                this.metrics.cacheStats = stats;
            });
        }
    }

    /**
     * Get cache statistics from service worker
     */
    async getCacheStats() {
        if (!navigator.serviceWorker.controller) {
            return null;
        }

        return new Promise((resolve) => {
            const messageChannel = new MessageChannel();

            messageChannel.port1.onmessage = (event) => {
                resolve(event.data);
            };

            navigator.serviceWorker.controller.postMessage(
                { type: 'GET_CACHE_STATS' },
                [messageChannel.port2]
            );

            // Timeout after 5 seconds
            setTimeout(() => resolve(null), 5000);
        });
    }

    /**
     * Extract component name from URL
     */
    extractComponentName(url) {
        const match = url.match(/\/components\/(?:ui\/)?([^\/]+)\.js/);
        return match ? match[1] : 'unknown';
    }

    /**
     * Report performance metrics
     */
    async reportMetrics(isUnload = false) {
        try {
            const allMetrics = {
                timestamp: Date.now(),
                url: window.location.href,
                userAgent: navigator.userAgent,
                viewport: {
                    width: window.innerWidth,
                    height: window.innerHeight,
                },
                connection: this.getConnectionInfo(),
                performance: {
                    navigation: this.getNavigationMetrics(),
                    resources: this.getResourceMetrics(),
                    vitals: this.getWebVitals(),
                },
                components: {
                    loadTimes: Object.fromEntries(this.metrics.componentLoadTimes),
                    interactions: this.getComponentInteractionSummary(),
                },
                bundle: this.metrics.bundleMetrics,
                cache: this.metrics.cacheStats,
                optimizer: this.optimizer.getMetrics(),
            };

            // Send to analytics endpoint if configured
            if (window.PERFORMANCE_ENDPOINT) {
                await this.sendToAnalytics(allMetrics, isUnload);
            }

            // Log in development
            if (process.env.NODE_ENV === 'development') {
                console.group('Performance Metrics');
                console.log('Full metrics:', allMetrics);
                console.log('Component load times:', Object.fromEntries(this.metrics.componentLoadTimes));
                console.log('Web vitals:', allMetrics.performance.vitals);
                console.groupEnd();
            }

        } catch (error) {
            console.warn('Failed to report performance metrics:', error);
        }
    }

    /**
     * Get connection information
     */
    getConnectionInfo() {
        if ('connection' in navigator) {
            const conn = navigator.connection;
            return {
                effectiveType: conn.effectiveType,
                downlink: conn.downlink,
                rtt: conn.rtt,
                saveData: conn.saveData,
            };
        }
        return null;
    }

    /**
     * Get navigation metrics
     */
    getNavigationMetrics() {
        const navigation = performance.getEntriesByType('navigation')[0];
        if (!navigation) return null;

        return {
            domContentLoaded: navigation.domContentLoadedEventEnd - navigation.domContentLoadedEventStart,
            loadComplete: navigation.loadEventEnd - navigation.loadEventStart,
            totalTime: navigation.loadEventEnd - navigation.fetchStart,
            dnsLookup: navigation.domainLookupEnd - navigation.domainLookupStart,
            tcpConnect: navigation.connectEnd - navigation.connectStart,
            serverResponse: navigation.responseEnd - navigation.requestStart,
            domProcessing: navigation.domComplete - navigation.domLoading,
        };
    }

    /**
     * Get resource metrics
     */
    getResourceMetrics() {
        const resources = performance.getEntriesByType('resource');

        const byType = {
            script: [],
            stylesheet: [],
            image: [],
            fetch: [],
            other: [],
        };

        resources.forEach(resource => {
            const type = this.getResourceType(resource);
            byType[type].push({
                name: resource.name,
                duration: resource.duration,
                size: resource.transferSize,
                cached: resource.transferSize === 0,
            });
        });

        return {
            total: resources.length,
            byType: Object.fromEntries(
                Object.entries(byType).map(([type, items]) => [
                    type,
                    {
                        count: items.length,
                        totalSize: items.reduce((sum, item) => sum + item.size, 0),
                        averageDuration: items.length > 0
                            ? items.reduce((sum, item) => sum + item.duration, 0) / items.length
                            : 0,
                    }
                ])
            ),
        };
    }

    /**
     * Get resource type from performance entry
     */
    getResourceType(resource) {
        if (resource.initiatorType === 'script') return 'script';
        if (resource.initiatorType === 'css') return 'stylesheet';
        if (resource.initiatorType === 'img') return 'image';
        if (resource.initiatorType === 'fetch' || resource.initiatorType === 'xmlhttprequest') return 'fetch';
        return 'other';
    }

    /**
     * Get Web Vitals metrics
     */
    getWebVitals() {
        const vitals = {};

        // Get LCP
        const lcpEntries = performance.getEntriesByType('largest-contentful-paint');
        if (lcpEntries.length > 0) {
            vitals.lcp = lcpEntries[lcpEntries.length - 1].startTime;
        }

        // Get FID (if available)
        const fidEntries = performance.getEntriesByType('first-input');
        if (fidEntries.length > 0) {
            vitals.fid = fidEntries[0].processingStart - fidEntries[0].startTime;
        }

        // Get CLS (approximate)
        const clsEntries = performance.getEntriesByType('layout-shift');
        if (clsEntries.length > 0) {
            vitals.cls = clsEntries
                .filter(entry => !entry.hadRecentInput)
                .reduce((sum, entry) => sum + entry.value, 0);
        }

        return vitals;
    }

    /**
     * Get component interaction summary
     */
    getComponentInteractionSummary() {
        if (!this.metrics.componentInteractions) {
            return {};
        }

        const summary = {};

        this.metrics.componentInteractions.forEach((timestamps, key) => {
            const [component, interaction] = key.split('-');

            if (!summary[component]) {
                summary[component] = {};
            }

            summary[component][interaction] = {
                count: timestamps.length,
                averageInterval: timestamps.length > 1
                    ? (timestamps[timestamps.length - 1] - timestamps[0]) / (timestamps.length - 1)
                    : 0,
            };
        });

        return summary;
    }

    /**
     * Send metrics to analytics endpoint
     */
    async sendToAnalytics(metrics, isUnload = false) {
        const method = isUnload ? 'sendBeacon' : 'fetch';

        try {
            if (method === 'sendBeacon' && navigator.sendBeacon) {
                navigator.sendBeacon(
                    window.PERFORMANCE_ENDPOINT,
                    JSON.stringify(metrics)
                );
            } else {
                await fetch(window.PERFORMANCE_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(metrics),
                    keepalive: isUnload,
                });
            }
        } catch (error) {
            console.warn('Failed to send performance metrics:', error);
        }
    }

    /**
     * Get current performance summary
     */
    getSummary() {
        return {
            componentLoadTimes: Object.fromEntries(this.metrics.componentLoadTimes),
            bundleMetrics: this.metrics.bundleMetrics,
            recentInteractions: this.metrics.userInteractions.slice(-10),
            optimizerMetrics: this.optimizer.getMetrics(),
        };
    }
}

// Create singleton instance
const performanceIntegration = new PerformanceIntegration();

// Expose for debugging in development
if (process.env.NODE_ENV === 'development') {
    window.performanceIntegration = performanceIntegration;
}

export default performanceIntegration;