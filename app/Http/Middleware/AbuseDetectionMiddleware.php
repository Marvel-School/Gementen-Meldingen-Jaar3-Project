<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AbuseDetectionMiddleware
{
    /**
     * Handle an incoming request.
     * Detects and prevents various forms of abuse.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        
        // Check for suspicious patterns
        if ($this->detectSuspiciousActivity($request, $ip, $userAgent)) {
            Log::warning('Suspicious activity detected', [
                'ip' => $ip,
                'user_agent' => $userAgent,
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'timestamp' => now()
            ]);
            
            // Block the request
            return response()->json([
                'error' => 'Verdachte activiteit gedetecteerd. Uw verzoek is geblokkeerd.',
                'code' => 'ABUSE_DETECTED'
            ], 429);
        }
        
        // Track request patterns for this IP
        $this->trackRequestPattern($ip, $request);
        
        return $next($request);
    }
    
    /**
     * Detect suspicious activity patterns
     */
    private function detectSuspiciousActivity(Request $request, string $ip, ?string $userAgent): bool
    {
        // Check for bot-like user agents
        if ($this->isSuspiciousUserAgent($userAgent)) {
            return true;
        }
        
        // Check for rapid successive requests (beyond rate limit)
        if ($this->isRapidFireRequests($ip)) {
            return true;
        }
        
        // Check for suspicious form data patterns
        if ($request->isMethod('POST') && $this->hasSuspiciousFormData($request)) {
            return true;
        }
        
        // Check if IP is in temporary blacklist
        if ($this->isTemporarilyBlocked($ip)) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check for suspicious user agents
     */
    private function isSuspiciousUserAgent(?string $userAgent): bool
    {
        if (empty($userAgent)) {
            return true;
        }
        
        $suspiciousPatterns = config('security.suspicious_user_agents', [
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python',
            'automated', 'script', 'test', 'scanner', 'exploit'
        ]);
        
        $userAgentLower = strtolower($userAgent);
        
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($userAgentLower, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check for rapid fire requests (more aggressive than rate limiting)
     */
    private function isRapidFireRequests(string $ip): bool
    {
        $key = 'rapid_fire_' . $ip;
        $requests = Cache::get($key, []);
        $now = time();
        
        // Remove requests older than 1 minute
        $requests = array_filter($requests, function($timestamp) use ($now) {
            return ($now - $timestamp) < 60;
        });
        
        // Add current request
        $requests[] = $now;
        
        // Store updated requests
        Cache::put($key, $requests, now()->addMinutes(2));
        
        // Check if more than configured threshold requests in 1 minute
        $threshold = config('security.abuse_detection.rapid_fire_threshold', 10);
        return count($requests) > $threshold;
    }
    
    /**
     * Check for suspicious form data patterns
     */
    private function hasSuspiciousFormData(Request $request): bool
    {
        $suspiciousPatterns = config('security.suspicious_patterns', [
            '<script', 'javascript:', 'onload=', 'onerror=', 'onclick=',
            'eval(', 'document.cookie', 'window.location', 'alert(',
            'SELECT * FROM', 'UNION SELECT', 'DROP TABLE', 'INSERT INTO',
            '../../', '../../../', 'etc/passwd', 'cmd.exe', 'powershell'
        ]);
        
        $allInput = json_encode($request->all());
        $allInputLower = strtolower($allInput);
        
        foreach ($suspiciousPatterns as $pattern) {
            if (strpos($allInputLower, strtolower($pattern)) !== false) {
                return true;
            }
        }
        
        // Check for excessively long input (potential buffer overflow attempt)
        $maxLength = config('security.abuse_detection.max_input_length', 10000);
        foreach ($request->all() as $key => $value) {
            if (is_string($value) && strlen($value) > $maxLength) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check if IP is temporarily blocked
     */
    private function isTemporarilyBlocked(string $ip): bool
    {
        return Cache::has('blocked_ip_' . $ip);
    }
    
    /**
     * Track request patterns for analysis
     */
    private function trackRequestPattern(string $ip, Request $request): void
    {
        $key = 'request_pattern_' . $ip;
        $pattern = Cache::get($key, [
            'requests' => [],
            'violations' => 0,
            'first_seen' => now()
        ]);
        
        // Add current request to pattern
        $pattern['requests'][] = [
            'timestamp' => now(),
            'method' => $request->method(),
            'path' => $request->path(),
            'user_agent' => $request->userAgent()
        ];
        
        // Keep only last 50 requests
        if (count($pattern['requests']) > 50) {
            $pattern['requests'] = array_slice($pattern['requests'], -50);
        }
        
        // Store pattern for 24 hours
        Cache::put($key, $pattern, now()->addHours(24));
        
        // Check if we should temporarily block this IP
        $this->evaluateForTemporaryBlock($ip, $pattern);
    }
    
    /**
     * Evaluate if IP should be temporarily blocked
     */
    private function evaluateForTemporaryBlock(string $ip, array $pattern): void
    {
        $recentRequests = collect($pattern['requests'])
            ->where('timestamp', '>', now()->subMinutes(5))
            ->count();
            
        // If more than 20 requests in 5 minutes, temporarily block for 1 hour
        if ($recentRequests > 20) {
            Cache::put('blocked_ip_' . $ip, true, now()->addHour());
            
            Log::warning('IP temporarily blocked due to excessive requests', [
                'ip' => $ip,
                'recent_requests' => $recentRequests,
                'block_duration' => '1 hour'
            ]);
        }
    }
}