{{-- Dialog Component Examples --}}
@extends('layouts.app')

@section('title', 'Dialog Component Examples')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-foreground mb-8">Dialog Component Examples</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        {{-- Basic Alert Dialog --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Alert Dialog</h2>
            <p class="text-muted-foreground mb-4">Simple alert dialog with OK button.</p>
            
            <x-ui.button 
                variant="default" 
                onclick="showAlertDialog()"
            >
                Show Alert
            </x-ui.button>
        </div>
        
        {{-- Confirmation Dialog --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Confirmation Dialog</h2>
            <p class="text-muted-foreground mb-4">Confirmation dialog with Cancel and Confirm buttons.</p>
            
            <x-ui.button 
                variant="destructive" 
                onclick="showConfirmationDialog()"
            >
                Delete Item
            </x-ui.button>
        </div>
        
        {{-- Form Dialog --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Form Dialog</h2>
            <p class="text-muted-foreground mb-4">Dialog with form inputs and validation.</p>
            
            <x-ui.button 
                variant="outline" 
                onclick="showFormDialog()"
            >
                Add Note
            </x-ui.button>
        </div>
        
        {{-- Content Dialog --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Content Dialog</h2>
            <p class="text-muted-foreground mb-4">Dialog with custom content and actions.</p>
            
            <x-ui.button 
                variant="secondary" 
                onclick="showContentDialog()"
            >
                View Details
            </x-ui.button>
        </div>
        
        {{-- Blade Component Dialog --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Blade Component</h2>
            <p class="text-muted-foreground mb-4">Dialog defined directly in Blade template.</p>
            
            <x-ui.button 
                variant="ghost" 
                data-dialog-trigger="blade-dialog"
            >
                Open Blade Dialog
            </x-ui.button>
        </div>
        
        {{-- Admin Action Example --}}
        <div class="bg-card border border-border rounded-lg p-6">
            <h2 class="text-xl font-semibold text-card-foreground mb-4">Admin Action</h2>
            <p class="text-muted-foreground mb-4">Example admin action with confirmation.</p>
            
            <x-ui.button 
                variant="destructive" 
                data-action="delete-complaint"
                data-complaint-id="123"
                data-complaint-title="Kapotte straatlantaarn"
            >
                Delete Complaint
            </x-ui.button>
        </div>
    </div>
    
    {{-- Blade Component Dialog Definition --}}
    <x-ui.dialog 
        variant="content"
        size="default"
        :open="false"
        title="Blade Component Dialog"
        description="This dialog is defined using the Blade component."
    >
        <div class="space-y-4">
            <p class="text-foreground">
                This is an example of a dialog created using the Blade component syntax. 
                It demonstrates how to integrate the Dialog component directly in your Blade templates.
            </p>
            
            <div class="bg-muted p-4 rounded-md">
                <h4 class="font-medium text-foreground mb-2">Features:</h4>
                <ul class="text-sm text-muted-foreground space-y-1">
                    <li>• Keyboard navigation (Tab, Shift+Tab, Escape)</li>
                    <li>• Focus management and restoration</li>
                    <li>• Screen reader accessibility</li>
                    <li>• Customizable variants and sizes</li>
                    <li>• Integration with existing Laravel forms</li>
                </ul>
            </div>
        </div>
        
        <x-slot name="actions">
            <x-ui.button variant="outline" data-dialog-close>
                Close
            </x-ui.button>
            <x-ui.button variant="default" data-dialog-primary>
                Got it!
            </x-ui.button>
        </x-slot>
    </x-ui.dialog>
</div>

<script type="module">
import { DialogUtils } from '/resources/js/components/ui/dialog.js';

// Alert Dialog Example
window.showAlertDialog = function() {
    DialogUtils.alert({
        title: 'Information',
        description: 'This is an example alert dialog. It provides important information to the user.',
        onConfirm: () => {
            console.log('Alert confirmed');
        }
    });
};

// Confirmation Dialog Example
window.showConfirmationDialog = function() {
    DialogUtils.confirm({
        title: 'Delete Item',
        description: 'Are you sure you want to delete this item? This action cannot be undone.',
        confirmText: 'Delete',
        onConfirm: () => {
            console.log('Item deleted');
            // Simulate deletion
            DialogUtils.alert({
                title: 'Success',
                description: 'The item has been successfully deleted.'
            });
        },
        onCancel: () => {
            console.log('Deletion cancelled');
        }
    });
};

// Form Dialog Example
window.showFormDialog = function() {
    DialogUtils.form({
        title: 'Add Note',
        description: 'Add a note to this complaint for future reference.',
        content: `
            <div class="space-y-4">
                <div>
                    <label for="note-title" class="block text-sm font-medium text-foreground mb-2">
                        Title
                    </label>
                    <input 
                        type="text" 
                        id="note-title" 
                        name="title"
                        class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent"
                        placeholder="Enter note title"
                    >
                </div>
                <div>
                    <label for="note-content" class="block text-sm font-medium text-foreground mb-2">
                        Content
                    </label>
                    <textarea 
                        id="note-content" 
                        name="content" 
                        rows="4" 
                        class="w-full px-3 py-2 border border-input rounded-md focus:outline-none focus:ring-2 focus:ring-ring focus:border-transparent"
                        placeholder="Enter note content"
                    ></textarea>
                </div>
                <div class="flex items-center">
                    <input 
                        type="checkbox" 
                        id="note-important" 
                        name="important"
                        class="h-4 w-4 text-primary focus:ring-ring border-input rounded"
                    >
                    <label for="note-important" class="ml-2 block text-sm text-foreground">
                        Mark as important
                    </label>
                </div>
            </div>
        `,
        submitText: 'Save Note',
        onSubmit: () => {
            const title = document.getElementById('note-title').value;
            const content = document.getElementById('note-content').value;
            const important = document.getElementById('note-important').checked;
            
            if (!title.trim() || !content.trim()) {
                DialogUtils.alert({
                    title: 'Validation Error',
                    description: 'Please fill in both title and content fields.'
                });
                return false; // Prevent dialog from closing
            }
            
            console.log('Note saved:', { title, content, important });
            
            DialogUtils.alert({
                title: 'Success',
                description: 'Your note has been saved successfully.'
            });
            
            return true; // Allow dialog to close
        }
    });
};

// Content Dialog Example
window.showContentDialog = function() {
    DialogUtils.content({
        title: 'Complaint Details',
        size: 'lg',
        content: `
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Complaint ID</h4>
                        <p class="text-muted-foreground">#CLT-2024-001</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Status</h4>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            In Progress
                        </span>
                    </div>
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Submitted</h4>
                        <p class="text-muted-foreground">March 15, 2024</p>
                    </div>
                    <div>
                        <h4 class="font-medium text-foreground mb-2">Category</h4>
                        <p class="text-muted-foreground">Street Lighting</p>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-medium text-foreground mb-2">Description</h4>
                    <p class="text-muted-foreground">
                        The street light on Main Street near the park has been flickering for several days. 
                        It's creating safety concerns for pedestrians walking in the evening.
                    </p>
                </div>
                
                <div>
                    <h4 class="font-medium text-foreground mb-2">Location</h4>
                    <p class="text-muted-foreground">Main Street 123, 1234 AB Amsterdam</p>
                </div>
                
                <div class="bg-muted p-4 rounded-md">
                    <h4 class="font-medium text-foreground mb-2">Recent Updates</h4>
                    <div class="space-y-2 text-sm text-muted-foreground">
                        <div class="flex justify-between">
                            <span>Assigned to maintenance team</span>
                            <span>March 16, 2024</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Site inspection scheduled</span>
                            <span>March 18, 2024</span>
                        </div>
                    </div>
                </div>
            </div>
        `,
        actions: `
            <x-ui.button variant="outline" data-dialog-close>
                Close
            </x-ui.button>
            <x-ui.button variant="default" onclick="editComplaint()">
                Edit Complaint
            </x-ui.button>
        `
    });
};

// Edit complaint function
window.editComplaint = function() {
    console.log('Edit complaint clicked');
    // This would typically navigate to an edit page or open another dialog
};
</script>
@endsection