import { defineConfig } from 'vitest/config';
import { resolve } from 'path';

export default defineConfig({
  test: {
    name: 'performance',
    include: ['tests/js/performance/**/*.test.js'],
    environment: 'jsdom',
    setupFiles: ['tests/js/performance/setup.js'],
    testTimeout: 30000, // Longer timeout for performance tests
    reporters: ['verbose', 'json'],
    outputFile: {
      json: './tests/performance/results.json'
    },
    coverage: {
      enabled: false // Disable coverage for performance tests
    }
  },
  resolve: {
    alias: {
      '@': resolve(__dirname, 'resources/js'),
      '@/components': resolve(__dirname, 'resources/js/components'),
      '@/lib': resolve(__dirname, 'resources/js/lib'),
    },
  },
});