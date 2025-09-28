import { describe, it, expect, vi, beforeEach } from 'vitest';
import { ComplaintCard, createComplaintCard, initializeComplaintCards } from '../../../../resources/js/components/compound/complaint-card.js';

describe('ComplaintCard Component', () => {
  let container;
  let mockComplaint;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
    
    mockComplaint = {
      id: 123,
      title: 'Broken streetlight on Main Street',
      description: 'The streetlight has been flickering for weeks and now it is completely dark.',
      status: 'open',
      priority: 'high',
      category: 'Infrastructure',
      location: 'Main Street 45, Amsterdam',
      created_at: '2024-01-15T10:30:00Z',
      latitude: 52.3676,
      longitude: 4.9041,
      photos: [
        { id: 1, url: 'photo1.jpg' },
        { id: 2, url: 'photo2.jpg' }
      ]
    };
  });

  describe('ComplaintCard Class', () => {
    it('creates a complaint card with proper structure', () => {
      const card = new ComplaintCard(mockComplaint);
      
      expect(card.element.tagName).toBe('DIV');
      expect(card.element.className).toContain('complaint-card');
      expect(card.options.interactive).toBe(true);
      expect(card.complaint).toBe(mockComplaint);
    });

    it('displays complaint information correctly', () => {
      const card = new ComplaintCard(mockComplaint);
      
      // Check title
      expect(card.element.innerHTML).toContain('#123 - Broken streetlight on Main Street');
      
      // Check location and date
      expect(card.element.innerHTML).toContain('Main Street 45, Amsterdam');
      
      // Check status badge
      expect(card.element.innerHTML).toContain('Open');
      
      // Check priority badge
      expect(card.element.innerHTML).toContain('High prioriteit');
      
      // Check category
      expect(card.element.innerHTML).toContain('Infrastructure');
      
      // Check photos indicator
      expect(card.element.innerHTML).toContain('2 foto(\'s)');
    });

    it('truncates long titles correctly', () => {
      const longTitleComplaint = {
        ...mockComplaint,
        title: 'This is a very long complaint title that should be truncated because it exceeds the maximum length'
      };
      
      const card = new ComplaintCard(longTitleComplaint);
      
      expect(card.element.innerHTML).toContain('This is a very long complaint title that should be...');
    });

    it('truncates long descriptions correctly', () => {
      const longDescComplaint = {
        ...mockComplaint,
        description: 'This is a very long description that should be truncated because it exceeds the maximum length of 150 characters and we need to make sure it displays properly without breaking the layout of the card component.'
      };
      
      const card = new ComplaintCard(longDescComplaint);
      
      expect(card.element.innerHTML).toContain('This is a very long description that should be truncated because it exceeds the maximum length of 150 characters and we need to make sure it displays ...');
    });

    it('handles missing optional fields gracefully', () => {
      const minimalComplaint = {
        id: 456,
        title: 'Simple complaint',
        status: 'open',
        created_at: '2024-01-15T10:30:00Z'
      };
      
      const card = new ComplaintCard(minimalComplaint);
      
      expect(card.element.innerHTML).toContain('#456 - Simple complaint');
      expect(card.element.innerHTML).toContain('Locatie niet opgegeven');
      expect(card.element.innerHTML).not.toContain('Categorie:');
    });

    it('displays action buttons when showActions is true', () => {
      const card = new ComplaintCard(mockComplaint, { showActions: true });
      
      expect(card.element.innerHTML).toContain('Bekijken');
      expect(card.element.innerHTML).toContain('In behandeling');
      expect(card.element.innerHTML).toContain('Oplossen');
      expect(card.element.innerHTML).toContain('Toon op kaart');
    });

    it('hides action buttons for resolved complaints', () => {
      const resolvedComplaint = { ...mockComplaint, status: 'resolved' };
      const card = new ComplaintCard(resolvedComplaint, { showActions: true });
      
      expect(card.element.innerHTML).toContain('Bekijken');
      expect(card.element.innerHTML).toContain('Toon op kaart');
      expect(card.element.innerHTML).not.toContain('In behandeling');
      expect(card.element.innerHTML).not.toContain('Oplossen');
    });

    it('applies correct status badge colors', () => {
      const statuses = ['open', 'in-progress', 'resolved', 'closed'];
      const expectedColors = [
        'bg-yellow-100 text-yellow-800',
        'bg-blue-100 text-blue-800',
        'bg-green-100 text-green-800',
        'bg-gray-100 text-gray-800'
      ];
      
      statuses.forEach((status, index) => {
        const complaint = { ...mockComplaint, status };
        const card = new ComplaintCard(complaint);
        
        const statusBadge = card.element.querySelector('.bg-yellow-100, .bg-blue-100, .bg-green-100, .bg-gray-100');
        expect(statusBadge.className).toContain(expectedColors[index].split(' ')[0]);
      });
    });

    it('applies correct priority badge colors', () => {
      const priorities = ['low', 'medium', 'high'];
      const expectedColors = [
        'bg-gray-100 text-gray-800',
        'bg-yellow-100 text-yellow-800',
        'bg-red-100 text-red-800'
      ];
      
      priorities.forEach((priority, index) => {
        const complaint = { ...mockComplaint, priority };
        const card = new ComplaintCard(complaint);
        
        const priorityBadges = card.element.querySelectorAll('.bg-gray-100, .bg-yellow-100, .bg-red-100');
        const priorityBadge = Array.from(priorityBadges).find(badge => 
          badge.textContent.includes('prioriteit')
        );
        expect(priorityBadge.className).toContain(expectedColors[index].split(' ')[0]);
      });
    });

    it('formats date correctly', () => {
      const card = new ComplaintCard(mockComplaint);
      
      // The formatDate method should format to Dutch locale
      expect(card.element.innerHTML).toMatch(/\d{2}-\d{2}-\d{4}, \d{2}:\d{2}/);
    });

    it('handles click events for viewing complaint', () => {
      // Mock the global function
      window.viewComplaint = vi.fn();
      
      const card = new ComplaintCard(mockComplaint);
      
      // Click on the card (not on a button)
      card.element.click();
      
      expect(window.viewComplaint).toHaveBeenCalledWith(123);
      
      // Clean up
      delete window.viewComplaint;
    });

    it('handles status update actions', () => {
      // Mock the global function
      window.updateComplaintStatus = vi.fn();
      
      const card = new ComplaintCard(mockComplaint, { showActions: true });
      
      // Find and click the "In behandeling" button
      const inProgressButton = Array.from(card.element.querySelectorAll('button'))
        .find(btn => btn.textContent === 'In behandeling');
      
      inProgressButton.click();
      
      expect(window.updateComplaintStatus).toHaveBeenCalledWith(123, 'in-progress');
      
      // Clean up
      delete window.updateComplaintStatus;
    });

    it('handles map view action', () => {
      // Mock the global function
      window.showComplaintOnMap = vi.fn();
      
      const card = new ComplaintCard(mockComplaint, { showActions: true });
      
      // Find and click the "Toon op kaart" button
      const mapButton = Array.from(card.element.querySelectorAll('button'))
        .find(btn => btn.textContent === 'Toon op kaart');
      
      mapButton.click();
      
      expect(window.showComplaintOnMap).toHaveBeenCalledWith(52.3676, 4.9041);
      
      // Clean up
      delete window.showComplaintOnMap;
    });

    it('updates status and rebuilds structure', () => {
      const card = new ComplaintCard(mockComplaint, { showActions: true });
      
      // Initially should show action buttons
      expect(card.element.innerHTML).toContain('In behandeling');
      
      // Update status to resolved
      card.updateStatus('resolved');
      
      // Should update internal state
      expect(card.complaint.status).toBe('resolved');
      
      // Should rebuild structure without action buttons
      expect(card.element.innerHTML).not.toContain('In behandeling');
      expect(card.element.innerHTML).not.toContain('Oplossen');
    });
  });

  describe('Utility Functions', () => {
    it('createComplaintCard function works correctly', () => {
      const card = createComplaintCard(mockComplaint, { showActions: true });
      
      expect(card).toBeInstanceOf(ComplaintCard);
      expect(card.showActions).toBe(true);
    });

    it('capitalizeFirst utility works correctly', () => {
      const card = new ComplaintCard(mockComplaint);
      
      expect(card.capitalizeFirst('test')).toBe('Test');
      expect(card.capitalizeFirst('')).toBe('');
      expect(card.capitalizeFirst(null)).toBe('');
    });

    it('truncateText utility works correctly', () => {
      const card = new ComplaintCard(mockComplaint);
      
      expect(card.truncateText('Short text', 20)).toBe('Short text');
      expect(card.truncateText('This is a very long text', 10)).toBe('This is a ...');
      expect(card.truncateText('', 10)).toBe('');
      expect(card.truncateText(null, 10)).toBe('');
    });
  });

  describe('initializeComplaintCards', () => {
    it('initializes complaint cards from data attributes', () => {
      const complaintData = JSON.stringify(mockComplaint);
      
      container.innerHTML = `
        <div data-complaint-card data-complaint='${complaintData}' data-show-actions="true">
        </div>
      `;
      
      initializeComplaintCards();
      
      const card = container.querySelector('div');
      expect(card.className).toContain('complaint-card');
      expect(card.innerHTML).toContain('#123 - Broken streetlight on Main Street');
      expect(card.innerHTML).toContain('Bekijken');
    });

    it('handles missing complaint data gracefully', () => {
      container.innerHTML = `
        <div data-complaint-card data-show-actions="false">
        </div>
      `;
      
      expect(() => initializeComplaintCards()).not.toThrow();
    });
  });

  describe('Accessibility', () => {
    it('maintains proper semantic structure', () => {
      const card = new ComplaintCard(mockComplaint);
      
      // Should have proper heading structure
      const title = card.element.querySelector('h3');
      expect(title).toBeTruthy();
      expect(title.textContent).toContain('#123');
    });

    it('provides keyboard navigation for interactive elements', () => {
      const card = new ComplaintCard(mockComplaint, { showActions: true });
      
      // All buttons should be focusable
      const buttons = card.element.querySelectorAll('button');
      buttons.forEach(button => {
        expect(button.tabIndex).not.toBe(-1);
      });
    });

    it('has proper ARIA attributes for interactive card', () => {
      const card = new ComplaintCard(mockComplaint);
      
      // Interactive cards should have proper ARIA attributes
      expect(card.element.getAttribute('tabindex')).toBe('0');
      expect(card.element.getAttribute('role')).toBe('button');
    });
  });

  describe('Edge Cases', () => {
    it('handles complaint without photos', () => {
      const noPhotosComplaint = { ...mockComplaint, photos: [] };
      const card = new ComplaintCard(noPhotosComplaint);
      
      expect(card.element.innerHTML).not.toContain('foto(\'s)');
    });

    it('handles complaint with null photos', () => {
      const nullPhotosComplaint = { ...mockComplaint, photos: null };
      const card = new ComplaintCard(nullPhotosComplaint);
      
      expect(card.element.innerHTML).not.toContain('foto(\'s)');
    });

    it('handles complaint without location', () => {
      const noLocationComplaint = { ...mockComplaint, location: null };
      const card = new ComplaintCard(noLocationComplaint);
      
      expect(card.element.innerHTML).toContain('Locatie niet opgegeven');
    });

    it('handles complaint without description', () => {
      const noDescComplaint = { ...mockComplaint, description: null };
      const card = new ComplaintCard(noDescComplaint);
      
      // Should not have description paragraph
      const descriptions = Array.from(card.element.querySelectorAll('p'))
        .filter(p => p.className.includes('text-muted-foreground') && 
                     !p.textContent.includes('Categorie:'));
      
      expect(descriptions.length).toBe(0);
    });

    it('handles complaint without category', () => {
      const noCategoryComplaint = { ...mockComplaint, category: null };
      const card = new ComplaintCard(noCategoryComplaint);
      
      expect(card.element.innerHTML).not.toContain('Categorie:');
    });

    it('handles invalid date gracefully', () => {
      const invalidDateComplaint = { ...mockComplaint, created_at: 'invalid-date' };
      const card = new ComplaintCard(invalidDateComplaint);
      
      // Should not throw error and should handle gracefully
      expect(card.element).toBeTruthy();
    });
  });
});