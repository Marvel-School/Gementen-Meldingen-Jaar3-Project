<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Gemeente Klachtensysteem</title>
    
    <!-- SEO and Accessibility Meta Tags -->
    <meta name="description" content="Inloggen voor beheerders van het Gemeente Klachtensysteem">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#003E7E">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="mx-auto h-16 w-16 bg-primary rounded-full flex items-center justify-center">
                <svg class="h-8 w-8 text-primary-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="mt-6 text-3xl font-bold text-foreground">Beheerder Inloggen</h1>
            <p class="mt-2 text-sm text-muted-foreground">Gemeente Klachtensysteem</p>
        </div>

        <!-- Login Form -->
        <x-ui.card class="py-8 px-6">
            @if($errors->any())
                <div class="mb-6">
                    <x-ui.alert variant="destructive">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h3 class="text-sm font-medium">Er zijn fouten opgetreden:</h3>
                            <ul class="mt-2 text-sm list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </x-ui.alert>
                </div>
            @endif

            @if (session('status'))
                <div class="mb-6">
                    <x-ui.alert variant="success">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm font-medium">{{ session('status') }}</p>
                    </x-ui.alert>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-6" id="login-form">
                @csrf

                <div>
                    <x-ui.input 
                        type="email"
                        id="email"
                        name="email"
                        label="E-mailadres"
                        :value="old('email')"
                        placeholder="beheerder@gemeente.nl"
                        required
                        autofocus
                        autocomplete="email"
                        :error="$errors->first('email')"
                    >
                        <x-slot name="icon">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </x-slot>
                    </x-ui.input>
                </div>

                <div>
                    <x-ui.input 
                        type="password"
                        id="password"
                        name="password"
                        label="Wachtwoord"
                        placeholder="Voer uw wachtwoord in"
                        required
                        autocomplete="current-password"
                        :error="$errors->first('password')"
                    >
                        <x-slot name="icon">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </x-slot>
                        <x-slot name="suffix">
                            <button type="button" id="toggle-password" class="text-muted-foreground hover:text-foreground focus:outline-none focus:text-foreground" aria-label="Toon wachtwoord">
                                <svg class="h-5 w-5" id="eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <svg class="h-5 w-5 hidden" id="eye-closed" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                                </svg>
                            </button>
                        </x-slot>
                    </x-ui.input>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            class="h-4 w-4 text-primary focus:ring-primary border-input rounded"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label for="remember" class="ml-2 block text-sm text-foreground">
                            Onthoud mij
                        </label>
                    </div>

                    <div class="text-sm">
                        <span class="text-muted-foreground text-xs">
                            Neem contact op met de systeembeheerder voor wachtwoord reset
                        </span>
                    </div>
                </div>

                <div>
                    <x-ui.button 
                        type="submit"
                        variant="default"
                        size="lg"
                        class="w-full"
                        id="login-button"
                    >
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-primary-foreground/70 group-hover:text-primary-foreground/90" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z" clip-rule="evenodd"></path>
                            </svg>
                        </span>
                        <span id="login-text">Inloggen</span>
                        <span id="login-spinner" class="hidden">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-foreground" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Bezig met inloggen...
                        </span>
                    </x-ui.button>
                </div>
            </form>

            <!-- Back to public site -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-sm text-muted-foreground hover:text-primary transition ease-in-out duration-150">
                    <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Terug naar publieke website
                </a>
            </div>
        </x-ui.card>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password visibility toggle
            const togglePassword = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            
            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    eyeOpen.classList.toggle('hidden');
                    eyeClosed.classList.toggle('hidden');
                    
                    const label = type === 'password' ? 'Toon wachtwoord' : 'Verberg wachtwoord';
                    togglePassword.setAttribute('aria-label', label);
                });
            }
            
            // Form submission loading state
            const loginForm = document.getElementById('login-form');
            const loginButton = document.getElementById('login-button');
            const loginText = document.getElementById('login-text');
            const loginSpinner = document.getElementById('login-spinner');
            
            if (loginForm && loginButton) {
                loginForm.addEventListener('submit', function() {
                    loginButton.disabled = true;
                    loginText.classList.add('hidden');
                    loginSpinner.classList.remove('hidden');
                });
            }
            
            // Session timeout warning (for admin sessions)
            let sessionTimeout = 1800; // 30 minutes in seconds
            let warningShown = false;
            
            function showSessionWarning() {
                if (!warningShown) {
                    warningShown = true;
                    if (confirm('Uw sessie verloopt over 5 minuten. Klik OK om door te gaan naar het inlogscherm.')) {
                        window.location.reload();
                    }
                }
            }
            
            // Only show session warning if user is already logged in (has admin session)
            if (document.cookie.includes('laravel_session')) {
                setTimeout(showSessionWarning, (sessionTimeout - 300) * 1000);
            }
        });
    </script>
</body>
</html>