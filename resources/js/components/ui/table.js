import { cn } from '../../lib/cn.js';
import { 
    generateId, 
    announceToScreenReader, 
    createScreenReaderText,
    AriaUtils,
    KeyboardNavigation
} from '../../lib/accessibility.js';

/**
 * Table component class for enhanced functionality
 * Provides sorting, filtering, searching, and row selection capabilities with full accessibility support
 */
export class Table {
    constructor(element, options = {}) {
        this.element = typeof element === 'string' ? document.querySelector(element) : element;
        
        if (!this.element) {
            throw new Error('Table element not found');
        }

        // Default options
        this.options = {
            sortable: true,
            selectable: false,
            searchable: false,
            responsive: true,
            pageSize: 10,
            ...options
        };

        // Internal state
        this.data = [];
        this.filteredData = [];
        this.selectedRows = new Set();
        this.currentSort = { column: null, direction: 'asc' };
        this.currentPage = 1;
        this.searchTerm = '';

        // Initialize component
        this.init();
        this.setupAccessibility();
    }

    /**
     * Initialize the table component
     */
    init() {
        this.setupTableStructure();
        this.bindEvents();
        
        // Load initial data if provided
        if (this.options.data) {
            this.setData(this.options.data);
        }
    }

    /**
     * Set up the basic table structure with proper classes
     */
    setupTableStructure() {
        // Add base table classes
        this.element.className = cn(
            'w-full caption-bottom text-sm',
            this.element.className
        );
        
        // Set table role and accessibility attributes
        this.element.setAttribute('role', 'table');
        if (!this.element.id) {
            this.element.id = generateId('table');
        }

        // Wrap table in responsive container if needed
        if (this.options.responsive && !this.element.parentElement.classList.contains('table-container')) {
            const container = document.createElement('div');
            container.className = 'relative w-full overflow-auto';
            container.classList.add('table-container');
            container.setAttribute('role', 'region');
            container.setAttribute('aria-label', 'Data table');
            container.setAttribute('tabindex', '0');
            this.element.parentElement.insertBefore(container, this.element);
            container.appendChild(this.element);
        }

        // Set up table sections
        this.setupTableHeader();
        this.setupTableBody();
    }

    /**
     * Set up table header with sorting capabilities
     */
    setupTableHeader() {
        const thead = this.element.querySelector('thead');
        if (!thead) return;

        thead.className = cn('[&_tr]:border-b', thead.className);
        
        const headerRow = thead.querySelector('tr');
        if (headerRow) {
            headerRow.className = cn(
                'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted',
                headerRow.className
            );

            // Process header cells
            const headerCells = headerRow.querySelectorAll('th');
            headerCells.forEach((cell, index) => {
                this.setupHeaderCell(cell, index);
            });
        }
    }

    /**
     * Set up individual header cell with sorting
     */
    setupHeaderCell(cell, index) {
        cell.className = cn(
            'h-12 px-4 text-left align-middle font-medium text-muted-foreground [&:has([role=checkbox])]:pr-0',
            cell.className
        );
        
        // Set column header role
        cell.setAttribute('role', 'columnheader');
        cell.setAttribute('scope', 'col');

        const sortable = this.options.sortable && !cell.hasAttribute('data-no-sort');
        
        if (sortable) {
            cell.style.cursor = 'pointer';
            cell.setAttribute('tabindex', '0');
            cell.setAttribute('aria-sort', 'none');
            
            // Add accessible sort button
            const sortButton = document.createElement('button');
            sortButton.className = 'flex items-center gap-2 w-full text-left';
            sortButton.setAttribute('type', 'button');
            
            const cellText = cell.textContent.trim();
            sortButton.innerHTML = `
                <span>${cellText}</span>
                <span class="ml-2 inline-block w-4 h-4 opacity-50" aria-hidden="true">↕️</span>
            `;
            
            // Store column key
            const columnKey = cell.getAttribute('data-column') || cellText.toLowerCase().replace(/\s+/g, '_');
            cell.setAttribute('data-column', columnKey);
            sortButton.setAttribute('aria-label', `Sort by ${cellText}`);
            
            // Replace cell content with button
            cell.innerHTML = '';
            cell.appendChild(sortButton);
        }

        // Add selection checkbox for first column if selectable
        if (index === 0 && this.options.selectable) {
            const checkbox = this.createSelectAllCheckbox();
            cell.insertBefore(checkbox, cell.firstChild);
        }
    }

