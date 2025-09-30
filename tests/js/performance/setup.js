/**
 * Performance test setup
 * Configures environment for performance testing
 */

// Mock performance API for testing
global.performance = {
  now: () => Date.now(),
  mark: () => {},
  measure: () => {},
  getEntriesByType: () => [],
  getEntriesByName: () => [],
  memory: {
    usedJSHeapSize: 1024 * 1024 * 10, // 10MB mock
    totalJSHeapSize: 1024 * 1024 * 50, // 50MB mock
    jsHeapSizeLimit: 1024 * 1024 * 100, // 100MB mock
  }
};

// Mock matchMedia for testing
global.matchMedia = (query) => ({
  matches: false,
  media: query,
  onchange: null,
  addListener: () => {},
  removeListener: () => {},
  addEventListener: () => {},
  removeEventListener: () => {},
  dispatchEvent: () => {},
});

// Mock window object
Object.defineProperty(window, 'matchMedia', {
  writable: true,
  value: global.matchMedia,
});

// Mock PerformanceObserver
global.PerformanceObserver = class MockPerformanceObserver {
  constructor(callback) {
    this.callback = callback;
  }
  
  observe() {}
  disconnect() {}
};

// Mock IntersectionObserver
global.IntersectionObserver = class MockIntersectionObserver {
  constructor(callback) {
    this.callback = callback;
  }
  
  observe() {}
  unobserve() {}
  disconnect() {}
};

// Mock fetch for analytics
global.fetch = async (url, options) => {
  return {
    ok: true,
    status: 200,
    json: async () => ({ success: true }),
  };
};

// Performance test utilities
export const performanceUtils = {
  /**
   * Measure execution time of a function
   */
  async measureExecutionTime(fn, iterations = 1) {
    const times = [];
    
    for (let i = 0; i < iterations; i++) {
      const start = performance.now();
      await fn();
      const end = performance.now();
      times.push(end - start);
    }
    
    return {
      min: Math.min(...times),
      max: Math.max(...times),
      avg: times.reduce((a, b) => a + b, 0) / times.length,
      median: times.sort((a, b) => a - b)[Math.floor(times.length / 2)],
      times,
    };
  },

  /**
   * Measure memory usage
   */
  measureMemoryUsage() {
    if (performance.memory) {
      return {
        used: performance.memory.usedJSHeapSize,
        total: performance.memory.totalJSHeapSize,
        limit: performance.memory.jsHeapSizeLimit,
      };
    }
    return null;
  },

  /**
   * Create performance benchmark
   */
  createBenchmark(name, fn, options = {}) {
    const { iterations = 100, warmup = 10 } = options;
    
    return async () => {
      // Warmup runs
      for (let i = 0; i < warmup; i++) {
        await fn();
      }
      
      // Actual benchmark
      const result = await this.measureExecutionTime(fn, iterations);
      
      return {
        name,
        iterations,
        ...result,
      };
    };
  },
};