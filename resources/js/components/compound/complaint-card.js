import { Card } from '../ui/card.js';
import { cn } from '../../lib/cn.js';

/**
 * ComplaintCard component for displaying complaint information
 */
export class ComplaintCard extends Card {
    constructor(complaint, options = {}) {
        const cardOptions = {
            variant: 'default',
            interactive: true,
            className: 'complaint-card',
            ...options
        };
        
        super(cardOptions);
        
        this.complaint = complaint;
        this.showActions = options.showActions || false;
        
        this.setupComplaintStructure();
        this.bindComplaintEvents();
    }
    
    /**
     * Set up the complaint card structure
     */
    setupComplaintStructure() {
        this.element.innerHTML = '';
        
        // Create header
        const header = this.createComplaintHeader();
        this.element.appendChild(header);
        
        // Create content
        const content = this.createComplaintContent();
        this.element.appendChild(content);
        
        // Create footer if actions are enabled
        if (this.showActions) {
            const footer = this.createComplaintFooter();
            this.element.appendChild(footer);
        }
    }
    
    /**
     * Create complaint header
     */
    createComplaintHeader() {
        const header = document.createElement('div');
        header.className = 'flex flex-col space-y-1.5 p-6';
        
        const headerContent = document.createElement('div');
        headerContent.className = 'flex items-start justify-between';
        
        // Title and description
        const titleSection = document.createElement('div');
        titleSection.className = 'flex-1';
        
        const title = document.createElement('h3');
        title.className = 'text-lg font-semibold leading-none tracking-tight';
        title.textContent = `#${this.complaint.id} - ${this.truncateText(this.complaint.title, 50)}`;
        
        const description = document.createElement('div');
        description.className = 'flex items-center space-x-2 text-sm text-muted-foreground mt-1';
        
        const location = document.createElement('span');
        location.textContent = this.complaint.location || 'Locatie niet opgegeven';
        
        const separator = document.createElement('span');
        separator.textContent = '•';
        
        const date = document.createElement('span');
        date.textContent = this.formatDate(this.complaint.created_at);
        
        description.appendChild(location);
        description.appendChild(separator);
        description.appendChild(date);
        
        titleSection.appendChild(title);
        titleSection.appendChild(description);
        
        headerContent.appendChild(titleSection);
        
        // Actions
        if (this.showActions) {
            const actions = document.createElement('div');
            actions.className = 'flex items-center space-x-2';
            
            const viewButton = document.createElement('button');
            viewButton.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-9 rounded-md px-3';
            viewButton.textContent = 'Bekijken';
            viewButton.onclick = () => this.viewComplaint();
            
            actions.appendChild(viewButton);
            headerContent.appendChild(actions);
        }
        
        header.appendChild(headerContent);
        return header;
    }
    
    /**
     * Create complaint content
     */
    createComplaintContent() {
        const content = document.createElement('div');
        content.className = 'p-6 pt-0';
        
        const contentWrapper = document.createElement('div');
        contentWrapper.className = 'space-y-4';
        
        // Status and Priority
        const statusRow = document.createElement('div');
        statusRow.className = 'flex items-center justify-between';
        
        const statusBadge = this.createStatusBadge();
        const priorityBadge = this.createPriorityBadge();
        
        statusRow.appendChild(statusBadge);
        statusRow.appendChild(priorityBadge);
        contentWrapper.appendChild(statusRow);
        
        // Description
        if (this.complaint.description) {
            const descriptionP = document.createElement('p');
            descriptionP.className = 'text-sm text-muted-foreground';
            descriptionP.textContent = this.truncateText(this.complaint.description, 150);
            contentWrapper.appendChild(descriptionP);
        }
        
        // Category
        if (this.complaint.category) {
            const categoryDiv = document.createElement('div');
            categoryDiv.className = 'flex items-center space-x-2';
            
            const categoryLabel = document.createElement('span');
            categoryLabel.className = 'text-xs text-muted-foreground';
            categoryLabel.textContent = 'Categorie:';
            
            const categoryBadge = document.createElement('span');
            categoryBadge.className = 'inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-secondary text-secondary-foreground';
            categoryBadge.textContent = this.complaint.category;
            
            categoryDiv.appendChild(categoryLabel);
            categoryDiv.appendChild(categoryBadge);
            contentWrapper.appendChild(categoryDiv);
        }
        
        // Photos indicator
        if (this.complaint.photos && this.complaint.photos.length > 0) {
            const photosDiv = document.createElement('div');
            photosDiv.className = 'flex items-center space-x-1 text-xs text-muted-foreground';
            
            const icon = document.createElement('svg');
            icon.className = 'h-4 w-4';
            icon.setAttribute('fill', 'none');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('viewBox', '0 0 24 24');
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>';
            
            const text = document.createElement('span');
            text.textContent = `${this.complaint.photos.length} foto('s)`;
            
            photosDiv.appendChild(icon);
            photosDiv.appendChild(text);
            contentWrapper.appendChild(photosDiv);
        }
        
        content.appendChild(contentWrapper);
        return content;
    }
    
