@props([
    'items' => [],
    'brand' => null,
    'brandHref' => '/',
    'mobileBreakpoint' => 'md',
    'variant' => 'default',
    'sticky' => true,
    'class' => '',
])

@php
    $baseClasses = 'relative z-50 flex max-w-max flex-1 items-center justify-center';
    
    $variantClasses = [
        'default' => 'bg-white border-b border-gray-200 shadow-sm',
        'admin' => 'bg-primary text-primary-foreground shadow-lg',
        'transparent' => 'bg-white/95 backdrop-blur-md border-b border-gray-200',
    ];
    
    $stickyClass = $sticky ? 'sticky top-0 transition-shadow duration-300' : '';
    
    $navClasses = collect([
        'z-50',  // Ensure navigation is always on top
        $stickyClass,
        $variantClasses[$variant] ?? $variantClasses['default'],
        $class
    ])->filter()->implode(' ');
    
    // Ensure proper text color contrast for each variant
    $textColorClass = $variant === 'admin' ? 'text-white' : 'text-gray-800';
    $hoverColorClass = $variant === 'admin' ? 'hover:text-white hover:bg-primary/80' : 'hover:text-blue-700 hover:bg-blue-50';
    $activeColorClass = $variant === 'admin' ? 'text-white bg-primary/80 font-semibold' : 'text-blue-700 bg-blue-100 font-semibold';
    $mobileButtonClass = $variant === 'admin' ? 'text-white hover:text-white hover:bg-primary/80' : 'text-gray-800 hover:text-blue-700 hover:bg-blue-50';
    $mobileBgClass = $variant === 'admin' ? 'bg-primary border-primary/80' : 'bg-white border-gray-200';
@endphp

