import { Card } from '../ui/card.js';
import { cn } from '../../lib/cn.js';

/**
 * StatsCard component for displaying statistics
 */
export class StatsCard extends Card {
    constructor(options = {}) {
        const cardOptions = {
            variant: 'default',
            className: 'stats-card',
            ...options
        };
        
        super(cardOptions);
        
        this.title = options.title || '';
        this.value = options.value || '0';
        this.description = options.description || null;
        this.trend = options.trend || null;
        this.icon = options.icon || null;
        
        this.setupStatsStructure();
    }
    
    /**
     * Set up the stats card structure
     */
    setupStatsStructure() {
        this.element.innerHTML = '';
        
        // Create header
        const header = this.createStatsHeader();
        this.element.appendChild(header);
        
        // Create content
        const content = this.createStatsContent();
        this.element.appendChild(content);
    }
    
    /**
     * Create stats header
     */
    createStatsHeader() {
        const header = document.createElement('div');
        header.className = 'flex flex-col space-y-1.5 p-6';
        
        const headerContent = document.createElement('div');
        headerContent.className = 'flex items-center justify-between';
        
        // Title
        const title = document.createElement('h3');
        title.className = 'text-sm font-medium';
        title.textContent = this.title;
        
        headerContent.appendChild(title);
        
        // Icon
        if (this.icon) {
            const iconContainer = document.createElement('div');
            iconContainer.className = 'p-2 bg-primary/10 rounded-md';
            
            if (typeof this.icon === 'string') {
                iconContainer.innerHTML = this.icon;
            } else if (this.icon instanceof HTMLElement) {
                iconContainer.appendChild(this.icon);
            }
            
            headerContent.appendChild(iconContainer);
        }
        
        header.appendChild(headerContent);
        return header;
    }
    
    /**
     * Create stats content
     */
    createStatsContent() {
        const content = document.createElement('div');
        content.className = 'p-6 pt-0';
        
        const contentWrapper = document.createElement('div');
        contentWrapper.className = 'space-y-2';
        
        // Value and trend row
        const valueRow = document.createElement('div');
        valueRow.className = 'flex items-baseline justify-between';
        
        // Value
        const valueElement = document.createElement('div');
        valueElement.className = 'text-3xl font-bold';
        valueElement.textContent = this.value;
        
        valueRow.appendChild(valueElement);
        
        // Trend
        if (this.trend) {
            const trendElement = this.createTrendElement();
            valueRow.appendChild(trendElement);
        }
        
        contentWrapper.appendChild(valueRow);
        
        // Description
        if (this.description) {
            const descriptionElement = document.createElement('p');
            descriptionElement.className = 'text-sm text-muted-foreground';
            descriptionElement.textContent = this.description;
            contentWrapper.appendChild(descriptionElement);
        }
        
        content.appendChild(contentWrapper);
        return content;
    }
    
    /**
     * Create trend element
     */
    createTrendElement() {
        const trendContainer = document.createElement('div');
        trendContainer.className = 'flex items-center space-x-1 text-sm';
        
        // Determine trend color
        let trendColor = '';
        let trendIcon = '';
        
        if (this.trend.direction === 'up') {
            trendColor = this.trend.positive !== false ? 'text-success' : 'text-destructive';
            trendIcon = '↗';
        } else {
            trendColor = this.trend.positive === true ? 'text-success' : 'text-destructive';
            trendIcon = '↘';
        }
        
        trendContainer.className += ` ${trendColor}`;
        
        // Icon
        const iconSpan = document.createElement('span');
        iconSpan.textContent = trendIcon;
        
        // Value
        const valueSpan = document.createElement('span');
        valueSpan.textContent = this.trend.value;
        
        trendContainer.appendChild(iconSpan);
        trendContainer.appendChild(valueSpan);
        
        return trendContainer;
    }
    
    /**
     * Update stats values
     */
    updateStats(newStats) {
        this.title = newStats.title || this.title;
        this.value = newStats.value || this.value;
        this.description = newStats.description !== undefined ? newStats.description : this.description;
        this.trend = newStats.trend !== undefined ? newStats.trend : this.trend;
        this.icon = newStats.icon !== undefined ? newStats.icon : this.icon;
        
        this.setupStatsStructure();
    }
    