    /**
     * Set up table body
     */
    setupTableBody() {
        const tbody = this.element.querySelector('tbody');
        if (!tbody) {
            const newTbody = document.createElement('tbody');
            newTbody.className = '[&_tr:last-child]:border-0';
            this.element.appendChild(newTbody);
        } else {
            tbody.className = cn('[&_tr:last-child]:border-0', tbody.className);
        }
    }

    /**
     * Create select all checkbox for header
     */
    createSelectAllCheckbox() {
        const container = document.createElement('div');
        container.className = 'flex items-center space-x-2 mr-2';
        
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'h-4 w-4 rounded border border-primary text-primary focus:ring-2 focus:ring-primary focus:ring-offset-2';
        checkbox.setAttribute('aria-label', 'Select all rows');
        checkbox.id = generateId('select-all');
        
        // Add screen reader description
        const description = createScreenReaderText('Select or deselect all rows in the table');
        container.appendChild(description);
        checkbox.setAttribute('aria-describedby', description.id || generateId('select-all-desc'));
        
        container.appendChild(checkbox);
        
        checkbox.addEventListener('change', (e) => {
            this.toggleSelectAll(e.target.checked);
        });
        
        return container;
    }

    /**
     * Bind event listeners
     */
    bindEvents() {
        // Header click events for sorting
        const headerCells = this.element.querySelectorAll('thead th[data-column]');
        headerCells.forEach(cell => {
            const sortButton = cell.querySelector('button');
            if (sortButton) {
                sortButton.addEventListener('click', (e) => {
                    const column = cell.getAttribute('data-column');
                    this.sort(column);
                });
                
                sortButton.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        const column = cell.getAttribute('data-column');
                        this.sort(column);
                    }
                });
            }
        });

        // Row selection events
        if (this.options.selectable) {
            this.element.addEventListener('change', (e) => {
                if (e.target.type === 'checkbox' && e.target.closest('tbody')) {
                    const row = e.target.closest('tr');
                    this.toggleRowSelection(row, e.target.checked);
                }
            });
        }
    }

    /**
     * Set table data
     */
    setData(data) {
        this.data = Array.isArray(data) ? data : [];
        this.filteredData = [...this.data];
        this.render();
    }

    /**
     * Add a single row of data
     */
    addRow(rowData) {
        this.data.push(rowData);
        this.filteredData = [...this.data];
        this.render();
    }

    /**
     * Remove row by index
     */
    removeRow(index) {
        if (index >= 0 && index < this.data.length) {
            this.data.splice(index, 1);
            this.filteredData = [...this.data];
            this.render();
        }
    }

    /**
     * Sort table by column
     */
    sort(column) {
        if (this.currentSort.column === column) {
            this.currentSort.direction = this.currentSort.direction === 'asc' ? 'desc' : 'asc';
        } else {
            this.currentSort.column = column;
            this.currentSort.direction = 'asc';
        }

        this.filteredData.sort((a, b) => {
            const aVal = a[column];
            const bVal = b[column];
            
            let comparison = 0;
            if (aVal > bVal) comparison = 1;
            if (aVal < bVal) comparison = -1;
            
            return this.currentSort.direction === 'desc' ? -comparison : comparison;
        });

        this.updateSortIndicators();
        this.render();
        
        // Announce sort change to screen readers
        const direction = this.currentSort.direction === 'asc' ? 'ascending' : 'descending';
        announceToScreenReader(`Table sorted by ${column} in ${direction} order`);
        
        // Emit sort event
        this.emit('sort', { column, direction: this.currentSort.direction });
    }

    /**
     * Update sort indicators in header
     */
    updateSortIndicators() {
        const headerCells = this.element.querySelectorAll('thead th[data-column]');
        headerCells.forEach(cell => {
            const button = cell.querySelector('button');
            const indicator = cell.querySelector('span[aria-hidden="true"]');
            const column = cell.getAttribute('data-column');
            
            if (indicator && button) {
                if (column === this.currentSort.column) {
                    const direction = this.currentSort.direction;
                    indicator.innerHTML = direction === 'asc' ? '↑' : '↓';
                    indicator.style.opacity = '1';
                    
                    // Update ARIA attributes
                    cell.setAttribute('aria-sort', direction === 'asc' ? 'ascending' : 'descending');
                    button.setAttribute('aria-label', 
                        `Sort by ${button.querySelector('span').textContent} ${direction === 'asc' ? 'descending' : 'ascending'}`
                    );
                } else {
                    indicator.innerHTML = '↕️';
                    indicator.style.opacity = '0.5';
                    cell.setAttribute('aria-sort', 'none');
                    button.setAttribute('aria-label', `Sort by ${button.querySelector('span').textContent}`);
                }
            }
        });
    }

    /**
     * Filter/search table data
     */
    search(term) {
        this.searchTerm = term.toLowerCase();
        
        if (!this.searchTerm) {
            this.filteredData = [...this.data];
        } else {
            this.filteredData = this.data.filter(row => {
                return Object.values(row).some(value => 
                    String(value).toLowerCase().includes(this.searchTerm)
                );
            });
        }
        
        this.currentPage = 1;
        this.render();
        
        // Announce search results to screen readers
        const resultCount = this.filteredData.length;
        const message = resultCount === 1 
            ? `1 result found for "${this.searchTerm}"`
            : `${resultCount} results found for "${this.searchTerm}"`;
        announceToScreenReader(message);
        
        // Emit search event
        this.emit('search', { term: this.searchTerm, results: this.filteredData.length });
    }

    /**
     * Toggle row selection
     */
    toggleRowSelection(row, selected) {
        const rowIndex = parseInt(row.getAttribute('data-row-index'));
        
        if (selected) {
            this.selectedRows.add(rowIndex);
            row.classList.add('bg-muted');
        } else {
            this.selectedRows.delete(rowIndex);
            row.classList.remove('bg-muted');
        }
        
        this.updateSelectAllCheckbox();
        
        // Announce selection change
        const selectedCount = this.selectedRows.size;
        const totalRows = this.element.querySelectorAll('tbody tr').length;
        announceToScreenReader(`${selectedCount} of ${totalRows} rows selected`);
        
        // Emit selection event
        this.emit('rowSelect', { 
            selectedRows: Array.from(this.selectedRows),
            selectedData: this.getSelectedData()
        });
    }

    /**
     * Toggle select all rows
     */
    toggleSelectAll(selected) {
        const rows = this.element.querySelectorAll('tbody tr');
        
        if (selected) {
            rows.forEach((row, index) => {
                this.selectedRows.add(index);
                row.classList.add('bg-muted');
                const checkbox = row.querySelector('input[type="checkbox"]');
                if (checkbox) checkbox.checked = true;
            });
        } else {
            this.selectedRows.clear();
            rows.forEach(row => {
                row.classList.remove('bg-muted');
                const checkbox = row.querySelector('input[type="checkbox"]');
                if (checkbox) checkbox.checked = false;
            });
        }
        
        // Emit selection event
        this.emit('rowSelect', { 
            selectedRows: Array.from(this.selectedRows),
            selectedData: this.getSelectedData()
        });
    }

    /**
     * Update select all checkbox state
     */
    updateSelectAllCheckbox() {
        const selectAllCheckbox = this.element.querySelector('thead input[type="checkbox"]');
        if (!selectAllCheckbox) return;
        
        const totalRows = this.element.querySelectorAll('tbody tr').length;
        const selectedCount = this.selectedRows.size;
        
        if (selectedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (selectedCount === totalRows) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }

    /**
     * Get selected row data
     */
    getSelectedData() {
        return Array.from(this.selectedRows).map(index => this.filteredData[index]);
    }

    /**
     * Clear all selections
     */
    clearSelection() {
        this.selectedRows.clear();
        const rows = this.element.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.classList.remove('bg-muted');
            const checkbox = row.querySelector('input[type="checkbox"]');
            if (checkbox) checkbox.checked = false;
        });
        this.updateSelectAllCheckbox();
    }

    /**
     * Render table rows
     */
    render() {
        const tbody = this.element.querySelector('tbody');
        if (!tbody) return;

        // Clear existing rows
        tbody.innerHTML = '';

        // Calculate pagination
        const startIndex = (this.currentPage - 1) * this.options.pageSize;
        const endIndex = startIndex + this.options.pageSize;
        const pageData = this.filteredData.slice(startIndex, endIndex);

        // Render rows
        pageData.forEach((rowData, index) => {
            const row = this.createTableRow(rowData, startIndex + index);
            tbody.appendChild(row);
        });

        // Update selection states
        this.updateSelectAllCheckbox();
    }

    /**
     * Create a table row element
     */
    createTableRow(rowData, index) {
        const row = document.createElement('tr');
        row.className = 'border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted';
        row.setAttribute('data-row-index', index);
        row.setAttribute('role', 'row');

        // Get column definitions from header
        const headerCells = this.element.querySelectorAll('thead th');
        
        headerCells.forEach((headerCell, cellIndex) => {
            const cell = document.createElement('td');
            cell.className = 'p-4 align-middle [&:has([role=checkbox])]:pr-0';
            cell.setAttribute('role', 'cell');
            
            // Add selection checkbox for first column
            if (cellIndex === 0 && this.options.selectable) {
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.className = 'h-4 w-4 rounded border border-primary text-primary focus:ring-2 focus:ring-primary focus:ring-offset-2 mr-2';
                checkbox.checked = this.selectedRows.has(index);
                checkbox.setAttribute('aria-label', `Select row ${index + 1}`);
                cell.appendChild(checkbox);
            }
            
            // Add cell content
            const columnKey = headerCell.getAttribute('data-column');
            if (columnKey && rowData[columnKey] !== undefined) {
                const content = document.createElement('span');
                content.textContent = rowData[columnKey];
                cell.appendChild(content);
            }
            
            row.appendChild(cell);
        });

        return row;
    }
    
    /**
     * Set up accessibility attributes and features
     */
    setupAccessibility() {
        // Add table caption if not present
        if (!this.element.querySelector('caption')) {
            const caption = document.createElement('caption');
            caption.className = 'sr-only';
            caption.textContent = 'Data table with sortable columns and row selection';
            this.element.insertBefore(caption, this.element.firstChild);
        }
        
        // Add live region for announcements
        if (!document.getElementById('table-live-region')) {
            const liveRegion = document.createElement('div');
            liveRegion.id = 'table-live-region';
            liveRegion.setAttribute('aria-live', 'polite');
            liveRegion.setAttribute('aria-atomic', 'true');
            liveRegion.className = 'sr-only';
            document.body.appendChild(liveRegion);
        }
        
        // Set up keyboard navigation for table
        this.element.addEventListener('keydown', (event) => {
            this.handleTableKeyboard(event);
        });
    }
    
    /**
     * Handle keyboard navigation within table
     */
    handleTableKeyboard(event) {
        const { key, target } = event;
        
        // Only handle navigation for interactive elements
        if (!['BUTTON', 'INPUT'].includes(target.tagName)) return;
        
        const currentRow = target.closest('tr');
        const currentCell = target.closest('td, th');
        
        if (!currentRow || !currentCell) return;
        
        const rows = Array.from(this.element.querySelectorAll('tr'));
        const cells = Array.from(currentRow.querySelectorAll('td, th'));
        
        const currentRowIndex = rows.indexOf(currentRow);
        const currentCellIndex = cells.indexOf(currentCell);
        
        let targetElement = null;
        
        switch (key) {
            case 'ArrowUp':
                if (currentRowIndex > 0) {
                    const targetRow = rows[currentRowIndex - 1];
                    const targetCell = targetRow.querySelectorAll('td, th')[currentCellIndex];
                    targetElement = targetCell?.querySelector('button, input');
                }
                break;
                
            case 'ArrowDown':
                if (currentRowIndex < rows.length - 1) {
                    const targetRow = rows[currentRowIndex + 1];
                    const targetCell = targetRow.querySelectorAll('td, th')[currentCellIndex];
                    targetElement = targetCell?.querySelector('button, input');
                }
                break;
                
            case 'ArrowLeft':
                if (currentCellIndex > 0) {
                    const targetCell = cells[currentCellIndex - 1];
                    targetElement = targetCell?.querySelector('button, input');
                }
                break;
                
            case 'ArrowRight':
                if (currentCellIndex < cells.length - 1) {
                    const targetCell = cells[currentCellIndex + 1];
                    targetElement = targetCell?.querySelector('button, input');
                }
                break;
        }
        
        if (targetElement) {
            event.preventDefault();
            targetElement.focus();
        }
    }

    /**
     * Simple event emitter
     */
    emit(eventName, data) {
        const event = new CustomEvent(`table:${eventName}`, { 
            detail: data,
            bubbles: true 
        });
        this.element.dispatchEvent(event);
    }

    /**
     * Destroy the table component
     */
    destroy() {
        // Remove event listeners
        const headerCells = this.element.querySelectorAll('thead th[data-column]');
        headerCells.forEach(cell => {
            cell.replaceWith(cell.cloneNode(true));
        });
        
        // Clear data
        this.data = [];
        this.filteredData = [];
        this.selectedRows.clear();
    }
}
