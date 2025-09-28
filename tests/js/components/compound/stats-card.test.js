import { describe, it, expect, vi, beforeEach, afterEach } from 'vitest';
import { StatsCard, StatsGrid, createStatsCard, createStatsGrid, initializeStatsCards } from '../../../../resources/js/components/compound/stats-card.js';

describe('StatsCard Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  afterEach(() => {
    document.body.removeChild(container);
  });

  describe('StatsCard Class', () => {
    it('creates a stats card with proper structure', () => {
      const card = new StatsCard({
        title: 'Total Users',
        value: '1,234',
        description: 'Active users this month'
      });
      
      expect(card.element.tagName).toBe('DIV');
      expect(card.element.className).toContain('stats-card');
      expect(card.title).toBe('Total Users');
      expect(card.value).toBe('1,234');
      expect(card.description).toBe('Active users this month');
    });

    it('displays stats information correctly', () => {
      const card = new StatsCard({
        title: 'Total Complaints',
        value: '456',
        description: 'This month'
      });
      
      expect(card.element.innerHTML).toContain('Total Complaints');
      expect(card.element.innerHTML).toContain('456');
      expect(card.element.innerHTML).toContain('This month');
    });

    it('displays icon when provided', () => {
      const card = new StatsCard({
        title: 'Revenue',
        value: '$12,345',
        icon: '<svg class="test-icon">icon</svg>'
      });
      
      const iconContainer = card.element.querySelector('.p-2.bg-primary\\/10.rounded-md');
      expect(iconContainer).toBeTruthy();
      expect(iconContainer.innerHTML).toContain('<svg class="test-icon">icon</svg>');
    });

    it('handles HTMLElement icon', () => {
      const iconElement = document.createElement('svg');
      iconElement.className = 'test-svg';
      
      const card = new StatsCard({
        title: 'Users',
        value: '100',
        icon: iconElement
      });
      
      const iconContainer = card.element.querySelector('.p-2.bg-primary\\/10.rounded-md');
      expect(iconContainer.contains(iconElement)).toBe(true);
    });

    it('displays trend information correctly', () => {
      const card = new StatsCard({
        title: 'Sales',
        value: '789',
        trend: {
          direction: 'up',
          value: '+15%',
          positive: true
        }
      });
      
      expect(card.element.innerHTML).toContain('↗');
      expect(card.element.innerHTML).toContain('+15%');
      expect(card.element.innerHTML).toContain('text-success');
    });

    it('handles negative trend correctly', () => {
      const card = new StatsCard({
        title: 'Errors',
        value: '23',
        trend: {
          direction: 'down',
          value: '-8%',
          positive: true // Down is positive for errors
        }
      });
      
      expect(card.element.innerHTML).toContain('↘');
      expect(card.element.innerHTML).toContain('-8%');
      expect(card.element.innerHTML).toContain('text-success');
    });

    it('handles negative trend as bad news', () => {
      const card = new StatsCard({
        title: 'Revenue',
        value: '$1,000',
        trend: {
          direction: 'down',
          value: '-5%',
          positive: false // Down is negative for revenue
        }
      });
      
      expect(card.element.innerHTML).toContain('↘');
      expect(card.element.innerHTML).toContain('-5%');
      expect(card.element.innerHTML).toContain('text-destructive');
    });

    it('updates stats correctly', () => {
      const card = new StatsCard({
        title: 'Initial Title',
        value: '100'
      });
      
      card.updateStats({
        title: 'Updated Title',
        value: '200',
        description: 'New description'
      });
      
      expect(card.title).toBe('Updated Title');
      expect(card.value).toBe('200');
      expect(card.description).toBe('New description');
      expect(card.element.innerHTML).toContain('Updated Title');
      expect(card.element.innerHTML).toContain('200');
      expect(card.element.innerHTML).toContain('New description');
    });

    it('animates value changes', (done) => {
      const card = new StatsCard({
        title: 'Counter',
        value: '100'
      });
      
      container.appendChild(card.element);
      
      card.animateValueChange('200', 100); // Short duration for testing
      
      // Check that animation starts
      setTimeout(() => {
        const valueElement = card.element.querySelector('.text-3xl.font-bold');
        const currentValue = parseInt(valueElement.textContent);
        expect(currentValue).toBeGreaterThan(100);
        expect(currentValue).toBeLessThanOrEqual(200);
      }, 50);
      
      // Check that animation completes
      setTimeout(() => {
        const valueElement = card.element.querySelector('.text-3xl.font-bold');
        expect(valueElement.textContent).toBe('200');
        expect(card.value).toBe('200');
        done();
      }, 150);
    });

    it('formats animated values with prefixes and suffixes', (done) => {
      const card = new StatsCard({
        title: 'Revenue',
        value: '$1,000.00'
      });
      
      container.appendChild(card.element);
      
      card.animateValueChange('$2,000.00', 100);
      
      setTimeout(() => {
        const valueElement = card.element.querySelector('.text-3xl.font-bold');
        expect(valueElement.textContent).toBe('$2,000.00');
        done();
      }, 150);
    });

    it('handles animation with non-numeric values gracefully', () => {
      const card = new StatsCard({
        title: 'Status',
        value: 'Active'
      });
      
      container.appendChild(card.element);
      
      // Should not throw error
      expect(() => {
        card.animateValueChange('Inactive', 100);
      }).not.toThrow();
    });
  });

  describe('StatsGrid Class', () => {
    it('creates a stats grid with proper structure', () => {
      const grid = new StatsGrid(container, { columns: 3 });
      
      expect(container.className).toContain('grid');
      expect(container.className).toContain('grid-cols-1');
      expect(container.className).toContain('md:grid-cols-2');
      expect(container.className).toContain('lg:grid-cols-3');
      expect(grid.statsCards).toEqual([]);
    });

    it('applies correct grid classes for different column counts', () => {
      const grid1 = new StatsGrid(container, { columns: 1 });
      expect(container.className).toContain('grid-cols-1');
      expect(container.className).not.toContain('md:grid-cols-2');
      
      container.className = '';
      const grid2 = new StatsGrid(container, { columns: 2 });
      expect(container.className).toContain('grid-cols-1 md:grid-cols-2');
      
      container.className = '';
      const grid4 = new StatsGrid(container, { columns: 4 });
      expect(container.className).toContain('grid-cols-1 md:grid-cols-2 lg:grid-cols-4');
    });

    it('adds stats cards to grid', () => {
      const grid = new StatsGrid(container);
      
      const card = grid.addStatsCard({
        title: 'Test Stat',
        value: '123'
      });
      
      expect(grid.statsCards).toHaveLength(1);
      expect(grid.statsCards[0]).toBe(card);
      expect(container.contains(card.element)).toBe(true);
    });

    it('removes stats cards from grid', () => {
      const grid = new StatsGrid(container);
      
      const card1 = grid.addStatsCard({ title: 'Stat 1', value: '1' });
      const card2 = grid.addStatsCard({ title: 'Stat 2', value: '2' });
      
      expect(grid.statsCards).toHaveLength(2);
      
      grid.removeStatsCard(0);
      
      expect(grid.statsCards).toHaveLength(1);
      expect(grid.statsCards[0]).toBe(card2);
      expect(container.contains(card1.element)).toBe(false);
    });

    it('updates all stats cards', () => {
      const grid = new StatsGrid(container);
      
      // Add initial cards
      grid.addStatsCard({ title: 'Stat 1', value: '1' });
      grid.addStatsCard({ title: 'Stat 2', value: '2' });
      
      // Update with new data
      const newStats = [
        { title: 'Updated Stat 1', value: '10' },
        { title: 'Updated Stat 2', value: '20' },
        { title: 'New Stat 3', value: '30' }
      ];
      
      grid.updateAllStats(newStats);
      
      expect(grid.statsCards).toHaveLength(3);
      expect(grid.statsCards[0].title).toBe('Updated Stat 1');
      expect(grid.statsCards[1].title).toBe('Updated Stat 2');
      expect(grid.statsCards[2].title).toBe('New Stat 3');
    });

    it('removes extra cards when updating with fewer stats', () => {
      const grid = new StatsGrid(container);
      
      // Add initial cards
      grid.addStatsCard({ title: 'Stat 1', value: '1' });
      grid.addStatsCard({ title: 'Stat 2', value: '2' });
      grid.addStatsCard({ title: 'Stat 3', value: '3' });
      
      // Update with fewer stats
      const newStats = [
        { title: 'Updated Stat 1', value: '10' }
      ];
      
      grid.updateAllStats(newStats);
      
      expect(grid.statsCards).toHaveLength(1);
      expect(grid.statsCards[0].title).toBe('Updated Stat 1');
    });

    it('clears all stats cards', () => {
      const grid = new StatsGrid(container);
      
      grid.addStatsCard({ title: 'Stat 1', value: '1' });
      grid.addStatsCard({ title: 'Stat 2', value: '2' });
      
      expect(grid.statsCards).toHaveLength(2);
      expect(container.children).toHaveLength(2);
      
      grid.clear();
      
      expect(grid.statsCards).toHaveLength(0);
      expect(container.children).toHaveLength(0);
    });

    it('handles string container selector', () => {
      container.id = 'test-container';
      
      const grid = new StatsGrid('#test-container');
      
      expect(grid.container).toBe(container);
    });

    it('handles invalid container gracefully', () => {
      const grid = new StatsGrid('#non-existent');
      
      expect(grid.container).toBeNull();
      expect(() => grid.addStatsCard({ title: 'Test', value: '1' })).not.toThrow();
    });
  });

  describe('Utility Functions', () => {
    it('createStatsCard function works correctly', () => {
      const card = createStatsCard({
        title: 'Test Card',
        value: '999'
      });
      
      expect(card).toBeInstanceOf(StatsCard);
      expect(card.title).toBe('Test Card');
      expect(card.value).toBe('999');
    });

    it('createStatsGrid function works correctly', () => {
      const grid = createStatsGrid(container, { columns: 2 });
      
      expect(grid).toBeInstanceOf(StatsGrid);
      expect(container.className).toContain('grid-cols-1 md:grid-cols-2');
    });
  });

  describe('initializeStatsCards', () => {
    it('initializes stats cards from data attributes', () => {
      container.innerHTML = `
        <div data-stats-card 
             data-title="Test Stat" 
             data-value="456" 
             data-description="Test description"
             data-trend='{"direction":"up","value":"+10%"}'>
        </div>
      `;
      
      initializeStatsCards();
      
      const card = container.querySelector('div');
      expect(card.className).toContain('stats-card');
      expect(card.innerHTML).toContain('Test Stat');
      expect(card.innerHTML).toContain('456');
      expect(card.innerHTML).toContain('Test description');
      expect(card.innerHTML).toContain('↗');
      expect(card.innerHTML).toContain('+10%');
    });

    it('handles missing data attributes gracefully', () => {
      container.innerHTML = `
        <div data-stats-card></div>
      `;
      
      expect(() => initializeStatsCards()).not.toThrow();
      
      const card = container.querySelector('div');
      expect(card.className).toContain('stats-card');
      expect(card.innerHTML).toContain('0'); // Default value
    });

    it('handles invalid trend JSON gracefully', () => {
      container.innerHTML = `
        <div data-stats-card 
             data-title="Test" 
             data-value="123"
             data-trend='invalid-json'>
        </div>
      `;
      
      expect(() => initializeStatsCards()).not.toThrow();
    });
  });

  describe('Accessibility', () => {
    it('maintains proper semantic structure', () => {
      const card = new StatsCard({
        title: 'Accessible Card',
        value: '100',
        description: 'Description text'
      });
      
      // Should have proper heading
      const title = card.element.querySelector('h3');
      expect(title).toBeTruthy();
      expect(title.textContent).toBe('Accessible Card');
      
      // Should have proper text hierarchy
      const value = card.element.querySelector('.text-3xl.font-bold');
      expect(value).toBeTruthy();
      
      const description = card.element.querySelector('.text-sm.text-muted-foreground');
      expect(description).toBeTruthy();
    });

    it('provides meaningful content for screen readers', () => {
      const card = new StatsCard({
        title: 'User Count',
        value: '1,234',
        description: 'Total registered users',
        trend: {
          direction: 'up',
          value: '+5%',
          positive: true
        }
      });
      
      // All important information should be in text content
      expect(card.element.textContent).toContain('User Count');
      expect(card.element.textContent).toContain('1,234');
      expect(card.element.textContent).toContain('Total registered users');
      expect(card.element.textContent).toContain('+5%');
    });
  });

  describe('Edge Cases', () => {
    it('handles empty or null values gracefully', () => {
      const card = new StatsCard({
        title: '',
        value: null,
        description: undefined
      });
      
      expect(card.title).toBe('');
      expect(card.value).toBe('0'); // Default value
      expect(card.description).toBeNull();
      expect(card.element).toBeTruthy();
    });

    it('handles trend without positive property', () => {
      const card = new StatsCard({
        title: 'Test',
        value: '100',
        trend: {
          direction: 'up',
          value: '+10%'
          // No positive property
        }
      });
      
      // Should default to positive for up trend
      expect(card.element.innerHTML).toContain('text-success');
    });

    it('handles very large numbers in animation', (done) => {
      const card = new StatsCard({
        title: 'Big Number',
        value: '1000000'
      });
      
      container.appendChild(card.element);
      
      card.animateValueChange('2000000', 100);
      
      setTimeout(() => {
        const valueElement = card.element.querySelector('.text-3xl.font-bold');
        expect(valueElement.textContent).toBe('2000000');
        done();
      }, 150);
    });

    it('handles decimal values in animation', (done) => {
      const card = new StatsCard({
        title: 'Percentage',
        value: '45.5%'
      });
      
      container.appendChild(card.element);
      
      card.animateValueChange('67.8%', 100);
      
      setTimeout(() => {
        const valueElement = card.element.querySelector('.text-3xl.font-bold');
        expect(valueElement.textContent).toBe('67.8%');
        done();
      }, 150);
    });
  });
});