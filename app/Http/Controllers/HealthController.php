<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HealthController extends Controller
{
    /**
     * Health check endpoint for monitoring and load balancers.
     * 
     * Checks:
     * - Database connectivity
     * - Cache functionality
     * - File storage accessibility
     * - Application status
     * 
     * @return JsonResponse
     */
    public function check(): JsonResponse
    {
        $health = [
            'status' => 'healthy',
            'timestamp' => now()->toIso8601String(),
            'checks' => []
        ];

        // Check database connectivity
        try {
            DB::connection()->getPdo();
            $health['checks']['database'] = [
                'status' => 'up',
                'message' => 'Database connection successful'
            ];
        } catch (\Exception $e) {
            $health['status'] = 'unhealthy';
            $health['checks']['database'] = [
                'status' => 'down',
                'message' => 'Database connection failed',
                'error' => config('app.debug') ? $e->getMessage() : 'Connection error'
            ];
        }

        // Check cache functionality
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'test', 5);
            $value = Cache::get($testKey);
            Cache::forget($testKey);
            
            $health['checks']['cache'] = [
                'status' => $value === 'test' ? 'up' : 'degraded',
                'message' => $value === 'test' ? 'Cache working' : 'Cache not functioning correctly'
            ];
            
            if ($value !== 'test') {
                $health['status'] = 'degraded';
            }
        } catch (\Exception $e) {
            $health['status'] = 'degraded';
            $health['checks']['cache'] = [
                'status' => 'down',
                'message' => 'Cache failed',
                'error' => config('app.debug') ? $e->getMessage() : 'Cache error'
            ];
        }

        // Check file storage
        try {
            $disk = config('fileupload.disk', 'klacht_fotos');
            $exists = Storage::disk($disk)->exists('.');
            
            $health['checks']['storage'] = [
                'status' => 'up',
                'message' => 'Storage accessible'
            ];
        } catch (\Exception $e) {
            $health['status'] = 'degraded';
            $health['checks']['storage'] = [
                'status' => 'down',
                'message' => 'Storage access failed',
                'error' => config('app.debug') ? $e->getMessage() : 'Storage error'
            ];
        }

        // Application info
        $health['application'] = [
            'name' => config('app.name'),
            'env' => config('app.env'),
            'version' => '1.0.0'
        ];

        // Return appropriate HTTP status code
        $statusCode = match($health['status']) {
            'healthy' => 200,
            'degraded' => 200, // Still operational
            'unhealthy' => 503,
            default => 500
        };

        return response()->json($health, $statusCode);
    }

    /**
     * Simple readiness check for Kubernetes/load balancers.
     * Returns 200 if app can serve traffic.
     * 
     * @return JsonResponse
     */
    public function ready(): JsonResponse
    {
        try {
            // Quick database check
            DB::connection()->getPdo();
            
            return response()->json([
                'status' => 'ready',
                'timestamp' => now()->toIso8601String()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'not ready',
                'timestamp' => now()->toIso8601String()
            ], 503);
        }
    }

    /**
     * Simple liveness check for Kubernetes.
     * Returns 200 if app is running.
     * 
     * @return JsonResponse
     */
    public function alive(): JsonResponse
    {
        return response()->json([
            'status' => 'alive',
            'timestamp' => now()->toIso8601String()
        ], 200);
    }
}
