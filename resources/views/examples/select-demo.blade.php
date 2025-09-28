@extends('layouts.app')

@section('title', 'Select Component Demo')

@push('styles')
<style>
    .demo-section {
        margin-bottom: 3rem;
        padding: 2rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        background: white;
    }
    
    .demo-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #1f2937;
    }
    
    .demo-description {
        color: #6b7280;
        margin-bottom: 1.5rem;
    }
    
    .code-block {
        background: #f3f4f6;
        padding: 1rem;
        border-radius: 0.375rem;
        font-family: 'Courier New', monospace;
        font-size: 0.875rem;
        margin-top: 1rem;
        overflow-x: auto;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
                Select Component Demo
            </h1>
            <p class="mt-4 text-lg text-gray-600">
                Demonstrating the shadcn/ui Select component with various configurations
            </p>
        </div>

        <!-- Basic Select -->
        <div class="demo-section">
            <h2 class="demo-title">Basic Select</h2>
            <p class="demo-description">
                A simple single-select dropdown with search functionality.
            </p>
            
            <x-ui.select
                name="basic_select"
                label="Choose an option"
                placeholder="Select an option..."
                :options="[
                    ['value' => 'option1', 'label' => 'Option 1'],
                    ['value' => 'option2', 'label' => 'Option 2'],
                    ['value' => 'option3', 'label' => 'Option 3'],
                ]"
                class="max-w-sm"
            />
        </div>

        <!-- Category Select (Complaint System Integration) -->
        <div class="demo-section">
            <h2 class="demo-title">Category Selection (Complaint System)</h2>
            <p class="demo-description">
                Integration with the existing complaint system categories, replacing the traditional select element.
            </p>
            
            <x-ui.select
                name="categorie"
                label="Categorie"
                placeholder="Selecteer een categorie"
                required="true"
                :options="[
                    ['value' => 'afval', 'label' => 'Afval en Reiniging'],
                    ['value' => 'verkeer', 'label' => 'Verkeer en Vervoer'],
                    ['value' => 'openbare_ruimte', 'label' => 'Openbare Ruimte'],
                    ['value' => 'overlast', 'label' => 'Overlast'],
                    ['value' => 'wegen', 'label' => 'Wegen en Stoepen'],
                    ['value' => 'groen', 'label' => 'Groen en Parken'],
                    ['value' => 'water', 'label' => 'Water en Riolering'],
                    ['value' => 'verlichting', 'label' => 'Straatverlichting'],
                ]"
                class="max-w-md"
            />
            
            <div class="code-block">
&lt;x-ui.select
    name="categorie"
    label="Categorie"
    placeholder="Selecteer een categorie"
    required="true"
    :options="$categories"
    class="max-w-md"
