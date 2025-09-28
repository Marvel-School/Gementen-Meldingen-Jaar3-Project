import { Table } from '../../../../resources/js/components/ui/table.js';

// Mock the cn utility
jest.mock('../../../../resources/js/lib/cn.js', () => ({
    cn: (...classes) => classes.filter(Boolean).join(' ')
}));

describe('Table Component', () => {
    let tableElement;
    let table;

    beforeEach(() => {
        // Create a basic table structure
        document.body.innerHTML = `
            <table id="test-table">
                <thead>
                    <tr>
                        <th data-column="name">Name</th>
                        <th data-column="email">Email</th>
                        <th data-column="status">Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        `;
        
        tableElement = document.getElementById('test-table');
    });

    afterEach(() => {
        if (table) {
            table.destroy();
        }
        document.body.innerHTML = '';
    });

    test('initializes with default options', () => {
        table = new Table(tableElement);
        
        expect(table.options.sortable).toBe(true);
        expect(table.options.selectable).toBe(false);
        expect(table.options.pageSize).toBe(10);
        expect(table.data).toEqual([]);
        expect(table.selectedRows.size).toBe(0);
    });

    test('initializes with custom options', () => {
        const options = {
            sortable: false,
            selectable: true,
            pageSize: 20
        };
        
        table = new Table(tableElement, options);
        
        expect(table.options.sortable).toBe(false);
        expect(table.options.selectable).toBe(true);
        expect(table.options.pageSize).toBe(20);
    });

    test('throws error for invalid element', () => {
        expect(() => {
            new Table(null);
        }).toThrow('Table element not found');
    });

    test('sets and renders data', () => {
        table = new Table(tableElement);
        
        const testData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' },
            { name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive' }
        ];
        
        table.setData(testData);
        
        expect(table.data).toEqual(testData);
        expect(table.filteredData).toEqual(testData);
        
        const rows = tableElement.querySelectorAll('tbody tr');
        expect(rows.length).toBe(2);
    });

    test('sorts data correctly', () => {
        table = new Table(tableElement);
        
        const testData = [
            { name: 'Charlie', email: 'charlie@example.com', status: 'Active' },
            { name: 'Alice', email: 'alice@example.com', status: 'Inactive' },
            { name: 'Bob', email: 'bob@example.com', status: 'Active' }
        ];
        
        table.setData(testData);
        table.sort('name');
        
        expect(table.filteredData[0].name).toBe('Alice');
        expect(table.filteredData[1].name).toBe('Bob');
        expect(table.filteredData[2].name).toBe('Charlie');
        
        // Test reverse sort
        table.sort('name');
        expect(table.filteredData[0].name).toBe('Charlie');
        expect(table.filteredData[1].name).toBe('Bob');
        expect(table.filteredData[2].name).toBe('Alice');
    });

    test('searches/filters data correctly', () => {
        table = new Table(tableElement);
        
        const testData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' },
            { name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive' },
            { name: 'Bob Johnson', email: 'bob@test.com', status: 'Active' }
        ];
        
        table.setData(testData);
        table.search('john');
        
        expect(table.filteredData.length).toBe(2); // John Doe and Bob Johnson
        
        table.search('jane');
        expect(table.filteredData.length).toBe(1);
        expect(table.filteredData[0].name).toBe('Jane Smith');
        
        table.search('');
        expect(table.filteredData.length).toBe(3); // All data restored
    });

    test('handles row selection when selectable', () => {
        table = new Table(tableElement, { selectable: true });
        
        const testData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' },
            { name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive' }
        ];
        
        table.setData(testData);
        
        // Simulate row selection
        const firstRow = tableElement.querySelector('tbody tr');
        table.toggleRowSelection(firstRow, true);
        
        expect(table.selectedRows.has(0)).toBe(true);
        expect(table.getSelectedData().length).toBe(1);
        expect(table.getSelectedData()[0].name).toBe('John Doe');
    });

    test('emits events correctly', (done) => {
        table = new Table(tableElement);
        
        const testData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' }
        ];
        
        table.setData(testData);
        
        // Listen for sort event
        tableElement.addEventListener('table:sort', (e) => {
            expect(e.detail.column).toBe('name');
            expect(e.detail.direction).toBe('asc');
            done();
        });
        
        table.sort('name');
    });

    test('adds and removes rows correctly', () => {
        table = new Table(tableElement);
        
        const initialData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' }
        ];
        
        table.setData(initialData);
        expect(table.data.length).toBe(1);
        
        // Add row
        table.addRow({ name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive' });
        expect(table.data.length).toBe(2);
        
        // Remove row
        table.removeRow(0);
        expect(table.data.length).toBe(1);
        expect(table.data[0].name).toBe('Jane Smith');
    });

    test('clears selection correctly', () => {
        table = new Table(tableElement, { selectable: true });
        
        const testData = [
            { name: 'John Doe', email: 'john@example.com', status: 'Active' },
            { name: 'Jane Smith', email: 'jane@example.com', status: 'Inactive' }
        ];
        
        table.setData(testData);
        
        // Select some rows
        table.selectedRows.add(0);
        table.selectedRows.add(1);
        expect(table.selectedRows.size).toBe(2);
        
        // Clear selection
        table.clearSelection();
        expect(table.selectedRows.size).toBe(0);
    });
});