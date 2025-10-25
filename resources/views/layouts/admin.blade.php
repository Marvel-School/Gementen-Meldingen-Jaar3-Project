<!DOCTYPE html>
<html lang="nl" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin - Gemeente Klachtensysteem')</title>
    
    @hasSection('meta-description')
        <meta name="description" content="@yield('meta-description')">
    @endif
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Dark theme permanently enabled -->
    <script>
        // Force dark mode immediately to prevent FOUC
        document.documentElement.setAttribute('data-theme', 'dark');
        document.documentElement.classList.add('dark');
    </script>
    
    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Admin High Contrast CSS -->
    @vite(['resources/css/admin-high-contrast.css'])
    
    @stack('styles')
</head>
<body class="bg-gradient-to-b from-slate-900 to-slate-800 admin-layout" data-admin-layout>
    <div id="app">
        <!-- Admin Navigation -->
        @php
            $dashboardIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
            </svg>';
            
            $mapIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
            </svg>';
            
            $logoutIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>';
            
            $adminNavigationItems = [
                [
                    'text' => 'Dashboard',
                    'href' => route('admin.dashboard'),
                    'label' => 'Dashboard',
                    'icon' => $dashboardIcon,
                    'current' => request()->routeIs('admin.dashboard')
                ],
                [
                    'text' => 'Kaart',
                    'href' => route('admin.kaart'),
                    'label' => 'Kaart',
                    'icon' => $mapIcon,
                    'current' => request()->routeIs('admin.kaart')
                ]
            ];
        @endphp
        
        <x-ui.navigation-menu 
            :items="$adminNavigationItems"
            brand="Admin - Gemeente Klachtensysteem"
            :brand-href="route('admin.dashboard')"
            variant="admin"
        >
            <!-- User Menu in Desktop Navigation -->
            <div class="relative ml-3">
                <div class="flex items-center space-x-4">
                    <span class="text-blue-100 text-sm">
                        Welkom, {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                        @csrf
                        <button type="submit" 
                                class="text-blue-100 hover:text-white px-3 py-2 text-sm font-medium transition-colors duration-200"
                                aria-label="Uitloggen">
                            {!! $logoutIcon !!}
                            Uitloggen
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Mobile slot for user menu -->
            @slot('mobileSlot')
                <div class="border-t border-blue-700 pt-3 mt-3">
                    <div class="px-3 py-2 text-sm text-blue-200">
                        Welkom, {{ Auth::user()->name }}
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="block">
                        @csrf
                        <button type="submit" 
                                class="w-full text-left px-3 py-2 text-base font-medium text-blue-100 hover:text-white hover:bg-blue-700 rounded-md transition-colors duration-200">
                            <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Uitloggen
                        </button>
                    </form>
                </div>
            @endslot
        </x-ui.navigation-menu>
        
        <!-- Main Content -->
        <main class="min-h-screen">
            {{-- Flash Messages using shadcn/ui Alert components --}}
            <x-flash-messages />
            
            @yield('content')
        </main>
    </div>
    
    @stack('scripts')
    
    <script>
        // Session timeout warning (30 minutes = 1800 seconds)
        document.addEventListener('DOMContentLoaded', function() {
            let sessionTimeout = 1800; // 30 minutes in seconds
            let warningShown = false;
            
            function showSessionWarning() {
                if (!warningShown) {
                    warningShown = true;
                    if (confirm('Uw sessie verloopt over 5 minuten. Klik OK om uw sessie te verlengen.')) {
                        // Refresh the page to extend session
                        window.location.reload();
                    }
                }
            }
            
            // Show warning 5 minutes before session expires
            setTimeout(showSessionWarning, (sessionTimeout - 300) * 1000);
            
            // Auto logout after session expires
            setTimeout(function() {
                alert('Uw sessie is verlopen. U wordt automatisch uitgelogd.');
                window.location.href = '{{ route("admin.login") }}';
            }, sessionTimeout * 1000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>