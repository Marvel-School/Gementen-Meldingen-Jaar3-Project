<!DOCTYPE html>
<html lang="nl" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Gemeente Klachtensysteem')</title>
    
    @hasSection('meta-description')
        <meta name="description" content="@yield('meta-description')">
    @endif
    
    @hasSection('meta-keywords')
        <meta name="keywords" content="@yield('meta-keywords')">
    @endif
    
    <!-- Additional SEO and Accessibility Meta Tags -->
    <meta name="robots" content="index, follow">
    <meta name="author" content="Gemeente">
    <meta name="theme-color" content="#1a1f2e">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="@yield('title', 'Gemeente Klachtensysteem')">
    <meta property="og:description" content="@yield('meta-description', 'Meld eenvoudig problemen in uw omgeving bij de gemeente')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    

    
    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/css/navigation-fix.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-background text-foreground transition-colors duration-200">
    <div id="app">
        <!-- Navigation -->
        @php
            $navigationItems = [
                [
                    'text' => 'Home',
                    'href' => route('home'),
                    'label' => 'Ga naar homepage',
                    'current' => request()->routeIs('home')
                ],
                [
                    'text' => 'Meld een probleem',
                    'href' => route('klacht.create'),
                    'label' => 'Meld een probleem bij de gemeente',
                    'current' => request()->routeIs('klacht.create')
                ],
                [
                    'text' => 'Track klacht',
                    'href' => route('klacht.track'),
                    'label' => 'Volg de status van uw klacht',
                    'current' => request()->routeIs('klacht.track*')
                ],
                [
                    'text' => 'Privacy',
                    'href' => route('privacy'),
                    'label' => 'Lees onze privacyverklaring',
                    'current' => request()->routeIs('privacy')
                ]
            ];

            // Add user-specific navigation items
            if (Auth::check()) {
                $navigationItems[] = [
                    'text' => 'Mijn Klachten',
                    'href' => route('user.dashboard'),
                    'label' => 'Bekijk uw klachten',
                    'current' => request()->routeIs('user.*')
                ];
            } else {
                $navigationItems[] = [
                    'text' => 'Inloggen',
                    'href' => route('login'),
                    'label' => 'Log in op uw account',
                    'current' => request()->routeIs('login')
                ];
            }
        @endphp
        
        <x-ui.navigation-menu 
            :items="$navigationItems"
            brand="Gemeente Klachtensysteem"
            :brand-href="route('home')"
            variant="default"
        >
            @auth
                @if(Auth::user()->role === 'admin')
                    <!-- Admin Panel Access Button -->
                    <div class="relative ml-3">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105"
                           aria-label="Ga naar admin dashboard">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="hidden sm:inline">Admin Panel</span>
                            <span class="sm:hidden">Admin</span>
                        </a>
                    </div>
                @endif
            @endauth
            
            <!-- Mobile slot for admin button -->
            <x-slot:mobileSlot>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <div class="border-t border-border pt-3 mt-3">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="flex items-center gap-2 px-3 py-2 text-base font-bold text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-950 rounded-md transition-colors duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                                Admin Panel
                            </a>
                        </div>
                    @endif
                @endauth
            </x-slot:mobileSlot>
        </x-ui.navigation-menu>
        
        <!-- Main Content -->
        <main role="main" id="main-content">
            <!-- Skip to main content link for screen readers -->
            <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-0 focus:left-0 bg-gemeente-blauw text-white px-4 py-2 z-50">
                Spring naar hoofdinhoud
            </a>
            
            {{-- Flash Messages using shadcn/ui Alert components --}}
            <x-flash-messages />
            
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="bg-card text-card-foreground border-t border-border" role="contentinfo">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Gemeente Klachtensysteem</h3>
                        <p class="text-muted-foreground leading-relaxed">
                            Meld eenvoudig problemen in uw omgeving. 
                            Wij zorgen ervoor dat uw klacht bij de juiste personen terechtkomt.
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Snelle links</h3>
                        <nav aria-label="Footer navigatie">
                            <ul class="space-y-3">
                                <li>
                                    <a href="{{ route('home') }}" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Ga naar homepage">
                                        Home
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('klacht.create') }}" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Meld een probleem bij de gemeente">
                                        Meld een probleem
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('privacy') }}" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Lees onze privacyverklaring">
                                        Privacyverklaring
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('data-subject.request-form') }}" class="text-muted-foreground hover:text-foreground transition-colors duration-200 focus-ring" aria-label="Dien een gegevensverzoek in">
                                        Gegevensverzoek (AVG)
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-foreground">Contact</h3>
                        <div class="text-muted-foreground space-y-2">
                            <p>Telefoon: 14 [gemeente-nummer]</p>
                            <p>E-mail: info@gemeente.nl</p>
                            <p>Website: www.gemeente.nl</p>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-border mt-8 pt-8 text-center text-muted-foreground">
                    <p>&copy; {{ date('Y') }} Gemeente. Alle rechten voorbehouden.</p>
                </div>
            </div>
        </footer>
    </div>
    
    @stack('scripts')
    

</body>
</html>