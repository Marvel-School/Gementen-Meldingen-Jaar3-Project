/**
 * Comprehensive integration tests for shadcn/ui component interactions
 * Tests component combinations, workflows, and complex interactions
 */

import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { Button } from '@/components/ui/button.js';
import { Input } from '@/components/ui/input.js';
import { Card } from '@/components/ui/card.js';
import { Dialog } from '@/components/ui/dialog.js';
import { Table } from '@/components/ui/table.js';
import { Select } from '@/components/ui/select.js';
import { Alert } from '@/components/ui/alert.js';
import { NavigationMenu } from '@/components/ui/navigation-menu.js';
import { Sheet } from '@/components/ui/sheet.js';
import { Popover } from '@/components/ui/popover.js';
import { Skeleton } from '@/components/ui/skeleton.js';

describe('Comprehensive Integration Tests', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    container.className = 'test-container';
    document.body.appendChild(container);
  });

  afterEach(() => {
    if (container && container.parentNode) {
      container.parentNode.removeChild(container);
    }
    vi.clearAllMocks();
  });

  describe('Form Integration Tests', () => {
    it('should handle complete form workflow with validation', async () => {
      // Create form container
      const formCard = new Card(container, {
        header: 'User Registration Form',
        className: 'form-card'
      });

      const formContent = formCard.element.querySelector('.card-content');
      
      // Create form inputs
      const nameInput = new Input(formContent, {
        label: 'Full Name',
        required: true,
        placeholder: 'Enter your full name'
      });

      const emailInput = new Input(formContent, {
        label: 'Email Address',
        type: 'email',
        required: true,
        placeholder: 'Enter your email'
      });

      const passwordInput = new Input(formContent, {
        label: 'Password',
        type: 'password',
        required: true,
        showPasswordToggle: true,
        minLength: 8
      });

      const roleSelect = new Select(formContent, {
        label: 'Role',
        options: [
          { value: 'user', label: 'User' },
          { value: 'admin', label: 'Administrator' },
          { value: 'moderator', label: 'Moderator' }
        ],
        required: true
      });

      // Create alert container for messages
      const alertContainer = document.createElement('div');
      formContent.appendChild(alertContainer);

      // Create submit button
      const submitButton = new Button(formContent, {
        children: 'Create Account',
        type: 'submit',
        className: 'w-full'
      });

      // Test form validation workflow
      let formData = {};
      let validationErrors = [];

      const validateForm = () => {
        validationErrors = [];
        
        // Clear previous errors
        nameInput.clearError();
        emailInput.clearError();
        passwordInput.clearError();

        // Validate name
        if (!nameInput.validate(nameInput.getValue())) {
          nameInput.setError('Name is required');
          validationErrors.push('name');
        }

        // Validate email
        if (!emailInput.validate(emailInput.getValue())) {
          emailInput.setError('Valid email is required');
          validationErrors.push('email');
        }

        // Validate password
        if (!passwordInput.validate(passwordInput.getValue())) {
          passwordInput.setError('Password must be at least 8 characters');
          validationErrors.push('password');
        }

        // Validate role selection
        if (!roleSelect.getValue()) {
          validationErrors.push('role');
        }

        return validationErrors.length === 0;
      };

      const showAlert = (type, message) => {
        alertContainer.innerHTML = '';
        const alert = new Alert(alertContainer, {
          variant: type,
          title: type === 'success' ? 'Success' : 'Error',
          description: message,
          dismissible: true
        });
      };

      // Set up form submission
      submitButton.element.addEventListener('click', async (e) => {
        e.preventDefault();
        
        submitButton.setLoading(true);
        
        // Simulate async validation
        await new Promise(resolve => setTimeout(resolve, 100));
        
        if (validateForm()) {
          formData = {
            name: nameInput.getValue(),
            email: emailInput.getValue(),
            password: passwordInput.getValue(),
            role: roleSelect.getValue()
          };
          
          showAlert('success', 'Account created successfully!');
          
          // Reset form
          nameInput.setValue('');
          emailInput.setValue('');
          passwordInput.setValue('');
          roleSelect.setValue('');
        } else {
          showAlert('destructive', `Please fix ${validationErrors.length} validation error(s)`);
        }
        
        submitButton.setLoading(false);
      });

      // Test the workflow
      // 1. Fill valid data
      await global.testUtils.simulateUserInput(nameInput.element, 'John Doe');
      await global.testUtils.simulateUserInput(emailInput.element, 'john@example.com');
      await global.testUtils.simulateUserInput(passwordInput.element, 'securepassword123');
      
      // Select role
      const roleTrigger = roleSelect.element.querySelector('[data-select-trigger]');
      roleTrigger.click();
      const userOption = roleSelect.element.querySelector('[data-value="user"]');
      userOption.click();

      // Submit form
      submitButton.element.click();
      
      // Wait for async operations
      await new Promise(resolve => setTimeout(resolve, 150));

      // Verify success
      expect(formData.name).toBe('John Doe');
      expect(formData.email).toBe('john@example.com');
      expect(formData.role).toBe('user');
      
      const successAlert = alertContainer.querySelector('.alert-success');
      expect(successAlert).toBeTruthy();

      // 2. Test validation errors
      nameInput.setValue('');
      emailInput.setValue('invalid-email');
      
      submitButton.element.click();
      await new Promise(resolve => setTimeout(resolve, 150));

      expect(nameInput.element.classList.contains('input-error')).toBe(true);
      expect(emailInput.element.classList.contains('input-error')).toBe(true);
      
      const errorAlert = alertContainer.querySelector('.alert-destructive');
      expect(errorAlert).toBeTruthy();
    });

    it('should handle dynamic form fields based on selections', async () => {
      const formContainer = document.createElement('div');
      container.appendChild(formContainer);

      // Create type selector
      const typeSelect = new Select(formContainer, {
        label: 'Complaint Type',
        options: [
          { value: 'general', label: 'General Issue' },
          { value: 'urgent', label: 'Urgent Issue' },
          { value: 'maintenance', label: 'Maintenance Request' }
        ],
        onChange: (value) => {
          updateFormFields(value);
        }
      });

      let dynamicFields = [];

      const updateFormFields = (type) => {
        // Clear existing dynamic fields
        dynamicFields.forEach(field => field.destroy());
        dynamicFields = [];

        const dynamicContainer = formContainer.querySelector('.dynamic-fields') || 
          (() => {
            const div = document.createElement('div');
            div.className = 'dynamic-fields';
            formContainer.appendChild(div);
            return div;
          })();

        dynamicContainer.innerHTML = '';

        if (type === 'urgent') {
          const prioritySelect = new Select(dynamicContainer, {
            label: 'Priority Level',
            options: [
              { value: 'high', label: 'High Priority' },
              { value: 'critical', label: 'Critical' }
            ],
            required: true
          });
          
          const contactInput = new Input(dynamicContainer, {
            label: 'Emergency Contact',
            type: 'tel',
            required: true,
            placeholder: 'Phone number for urgent contact'
          });

          dynamicFields.push(prioritySelect, contactInput);
        } else if (type === 'maintenance') {
          const scheduleInput = new Input(dynamicContainer, {
            label: 'Preferred Schedule',
            type: 'datetime-local',
            required: true
          });

          const accessSelect = new Select(dynamicContainer, {
            label: 'Access Requirements',
            options: [
              { value: 'none', label: 'No special access needed' },
              { value: 'key', label: 'Key required' },
              { value: 'escort', label: 'Escort required' }
            ]
          });

          dynamicFields.push(scheduleInput, accessSelect);
        }
      };

      // Test dynamic field creation
      const typeTrigger = typeSelect.element.querySelector('[data-select-trigger]');
      typeTrigger.click();
      
      const urgentOption = typeSelect.element.querySelector('[data-value="urgent"]');
      urgentOption.click();

      // Verify urgent fields were created
      await new Promise(resolve => setTimeout(resolve, 50));
      
      const priorityField = formContainer.querySelector('label[for*="priority"]');
      const contactField = formContainer.querySelector('input[type="tel"]');
      
      expect(priorityField).toBeTruthy();
      expect(contactField).toBeTruthy();

      // Switch to maintenance type
      typeTrigger.click();
      const maintenanceOption = typeSelect.element.querySelector('[data-value="maintenance"]');
      maintenanceOption.click();

      await new Promise(resolve => setTimeout(resolve, 50));

      // Verify maintenance fields were created and urgent fields removed
      const scheduleField = formContainer.querySelector('input[type="datetime-local"]');
      const accessField = formContainer.querySelector('label[for*="access"]');
      
      expect(scheduleField).toBeTruthy();
      expect(accessField).toBeTruthy();
      expect(formContainer.querySelector('input[type="tel"]')).toBeFalsy();
    });
  });

  describe('Dialog and Modal Integration Tests', () => {
    it('should handle nested dialogs and focus management', async () => {
      // Create main dialog
      const mainDialog = new Dialog(container, {
        title: 'Main Dialog',
        content: `
          <p>This is the main dialog content.</p>
          <button id="open-nested" class="btn btn-primary">Open Nested Dialog</button>
        `,
        modal: true
      });

      document.body.appendChild(mainDialog.element);

      // Create nested dialog
      const nestedDialog = new Dialog(container, {
        title: 'Nested Dialog',
        content: `
          <p>This is a nested dialog.</p>
          <button id="close-nested" class="btn btn-secondary">Close</button>
        `,
        modal: true
      });

      document.body.appendChild(nestedDialog.element);

      // Set up dialog interactions
      const openNestedBtn = mainDialog.element.querySelector('#open-nested');
      const closeNestedBtn = nestedDialog.element.querySelector('#close-nested');

      openNestedBtn.addEventListener('click', () => {
        nestedDialog.open();
      });

      closeNestedBtn.addEventListener('click', () => {
        nestedDialog.close();
      });

      // Test dialog workflow
      mainDialog.open();
      expect(mainDialog.isOpen).toBe(true);
      expect(mainDialog.element.getAttribute('aria-hidden')).toBe('false');

      // Open nested dialog
      openNestedBtn.click();
      expect(nestedDialog.isOpen).toBe(true);
      expect(nestedDialog.element.getAttribute('aria-hidden')).toBe('false');

      // Both dialogs should be open, but nested should have higher z-index
      const mainZIndex = parseInt(window.getComputedStyle(mainDialog.element).zIndex) || 0;
      const nestedZIndex = parseInt(window.getComputedStyle(nestedDialog.element).zIndex) || 0;
      expect(nestedZIndex).toBeGreaterThan(mainZIndex);

      // Close nested dialog
      closeNestedBtn.click();
      expect(nestedDialog.isOpen).toBe(false);
      expect(mainDialog.isOpen).toBe(true);

      // Focus should return to main dialog
      expect(document.activeElement.closest('[role="dialog"]')).toBe(
        mainDialog.element.querySelector('[role="dialog"]')
      );

      // Close main dialog
      mainDialog.close();
      expect(mainDialog.isOpen).toBe(false);
    });

    it('should handle dialog with form validation', async () => {
      const mockSubmit = vi.fn();
      
      const formDialog = new Dialog(container, {
        title: 'Edit Profile',
        content: `
          <form id="profile-form">
            <div id="form-fields"></div>
            <div id="form-actions">
              <button type="button" id="cancel-btn" class="btn btn-secondary">Cancel</button>
              <button type="submit" id="save-btn" class="btn btn-primary">Save Changes</button>
            </div>
          </form>
        `,
        modal: true,
        closeOnEscape: true
      });

      document.body.appendChild(formDialog.element);

      // Add form fields to dialog
      const formFields = formDialog.element.querySelector('#form-fields');
      
      const nameInput = new Input(formFields, {
        label: 'Display Name',
        value: 'Current Name',
        required: true
      });

      const emailInput = new Input(formFields, {
        label: 'Email Address',
        type: 'email',
        value: 'current@example.com',
        required: true
      });

      const bioInput = new Input(formFields, {
        label: 'Bio',
        type: 'textarea',
        placeholder: 'Tell us about yourself...',
        maxLength: 500
      });

      // Set up form handling
      const form = formDialog.element.querySelector('#profile-form');
      const cancelBtn = formDialog.element.querySelector('#cancel-btn');
      const saveBtn = formDialog.element.querySelector('#save-btn');

      let hasUnsavedChanges = false;

      // Track changes
      [nameInput, emailInput, bioInput].forEach(input => {
        input.element.addEventListener('input', () => {
          hasUnsavedChanges = true;
        });
      });

      // Handle form submission
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const saveButton = new Button(saveBtn.parentNode, {
          element: saveBtn
        });
        
        saveButton.setLoading(true);

        // Validate form
        let isValid = true;
        
        if (!nameInput.validate(nameInput.getValue())) {
          nameInput.setError('Name is required');
          isValid = false;
        }

        if (!emailInput.validate(emailInput.getValue())) {
          emailInput.setError('Valid email is required');
          isValid = false;
        }

        if (isValid) {
          // Simulate API call
          await new Promise(resolve => setTimeout(resolve, 1000));
          
          mockSubmit({
            name: nameInput.getValue(),
            email: emailInput.getValue(),
            bio: bioInput.getValue()
          });

          hasUnsavedChanges = false;
          formDialog.close();
        }

        saveButton.setLoading(false);
      });

      // Handle cancel with unsaved changes warning
      cancelBtn.addEventListener('click', () => {
        if (hasUnsavedChanges) {
          const confirmDialog = new Dialog(container, {
            title: 'Unsaved Changes',
            content: 'You have unsaved changes. Are you sure you want to close?',
            variant: 'confirmation',
            onConfirm: () => {
              hasUnsavedChanges = false;
              formDialog.close();
              confirmDialog.close();
            },
            onCancel: () => {
              confirmDialog.close();
            }
          });
          
          document.body.appendChild(confirmDialog.element);
          confirmDialog.open();
        } else {
          formDialog.close();
        }
      });

      // Test the workflow
      formDialog.open();
      expect(formDialog.isOpen).toBe(true);

      // Make changes
      await global.testUtils.simulateUserInput(nameInput.element, 'Updated Name');
      expect(hasUnsavedChanges).toBe(true);

      // Try to cancel (should show confirmation)
      cancelBtn.click();
      
      const confirmDialog = document.querySelector('[role="dialog"]:last-child');
      expect(confirmDialog).toBeTruthy();

      // Confirm cancellation
      const confirmBtn = confirmDialog.querySelector('.dialog-confirm');
      confirmBtn.click();

      expect(formDialog.isOpen).toBe(false);

      // Test successful submission
      formDialog.open();
      await global.testUtils.simulateUserInput(nameInput.element, 'Final Name');
      await global.testUtils.simulateUserInput(emailInput.element, 'new@example.com');

      form.dispatchEvent(new Event('submit'));
      
      // Wait for async submission
      await new Promise(resolve => setTimeout(resolve, 1100));

      expect(mockSubmit).toHaveBeenCalledWith({
        name: 'Final Name',
        email: 'new@example.com',
        bio: ''
      });
      expect(formDialog.isOpen).toBe(false);
    });
  });

  describe('Table and Data Management Integration', () => {
    it('should handle table with inline editing and actions', async () => {
      const mockData = [
        { id: 1, name: 'John Doe', email: 'john@example.com', status: 'active', role: 'user' },
        { id: 2, name: 'Jane Smith', email: 'jane@example.com', status: 'inactive', role: 'admin' },
        { id: 3, name: 'Bob Johnson', email: 'bob@example.com', status: 'active', role: 'user' }
      ];

      let tableData = [...mockData];
      const mockUpdate = vi.fn();
      const mockDelete = vi.fn();

      const columns = [
        { key: 'id', label: 'ID', sortable: true },
        { 
          key: 'name', 
          label: 'Name', 
          sortable: true,
          editable: true,
          render: (value, row, isEditing) => {
            if (isEditing) {
              return `<input type="text" value="${value}" data-field="name" data-id="${row.id}" class="table-edit-input">`;
            }
            return value;
          }
        },
        { 
          key: 'email', 
          label: 'Email', 
          sortable: true,
          editable: true,
          render: (value, row, isEditing) => {
            if (isEditing) {
              return `<input type="email" value="${value}" data-field="email" data-id="${row.id}" class="table-edit-input">`;
            }
            return value;
          }
        },
        {
          key: 'status',
          label: 'Status',
          render: (value, row) => {
            const statusClass = value === 'active' ? 'badge-success' : 'badge-secondary';
            return `<span class="badge ${statusClass}">${value}</span>`;
          }
        },
        {
          key: 'actions',
          label: 'Actions',
          render: (value, row) => {
            return `
              <button class="btn btn-sm btn-outline edit-btn" data-id="${row.id}">Edit</button>
              <button class="btn btn-sm btn-destructive delete-btn" data-id="${row.id}">Delete</button>
            `;
          }
        }
      ];

      const table = new Table(container, {
        data: tableData,
        columns: columns,
        sortable: true,
        className: 'data-table'
      });

      let editingRowId = null;

      // Handle edit button clicks
      table.element.addEventListener('click', async (e) => {
        if (e.target.classList.contains('edit-btn')) {
          const rowId = parseInt(e.target.dataset.id);
          
          if (editingRowId === rowId) {
            // Save changes
            const row = tableData.find(r => r.id === rowId);
            const editInputs = table.element.querySelectorAll(`[data-id="${rowId}"].table-edit-input`);
            
            let hasChanges = false;
            editInputs.forEach(input => {
              const field = input.dataset.field;
              const newValue = input.value;
              if (row[field] !== newValue) {
                row[field] = newValue;
                hasChanges = true;
              }
            });

            if (hasChanges) {
              mockUpdate(row);
            }

            editingRowId = null;
            e.target.textContent = 'Edit';
          } else {
            // Enter edit mode
            editingRowId = rowId;
            e.target.textContent = 'Save';
          }

          // Re-render table with edit mode
          table.updateData(tableData, { editingRowId });
        }

        if (e.target.classList.contains('delete-btn')) {
          const rowId = parseInt(e.target.dataset.id);
          const row = tableData.find(r => r.id === rowId);

          // Show confirmation dialog
          const deleteDialog = new Dialog(container, {
            title: 'Confirm Deletion',
            content: `Are you sure you want to delete ${row.name}? This action cannot be undone.`,
            variant: 'confirmation',
            onConfirm: () => {
              tableData = tableData.filter(r => r.id !== rowId);
              table.updateData(tableData);
              mockDelete(rowId);
              deleteDialog.close();
            },
            onCancel: () => {
              deleteDialog.close();
            }
          });

          document.body.appendChild(deleteDialog.element);
          deleteDialog.open();
        }
      });

      // Test editing workflow
      const editBtn = table.element.querySelector('.edit-btn[data-id="1"]');
      editBtn.click();

      expect(editBtn.textContent).toBe('Save');
      
      const nameInput = table.element.querySelector('[data-field="name"][data-id="1"]');
      expect(nameInput).toBeTruthy();
      expect(nameInput.value).toBe('John Doe');

      // Change the name
      await global.testUtils.simulateUserInput(nameInput, 'John Updated');

      // Save changes
      editBtn.click();

      expect(mockUpdate).toHaveBeenCalledWith(
        expect.objectContaining({
          id: 1,
          name: 'John Updated'
        })
      );
      expect(editBtn.textContent).toBe('Edit');

      // Test deletion workflow
      const deleteBtn = table.element.querySelector('.delete-btn[data-id="2"]');
      deleteBtn.click();

      const confirmDialog = document.querySelector('[role="dialog"]');
      expect(confirmDialog).toBeTruthy();
      expect(confirmDialog.textContent).toContain('Jane Smith');

      const confirmBtn = confirmDialog.querySelector('.dialog-confirm');
      confirmBtn.click();

      expect(mockDelete).toHaveBeenCalledWith(2);
      expect(tableData.length).toBe(2);
      expect(tableData.find(r => r.id === 2)).toBeUndefined();
    });

    it('should handle table with filters and search', async () => {
      const mockData = [
        { id: 1, name: 'John Doe', department: 'Engineering', status: 'active' },
        { id: 2, name: 'Jane Smith', department: 'Marketing', status: 'inactive' },
        { id: 3, name: 'Bob Johnson', department: 'Engineering', status: 'active' },
        { id: 4, name: 'Alice Brown', department: 'Sales', status: 'active' }
      ];

      let filteredData = [...mockData];

      // Create filter controls
      const filtersContainer = document.createElement('div');
      filtersContainer.className = 'table-filters';
      container.appendChild(filtersContainer);

      const searchInput = new Input(filtersContainer, {
        label: 'Search',
        placeholder: 'Search by name...',
        type: 'search'
      });

      const departmentFilter = new Select(filtersContainer, {
        label: 'Department',
        options: [
          { value: '', label: 'All Departments' },
          { value: 'Engineering', label: 'Engineering' },
          { value: 'Marketing', label: 'Marketing' },
          { value: 'Sales', label: 'Sales' }
        ]
      });

      const statusFilter = new Select(filtersContainer, {
        label: 'Status',
        options: [
          { value: '', label: 'All Statuses' },
          { value: 'active', label: 'Active' },
          { value: 'inactive', label: 'Inactive' }
        ]
      });

      // Create table
      const table = new Table(container, {
        data: filteredData,
        columns: [
          { key: 'id', label: 'ID' },
          { key: 'name', label: 'Name', sortable: true },
          { key: 'department', label: 'Department', sortable: true },
          { key: 'status', label: 'Status', sortable: true }
        ],
        sortable: true
      });

      // Filter function
      const applyFilters = () => {
        const searchTerm = searchInput.getValue().toLowerCase();
        const selectedDepartment = departmentFilter.getValue();
        const selectedStatus = statusFilter.getValue();

        filteredData = mockData.filter(item => {
          const matchesSearch = !searchTerm || 
            item.name.toLowerCase().includes(searchTerm);
          const matchesDepartment = !selectedDepartment || 
            item.department === selectedDepartment;
          const matchesStatus = !selectedStatus || 
            item.status === selectedStatus;

          return matchesSearch && matchesDepartment && matchesStatus;
        });

        table.updateData(filteredData);
        
        // Update results count
        const resultsCount = table.element.querySelector('.results-count') || 
          (() => {
            const span = document.createElement('span');
            span.className = 'results-count';
            table.element.insertBefore(span, table.element.firstChild);
            return span;
          })();
        
        resultsCount.textContent = `Showing ${filteredData.length} of ${mockData.length} results`;
      };

      // Set up filter event listeners
      searchInput.element.addEventListener('input', applyFilters);
      departmentFilter.element.addEventListener('change', applyFilters);
      statusFilter.element.addEventListener('change', applyFilters);

      // Test filtering
      // 1. Search filter
      await global.testUtils.simulateUserInput(searchInput.element, 'john');
      
      expect(filteredData.length).toBe(2); // John Doe and Bob Johnson
      expect(filteredData.every(item => 
        item.name.toLowerCase().includes('john')
      )).toBe(true);

      // 2. Department filter
      searchInput.setValue('');
      applyFilters();
      
      const deptTrigger = departmentFilter.element.querySelector('[data-select-trigger]');
      deptTrigger.click();
      const engineeringOption = departmentFilter.element.querySelector('[data-value="Engineering"]');
      engineeringOption.click();

      expect(filteredData.length).toBe(2); // John and Bob from Engineering
      expect(filteredData.every(item => item.department === 'Engineering')).toBe(true);

      // 3. Combined filters
      await global.testUtils.simulateUserInput(searchInput.element, 'bob');
      
      expect(filteredData.length).toBe(1); // Only Bob Johnson
      expect(filteredData[0].name).toBe('Bob Johnson');

      // 4. Clear filters
      searchInput.setValue('');
      departmentFilter.setValue('');
      applyFilters();

      expect(filteredData.length).toBe(mockData.length);
    });
  });

  describe('Navigation and Layout Integration', () => {
    it('should handle responsive navigation with mobile menu', async () => {
      // Create navigation structure
      const nav = new NavigationMenu(container, {
        items: [
          { label: 'Dashboard', href: '/dashboard', active: true },
          { label: 'Complaints', href: '/complaints' },
          { label: 'Reports', href: '/reports' },
          { label: 'Settings', href: '/settings' }
        ],
        responsive: true,
        mobileBreakpoint: 768
      });

      // Test desktop navigation
      Object.defineProperty(window, 'innerWidth', {
        writable: true,
        configurable: true,
        value: 1024,
      });

      window.dispatchEvent(new Event('resize'));

      const desktopNav = nav.element.querySelector('.nav-desktop');
      const mobileToggle = nav.element.querySelector('.nav-mobile-toggle');
      
      expect(desktopNav.style.display).not.toBe('none');
      expect(mobileToggle.style.display).toBe('none');

      // Test mobile navigation
      Object.defineProperty(window, 'innerWidth', {
        writable: true,
        configurable: true,
        value: 320,
      });

      window.dispatchEvent(new Event('resize'));

      expect(desktopNav.style.display).toBe('none');
      expect(mobileToggle.style.display).not.toBe('none');

      // Test mobile menu toggle
      const mobileMenu = nav.element.querySelector('.nav-mobile-menu');
      expect(mobileMenu.classList.contains('hidden')).toBe(true);

      mobileToggle.click();
      expect(mobileMenu.classList.contains('hidden')).toBe(false);
      expect(mobileToggle.getAttribute('aria-expanded')).toBe('true');

      // Test keyboard navigation in mobile menu
      const firstLink = mobileMenu.querySelector('a');
      firstLink.focus();

      global.testUtils.simulateKeyPress(firstLink, 'ArrowDown');
      
      const secondLink = mobileMenu.querySelectorAll('a')[1];
      expect(document.activeElement).toBe(secondLink);

      // Close mobile menu with Escape
      global.testUtils.simulateKeyPress(document.activeElement, 'Escape');
      expect(mobileMenu.classList.contains('hidden')).toBe(true);
    });

    it('should handle breadcrumb navigation with dynamic updates', () => {
      // Create breadcrumb container
      const breadcrumbContainer = document.createElement('nav');
      breadcrumbContainer.setAttribute('aria-label', 'Breadcrumb');
      container.appendChild(breadcrumbContainer);

      class BreadcrumbManager {
        constructor(container) {
          this.container = container;
          this.items = [];
        }

        updateBreadcrumbs(items) {
          this.items = items;
          this.render();
        }

        render() {
          this.container.innerHTML = '';
          
          const ol = document.createElement('ol');
          ol.className = 'breadcrumb-list';
          
          this.items.forEach((item, index) => {
            const li = document.createElement('li');
            li.className = 'breadcrumb-item';
            
            if (index === this.items.length - 1) {
              // Current page
              li.setAttribute('aria-current', 'page');
              li.textContent = item.label;
            } else {
              // Link to previous page
              const link = document.createElement('a');
              link.href = item.href;
              link.textContent = item.label;
              li.appendChild(link);
            }
            
            ol.appendChild(li);
            
            // Add separator
            if (index < this.items.length - 1) {
              const separator = document.createElement('span');
              separator.className = 'breadcrumb-separator';
              separator.textContent = '/';
              separator.setAttribute('aria-hidden', 'true');
              ol.appendChild(separator);
            }
          });
          
          this.container.appendChild(ol);
        }
      }

      const breadcrumbManager = new BreadcrumbManager(breadcrumbContainer);

      // Test breadcrumb updates
      breadcrumbManager.updateBreadcrumbs([
        { label: 'Home', href: '/' },
        { label: 'Complaints', href: '/complaints' },
        { label: 'View Complaint', href: '/complaints/123' }
      ]);

      const breadcrumbItems = breadcrumbContainer.querySelectorAll('.breadcrumb-item');
      expect(breadcrumbItems.length).toBe(3);
      
      const currentPage = breadcrumbContainer.querySelector('[aria-current="page"]');
      expect(currentPage.textContent).toBe('View Complaint');

      const links = breadcrumbContainer.querySelectorAll('a');
      expect(links.length).toBe(2);
      expect(links[0].textContent).toBe('Home');
      expect(links[1].textContent).toBe('Complaints');

      // Test navigation to different page
      breadcrumbManager.updateBreadcrumbs([
        { label: 'Home', href: '/' },
        { label: 'Reports', href: '/reports' }
      ]);

      const updatedItems = breadcrumbContainer.querySelectorAll('.breadcrumb-item');
      expect(updatedItems.length).toBe(2);
      
      const newCurrentPage = breadcrumbContainer.querySelector('[aria-current="page"]');
      expect(newCurrentPage.textContent).toBe('Reports');
    });
  });

  describe('Loading States and Skeleton Integration', () => {
    it('should handle loading states across multiple components', async () => {
      // Create loading state manager
      class LoadingStateManager {
        constructor() {
          this.loadingStates = new Map();
        }

        setLoading(componentId, isLoading) {
          this.loadingStates.set(componentId, isLoading);
          this.updateGlobalLoadingState();
        }

        isLoading(componentId) {
          return this.loadingStates.get(componentId) || false;
        }

        updateGlobalLoadingState() {
          const hasAnyLoading = Array.from(this.loadingStates.values()).some(Boolean);
          
          // Update global loading indicator
          const globalLoader = document.querySelector('.global-loading-indicator') ||
            (() => {
              const div = document.createElement('div');
              div.className = 'global-loading-indicator';
              document.body.appendChild(div);
              return div;
            })();

          globalLoader.style.display = hasAnyLoading ? 'block' : 'none';
        }
      }

      const loadingManager = new LoadingStateManager();

      // Create dashboard with multiple components
      const dashboardCard = new Card(container, {
        header: 'Dashboard',
        className: 'dashboard-card'
      });

      const cardContent = dashboardCard.element.querySelector('.card-content');

      // Stats section with skeleton loading
      const statsContainer = document.createElement('div');
      statsContainer.className = 'stats-container';
      cardContent.appendChild(statsContainer);

      const createStatsSkeleton = () => {
        return new Skeleton(statsContainer, {
          type: 'card',
          count: 3,
          className: 'stats-skeleton'
        });
      };

      const createStatsCards = (data) => {
        statsContainer.innerHTML = '';
        data.forEach(stat => {
          const statCard = new Card(statsContainer, {
            content: `
              <div class="stat-value">${stat.value}</div>
              <div class="stat-label">${stat.label}</div>
            `,
            className: 'stat-card'
          });
        });
      };

      // Table section with skeleton loading
      const tableContainer = document.createElement('div');
      tableContainer.className = 'table-container';
      cardContent.appendChild(tableContainer);

      const createTableSkeleton = () => {
        return new Skeleton(tableContainer, {
          type: 'table',
          rows: 5,
          columns: 4,
          className: 'table-skeleton'
        });
      };

      const createTable = (data) => {
        tableContainer.innerHTML = '';
        const table = new Table(tableContainer, {
          data: data,
          columns: [
            { key: 'id', label: 'ID' },
            { key: 'title', label: 'Title' },
            { key: 'status', label: 'Status' },
            { key: 'date', label: 'Date' }
          ]
        });
      };

      // Simulate loading workflow
      const loadDashboardData = async () => {
        // Start loading stats
        loadingManager.setLoading('stats', true);
        const statsSkeleton = createStatsSkeleton();

        // Start loading table
        loadingManager.setLoading('table', true);
        const tableSkeleton = createTableSkeleton();

        // Simulate API calls with different timing
        const [statsData, tableData] = await Promise.all([
          new Promise(resolve => setTimeout(() => resolve([
            { value: '150', label: 'Total Complaints' },
            { value: '23', label: 'Open Issues' },
            { value: '127', label: 'Resolved' }
          ]), 800)),
          new Promise(resolve => setTimeout(() => resolve([
            { id: 1, title: 'Street Light Issue', status: 'Open', date: '2024-01-15' },
            { id: 2, title: 'Pothole Report', status: 'In Progress', date: '2024-01-14' },
            { id: 3, title: 'Noise Complaint', status: 'Resolved', date: '2024-01-13' }
          ]), 1200))
        ]);

        // Load stats first
        loadingManager.setLoading('stats', false);
        statsSkeleton.destroy();
        createStatsCards(statsData);

        // Load table after additional delay
        await new Promise(resolve => setTimeout(resolve, 400));
        loadingManager.setLoading('table', false);
        tableSkeleton.destroy();
        createTable(tableData);
      };

      // Test loading sequence
      const loadPromise = loadDashboardData();

      // Verify skeletons are shown
      expect(statsContainer.querySelector('.stats-skeleton')).toBeTruthy();
      expect(tableContainer.querySelector('.table-skeleton')).toBeTruthy();
      expect(loadingManager.isLoading('stats')).toBe(true);
      expect(loadingManager.isLoading('table')).toBe(true);

      // Wait for stats to load
      await new Promise(resolve => setTimeout(resolve, 900));
      
      expect(loadingManager.isLoading('stats')).toBe(false);
      expect(loadingManager.isLoading('table')).toBe(true);
      expect(statsContainer.querySelector('.stat-card')).toBeTruthy();
      expect(statsContainer.querySelector('.stats-skeleton')).toBeFalsy();

      // Wait for table to load
      await loadPromise;
      
      expect(loadingManager.isLoading('table')).toBe(false);
      expect(tableContainer.querySelector('table')).toBeTruthy();
      expect(tableContainer.querySelector('.table-skeleton')).toBeFalsy();

      // Verify global loading state is cleared
      const globalLoader = document.querySelector('.global-loading-indicator');
      expect(globalLoader.style.display).toBe('none');
    });
  });

  describe('Error Handling and Recovery Integration', () => {
    it('should handle component errors gracefully with fallbacks', async () => {
      const errorBoundary = {
        errors: [],
        handleError: function(componentName, error, fallbackFn) {
          this.errors.push({ componentName, error: error.message, timestamp: Date.now() });
          
          if (fallbackFn) {
            try {
              fallbackFn();
            } catch (fallbackError) {
              console.error('Fallback also failed:', fallbackError);
            }
          }
        }
      };

      // Create a component that might fail
      const createProblematicComponent = (container, shouldFail = false) => {
        try {
          if (shouldFail) {
            throw new Error('Component initialization failed');
          }

          return new Card(container, {
            header: 'Success Component',
            content: 'This component loaded successfully'
          });
        } catch (error) {
          errorBoundary.handleError('ProblematicComponent', error, () => {
            // Fallback: create a simple error message
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-fallback';
            errorDiv.innerHTML = `
              <div class="error-message">
                <h3>Component Failed to Load</h3>
                <p>We're sorry, but this component couldn't be loaded. Please try refreshing the page.</p>
                <button class="retry-btn">Retry</button>
              </div>
            `;
            container.appendChild(errorDiv);

            // Add retry functionality
            const retryBtn = errorDiv.querySelector('.retry-btn');
            retryBtn.addEventListener('click', () => {
              errorDiv.remove();
              createProblematicComponent(container, false);
            });
          });
          
          return null;
        }
      };

      // Test successful component creation
      const successComponent = createProblematicComponent(container, false);
      expect(successComponent).toBeTruthy();
      expect(errorBoundary.errors.length).toBe(0);

      // Test failed component creation with fallback
      const failContainer = document.createElement('div');
      container.appendChild(failContainer);
      
      const failedComponent = createProblematicComponent(failContainer, true);
      expect(failedComponent).toBeNull();
      expect(errorBoundary.errors.length).toBe(1);
      expect(errorBoundary.errors[0].componentName).toBe('ProblematicComponent');

      // Verify fallback was created
      const errorFallback = failContainer.querySelector('.error-fallback');
      expect(errorFallback).toBeTruthy();

      // Test retry functionality
      const retryBtn = errorFallback.querySelector('.retry-btn');
      retryBtn.click();

      // Verify component was recreated successfully
      expect(failContainer.querySelector('.error-fallback')).toBeFalsy();
      expect(failContainer.querySelector('.card')).toBeTruthy();
    });
  });
});