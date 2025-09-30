@props([
    'name' => '',
    'id' => '',
    'placeholder' => 'Select an option...',
    'searchPlaceholder' => 'Search...',
    'options' => [],
    'value' => null,
    'multiple' => false,
    'searchable' => true,
    'disabled' => false,
    'required' => false,
    'error' => null,
    'label' => null,
    'description' => null,
    'class' => '',
    'maxHeight' => '200px',
    'emptyMessage' => 'No options found',
])

@php
    $selectId = $id ?: ($name ? $name . '_select' : 'select_' . uniqid());
    $triggerId = $selectId . '_trigger';
    $contentId = $selectId . '_content';
    $searchId = $selectId . '_search';
    
    $triggerClasses = collect([
        'flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50',
        $error ? 'border-destructive focus:ring-destructive' : '',
        $class
    ])->filter()->implode(' ');
    
    $contentClasses = 'relative z-50 max-h-96 min-w-[8rem] overflow-hidden rounded-md border bg-popover text-popover-foreground shadow-md data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2';
    
    $selectedValues = is_array($value) ? $value : ($value ? [$value] : []);
@endphp

<div class="relative" data-select data-multiple="{{ $multiple ? 'true' : 'false' }}" data-searchable="{{ $searchable ? 'true' : 'false' }}">
    @if($label)
        <label for="{{ $triggerId }}" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 mb-2 block">
            {{ $label }}
            @if($required)
                <span class="text-destructive ml-1">*</span>
            @endif
        </label>
    @endif
    
    @if($description)
        <p class="text-sm text-muted-foreground mb-2">{{ $description }}</p>
    @endif
    
    <!-- Hidden input for form submission -->
    @if($name)
        @if($multiple)
            @foreach($selectedValues as $selectedValue)
                <input type="hidden" name="{{ $name }}[]" value="{{ $selectedValue }}" data-select-input>
            @endforeach
        @else
            <input type="hidden" name="{{ $name }}" value="{{ $value }}" data-select-input>
        @endif
    @endif
    
    <!-- Select Trigger -->
    <button
        type="button"
        id="{{ $triggerId }}"
        class="{{ $triggerClasses }}"
        role="combobox"
        aria-expanded="false"
        aria-haspopup="listbox"
        aria-controls="{{ $contentId }}"
        @if($searchable) aria-owns="{{ $searchId }}" @endif
        @if($disabled) disabled @endif
        @if($name) name="{{ $name }}" @endif
        data-select-trigger
        {{ $attributes->except(['name', 'id', 'placeholder', 'searchPlaceholder', 'options', 'value', 'multiple', 'searchable', 'disabled', 'required', 'error', 'label', 'description', 'class', 'maxHeight', 'emptyMessage']) }}
    >
        <span data-select-value class="block truncate">
            @if(count($selectedValues) > 0)
                @if($multiple && count($selectedValues) > 1)
                    {{ count($selectedValues) }} items selected
                @else
                    @php
                        $selectedOption = collect($options)->firstWhere('value', $selectedValues[0]);
                    @endphp
                    {{ $selectedOption['label'] ?? $selectedValues[0] }}
                @endif
            @else
                <span class="text-muted-foreground">{{ $placeholder }}</span>
            @endif
        </span>
        
        <!-- Chevron Icon -->
        <svg class="h-4 w-4 opacity-50 transition-transform duration-200" data-select-icon xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    
    <!-- Select Content -->
    <div
        id="{{ $contentId }}"
        class="{{ $contentClasses }} hidden absolute top-full left-0 right-0 mt-1"
        style="max-height: {{ $maxHeight }}"
        role="listbox"
        @if($multiple) aria-multiselectable="true" @endif
        data-select-content
    >
        @if($searchable)
            <!-- Search Input -->
            <div class="flex items-center border-b px-3" cmdk-input-wrapper="">
                <svg class="mr-2 h-4 w-4 shrink-0 opacity-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input
                    id="{{ $searchId }}"
                    class="flex h-11 w-full rounded-md bg-transparent py-3 text-sm outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50"
                    placeholder="{{ $searchPlaceholder }}"
                    type="text"
                    data-select-search
                    autocomplete="off"
                    role="searchbox"
                    aria-label="Search options"
                >
            </div>
        @endif
        
        <!-- Options List -->
        <div class="max-h-[200px] overflow-auto p-1" data-select-viewport>
            @forelse($options as $option)
                @php
                    $optionValue = is_array($option) ? ($option['value'] ?? $option['label']) : $option;
                    $optionLabel = is_array($option) ? ($option['label'] ?? $option['value']) : $option;
                    $optionDisabled = is_array($option) ? ($option['disabled'] ?? false) : false;
                    $isSelected = in_array($optionValue, $selectedValues);
                @endphp
                
                <div
                    class="relative flex w-full cursor-default select-none items-center rounded-sm py-1.5 pl-8 pr-2 text-sm outline-none focus:bg-accent focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50 hover:bg-accent hover:text-accent-foreground"
                    role="option"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                    data-value="{{ $optionValue }}"
                    data-label="{{ $optionLabel }}"
                    @if($optionDisabled) data-disabled="true" @endif
                    data-select-item
                    tabindex="-1"
                >
                    @if($isSelected)
                        <span class="absolute left-2 flex h-3.5 w-3.5 items-center justify-center">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                    @endif
                    <span class="block truncate">{{ $optionLabel }}</span>
                </div>
            @empty
                <div class="py-6 text-center text-sm text-muted-foreground" data-select-empty>
                    {{ $emptyMessage }}
                </div>
            @endforelse
        </div>
    </div>
    
    @if($error)
        <p class="text-sm text-destructive mt-2" role="alert">{{ $error }}</p>
    @endif
</div>