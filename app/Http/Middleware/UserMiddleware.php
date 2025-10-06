<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'U moet ingelogd zijn om deze pagina te bekijken.');
        }

        // Allow both regular users and admins
        if (Auth::user()->role !== 'user' && Auth::user()->role !== 'admin') {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Ongeautoriseerde toegang.');
        }

        return $next($request);
    }
}
