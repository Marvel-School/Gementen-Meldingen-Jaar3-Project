#!/usr/bin/env node

/**
 * Performance Benchmark Script
 * Runs comprehensive performance tests and generates reports
 */

import { execSync } from 'child_process';
import { writeFileSync, readFileSync, existsSync } from 'fs';
import { resolve } from 'path';

class PerformanceBenchmark {
  constructor() {
    this.results = {
      timestamp: new Date().toISOString(),
      environment: {
        node: process.version,
        platform: process.platform,
        arch: process.arch,
        memory: process.memoryUsage(),
      },
      benchmarks: {},
    };
  }

  /**
   * Run all performance benchmarks
   */
  async runBenchmarks() {
    console.log('🚀 Starting Performance Benchmarks...\n');

    try {
      // Run build performance test
      await this.benchmarkBuild();
      
      // Run component performance tests
      await this.benchmarkComponents();
      
      // Analyze bundle sizes
      await this.analyzeBundleSizes();
      
      // Generate report
      this.generateReport();
      
      console.log('✅ Performance benchmarks completed successfully!');
    } catch (error) {
      console.error('❌ Benchmark failed:', error.message);
      process.exit(1);
    }
  }

  /**
   * Benchmark build performance
   */
  async benchmarkBuild() {
    console.log('📦 Benchmarking build performance...');
    
    const iterations = 3;
    const buildTimes = [];

    for (let i = 0; i < iterations; i++) {
      console.log(`  Build ${i + 1}/${iterations}...`);
      
      // Clean previous build
      try {
        execSync('rm -rf public/build', { stdio: 'pipe' });
      } catch (e) {
        // Ignore if directory doesn't exist
      }

      const start = Date.now();
      
      try {
        execSync('npm run build:production', { 
          stdio: 'pipe',
          timeout: 120000 // 2 minute timeout
        });
      } catch (error) {
        console.warn(`  Build ${i + 1} failed, skipping...`);
        continue;
      }
      
      const end = Date.now();
      const buildTime = end - start;
      buildTimes.push(buildTime);
      
      console.log(`  Build ${i + 1} completed in ${buildTime}ms`);
    }

    if (buildTimes.length > 0) {
      this.results.benchmarks.build = {
        iterations: buildTimes.length,
        times: buildTimes,
        average: buildTimes.reduce((a, b) => a + b, 0) / buildTimes.length,
        min: Math.min(...buildTimes),
        max: Math.max(...buildTimes),
      };
      
      console.log(`  Average build time: ${this.results.benchmarks.build.average.toFixed(0)}ms\n`);
    }
  }

  /**
   * Benchmark component performance
   */
  async benchmarkComponents() {
    console.log('🧩 Benchmarking component performance...');
    
    try {
      const output = execSync('npm run test:performance', { 
        encoding: 'utf8',
        timeout: 60000 
      });
      
      // Parse test results if available
      if (existsSync('tests/performance/results.json')) {
        const testResults = JSON.parse(readFileSync('tests/performance/results.json', 'utf8'));
        this.results.benchmarks.components = testResults;
      }
      
      console.log('  Component performance tests completed\n');
    } catch (error) {
      console.warn('  Component performance tests failed:', error.message);
    }
  }

  /**
   * Analyze bundle sizes
   */
  async analyzeBundleSizes() {
    console.log('📊 Analyzing bundle sizes...');
    
    const buildDir = 'public/build';
    
    if (!existsSync(buildDir)) {
      console.warn('  Build directory not found, running build...');
      try {
        execSync('npm run build:production', { stdio: 'pipe' });
      } catch (error) {
        console.warn('  Build failed, skipping bundle analysis');
        return;
      }
    }

    try {
      // Get file sizes
      const output = execSync(`find ${buildDir} -name "*.js" -o -name "*.css" | xargs ls -la`, {
        encoding: 'utf8'
      });
      
      const files = output.split('\n')
        .filter(line => line.trim())
        .map(line => {
          const parts = line.split(/\s+/);
          const size = parseInt(parts[4]);
          const name = parts[parts.length - 1];
          return { name: name.replace(`${buildDir}/`, ''), size };
        });

      const jsFiles = files.filter(f => f.name.endsWith('.js'));
      const cssFiles = files.filter(f => f.name.endsWith('.css'));

      this.results.benchmarks.bundleSize = {
        javascript: {
          files: jsFiles,
          totalSize: jsFiles.reduce((sum, f) => sum + f.size, 0),
          count: jsFiles.length,
        },
        css: {
          files: cssFiles,
          totalSize: cssFiles.reduce((sum, f) => sum + f.size, 0),
          count: cssFiles.length,
        },
      };

      console.log(`  JavaScript: ${jsFiles.length} files, ${this.formatBytes(this.results.benchmarks.bundleSize.javascript.totalSize)}`);
      console.log(`  CSS: ${cssFiles.length} files, ${this.formatBytes(this.results.benchmarks.bundleSize.css.totalSize)}\n`);
      
    } catch (error) {
      console.warn('  Bundle size analysis failed:', error.message);
    }
  }

