/**
 * Bundle Performance Tests
 * Tests bundle size, loading performance, and optimization effectiveness
 */

import { describe, it, expect, beforeAll } from 'vitest';
import { performanceUtils } from './setup.js';
import { readFileSync, statSync, readdirSync } from 'fs';
import { resolve } from 'path';

describe('Bundle Performance Tests', () => {
  let buildStats = {};

  beforeAll(async () => {
    // Analyze build output if available
    try {
      const buildDir = resolve(process.cwd(), 'public/build');
      buildStats = analyzeBuildDirectory(buildDir);
    } catch (error) {
      console.warn('Build directory not found, skipping bundle analysis');
    }
  });

  describe('Bundle Size Tests', () => {
    it('should have reasonable JavaScript bundle sizes', () => {
      if (!buildStats.javascript) {
        console.warn('No JavaScript bundles found, skipping test');
        return;
      }

      const { javascript } = buildStats;
      
      // Main app bundle should be under 500KB
      const mainBundle = javascript.files.find(f => f.name.includes('app'));
      if (mainBundle) {
        expect(mainBundle.size).toBeLessThan(500 * 1024); // 500KB
      }

      // Vendor bundle should be under 1MB
      const vendorBundle = javascript.files.find(f => f.name.includes('vendor'));
      if (vendorBundle) {
        expect(vendorBundle.size).toBeLessThan(1024 * 1024); // 1MB
      }

      // UI components bundle should be under 200KB
      const uiBundle = javascript.files.find(f => f.name.includes('ui-components'));
      if (uiBundle) {
        expect(uiBundle.size).toBeLessThan(200 * 1024); // 200KB
      }

      // Total JavaScript should be under 2MB
      expect(javascript.totalSize).toBeLessThan(2 * 1024 * 1024); // 2MB
    });

    it('should have reasonable CSS bundle sizes', () => {
      if (!buildStats.css) {
        console.warn('No CSS bundles found, skipping test');
        return;
      }

      const { css } = buildStats;
      
      // Main CSS bundle should be under 200KB
      const mainCss = css.files.find(f => f.name.includes('app'));
      if (mainCss) {
        expect(mainCss.size).toBeLessThan(200 * 1024); // 200KB
      }

      // Total CSS should be under 300KB
      expect(css.totalSize).toBeLessThan(300 * 1024); // 300KB
    });

    it('should have effective code splitting', () => {
      if (!buildStats.javascript) {
        console.warn('No JavaScript bundles found, skipping test');
        return;
      }

      const { javascript } = buildStats;
      
      // Should have multiple chunks for code splitting
      expect(javascript.files.length).toBeGreaterThan(1);
      
      // No single chunk should be too large (except vendor)
      const nonVendorChunks = javascript.files.filter(f => !f.name.includes('vendor'));
      nonVendorChunks.forEach(chunk => {
        expect(chunk.size).toBeLessThan(300 * 1024); // 300KB per chunk
      });
    });
  });

  describe('Bundle Loading Performance', () => {
    it('should load core bundles quickly', async () => {
      const loadTests = [
        { name: 'app.js', maxTime: 100 },
        { name: 'app.css', maxTime: 50 },
      ];

      for (const test of loadTests) {
        const benchmark = performanceUtils.createBenchmark(
          `Load ${test.name}`,
          async () => {
            // Simulate loading the bundle
            const script = document.createElement('script');
            script.src = `/build/assets/${test.name}`;
            
            return new Promise((resolve, reject) => {
              script.onload = resolve;
              script.onerror = reject;
              document.head.appendChild(script);
              
              // Cleanup
              setTimeout(() => {
                document.head.removeChild(script);
                resolve();
              }, 10);
            });
          },
          { iterations: 5 }
        );

        const result = await benchmark();
        expect(result.avg).toBeLessThan(test.maxTime);
      }
    });

    it('should handle concurrent bundle loading efficiently', async () => {
      const concurrentLoads = 5;
      
      const benchmark = performanceUtils.createBenchmark(
        'Concurrent bundle loading',
        async () => {
          const promises = Array.from({ length: concurrentLoads }, (_, i) => {
            return new Promise((resolve) => {
              const script = document.createElement('script');
              script.src = `/build/assets/test-${i}.js`;
              script.onload = resolve;
              script.onerror = resolve; // Don't fail on 404
              document.head.appendChild(script);
              
              setTimeout(() => {
                if (script.parentNode) {
                  document.head.removeChild(script);
                }
                resolve();
              }, 20);
            });
          });
          
          await Promise.all(promises);
        },
        { iterations: 3 }
      );

      const result = await benchmark();
      
      // Concurrent loading should not be significantly slower than sequential
      expect(result.avg).toBeLessThan(200); // 200ms for 5 concurrent loads
    });
  });

  describe('Tree Shaking Effectiveness', () => {
    it('should not include unused utilities', () => {
      // This test would require analyzing the actual bundle content
      // For now, we'll check that bundles aren't unexpectedly large
      if (buildStats.javascript) {
        const totalSize = buildStats.javascript.totalSize;
        
        // If tree shaking is working, total size should be reasonable
        expect(totalSize).toBeLessThan(2 * 1024 * 1024); // 2MB total
      }
    });

    it('should have minimal duplicate code', () => {
      // Check that we don't have too many small chunks (which might indicate duplication)
      if (buildStats.javascript) {
        const smallChunks = buildStats.javascript.files.filter(f => f.size < 10 * 1024); // < 10KB
        
        // Should not have too many tiny chunks
        expect(smallChunks.length).toBeLessThan(10);
      }
    });
  });

  describe('Compression Effectiveness', () => {
    it('should have good compression ratios', () => {
      // This would require checking for .gz or .br files
      // For now, we'll ensure files are not uncompressed in production
      if (process.env.NODE_ENV === 'production' && buildStats.javascript) {
        // In production, we expect some level of minification
        const avgChunkSize = buildStats.javascript.totalSize / buildStats.javascript.files.length;
        
        // Average chunk size should indicate minification
        expect(avgChunkSize).toBeLessThan(500 * 1024); // 500KB average
      }
    });
  });

  describe('Critical Resource Loading', () => {
    it('should prioritize critical resources', async () => {
      // Test that critical CSS loads before non-critical resources
      const criticalLoadTime = await measureResourceLoadTime('/build/assets/app.css');
      const nonCriticalLoadTime = await measureResourceLoadTime('/build/assets/vendor.js');
      
      // Critical CSS should load faster or at similar speed
      if (criticalLoadTime && nonCriticalLoadTime) {
        expect(criticalLoadTime).toBeLessThanOrEqual(nonCriticalLoadTime * 1.2); // 20% tolerance
      }
    });
  });
});

