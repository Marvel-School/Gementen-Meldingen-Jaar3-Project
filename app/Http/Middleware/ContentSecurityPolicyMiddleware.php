<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicyMiddleware
{
    /**
     * Handle an incoming request.
     * Applies environment-appropriate Content Security Policy headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip CSP for asset requests
        if ($this->isAssetRequest($request)) {
            return $response;
        }

        // Get environment-appropriate CSP configuration
        $isDevelopment = config('app.debug');
        $cspConfig = config('security.csp.' . ($isDevelopment ? 'development' : 'production'), []);
        
        if (empty($cspConfig)) {
            // Fallback CSP if config is missing
            $cspConfig = [
                "default-src" => "'self'",
                "script-src" => "'self' 'unsafe-inline'",
                "style-src" => "'self' 'unsafe-inline'",
                "font-src" => "'self' data:",
                "img-src" => "'self' data: https:",
                "connect-src" => "'self'",
                "object-src" => "'none'",
                "base-uri" => "'self'",
                "form-action" => "'self'"
            ];
        }
        
        // Build CSP string
        $csp = [];
        foreach ($cspConfig as $directive => $value) {
            if ($directive === 'upgrade_insecure_requests' && $value) {
                $csp[] = 'upgrade-insecure-requests';
            } else {
                $csp[] = str_replace('_', '-', $directive) . ' ' . $value;
            }
        }

        // Set CSP header
        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        return $response;
    }

    /**
     * Check if the request is for an asset
     */
    private function isAssetRequest(Request $request): bool
    {
        $path = $request->path();
        
        $assetPatterns = [
            'build/', 'assets/', 'css/', 'js/', 'images/', 'fonts/', 'storage/', 'favicon.ico'
        ];
        
        foreach ($assetPatterns as $pattern) {
            if (str_starts_with($path, $pattern)) {
                return true;
            }
        }
        
        $assetExtensions = ['.css', '.js', '.png', '.jpg', '.jpeg', '.gif', '.svg', '.woff', '.woff2', '.ttf', '.eot', '.ico'];
        
        foreach ($assetExtensions as $extension) {
            if (str_ends_with($path, $extension)) {
                return true;
            }
        }
        
        return false;
    }
}