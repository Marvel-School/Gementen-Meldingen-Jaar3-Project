<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('admin.login');
        }

        // Check if user has admin role
        if (Auth::user()->role !== 'admin') {
            Auth::logout();
            return redirect()->route('admin.login')
                ->with('error', 'U heeft geen toegang tot het admin panel.');
        }

        // Check session timeout
        $lastActivity = $request->session()->get('last_activity', time());
        $sessionTimeout = config('session.admin_timeout', 1800); // Default: 30 minutes
        
        if (time() - $lastActivity > $sessionTimeout) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('admin.login')
                ->with('message', 'Uw sessie is verlopen. Log opnieuw in.');
        }

        // Update last activity timestamp
        $request->session()->put('last_activity', time());

        return $next($request);
    }
}
