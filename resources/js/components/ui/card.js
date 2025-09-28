import { cn } from '../../lib/cn.js';

/**
 * Card component class for enhanced functionality
 * Provides programmatic card creation and interaction handling
 */
export class Card {
    constructor(options = {}) {
        this.options = {
            variant: 'default',
            className: '',
            header: null,
            content: '',
            footer: null,
            onClick: null,
            onHover: null,
            interactive: false,
            ...options
        };
        
        this.element = this.createElement();
        this.bindEvents();
    }
    
    /**
     * Create the card element with appropriate classes and structure
     */
    createElement() {
        const card = document.createElement('div');
        
        // Apply classes
        card.className = this.getClasses();
        
        // Set up structure
        this.setupStructure(card);
        
        return card;
    }
    
    /**
     * Get computed classes for the card
     */
    getClasses() {
        const baseClasses = 'rounded-lg border bg-card text-card-foreground shadow-sm';
        
        const variantClasses = {
            default: '',
            elevated: 'shadow-md',
            outlined: 'border-2'
        };
        
        const interactiveClasses = this.options.interactive 
            ? 'cursor-pointer transition-all hover:shadow-md hover:scale-[1.02]' 
            : '';
        
        return cn(
            baseClasses,
            variantClasses[this.options.variant] || '',
            interactiveClasses,
            this.options.className
        );
    }
    
    /**
     * Set up the card structure with header, content, and footer
     */
    setupStructure(card) {
        // Create header if provided
        if (this.options.header) {
            const header = this.createHeader();
            card.appendChild(header);
        }
        
        // Create content section
        const content = this.createContent();
        card.appendChild(content);
        
        // Create footer if provided
        if (this.options.footer) {
            const footer = this.createFooter();
            card.appendChild(footer);
        }
    }
    
    /**
     * Create card header element
     */
    createHeader() {
        const header = document.createElement('div');
        header.className = 'flex flex-col space-y-1.5 p-6';
        
        if (typeof this.options.header === 'string') {
            header.innerHTML = this.options.header;
        } else if (this.options.header instanceof HTMLElement) {
            header.appendChild(this.options.header);
        } else if (this.options.header && typeof this.options.header === 'object') {
            // Handle structured header with title and description
            if (this.options.header.title) {
                const title = document.createElement('h3');
                title.className = 'text-2xl font-semibold leading-none tracking-tight';
                title.textContent = this.options.header.title;
                header.appendChild(title);
            }
            
            if (this.options.header.description) {
                const description = document.createElement('p');
                description.className = 'text-sm text-muted-foreground';
                description.textContent = this.options.header.description;
                header.appendChild(description);
            }
        }
        
        return header;
    }
    
    /**
     * Create card content element
     */
    createContent() {
        const content = document.createElement('div');
        content.className = 'p-6 pt-0';
        
        if (typeof this.options.content === 'string') {
            content.innerHTML = this.options.content;
        } else if (this.options.content instanceof HTMLElement) {
            content.appendChild(this.options.content);
        }
        
        return content;
    }
    
    /**
     * Create card footer element
     */
    createFooter() {
        const footer = document.createElement('div');
        footer.className = 'flex items-center p-6 pt-0';
        
        if (typeof this.options.footer === 'string') {
            footer.innerHTML = this.options.footer;
        } else if (this.options.footer instanceof HTMLElement) {
            footer.appendChild(this.options.footer);
        }
        
        return footer;
    }
    