  /**
   * Generate performance report
   */
  generateReport() {
    console.log('📋 Generating performance report...');
    
    const reportPath = 'performance-report.json';
    writeFileSync(reportPath, JSON.stringify(this.results, null, 2));
    
    // Generate human-readable report
    const readableReport = this.generateReadableReport();
    writeFileSync('performance-report.md', readableReport);
    
    console.log(`  Reports saved to ${reportPath} and performance-report.md\n`);
  }

  /**
   * Generate human-readable report
   */
  generateReadableReport() {
    let report = '# Performance Benchmark Report\n\n';
    report += `Generated: ${this.results.timestamp}\n\n`;
    
    // Environment info
    report += '## Environment\n\n';
    report += `- Node.js: ${this.results.environment.node}\n`;
    report += `- Platform: ${this.results.environment.platform}\n`;
    report += `- Architecture: ${this.results.environment.arch}\n`;
    report += `- Memory: ${this.formatBytes(this.results.environment.memory.rss)}\n\n`;
    
    // Build performance
    if (this.results.benchmarks.build) {
      const build = this.results.benchmarks.build;
      report += '## Build Performance\n\n';
      report += `- Average build time: ${build.average.toFixed(0)}ms\n`;
      report += `- Fastest build: ${build.min}ms\n`;
      report += `- Slowest build: ${build.max}ms\n`;
      report += `- Iterations: ${build.iterations}\n\n`;
    }
    
    // Bundle sizes
    if (this.results.benchmarks.bundleSize) {
      const bundle = this.results.benchmarks.bundleSize;
      report += '## Bundle Sizes\n\n';
      report += `### JavaScript\n`;
      report += `- Total size: ${this.formatBytes(bundle.javascript.totalSize)}\n`;
      report += `- File count: ${bundle.javascript.count}\n\n`;
      
      if (bundle.javascript.files.length > 0) {
        report += '#### Largest JavaScript files:\n';
        bundle.javascript.files
          .sort((a, b) => b.size - a.size)
          .slice(0, 5)
          .forEach(file => {
            report += `- ${file.name}: ${this.formatBytes(file.size)}\n`;
          });
        report += '\n';
      }
      
      report += `### CSS\n`;
      report += `- Total size: ${this.formatBytes(bundle.css.totalSize)}\n`;
      report += `- File count: ${bundle.css.count}\n\n`;
    }
    
    // Performance recommendations
    report += '## Recommendations\n\n';
    
    if (this.results.benchmarks.build && this.results.benchmarks.build.average > 30000) {
      report += '- ⚠️ Build time is slow (>30s). Consider optimizing dependencies or build configuration.\n';
    }
    
    if (this.results.benchmarks.bundleSize) {
      const jsSize = this.results.benchmarks.bundleSize.javascript.totalSize;
      if (jsSize > 500 * 1024) { // 500KB
        report += '- ⚠️ JavaScript bundle is large (>500KB). Consider code splitting or tree shaking.\n';
      }
      
      const cssSize = this.results.benchmarks.bundleSize.css.totalSize;
      if (cssSize > 100 * 1024) { // 100KB
        report += '- ⚠️ CSS bundle is large (>100KB). Consider purging unused styles.\n';
      }
    }
    
    report += '\n---\n\n';
    report += '*Report generated by Performance Benchmark Script*\n';
    
    return report;
  }

  /**
   * Format bytes to human readable format
   */
  formatBytes(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
  }
}

// Run benchmarks if called directly
if (import.meta.url === `file://${process.argv[1]}`) {
  const benchmark = new PerformanceBenchmark();
  benchmark.runBenchmarks().catch(console.error);
}

export default PerformanceBenchmark;