/&gt;
            </div>
        </div>

        <!-- Multi-Select -->
        <div class="demo-section">
            <h2 class="demo-title">Multi-Select</h2>
            <p class="demo-description">
                Select multiple options with search functionality. Useful for filters or tags.
            </p>
            
            <x-ui.select
                name="tags"
                label="Tags"
                placeholder="Select multiple tags..."
                :multiple="true"
                :options="[
                    ['value' => 'urgent', 'label' => 'Urgent'],
                    ['value' => 'safety', 'label' => 'Safety Issue'],
                    ['value' => 'maintenance', 'label' => 'Maintenance'],
                    ['value' => 'accessibility', 'label' => 'Accessibility'],
                    ['value' => 'environment', 'label' => 'Environment'],
                ]"
                class="max-w-md"
            />
        </div>

        <!-- Filter Controls -->
        <div class="demo-section">
            <h2 class="demo-title">Filter Controls (Map Interface)</h2>
            <p class="demo-description">
                Example of how Select components can be used for filtering complaints on the map interface.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-ui.select
                    name="status_filter"
                    label="Status"
                    placeholder="All statuses"
                    :options="[
                        ['value' => 'open', 'label' => 'Open'],
                        ['value' => 'in_progress', 'label' => 'In Progress'],
                        ['value' => 'resolved', 'label' => 'Resolved'],
                        ['value' => 'closed', 'label' => 'Closed'],
                    ]"
                />
                
                <x-ui.select
                    name="category_filter"
                    label="Category"
                    placeholder="All categories"
                    :options="[
                        ['value' => 'afval', 'label' => 'Afval en Reiniging'],
                        ['value' => 'verkeer', 'label' => 'Verkeer en Vervoer'],
                        ['value' => 'openbare_ruimte', 'label' => 'Openbare Ruimte'],
                        ['value' => 'overlast', 'label' => 'Overlast'],
                    ]"
                />
                
                <x-ui.select
                    name="priority_filter"
                    label="Priority"
                    placeholder="All priorities"
                    :options="[
                        ['value' => 'low', 'label' => 'Low'],
                        ['value' => 'medium', 'label' => 'Medium'],
                        ['value' => 'high', 'label' => 'High'],
                        ['value' => 'urgent', 'label' => 'Urgent'],
                    ]"
                />
            </div>
        </div>

        <!-- Disabled and Error States -->
        <div class="demo-section">
            <h2 class="demo-title">States and Validation</h2>
            <p class="demo-description">
                Different states including disabled, error, and validation messages.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-ui.select
                    name="disabled_select"
                    label="Disabled Select"
                    placeholder="This is disabled"
                    :disabled="true"
                    :options="[
                        ['value' => 'option1', 'label' => 'Option 1'],
                        ['value' => 'option2', 'label' => 'Option 2'],
                    ]"
                />
                
                <x-ui.select
                    name="error_select"
                    label="Select with Error"
                    placeholder="Select an option..."
                    error="This field is required"
                    :options="[
                        ['value' => 'option1', 'label' => 'Option 1'],
                        ['value' => 'option2', 'label' => 'Option 2'],
                    ]"
                />
            </div>
        </div>

        <!-- Non-searchable Select -->
        <div class="demo-section">
            <h2 class="demo-title">Non-searchable Select</h2>
            <p class="demo-description">
                Select without search functionality for simple dropdowns.
            </p>
            
            <x-ui.select
                name="simple_select"
                label="Simple Dropdown"
                placeholder="Choose..."
                :searchable="false"
                :options="[
                    ['value' => 'yes', 'label' => 'Yes'],
                    ['value' => 'no', 'label' => 'No'],
                    ['value' => 'maybe', 'label' => 'Maybe'],
                ]"
                class="max-w-xs"
            />
        </div>

        <!-- JavaScript Integration Example -->
        <div class="demo-section">
            <h2 class="demo-title">JavaScript Integration</h2>
            <p class="demo-description">
                Example of programmatic control and event handling.
            </p>
            
            <div class="space-y-4">
                <x-ui.select
                    id="js-select"
                    name="js_select"
                    label="Programmable Select"
                    placeholder="Select an option..."
                    :options="[
                        ['value' => 'red', 'label' => 'Red'],
                        ['value' => 'green', 'label' => 'Green'],
                        ['value' => 'blue', 'label' => 'Blue'],
                    ]"
                    class="max-w-sm"
                />
                
                <div class="flex gap-2">
                    <button type="button" id="set-red" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Set Red
                    </button>
                    <button type="button" id="clear-select" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Clear
                    </button>
                    <button type="button" id="disable-select" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                        Toggle Disabled
                    </button>
                </div>
                
                <div id="select-output" class="p-3 bg-gray-100 rounded text-sm font-mono">
                    Selected value will appear here...
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    import { getSelectInstance } from '/resources/js/components/ui/select.js';
    
    document.addEventListener('DOMContentLoaded', function() {
        const jsSelect = document.getElementById('js-select');
        const selectInstance = getSelectInstance(jsSelect);
        const output = document.getElementById('select-output');
        
        if (selectInstance) {
            // Listen for changes
            jsSelect.addEventListener('select:change', function(event) {
                output.textContent = `Selected: ${event.detail.value || 'None'}`;
            });
            
            // Button controls
            document.getElementById('set-red').addEventListener('click', function() {
                selectInstance.setValue('red');
            });
            
            document.getElementById('clear-select').addEventListener('click', function() {
                selectInstance.clear();
            });
            
            let isDisabled = false;
            document.getElementById('disable-select').addEventListener('click', function() {
                if (isDisabled) {
                    selectInstance.enable();
                    this.textContent = 'Disable';
                } else {
                    selectInstance.disable();
                    this.textContent = 'Enable';
                }
                isDisabled = !isDisabled;
            });
        }
    });
</script>
@endpush