<nav class="{{ $navClasses }}" role="navigation" aria-label="Hoofdnavigatie" data-navigation-menu data-nav-scrolled="false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Brand/Logo -->
            @if($brand)
                <div class="flex items-center flex-shrink-0">
                    <a href="{{ $brandHref }}" 
                       class="flex items-center group transition-transform duration-200 hover:scale-105" 
                       aria-label="Ga naar homepage">
                        @if(is_string($brand))
                            <span class="text-xl font-bold {{ $variant === 'admin' ? 'text-white' : 'text-blue-900' }} transition-colors duration-200">
                                {{ $brand }}
                            </span>
                        @else
                            {!! $brand !!}
                        @endif
                    </a>
                </div>
            @endif
            
            <!-- Desktop Navigation -->
            <div class="hidden {{ $mobileBreakpoint }}:flex items-center space-x-2" role="menubar">
                @foreach($items as $item)
                    @if(isset($item['children']) && count($item['children']) > 0)
                        <!-- Dropdown Menu Item -->
                        <div class="relative" data-dropdown>
                            <button 
                                type="button"
                                class="{{ $textColorClass }} {{ $hoverColorClass }} px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 flex items-center gap-1 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2"
                                role="menuitem"
                                aria-haspopup="true"
                                aria-expanded="false"
                                data-dropdown-trigger
                                @if(isset($item['label'])) aria-label="{{ $item['label'] }}" @endif
                            >
                                @if(isset($item['icon']))
                                    <span class="flex-shrink-0">{!! $item['icon'] !!}</span>
                                @endif
                                <span>{{ $item['text'] ?? $item['label'] }}</span>
                                <svg class="ml-1 h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" data-dropdown-icon>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute left-0 mt-2 w-56 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden opacity-0 transform scale-95 transition-all duration-200 ease-out" 
                                 role="menu" 
                                 data-dropdown-menu
                                 aria-orientation="vertical">
                                <div class="py-1">
                                    @foreach($item['children'] as $child)
                                        <a href="{{ $child['href'] ?? '#' }}" 
                                           class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 transition-colors duration-150 focus:outline-none focus:bg-gray-100 {{ isset($child['current']) && $child['current'] ? 'bg-gray-50 text-primary font-medium' : '' }}"
                                           role="menuitem"
                                           tabindex="-1"
                                           @if(isset($child['label'])) aria-label="{{ $child['label'] }}" @endif
                                           @if(isset($child['current']) && $child['current']) aria-current="page" @endif>
                                            @if(isset($child['icon']))
                                                <span class="inline-flex items-center gap-2">
                                                    <span class="flex-shrink-0">{!! $child['icon'] !!}</span>
                                                    <span>{{ $child['text'] ?? $child['label'] }}</span>
                                                </span>
                                            @else
                                                {{ $child['text'] ?? $child['label'] }}
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Enhanced Menu Item with Active Indicator -->
                        <a href="{{ $item['href'] ?? '#' }}" 
                           class="relative px-4 py-2 text-sm font-medium rounded-md transition-all duration-200 {{ $textColorClass }} {{ $hoverColorClass }} {{ isset($item['current']) && $item['current'] ? $activeColorClass : '' }} focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 group"
                           role="menuitem"
                           @if(isset($item['label'])) aria-label="{{ $item['label'] }}" @endif
                           @if(isset($item['current']) && $item['current']) aria-current="page" @endif>
                            <span class="flex items-center gap-2">
                                @if(isset($item['icon']))
                                    <span class="flex-shrink-0 transition-transform duration-200 group-hover:scale-110">{!! $item['icon'] !!}</span>
                                @endif
                                <span>{{ $item['text'] ?? $item['label'] }}</span>
                            </span>
                        </a>
                    @endif
                @endforeach
                
                <!-- Additional slot for custom items -->
                {{ $slot }}
            </div>
            
            <!-- Mobile menu button -->
            <div class="{{ $mobileBreakpoint }}:hidden flex items-center">
                <button type="button" 
                        class="mobile-menu-button inline-flex items-center justify-center p-2.5 rounded-md {{ $mobileButtonClass }} focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary transition-colors duration-200"
                        aria-controls="mobile-menu" 
                        aria-expanded="false"
                        aria-label="Toggle navigation menu"
                        data-mobile-menu-button>
                    <span class="sr-only">Open hoofdmenu</span>
                    <!-- Hamburger icon -->
                    <svg class="block h-6 w-6 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-hamburger-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon (hidden by default) -->
                    <svg class="hidden h-6 w-6 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" data-close-icon>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile menu (hidden by default) -->
    <div class="mobile-menu hidden {{ $mobileBreakpoint }}:hidden overflow-hidden transition-all duration-300 ease-in-out max-h-0 opacity-0" 
         data-mobile-menu 
         role="menu" 
         aria-labelledby="mobile-menu-button"
         style="max-height: 0;">
        <div class="px-3 pt-2 pb-4 space-y-1 {{ $mobileBgClass }} border-t {{ $variant === 'admin' ? 'border-blue-700' : 'border-gray-200' }} shadow-inner">
            @foreach($items as $item)
                @if(isset($item['children']) && count($item['children']) > 0)
                    <!-- Mobile Dropdown -->
                    <div class="mobile-dropdown" data-mobile-dropdown>
                        <button type="button"
                                class="w-full text-left block px-4 py-3 text-base font-medium {{ $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50' }} rounded-lg transition-all duration-200 flex items-center justify-between group"
                                data-mobile-dropdown-trigger
                                aria-expanded="false">
                            <span class="flex items-center gap-2">
                                @if(isset($item['icon']))
                                    <span class="flex-shrink-0">{!! $item['icon'] !!}</span>
                                @endif
                                <span>{{ $item['text'] ?? $item['label'] }}</span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true" data-mobile-dropdown-icon>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="hidden pl-6 mt-1 space-y-1 overflow-hidden transition-all duration-300" data-mobile-dropdown-menu>
                            @foreach($item['children'] as $child)
                                <a href="{{ $child['href'] ?? '#' }}" 
                                   class="block px-4 py-2.5 text-sm {{ $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-600 hover:text-gemeente-blauw hover:bg-gray-50' }} rounded-lg transition-colors duration-200 {{ isset($child['current']) && $child['current'] ? ($variant === 'admin' ? 'bg-blue-700 text-white font-medium' : 'bg-gray-100 text-primary font-medium') : '' }}"
                                   role="menuitem"
                                   @if(isset($child['current']) && $child['current']) aria-current="page" @endif>
                                    @if(isset($child['icon']))
                                        <span class="inline-flex items-center gap-2">
                                            <span class="flex-shrink-0">{!! $child['icon'] !!}</span>
                                            <span>{{ $child['text'] ?? $child['label'] }}</span>
                                        </span>
                                    @else
                                        {{ $child['text'] ?? $child['label'] }}
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- Regular Mobile Menu Item -->
                    @php
                        $mobileItemClasses = collect([
                            'block px-4 py-3 text-base font-medium rounded-lg transition-all duration-200',
                            $variant === 'admin' ? 'text-blue-100 hover:text-white hover:bg-blue-700' : 'text-gray-700 hover:text-gemeente-blauw hover:bg-gray-50'
                        ]);
                        
                        if (isset($item['current']) && $item['current']) {
                            if ($variant === 'admin') {
                                $mobileItemClasses->push('text-white bg-blue-700 font-semibold');
                            } else {
                                $mobileItemClasses->push('text-gemeente-blauw bg-blue-50 font-semibold border-l-4 border-primary');
                            }
                        }
                    @endphp
                    <a href="{{ $item['href'] ?? '#' }}" 
                       class="{{ $mobileItemClasses->implode(' ') }}"
                       role="menuitem"
                       @if(isset($item['current']) && $item['current']) aria-current="page" @endif>
                        <span class="flex items-center gap-2">
                            @if(isset($item['icon']))
                                <span class="flex-shrink-0">{!! $item['icon'] !!}</span>
                            @endif
                            <span>{{ $item['text'] ?? $item['label'] }}</span>
                        </span>
                    </a>
                @endif
            @endforeach
            
            <!-- Mobile slot for additional content -->
            @isset($mobileSlot)
                {{ $mobileSlot }}
            @endisset
        </div>
    </div>
</nav>