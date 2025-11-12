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
    

    
    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Admin High Contrast CSS -->
    @vite(['resources/css/admin-high-contrast.css'])
    
    <!-- Admin Mobile Optimizations -->
    @vite(['resources/css/admin-mobile.css'])
    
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
            
            $gdprIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>';
            
            $logoutIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>';
            
            $archiveIcon = '<svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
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
                ],
                [
                    'text' => 'Archief',
                    'href' => route('admin.archive'),
                    'label' => 'Archief',
                    'icon' => $archiveIcon,
                    'current' => request()->routeIs('admin.archive')
                ],
                [
                    'text' => 'Beheer',
                    'href' => route('admin.gdpr'),
                    'label' => 'Data Beheer',
                    'icon' => $gdprIcon,
                    'current' => request()->routeIs('admin.gdpr')
                ]
            ];
        @endphp
        
        <x-ui.navigation-menu 
            :items="$adminNavigationItems"
            brand="Admin Dashboard"
            :brand-href="route('admin.dashboard')"
            variant="admin"
        >
            <!-- View Public Site Button -->
            <div class="relative ml-4">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-green-600/20 hover:bg-green-600/30 text-green-400 hover:text-green-300 font-medium rounded-lg border border-green-600/30 hover:border-green-500/50 transition-all duration-200"
                   aria-label="Bekijk publieke website"
                   title="Bekijk publieke website">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="hidden xl:inline text-sm">Site</span>
                </a>
            </div>
            
            <!-- User Menu in Desktop Navigation -->
            <div class="relative ml-4 flex items-center gap-2">
                <div class="hidden lg:flex items-center gap-2 px-2.5 py-1.5 bg-blue-900/30 rounded-lg border border-blue-700/30">
                    <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-blue-100 text-sm font-medium max-w-[120px] truncate">
                        {{ Auth::user()->name }}
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-2.5 py-2 text-blue-100 hover:text-white hover:bg-blue-700/50 rounded-lg text-sm font-medium transition-all duration-200"
                            aria-label="Uitloggen"
                            title="Uitloggen">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="hidden 2xl:inline">Uitloggen</span>
                    </button>
                </form>
            </div>
            
            <!-- Mobile slot for user menu -->
            <x-slot:mobileSlot>
                <div class="border-t border-blue-700 pt-3 mt-3">
                    <!-- View Public Site Button (Mobile) -->
                    <a href="{{ route('home') }}" 
                       class="flex items-center gap-2 px-3 py-2 mb-2 text-base font-bold text-green-400 hover:text-green-300 hover:bg-blue-700 rounded-md transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Bekijk Publieke Site
                    </a>
                    
                    <div class="px-3 py-2 text-sm text-blue-200">
                        Welkom, {{ Auth::user()->name }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="block">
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
            </x-slot:mobileSlot>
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
                window.location.href = '{{ route("login") }}';
            }, sessionTimeout * 1000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>