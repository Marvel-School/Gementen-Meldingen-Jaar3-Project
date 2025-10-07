<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserAuthController extends Controller
{
    /**
     * Show registration form
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard');
        }
        
        return view('auth.register');
    }

    /**
     * Handle registration
     * 
     * @param \App\Http\Requests\UserRegistrationRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(\App\Http\Requests\UserRegistrationRequest $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        
        // Set role explicitly (not mass assignable for security)
        $user->role = 'user';
        $user->save();

        Auth::login($user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Account succesvol aangemaakt! Welkom bij het klachtensysteem.');
    }

    /**
     * Show login form
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Handle login
     * 
     * @param \App\Http\Requests\UserLoginRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(\App\Http\Requests\UserLoginRequest $request): \Illuminate\Http\RedirectResponse
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect based on role
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('user.dashboard'));
        }

        return back()->withErrors([
            'email' => 'De inloggegevens komen niet overeen met onze gegevens.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request): \Illuminate\Http\RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'U bent succesvol uitgelogd.');
    }
}