    /**
     * Create complaint footer with actions
     */
    createComplaintFooter() {
        const footer = document.createElement('div');
        footer.className = 'flex items-center p-6 pt-0';
        
        const footerContent = document.createElement('div');
        footerContent.className = 'flex items-center justify-between w-full';
        
        // Action buttons
        const actions = document.createElement('div');
        actions.className = 'flex items-center space-x-2';
        
        if (this.complaint.status !== 'resolved' && this.complaint.status !== 'closed') {
            const inProgressButton = document.createElement('button');
            inProgressButton.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 rounded-md px-3';
            inProgressButton.textContent = 'In behandeling';
            inProgressButton.onclick = () => this.updateStatus('in-progress');
            
            const resolveButton = document.createElement('button');
            resolveButton.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 rounded-md px-3';
            resolveButton.textContent = 'Oplossen';
            resolveButton.onclick = () => this.updateStatus('resolved');
            
            actions.appendChild(inProgressButton);
            actions.appendChild(resolveButton);
        }
        
        // Map button
        const mapButton = document.createElement('button');
        mapButton.className = 'inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-accent hover:text-accent-foreground h-9 rounded-md px-3';
        mapButton.textContent = 'Toon op kaart';
        mapButton.onclick = () => this.showOnMap();
        
        footerContent.appendChild(actions);
        footerContent.appendChild(mapButton);
        footer.appendChild(footerContent);
        
        return footer;
    }
    
    /**
     * Create status badge
     */
    createStatusBadge() {
        const statusColors = {
            'open': 'bg-yellow-100 text-yellow-800',
            'in-progress': 'bg-blue-100 text-blue-800',
            'resolved': 'bg-green-100 text-green-800',
            'closed': 'bg-gray-100 text-gray-800'
        };
        
        const badge = document.createElement('span');
        badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColors[this.complaint.status] || statusColors['open']}`;
        badge.textContent = this.capitalizeFirst(this.complaint.status || 'open');
        
        return badge;
    }
    
    /**
     * Create priority badge
     */
    createPriorityBadge() {
        const priorityColors = {
            'low': 'bg-gray-100 text-gray-800',
            'medium': 'bg-yellow-100 text-yellow-800',
            'high': 'bg-red-100 text-red-800'
        };
        
        const badge = document.createElement('span');
        badge.className = `inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${priorityColors[this.complaint.priority] || priorityColors['medium']}`;
        badge.textContent = `${this.capitalizeFirst(this.complaint.priority || 'medium')} prioriteit`;
        
        return badge;
    }
    
    /**
     * Bind complaint-specific events
     */
    bindComplaintEvents() {
        // Set up onClick handler for the parent Card class
        this.options.onClick = (event) => {
            // Only trigger if not clicking on action buttons
            if (!event.target.closest('button')) {
                this.viewComplaint();
            }
        };
        
        // Re-bind events to include the onClick handler
        this.bindEvents();
    }
    
    /**
     * View complaint details
     */
    viewComplaint() {
        if (typeof window.viewComplaint === 'function') {
            window.viewComplaint(this.complaint.id);
        } else {
            console.log('Viewing complaint:', this.complaint.id);
        }
    }
    
    /**
     * Update complaint status
     */
    updateStatus(newStatus) {
        if (typeof window.updateComplaintStatus === 'function') {
            window.updateComplaintStatus(this.complaint.id, newStatus);
        } else {
            console.log('Updating complaint status:', this.complaint.id, newStatus);
        }
        
        // Update local state
        this.complaint.status = newStatus;
        this.setupComplaintStructure();
    }
    
    /**
     * Show complaint on map
     */
    showOnMap() {
        if (typeof window.showComplaintOnMap === 'function') {
            window.showComplaintOnMap(this.complaint.latitude, this.complaint.longitude);
        } else {
            console.log('Showing complaint on map:', this.complaint.latitude, this.complaint.longitude);
        }
    }
    
    /**
     * Utility methods
     */
    truncateText(text, length) {
        if (!text) return '';
        return text.length > length ? text.substring(0, length) + '...' : text;
    }
    
    capitalizeFirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
    
    formatDate(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return date.toLocaleDateString('nl-NL', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
}

/**
 * Create a complaint card from complaint data
 */
export function createComplaintCard(complaint, options = {}) {
    return new ComplaintCard(complaint, options);
}

/**
 * Initialize complaint cards from existing elements
 */
export function initializeComplaintCards() {
    const cards = document.querySelectorAll('[data-complaint-card]');
    
    cards.forEach(cardElement => {
        const complaintData = JSON.parse(cardElement.dataset.complaint || '{}');
        const options = {
            showActions: cardElement.dataset.showActions === 'true'
        };
        
        const complaintCard = new ComplaintCard(complaintData, options);
        
        if (cardElement.parentNode) {
            cardElement.parentNode.replaceChild(complaintCard.element, cardElement);
        }
    });
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeComplaintCards);
}