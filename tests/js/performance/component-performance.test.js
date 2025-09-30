/**
 * Component Performance Tests
 * Tests performance characteristics of shadcn/ui components
 */

import { describe, it, expect, beforeEach } from 'vitest';
import { performanceUtils } from './setup.js';

describe('Component Performance Tests', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Button Component Performance', () => {
    it('should initialize quickly', async () => {
      const benchmark = performanceUtils.createBenchmark(
        'Button initialization',
        async () => {
          const { Button } = await import('@/components/ui/button.js');
          const button = new Button({
            variant: 'default',
            children: 'Test Button'
          });
          button.mount(container);
          button.destroy();
        },
        { iterations: 50 }
      );

      const result = await benchmark();
      
      // Button should initialize in under 10ms on average
      expect(result.avg).toBeLessThan(10);
      expect(result.max).toBeLessThan(50);
    });

    it('should handle rapid state changes efficiently', async () => {
      const { Button } = await import('@/components/ui/button.js');
      const button = new Button({
        variant: 'default',
        children: 'Test Button'
      });
      button.mount(container);

      const benchmark = performanceUtils.createBenchmark(
        'Button state changes',
        () => {
          button.setLoading(true);
          button.setLoading(false);
          button.setDisabled(true);
          button.setDisabled(false);
        },
        { iterations: 100 }
      );

      const result = await benchmark();
      
      // State changes should be very fast
      expect(result.avg).toBeLessThan(1);
      
      button.destroy();
    });
  });

  describe('Input Component Performance', () => {
    it('should handle validation efficiently', async () => {
      const { Input } = await import('@/components/ui/input.js');
      const input = new Input({
        type: 'email',
        required: true
      });
      input.mount(container);

      const benchmark = performanceUtils.createBenchmark(
        'Input validation',
        () => {
          input.setValue('test@example.com');
          input.validate();
          input.setValue('invalid-email');
          input.validate();
        },
        { iterations: 50 }
      );

      const result = await benchmark();
      
      // Validation should be fast
      expect(result.avg).toBeLessThan(5);
      
      input.destroy();
    });
  });

  describe('Table Component Performance', () => {
    it('should render large datasets efficiently', async () => {
      const { Table } = await import('@/components/ui/table.js');
      
      // Generate test data
      const data = Array.from({ length: 1000 }, (_, i) => ({
        id: i,
        name: `Item ${i}`,
        status: i % 2 === 0 ? 'active' : 'inactive',
        date: new Date().toISOString(),
      }));

      const columns = [
        { key: 'id', label: 'ID', sortable: true },
        { key: 'name', label: 'Name', sortable: true },
        { key: 'status', label: 'Status' },
        { key: 'date', label: 'Date', sortable: true },
      ];

      const benchmark = performanceUtils.createBenchmark(
        'Table rendering',
        async () => {
          const table = new Table({ data, columns });
          table.mount(container);
          table.destroy();
        },
        { iterations: 10 }
      );

      const result = await benchmark();
      
      // Large table should render in reasonable time
      expect(result.avg).toBeLessThan(100);
      expect(result.max).toBeLessThan(500);
    });

    it('should sort large datasets efficiently', async () => {
      const { Table } = await import('@/components/ui/table.js');
      
      const data = Array.from({ length: 1000 }, (_, i) => ({
        id: Math.floor(Math.random() * 10000),
        name: `Item ${i}`,
      }));

      const columns = [
        { key: 'id', label: 'ID', sortable: true },
        { key: 'name', label: 'Name', sortable: true },
      ];

      const table = new Table({ data, columns });
      table.mount(container);

      const benchmark = performanceUtils.createBenchmark(
        'Table sorting',
        () => {
          table.sort('id', 'asc');
          table.sort('id', 'desc');
          table.sort('name', 'asc');
        },
        { iterations: 20 }
      );

      const result = await benchmark();
      
      // Sorting should be fast
      expect(result.avg).toBeLessThan(20);
      
      table.destroy();
    });
  });

  describe('Dialog Component Performance', () => {
    it('should open and close quickly', async () => {
      const { Dialog } = await import('@/components/ui/dialog.js');
      
      const benchmark = performanceUtils.createBenchmark(
        'Dialog open/close',
        async () => {
          const dialog = new Dialog({
            title: 'Test Dialog',
            content: 'Test content'
          });
          dialog.mount(container);
          await dialog.open();
          await dialog.close();
          dialog.destroy();
        },
        { iterations: 20 }
      );

      const result = await benchmark();
      
      // Dialog operations should be smooth
      expect(result.avg).toBeLessThan(50);
    });
  });

  describe('Memory Usage Tests', () => {
    it('should not leak memory when creating/destroying components', async () => {
      const initialMemory = performanceUtils.measureMemoryUsage();
      
      // Create and destroy many components
      for (let i = 0; i < 100; i++) {
        const { Button } = await import('@/components/ui/button.js');
        const button = new Button({ children: `Button ${i}` });
        button.mount(container);
        button.destroy();
      }

      // Force garbage collection if available
      if (global.gc) {
        global.gc();
      }

      const finalMemory = performanceUtils.measureMemoryUsage();
      
      if (initialMemory && finalMemory) {
        const memoryIncrease = finalMemory.used - initialMemory.used;
        const memoryIncreasePercent = (memoryIncrease / initialMemory.used) * 100;
        
        // Memory increase should be minimal (less than 50%)
        expect(memoryIncreasePercent).toBeLessThan(50);
      }
    });
  });

  describe('Bundle Size Tests', () => {
    it('should have reasonable component sizes', async () => {
      const componentSizes = {};
      
      // Measure individual component import sizes
      const components = ['button', 'input', 'card', 'dialog', 'table'];
      
      for (const componentName of components) {
        const start = performance.now();
        await import(`@/components/ui/${componentName}.js`);
        const end = performance.now();
        
        componentSizes[componentName] = end - start;
      }

      // Each component should load quickly
      Object.entries(componentSizes).forEach(([name, time]) => {
        expect(time).toBeLessThan(20); // Less than 20ms to import
      });
    });
  });
});