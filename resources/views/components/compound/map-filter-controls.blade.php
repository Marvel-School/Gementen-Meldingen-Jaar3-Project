@props([
    'statusOptions' => [
        ['value' => 'open', 'label' => 'Open'],
        ['value' => 'in_behandeling', 'label' => 'In behandeling'],
        ['value' => 'gesloten', 'label' => 'Gesloten']
    ],
    'categoryOptions' => [
        ['value' => 'straatverlichting', 'label' => 'Straatverlichting'],
        ['value' => 'zwerfvuil', 'label' => 'Zwerfvuil'],
        ['value' => 'groenvoorziening', 'label' => 'Groenvoorziening'],
        ['value' => 'wegdek', 'label' => 'Wegdek'],
        ['value' => 'overig', 'label' => 'Overig']
    ],
    'selectedStatuses' => [],
    'selectedCategories' => [],
    'className' => ''
])

@php
    $containerClasses = 'flex flex-col sm:flex-row gap-4 p-4 bg-background border rounded-lg shadow-sm ' . $className;
@endphp

<div class="{{ $containerClasses }}" data-map-filter-controls>
    {{-- Status Filter --}}
    <div class="flex-1">
        <x-ui.select
            name="status_filter"
            id="status-filter"
            label="Filter op status"
            placeholder="Alle statussen"
            :options="$statusOptions"
            :value="$selectedStatuses"
            multiple="true"
            searchable="false"
            class="w-full"
            data-filter-type="status"
        />
    </div>

    {{-- Category Filter --}}
    <div class="flex-1">
        <x-ui.select
            name="category_filter"
            id="category-filter"
            label="Filter op categorie"
            placeholder="Alle categorieën"
            :options="$categoryOptions"
            :value="$selectedCategories"
            multiple="true"
            searchable="true"
            class="w-full"
            data-filter-type="category"
        />
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-col sm:flex-row gap-2 sm:items-end">
        <x-ui.button
            variant="outline"
            size="default"
            id="clear-filters"
            class="whitespace-nowrap"
            data-action="clear-filters"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Wis filters
        </x-ui.button>

        <x-ui.button
            variant="outline"
            size="default"
            id="refresh-map"
            class="whitespace-nowrap"
            data-action="refresh"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Vernieuwen
        </x-ui.button>

        <x-ui.button
            variant="outline"
            size="default"
            id="fit-markers"
            class="whitespace-nowrap"
            data-action="fit-markers"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
            Toon alle
        </x-ui.button>
    </div>

    {{-- Filter Status Indicator --}}
    <div class="hidden" id="filter-indicator" data-filter-indicator>
        <x-ui.alert variant="default" class="mt-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.707A1 1 0 013 7V4z"></path>
            </svg>
            <span id="filter-count">0 filters actief</span>
        </x-ui.alert>
    </div>
</div>

@once
    @push('styles')
    <style>
        [data-map-filter-controls] {
            backdrop-filter: blur(8px);
            background-color: rgba(255, 255, 255, 0.95);
        }
        
        @media (prefers-color-scheme: dark) {
            [data-map-filter-controls] {
                background-color: rgba(0, 0, 0, 0.95);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            [data-map-filter-controls] {
                position: sticky;
                top: 0;
                z-index: 40;
            }
        }
    </style>
    @endpush
@endonce