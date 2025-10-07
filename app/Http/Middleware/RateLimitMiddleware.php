<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     * Limits complaint submissions to 5 per IP per hour.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $key = 'rate_limit_complaints_' . $ip;
        $maxAttempts = (int) config('security.rate_limiting.complaints.max_attempts', 5);
        $decayMinutes = (int) config('security.rate_limiting.complaints.decay_minutes', 60);

        // Get current attempt count
        $attempts = Cache::get($key, 0);

        if ($attempts >= $maxAttempts) {
            // Check if request expects JSON response
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Te veel klachten ingediend. Probeer het over een uur opnieuw.',
                    'retry_after' => $decayMinutes * 60
                ], 429);
            }
            
            // For regular web requests, redirect back with error
            return redirect()->back()
                ->withErrors(['general' => 'Te veel klachten ingediend vanaf dit IP-adres. Probeer het over een uur opnieuw.'])
                ->withInput();
        }

        // Increment attempt count
        Cache::put($key, $attempts + 1, now()->addMinutes($decayMinutes));

        return $next($request);
    }
}