    /**
     * Bind event listeners
     */
    bindEvents() {
        if (this.options.onClick) {
            this.element.addEventListener('click', (event) => {
                this.options.onClick(event, this);
            });
        }
        
        if (this.options.onHover) {
            this.element.addEventListener('mouseenter', (event) => {
                this.options.onHover(event, this, 'enter');
            });
            
            this.element.addEventListener('mouseleave', (event) => {
                this.options.onHover(event, this, 'leave');
            });
        }
        
        // Add keyboard support for interactive cards
        if (this.options.interactive) {
            this.element.setAttribute('tabindex', '0');
            this.element.setAttribute('role', 'button');
            
            if (this.options.onClick) {
                this.element.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        this.options.onClick(event, this);
                    }
                });
            }
        }
    }
    
    /**
     * Update card content
     */
    updateContent(newContent) {
        const contentElement = this.element.querySelector('.p-6.pt-0');
        if (contentElement) {
            if (typeof newContent === 'string') {
                contentElement.innerHTML = newContent;
            } else if (newContent instanceof HTMLElement) {
                contentElement.innerHTML = '';
                contentElement.appendChild(newContent);
            }
        }
        this.options.content = newContent;
    }
    
    /**
     * Update card header
     */
    updateHeader(newHeader) {
        const existingHeader = this.element.querySelector('.flex.flex-col.space-y-1\\.5.p-6');
        
        if (existingHeader) {
            existingHeader.remove();
        }
        
        if (newHeader) {
            this.options.header = newHeader;
            const header = this.createHeader();
            this.element.insertBefore(header, this.element.firstChild);
        }
    }
    
    /**
     * Update card footer
     */
    updateFooter(newFooter) {
        const existingFooter = this.element.querySelector('.flex.items-center.p-6.pt-0');
        
        if (existingFooter) {
            existingFooter.remove();
        }
        
        if (newFooter) {
            this.options.footer = newFooter;
            const footer = this.createFooter();
            this.element.appendChild(footer);
        }
    }
    
    /**
     * Set loading state
     */
    setLoading(loading) {
        if (loading) {
            this.element.classList.add('opacity-50', 'pointer-events-none');
            
            // Add loading spinner if not present
            if (!this.element.querySelector('.card-loading-spinner')) {
                const spinner = document.createElement('div');
                spinner.className = 'card-loading-spinner absolute inset-0 flex items-center justify-center bg-background/50';
                spinner.innerHTML = `
                    <svg class="h-6 w-6 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
                
                this.element.style.position = 'relative';
                this.element.appendChild(spinner);
            }
        } else {
            this.element.classList.remove('opacity-50', 'pointer-events-none');
            
            const spinner = this.element.querySelector('.card-loading-spinner');
            if (spinner) {
                spinner.remove();
            }
        }
    }
    
    /**
     * Add CSS class to card
     */
    addClass(className) {
        this.element.classList.add(className);
    }
    
    /**
     * Remove CSS class from card
     */
    removeClass(className) {
        this.element.classList.remove(className);
    }
    
    /**
     * Toggle CSS class on card
     */
    toggleClass(className) {
        this.element.classList.toggle(className);
    }
    
    /**
     * Destroy the card and clean up event listeners
     */
    destroy() {
        if (this.element.parentNode) {
            this.element.parentNode.removeChild(this.element);
        }
    }
}

/**
 * Initialize cards with enhanced functionality
 * Automatically enhances existing cards with data-card attributes
 */
export function initializeCards() {
    const cards = document.querySelectorAll('[data-card]');
    
    cards.forEach(cardElement => {
        const options = {
            variant: cardElement.dataset.variant || 'default',
            interactive: cardElement.dataset.interactive === 'true',
            className: cardElement.className
        };
        
        // Create enhanced card functionality
        const card = new Card(options);
        
        // Copy existing content
        card.element.innerHTML = cardElement.innerHTML;
        
        // Copy existing attributes
        Array.from(cardElement.attributes).forEach(attr => {
            if (!['data-card', 'data-variant', 'data-interactive'].includes(attr.name)) {
                card.element.setAttribute(attr.name, attr.value);
            }
        });
        
        // Replace in DOM
        if (cardElement.parentNode) {
            cardElement.parentNode.replaceChild(card.element, cardElement);
        }
    });
}

/**
 * Card variants configuration
 */
export const cardVariants = {
    default: '',
    elevated: 'shadow-md',
    outlined: 'border-2'
};

/**
 * Utility function to create a simple card
 */
export function createCard(options) {
    return new Card(options);
}

/**
 * Utility function to create a statistics card
 */
export function createStatsCard({ title, value, description, trend, icon }) {
    const header = {
        title: title,
        description: description
    };
    
    let content = `<div class="flex items-center justify-between">`;
    
    if (icon) {
        content += `<div class="flex items-center space-x-2">`;
        content += `<div class="p-2 bg-primary/10 rounded-md">${icon}</div>`;
    }
    
    content += `<div class="text-3xl font-bold">${value}</div>`;
    
    if (icon) {
        content += `</div>`;
    }
    
    if (trend) {
        const trendColor = trend.direction === 'up' ? 'text-green-600' : 'text-red-600';
        const trendIcon = trend.direction === 'up' ? '↗' : '↘';
        content += `<div class="text-sm ${trendColor}">${trendIcon} ${trend.value}</div>`;
    }
    
    content += `</div>`;
    
    return new Card({
        variant: 'default',
        header: header,
        content: content
    });
}

/**
 * Utility function to create a complaint card
 */
export function createComplaintCard({ id, title, status, date, location, priority }) {
    const statusColors = {
        'open': 'bg-yellow-100 text-yellow-800',
        'in-progress': 'bg-blue-100 text-blue-800',
        'resolved': 'bg-green-100 text-green-800',
        'closed': 'bg-gray-100 text-gray-800'
    };
    
    const priorityColors = {
        'low': 'bg-gray-100 text-gray-800',
        'medium': 'bg-yellow-100 text-yellow-800',
        'high': 'bg-red-100 text-red-800'
    };
    
    const header = {
        title: `#${id} - ${title}`,
        description: `${location} • ${date}`
    };
    
    const content = `
        <div class="flex items-center justify-between">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColors[status] || statusColors['open']}">
                ${status}
            </span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${priorityColors[priority] || priorityColors['medium']}">
                ${priority} priority
            </span>
        </div>
    `;
    
    return new Card({
        variant: 'default',
        header: header,
        content: content,
        interactive: true
    });
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeCards);
}