/**
 * Performance monitoring system for shadcn/ui components
 * Collects and reports performance metrics for optimization
 */

class PerformanceMonitor {
    constructor() {
        this.metrics = {
            pageLoad: {},
            components: new Map(),
            interactions: [],
            resources: [],
            vita