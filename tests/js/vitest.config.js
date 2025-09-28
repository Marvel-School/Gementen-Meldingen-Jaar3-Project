import { defineConfig } from 'vitest/config';
import path from 'path';

export default defineConfig({
  test: {
    // Test environment configuration
    environment: 'jsdom',
    
    // Global setup and teardown
    setupFiles: ['./setup.js'],
    
    // Test file patterns
    include: [
      'integration/**/*.test.js',
      'unit/**/*.test.js'
    ],
    
    // Coverage configuration
    coverage: {
      provider: 'v8',
      reporter: ['text', 'json', 'html'],
      exclude: [
        'node_modules/',
        'tests/',
        'coverage/',
        '**/*.config.js',
        '**/*.setup.js'
      ],
      thresholds: {
        global: {
          branches: 80,
          functions: 80,
          lines: 80,
          statements: 80
        }
      }
    },
    
    // Test timeout
    testTimeout: 10000,
    
    // Globals
    globals: true,
    
    // Reporter configuration
    reporter: ['verbose', 'json', 'html'],
    
    // Output directory
    outputFile: {
      json: './coverage/test-results.json',
      html: './coverage/test-results.html'
    }
  },
  
  // Resolve configuration
  resolve: {
    alias: {
      '@': path.resolve(__dirname, '../../resources/js'),
      '@components': path.resolve(__dirname, '../../resources/js/components'),
      '@utils': path.resolve(__dirname, '../../resources/js/lib')
    }
  },
  
  // Define configuration for different environments
  define: {
    __TEST__: true,
    __DEV__: true
  }
});