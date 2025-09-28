@extends('layouts.app')

@section('title', 'Navigation Menu Component Examples')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Navigation Menu Component Examples</h1>
    
    <div class="space-y-12">
        <!-- Basic Navigation Menu -->
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Basic Navigation Menu</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                @php
                    $basicItems = [
                        [
                            'text' => 'Home',
                            'href' => '#',
                            'current' => true
                        ],
                        [
                            'text' => 'About',
                            'href' => '#'
                        ],
                        [
                            'text' => 'Contact',
                            'href' => '#'
                        ]
                    ];
                @endphp
                
                <x-ui.navigation-menu 
                    :items="$basicItems"
                    brand="Example Brand"
                    brand-href="#"
                    variant="default"
                />
            </div>
        </section>

        <!-- Navigation with Dropdown -->
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Navigation with Dropdown</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                @php
                    $dropdownItems = [
                        [
                            'text' => 'Home',
                            'href' => '#'
                        ],
                        [
                            'text' => 'Services',
                            'children' => [
                                [
                                    'text' => 'Web Design',
                                    'href' => '#'
                                ],
                                [
                                    'text' => 'Development',
                                    'href' => '#'
                                ],
                                [
                                    'text' => 'Consulting',
                                    'href' => '#'
                                ]
                            ]
                        ],
                        [
                            'text' => 'About',
                            'href' => '#'
                        ]
                    ];
                @endphp
                
                <x-ui.navigation-menu 
                    :items="$dropdownItems"
                    brand="Dropdown Example"
                    brand-href="#"
                    variant="default"
                />
            </div>
        </section>

        <!-- Admin Style Navigation -->
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Admin Style Navigation</h2>
            <div class="bg-gray-50 p-6 rounded-lg">
                @php
                    $adminIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    </svg>';
                    
                    $adminItems = [
                        [
                            'text' => 'Dashboard',
                            'href' => '#',
                            'icon' => $adminIcon,
                            'current' => true
                        ],
                        [
                            'text' => 'Users',
                            'href' => '#',
                            'icon' => '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path></svg>'
                        ],
                        [
                            'text' => 'Settings',
                            'href' => '#',
                            'icon' => '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>'
                        ]
                    ];
                @endphp
                
                <x-ui.navigation-menu 
                    :items="$adminItems"
                    brand="Admin Panel"
                    brand-href="#"
                    variant="admin"
                >
                    <!-- Custom slot content -->
                    <div class="relative ml-3">
                        <div class="flex items-center space-x-4">
                            <span class="text-blue-100 text-sm">Welcome, Admin</span>
                            <button class="text-blue-100 hover:text-white px-3 py-2 text-sm font-medium transition-colors duration-200">
                                Logout
                            </button>
                        </div>
                    </div>
                </x-ui.navigation-menu>
            </div>
        </section>

        <!-- Transparent Navigation -->
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Transparent Navigation</h2>
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 rounded-lg">
                @php
                    $transparentItems = [
                        [
                            'text' => 'Home',
                            'href' => '#'
                        ],
                        [
                            'text' => 'Portfolio',
                            'href' => '#'
                        ],
                        [
                            'text' => 'Contact',
                            'href' => '#'
                        ]
                    ];
                @endphp
                
                <x-ui.navigation-menu 
                    :items="$transparentItems"
                    brand="Transparent Nav"
                    brand-href="#"
                    variant="transparent"
                    class="text-white"
                />
            </div>
        </section>

        <!-- Usage Instructions -->
        <section>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Usage Instructions</h2>
            <div class="bg-white p-6 rounded-lg border border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 mb-3">Basic Usage</h3>
                <pre class="bg-gray-100 p-4 rounded text-sm overflow-x-auto"><code>&lt;x-ui.navigation-menu 
    :items="$navigationItems"
    brand="Your Brand"
    brand-href="/"
    variant="default"
/&gt;</code></pre>

                <h3 class="text-lg font-medium text-gray-900 mb-3 mt-6">Item Structure</h3>
                <pre class="bg-gray-100 p-4 rounded text-sm overflow-x-auto"><code>$navigationItems = [
    [
        'text' => 'Home',
        'href' => route('home'),
        'label' => 'Go to homepage', // Optional aria-label
        'current' => true, // Optional active state
        'icon' => '&lt;svg&gt;...&lt;/svg&gt;' // Optional icon HTML
    ],
    [
        'text' => 'Services',
        'children' => [ // For dropdown menus
            [
                'text' => 'Web Design',
                'href' => '/services/web-design'
            ],
            // ... more children
        ]
    ]
];</code></pre>

                <h3 class="text-lg font-medium text-gray-900 mb-3 mt-6">Available Props</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700">
                    <li><code>items</code> - Array of navigation items</li>
                    <li><code>brand</code> - Brand name or HTML content</li>
                    <li><code>brand-href</code> - Brand link URL (default: '/')</li>
                    <li><code>variant</code> - Style variant: 'default', 'admin', 'transparent'</li>
                    <li><code>mobile-breakpoint</code> - Responsive breakpoint (default: 'md')</li>
                    <li><code>class</code> - Additional CSS classes</li>
                </ul>

                <h3 class="text-lg font-medium text-gray-900 mb-3 mt-6">Accessibility Features</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700">
                    <li>Full keyboard navigation support</li>
                    <li>ARIA attributes for screen readers</li>
                    <li>Focus management for dropdowns</li>
                    <li>Semantic HTML structure</li>
                    <li>Skip links for main content</li>
                </ul>
            </div>
        </section>
    </div>
</div>
@endsection