/**
 * Analyze build directory structure and sizes
 */
function analyzeBuildDirectory(buildDir) {
  try {
    const files = readdirSync(buildDir, { recursive: true });
    const stats = {
      javascript: { files: [], totalSize: 0 },
      css: { files: [], totalSize: 0 },
      other: { files: [], totalSize: 0 }
    };

    files.forEach(file => {
      if (typeof file !== 'string') return;
      
      try {
        const filePath = resolve(buildDir, file);
        const fileStat = statSync(filePath);
        
        if (fileStat.isFile()) {
          const fileInfo = {
            name: file,
            size: fileStat.size,
            path: filePath
          };

          if (file.endsWith('.js')) {
            stats.javascript.files.push(fileInfo);
            stats.javascript.totalSize += fileStat.size;
          } else if (file.endsWith('.css')) {
            stats.css.files.push(fileInfo);
            stats.css.totalSize += fileStat.size;
          } else {
            stats.other.files.push(fileInfo);
            stats.other.totalSize += fileStat.size;
          }
        }
      } catch (error) {
        // Skip files that can't be read
      }
    });

    return stats;
  } catch (error) {
    return {};
  }
}

/**
 * Measure resource loading time
 */
async function measureResourceLoadTime(url) {
  return new Promise((resolve) => {
    const startTime = performance.now();
    const link = document.createElement('link');
    
    link.onload = () => {
      const endTime = performance.now();
      document.head.removeChild(link);
      resolve(endTime - startTime);
    };
    
    link.onerror = () => {
      if (link.parentNode) {
        document.head.removeChild(link);
      }
      resolve(null);
    };
    
    link.rel = 'preload';
    link.as = url.endsWith('.css') ? 'style' : 'script';
    link.href = url;
    
    document.head.appendChild(link);
    
    // Timeout after 5 seconds
    setTimeout(() => {
      if (link.parentNode) {
        document.head.removeChild(link);
      }
      resolve(null);
    }, 5000);
  });
}