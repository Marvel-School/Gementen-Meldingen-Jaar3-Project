import { describe, it, expect, vi, beforeEach } from 'vitest';
import { Card, initializeCards, cardVariants, createCard, createStatsCard, createComplaintCard } from '../../../../resources/js/components/ui/card.js';

describe('Card Component', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  describe('Card Class', () => {
    it('creates a card element with default properties', () => {
      const card = new Card();
      
      expect(card.element.tagName).toBe('DIV');
      expect(card.options.variant).toBe('default');
      expect(card.options.interactive).toBe(false);
      expect(card.element.className).toContain('rounded-lg');
      expect(card.element.className).toContain('border');
      expect(card.element.className).toContain('bg-card');
      expect(card.element.className).toContain('text-card-foreground');
      expect(card.element.className).toContain('shadow-sm');
    });

    it('applies correct variant classes', () => {
      const elevatedCard = new Card({ variant: 'elevated' });
      const outlinedCard = new Card({ variant: 'outlined' });
      
      expect(elevatedCard.element.className).toContain('shadow-md');
      expect(outlinedCard.element.className).toContain('border-2');
    });

    it('applies interactive classes when interactive is true', () => {
      const card = new Card({ interactive: true });
      
      expect(card.element.className).toContain('cursor-pointer');
      expect(card.element.className).toContain('transition-all');
      expect(card.element.className).toContain('hover:shadow-md');
      expect(card.element.className).toContain('hover:scale-[1.02]');
    });

    it('creates header when provided', () => {
      const card = new Card({ 
        header: { title: 'Test Title', description: 'Test Description' }
      });
      
      const header = card.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6');
      expect(header).toBeTruthy();
      
      const title = header.querySelector('h3');
      expect(title.textContent).toBe('Test Title');
      
      const description = header.querySelector('p');
      expect(description.textContent).toBe('Test Description');
    });

    it('creates content section', () => {
      const card = new Card({ content: 'Test content' });
      
      const content = card.element.querySelector('.p-6.pt-0');
      expect(content).toBeTruthy();
      expect(content.innerHTML).toContain('Test content');
    });

    it('creates footer when provided', () => {
      const card = new Card({ footer: 'Test footer' });
      
      const footer = card.element.querySelector('.flex.items-center.p-6.pt-0');
      expect(footer).toBeTruthy();
      expect(footer.innerHTML).toContain('Test footer');
    });

    it('handles string header content', () => {
      const card = new Card({ header: '<h2>String Header</h2>' });
      
      const header = card.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6');
      expect(header.innerHTML).toContain('<h2>String Header</h2>');
    });

    it('handles HTMLElement content', () => {
      const contentElement = document.createElement('p');
      contentElement.textContent = 'Element content';
      
      const card = new Card({ content: contentElement });
      
      const content = card.element.querySelector('.p-6.pt-0');
      expect(content.contains(contentElement)).toBe(true);
    });

    it('handles click events when interactive', () => {
      const mockClick = vi.fn();
      const card = new Card({ 
        interactive: true, 
        onClick: mockClick 
      });
      
      card.element.click();
      
      expect(mockClick).toHaveBeenCalledWith(expect.any(Event), card);
    });

    it('handles hover events', () => {
      const mockHover = vi.fn();
      const card = new Card({ onHover: mockHover });
      
      // Simulate mouseenter
      const enterEvent = new MouseEvent('mouseenter');
      card.element.dispatchEvent(enterEvent);
      
      expect(mockHover).toHaveBeenCalledWith(enterEvent, card, 'enter');
      
      // Simulate mouseleave
      const leaveEvent = new MouseEvent('mouseleave');
      card.element.dispatchEvent(leaveEvent);
      
      expect(mockHover).toHaveBeenCalledWith(leaveEvent, card, 'leave');
    });

    it('adds keyboard support for interactive cards', () => {
      const mockClick = vi.fn();
      const card = new Card({ 
        interactive: true, 
        onClick: mockClick 
      });
      
      expect(card.element.getAttribute('tabindex')).toBe('0');
      expect(card.element.getAttribute('role')).toBe('button');
      
      // Test Enter key
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      card.element.dispatchEvent(enterEvent);
      
      expect(mockClick).toHaveBeenCalledWith(enterEvent, card);
      
      // Test Space key
      const spaceEvent = new KeyboardEvent('keydown', { key: ' ' });
      card.element.dispatchEvent(spaceEvent);
      
      expect(mockClick).toHaveBeenCalledWith(spaceEvent, card);
    });

    it('updates content correctly', () => {
      const card = new Card({ content: 'Initial content' });
      
      card.updateContent('Updated content');
      
      const content = card.element.querySelector('.p-6.pt-0');
      expect(content.innerHTML).toBe('Updated content');
      expect(card.options.content).toBe('Updated content');
    });

    it('updates header correctly', () => {
      const card = new Card({ header: { title: 'Initial' } });
      
      card.updateHeader({ title: 'Updated', description: 'New description' });
      
      const header = card.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6');
      expect(header.querySelector('h3').textContent).toBe('Updated');
      expect(header.querySelector('p').textContent).toBe('New description');
    });

    it('updates footer correctly', () => {
      const card = new Card({ footer: 'Initial footer' });
      
      card.updateFooter('Updated footer');
      
      const footer = card.element.querySelector('.flex.items-center.p-6.pt-0');
      expect(footer.innerHTML).toContain('Updated footer');
    });

    it('handles loading state correctly', () => {
      const card = new Card();
      
      card.setLoading(true);
      
      expect(card.element.className).toContain('opacity-50');
      expect(card.element.className).toContain('pointer-events-none');
      expect(card.element.querySelector('.card-loading-spinner')).toBeTruthy();
      expect(card.element.style.position).toBe('relative');
      
      card.setLoading(false);
      
      expect(card.element.className).not.toContain('opacity-50');
      expect(card.element.className).not.toContain('pointer-events-none');
      expect(card.element.querySelector('.card-loading-spinner')).toBeFalsy();
    });

    it('adds and removes CSS classes', () => {
      const card = new Card();
      
      card.addClass('test-class');
      expect(card.element.className).toContain('test-class');
      
      card.removeClass('test-class');
      expect(card.element.className).not.toContain('test-class');
      
      card.toggleClass('toggle-class');
      expect(card.element.className).toContain('toggle-class');
      
      card.toggleClass('toggle-class');
      expect(card.element.className).not.toContain('toggle-class');
    });

    it('destroys the card correctly', () => {
      const card = new Card();
      container.appendChild(card.element);
      
      expect(container.contains(card.element)).toBe(true);
      
      card.destroy();
      
      expect(container.contains(card.element)).toBe(false);
    });
  });

  describe('Card Variants', () => {
    it('has all required variants', () => {
      const expectedVariants = ['default', 'elevated', 'outlined'];
      
      expectedVariants.forEach(variant => {
        expect(cardVariants).toHaveProperty(variant);
        expect(typeof cardVariants[variant]).toBe('string');
      });
    });

    it('applies variant classes correctly', () => {
      const defaultCard = new Card({ variant: 'default' });
      const elevatedCard = new Card({ variant: 'elevated' });
      const outlinedCard = new Card({ variant: 'outlined' });
      
      expect(elevatedCard.element.className).toContain('shadow-md');
      expect(outlinedCard.element.className).toContain('border-2');
      // Default variant has empty string, so no additional classes
      expect(defaultCard.element.className).not.toContain('shadow-md');
      expect(defaultCard.element.className).not.toContain('border-2');
    });
  });

  describe('Utility Functions', () => {
    it('createCard function works correctly', () => {
      const card = createCard({ 
        variant: 'elevated', 
        content: 'Test content' 
      });
      
      expect(card).toBeInstanceOf(Card);
      expect(card.element.className).toContain('shadow-md');
    });

    it('createStatsCard function creates proper stats card', () => {
      const statsCard = createStatsCard({
        title: 'Total Users',
        value: '1,234',
        description: 'Active users this month',
        trend: { direction: 'up', value: '+12%' },
        icon: '<svg>icon</svg>'
      });
      
      expect(statsCard).toBeInstanceOf(Card);
      expect(statsCard.element.innerHTML).toContain('Total Users');
      expect(statsCard.element.innerHTML).toContain('1,234');
      expect(statsCard.element.innerHTML).toContain('Active users this month');
      expect(statsCard.element.innerHTML).toContain('↗');
      expect(statsCard.element.innerHTML).toContain('+12%');
      expect(statsCard.element.innerHTML).toContain('<svg>icon</svg>');
    });

    it('createComplaintCard function creates proper complaint card', () => {
      const complaintCard = createComplaintCard({
        id: 123,
        title: 'Broken streetlight',
        status: 'open',
        date: '2024-01-15',
        location: 'Main Street',
        priority: 'high'
      });
      
      expect(complaintCard).toBeInstanceOf(Card);
      expect(complaintCard.element.innerHTML).toContain('#123 - Broken streetlight');
      expect(complaintCard.element.innerHTML).toContain('Main Street • 2024-01-15');
      expect(complaintCard.element.innerHTML).toContain('open');
      expect(complaintCard.element.innerHTML).toContain('high priority');
      expect(complaintCard.options.interactive).toBe(true);
    });
  });

  describe('initializeCards', () => {
    it('initializes cards with data-card attribute', () => {
      container.innerHTML = `
        <div data-card data-variant="elevated" data-interactive="true">
          <p>Test card content</p>
        </div>
      `;
      
      initializeCards();
      
      const card = container.querySelector('div');
      expect(card.className).toContain('shadow-md');
      expect(card.className).toContain('cursor-pointer');
      expect(card.innerHTML).toContain('Test card content');
    });

    it('preserves existing attributes', () => {
      container.innerHTML = `
        <div data-card id="test-card" class="custom-class" data-custom="value">
          Content
        </div>
      `;
      
      initializeCards();
      
      const card = container.querySelector('div');
      expect(card.id).toBe('test-card');
      expect(card.dataset.custom).toBe('value');
    });

    it('handles interactive cards from data attribute', () => {
      container.innerHTML = `
        <div data-card data-interactive="true">Interactive Card</div>
      `;
      
      initializeCards();
      
      const card = container.querySelector('div');
      expect(card.className).toContain('cursor-pointer');
      expect(card.getAttribute('tabindex')).toBe('0');
      expect(card.getAttribute('role')).toBe('button');
    });
  });

  describe('Accessibility', () => {
    it('has proper focus styles for interactive cards', () => {
      const card = new Card({ interactive: true, onClick: vi.fn() });
      
      expect(card.element.getAttribute('tabindex')).toBe('0');
      expect(card.element.getAttribute('role')).toBe('button');
    });

    it('supports keyboard navigation', () => {
      const mockClick = vi.fn();
      const card = new Card({ interactive: true, onClick: mockClick });
      
      // Test Enter key
      const enterEvent = new KeyboardEvent('keydown', { key: 'Enter' });
      Object.defineProperty(enterEvent, 'preventDefault', { value: vi.fn() });
      card.element.dispatchEvent(enterEvent);
      
      expect(enterEvent.preventDefault).toHaveBeenCalled();
      expect(mockClick).toHaveBeenCalled();
    });

    it('maintains semantic structure', () => {
      const card = new Card({
        header: { title: 'Card Title', description: 'Card Description' },
        content: 'Card content'
      });
      
      const title = card.element.querySelector('h3');
      const description = card.element.querySelector('p');
      
      expect(title).toBeTruthy();
      expect(description).toBeTruthy();
      expect(title.textContent).toBe('Card Title');
    });
  });

  describe('Loading State', () => {
    it('shows loading spinner when loading', () => {
      const card = new Card();
      
      card.setLoading(true);
      
      const spinner = card.element.querySelector('.card-loading-spinner');
      expect(spinner).toBeTruthy();
      expect(spinner.innerHTML).toContain('animate-spin');
    });

    it('disables interactions when loading', () => {
      const card = new Card();
      
      card.setLoading(true);
      
      expect(card.element.className).toContain('pointer-events-none');
      expect(card.element.className).toContain('opacity-50');
    });

    it('removes loading state correctly', () => {
      const card = new Card();
      
      card.setLoading(true);
      expect(card.element.querySelector('.card-loading-spinner')).toBeTruthy();
      
      card.setLoading(false);
      expect(card.element.querySelector('.card-loading-spinner')).toBeFalsy();
      expect(card.element.className).not.toContain('pointer-events-none');
      expect(card.element.className).not.toContain('opacity-50');
    });
  });

  describe('Custom Classes', () => {
    it('applies custom classes', () => {
      const card = new Card({ className: 'custom-class another-class' });
      
      expect(card.element.className).toContain('custom-class');
      expect(card.element.className).toContain('another-class');
    });

    it('merges classes properly with cn utility', () => {
      const card = new Card({ 
        variant: 'elevated', 
        className: 'shadow-lg' // This should be merged properly
      });
      
      // The cn utility should properly merge classes, with custom classes taking precedence
      expect(card.element.className).toContain('shadow-lg'); // From custom class
    });
  });

  describe('Content Updates', () => {
    it('updates content with string', () => {
      const card = new Card({ content: 'Initial' });
      
      card.updateContent('Updated string content');
      
      const content = card.element.querySelector('.p-6.pt-0');
      expect(content.innerHTML).toBe('Updated string content');
    });

    it('updates content with HTMLElement', () => {
      const card = new Card({ content: 'Initial' });
      const newElement = document.createElement('span');
      newElement.textContent = 'New element';
      
      card.updateContent(newElement);
      
      const content = card.element.querySelector('.p-6.pt-0');
      expect(content.contains(newElement)).toBe(true);
    });

    it('removes existing header when updating with null', () => {
      const card = new Card({ header: { title: 'Initial' } });
      
      expect(card.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6')).toBeTruthy();
      
      card.updateHeader(null);
      
      expect(card.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6')).toBeFalsy();
    });

    it('removes existing footer when updating with null', () => {
      const card = new Card({ footer: 'Initial footer' });
      
      expect(card.element.querySelector('.flex.items-center.p-6.pt-0')).toBeTruthy();
      
      card.updateFooter(null);
      
      expect(card.element.querySelector('.flex.items-center.p-6.pt-0')).toBeFalsy();
    });
  });
});