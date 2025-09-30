@props([
    'items' => [],
    'brand' => null,
    'brandHref' => '/',
    'mobileBreakpoint' => 'md',
    'variant' => 'default',
    'class' => '',
])

@php
    $baseClasses = 'relative z-10 flex max-w-max flex-1 items-center justify-center';
    
    $variantClasses = [
        'default' => 'bg-white border-b border-gray-300 shadow-sm',
        'admin' => 'bg-primary text-primary-foreground shadow-lg',
        'transparent' => 'bg-white/95 backdrop-blur-md border-b border-gray-300',
    ];
    
    $navClasses = collect([
        $variantClasses[$variant] ?? $variantClasses['default'],
        $class
    ])->filter()->implode(' ');
    
    $textColorClass = $variant === 'admin' ? 'text-white' : 'text-gray-900';
    $hoverColorClass = $variant === 'admin' ? 'hover:text-white hover:bg-primary/80' : 'hover:text-primary hover:bg-gray-100';
    $activeColorClass = $variant === 'admin' ? 'text-white bg-primary/80' : 'text-primary bg-gray-100';
    $mobileButtonClass = $variant === 'admin' ? 'text-white hover:text-white hover:bg-primary/80' : 'text-gray-900 hover:text-primary hover:bg-gray-100';
    $mobileBgClass = $variant === 'admin' ? 'bg-primary border-primary/80' : 'bg-white border-gray-300';
@endphp

<nav class="{{ $navClasses }}" role="navigation" aria-label="Hoofdnavigatie" data-navigation-menu>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Brand/Logo -->
            @if($brand)
                <div class="flex items-center">
                    <a href="{{ $brandHref }}" class="flex items-center" aria-label="Ga naar homepage">
                        @if(is_string($brand))
                            <span class="text-xl font-bold {{ $variant === 'admin' ? 'text-white' : 'text-gemeente-blauw' }}">
                                {{ $brand }}
                            </span>
                        @else
                            {!! $brand !!}
                        @endif
                    </a>
                </div>
            @endif
            
            <!-- Desktop Navigation -->
            <div class="hidden {{ $mobileBreakpoint }}:flex items-center space-x-8" role="menubar">
                @foreach($items as $item)
                    @if(isset($item['children']) && count($item['children']) > 0)
                        <!-- Dropdown Menu Item -->
                        <div class="relative" data-dropdown>
                            <button 
                                type="button"
                                class="{{ $textColorClass }} {{ $hoverColorClass }} px-3 py-2 text-sm font-medium transition-colors duration-200 flex items-center"
                                role="menuitem"
                                aria-haspopup="true"
                                aria-expanded="false"
                                data-dropdown-trigger
                                @if(isset($item['label'])) aria-label="{{ $item['label'] }}" @endif
                            >
                                {{ $item['text'] ?? $item['label'] }}
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden" 
                                 role="menu" 
                                 data-dropdown-menu
                                 aria-orientation="vertical">
                                <div class="py-1">
                                    @foreach($item['children'] as $child)
                                        <a href="{{ $child['href'] ?? '#' }}" 
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-200"
                                           role="menuitem"
                                           @if(isset($child['label'])) aria-label="{{ $child['label'] }}" @endif
                                           @if(isset($child['current']) && $child['current']) aria-current="page" @endif>
                                            {{ $child['text'] ?? $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Enhanced Menu Item -->
                        <a href="{{ $item['href'] ?? '#' }}" 
                           class="px-4 py-2 text-sm font-medium rounded-md transition-colors duration-200 {{ $textColorClass }} {{ $hoverColorClass }} {{ isset($item['current']) && $item['current'] ? $activeColorClass : '' }}"
                           role="menuitem"
                           @if(isset($item['label'])) aria-label="{{ $item['label'] }}" @endif
                           @if(isset($item['current']) && $item['current']) aria-current="page" @endif>
                            @if(isset($item['icon']))
                                {!! $item['icon'] !!}
                            @endif
                            {{ $item['text'] ?? $item['label'] }}
                        </a>
                    @endif
                @endforeach
                
                <!-- Additional slot for custom items -->
                {{ $slot }}
            </div>
            
            <!-- Mobile menu button -->
            <div class="{{ $mobileBreakpoint }}:hidden flex items-center">
                <button type="button" 
                        class="mobile-menu-button inline-flex items-center justify-center p-2 rounded-md {{ $mobileButtonClass }} focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gemeente-blauw"
                        aria-controls="mobile-menu" 
                        aria-expanded="false"
                        data-mobile-menu-button>
                    <span class="sr-only">Open hoofdmenu</span>
                    <!-- Hamburger icon -->
                    <svg class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-hamburger-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon (hidden by default) -->
                    <svg class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-close-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu (hidden by default) -->
    <div class="mobile-menu hidden {{ $mobileBreakpoint }}:hidden" data-mobile-menu role="menu" aria-labelledby="mobile-menu-button">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 {{ $mobileBgClass }} border-t {{ $variant === 'admin' ? 'border-blue-700' : 'border-gray-200' }}">
            @foreach($items as $item)
                @if(isset($item['children']) && count($item['children']) > 0)
                    <!-- Mobile Dropdown -->
                    <div class="mobile-dropdown" data-mobile-dropdown>
                        <button type="button"
                                class="w-full text-left block px-3 py-2 text-base font-medium {{ $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50' }} rounded-md transition-colors duration-200 flex items-center justify-between"
                                data-mobile-dropdown-trigger
                                aria-expanded="false">
                            <span>{{ $item['text'] ?? $item['label'] }}</span>
                            <svg class="h-4 w-4 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="hidden pl-4 space-y-1" data-mobile-dropdown-menu>
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['href'] ?? '#' }}" 
                                   class="block px-3 py-2 text-sm {{ $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-600 hover:text-gemeente-blauw hover:bg-gray-50' }} rounded-md transition-colors duration-200"
                                   role="menuitem"
                                   @if(isset($child['current']) && $child['current']) aria-current="page" @endif>
                                    {{ $child['text'] ?? $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- Regular Mobile Menu Item -->
                    <a href="{{ $item['href'] ?? '#' }}" 
                       class="block px-3 py-2 text-base font-medium {{ $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50' }} rounded-md transition-colors duration-200 {{ isset($item['current']) && $item['current'] ? ($variant === 'admin' ? 'text-white bg-blue-700' : 'text-gemeente-blauw bg-blue-50') : '' }}"
                       role="menuitem"
                       @if(isset($item['current']) && $item['current']) aria-current="page" @endif>
                        @if(isset($item['icon']))
                            {!! $item['icon'] !!}
                        @endif
                        {{ $item['text'] ?? $item['label'] }}
                    </a>
                @endif
            @endforeach
            
            <!-- Theme toggle in mobile menu -->
            <div class="px-3 py-2 flex items-center justify-between">
                <span class="text-base font-medium {{ $variant === 'admin' ? 'text-blue-100' : 'text-gray-700' }}">Thema</span>
                <x-ui.theme-toggle size="default" variant="ghost" />
            </div>
            
            <!-- Mobile slot for additional content -->
            @isset($mobileSlot)
                {{ $mobileSlot }}
            @endisset
        </div>
    </div>
</nav>