    /**
     * Animate value change
     */
    animateValueChange(newValue, duration = 1000) {
        const currentValue = parseFloat(this.value.toString().replace(/[^0-9.-]/g, '')) || 0;
        const targetValue = parseFloat(newValue.toString().replace(/[^0-9.-]/g, '')) || 0;
        
        const valueElement = this.element.querySelector('.text-3xl.font-bold');
        if (!valueElement) return;
        
        const startTime = Date.now();
        const originalValue = this.value;
        
        const animate = () => {
            const elapsed = Date.now() - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function (ease-out)
            const easeOut = 1 - Math.pow(1 - progress, 3);
            
            const currentAnimatedValue = currentValue + (targetValue - currentValue) * easeOut;
            
            // Format the animated value
            const formattedValue = this.formatAnimatedValue(currentAnimatedValue, originalValue, newValue);
            valueElement.textContent = formattedValue;
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                this.value = newValue;
                valueElement.textContent = newValue;
            }
        };
        
        requestAnimationFrame(animate);
    }
    
    /**
     * Format animated value to match original format
     */
    formatAnimatedValue(animatedValue, originalValue, targetValue) {
        // If original value contains non-numeric characters, preserve format
        if (typeof originalValue === 'string' && /[^0-9.-]/.test(originalValue)) {
            const prefix = originalValue.match(/^[^0-9.-]*/)?.[0] || '';
            const suffix = originalValue.match(/[^0-9.-]*$/)?.[0] || '';
            
            // Round to appropriate decimal places
            const decimalPlaces = (originalValue.match(/\.(\d+)/) || ['', ''])[1].length || 0;
            const roundedValue = Math.round(animatedValue * Math.pow(10, decimalPlaces)) / Math.pow(10, decimalPlaces);
            
            return prefix + roundedValue.toFixed(decimalPlaces) + suffix;
        }
        
        return Math.round(animatedValue).toString();
    }
}

/**
 * StatsGrid component for displaying multiple stats cards
 */
export class StatsGrid {
    constructor(container, options = {}) {
        this.container = typeof container === 'string' ? document.querySelector(container) : container;
        this.options = {
            columns: 4,
            gap: 4,
            ...options
        };
        
        this.statsCards = [];
        this.setupGrid();
    }
    
    /**
     * Set up the grid structure
     */
    setupGrid() {
        if (!this.container) return;
        
        const gridClasses = this.getGridClasses();
        this.container.className = `grid ${gridClasses} gap-${this.options.gap}`;
    }
    
    /**
     * Get grid classes based on column count
     */
    getGridClasses() {
        switch (this.options.columns) {
            case 1: return 'grid-cols-1';
            case 2: return 'grid-cols-1 md:grid-cols-2';
            case 3: return 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3';
            case 4: return 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4';
            default: return 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4';
        }
    }
    
    /**
     * Add stats card to grid
     */
    addStatsCard(statsOptions) {
        const statsCard = new StatsCard(statsOptions);
        this.statsCards.push(statsCard);
        if (this.container) {
            this.container.appendChild(statsCard.element);
        }
        return statsCard;
    }
    
    /**
     * Remove stats card from grid
     */
    removeStatsCard(index) {
        if (this.statsCards[index]) {
            this.statsCards[index].destroy();
            this.statsCards.splice(index, 1);
        }
    }
    
    /**
     * Update all stats cards
     */
    updateAllStats(statsArray) {
        statsArray.forEach((stats, index) => {
            if (this.statsCards[index]) {
                this.statsCards[index].updateStats(stats);
            } else {
                this.addStatsCard(stats);
            }
        });
        
        // Remove extra cards if statsArray is shorter
        while (this.statsCards.length > statsArray.length) {
            this.removeStatsCard(this.statsCards.length - 1);
        }
    }
    
    /**
     * Clear all stats cards
     */
    clear() {
        this.statsCards.forEach(card => card.destroy());
        this.statsCards = [];
        this.container.innerHTML = '';
    }
}

/**
 * Create a stats card
 */
export function createStatsCard(options) {
    return new StatsCard(options);
}

/**
 * Create a stats grid
 */
export function createStatsGrid(container, options = {}) {
    return new StatsGrid(container, options);
}

/**
 * Initialize stats cards from existing elements
 */
export function initializeStatsCards() {
    const cards = document.querySelectorAll('[data-stats-card]');
    
    cards.forEach(cardElement => {
        let trend = null;
        try {
            trend = cardElement.dataset.trend ? JSON.parse(cardElement.dataset.trend) : null;
        } catch (e) {
            console.warn('Invalid trend JSON:', cardElement.dataset.trend);
        }
        
        const options = {
            title: cardElement.dataset.title || '',
            value: cardElement.dataset.value || '0',
            description: cardElement.dataset.description || null,
            trend: trend,
            icon: cardElement.dataset.icon || null
        };
        
        const statsCard = new StatsCard(options);
        
        if (cardElement.parentNode) {
            cardElement.parentNode.replaceChild(statsCard.element, cardElement);
        }
    });
}

// Auto-initialize on DOM content loaded
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', initializeStatsCards);
}