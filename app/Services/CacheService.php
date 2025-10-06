<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Klacht;

class CacheService
{
    /**
     * Cache keys used throughout the application
     */
    const DASHBOARD_STATISTICS = 'dashboard_statistics';
    const MAP_MARKERS = 'map_markers';
    const RECENT_COMPLAINTS = 'recent_complaints';
    
    /**
     * Cache durations in seconds
     */
    const STATISTICS_TTL = 300; // 5 minutes
    const MAP_MARKERS_TTL = 600; // 10 minutes
    const RECENT_COMPLAINTS_TTL = 180; // 3 minutes

    /**
     * Get or cache dashboard statistics
     */
    public static function getDashboardStatistics(): array
    {
        return Cache::remember(
            self::DASHBOARD_STATISTICS, 
            self::STATISTICS_TTL, 
            function () {
                return [
                    'total' => Klacht::nietGearchiveerd()->count(),
                    'nieuw' => Klacht::nietGearchiveerd()->where('status', 'open')->count(),
                    'in_behandeling' => Klacht::nietGearchiveerd()->where('status', 'in_behandeling')->count(),
                    'opgelost' => Klacht::nietGearchiveerd()->where('status', 'gesloten')->count(),
                ];
            }
        );
    }

    /**
     * Get or cache map markers
     */
    public static function getMapMarkers(): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember(
            self::MAP_MARKERS, 
            self::MAP_MARKERS_TTL, 
            function () {
                return Klacht::nietGearchiveerd()->forMap()->get();
            }
        );
    }

    /**
     * Get or cache recent complaints for dashboard
     */
    public static function getRecentComplaints(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = self::RECENT_COMPLAINTS . "_{$limit}";
        
        return Cache::remember(
            $cacheKey, 
            self::RECENT_COMPLAINTS_TTL, 
            function () use ($limit) {
                return Klacht::nietGearchiveerd()
                    ->forDashboard()
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
            }
        );
    }

    /**
     * Clear all complaint-related caches
     */
    public static function clearComplaintCaches(): void
    {
        Cache::forget(self::DASHBOARD_STATISTICS);
        Cache::forget(self::MAP_MARKERS);
        
        // Clear recent complaints cache with different limits
        for ($i = 1; $i <= 20; $i++) {
            Cache::forget(self::RECENT_COMPLAINTS . "_{$i}");
        }
    }

    /**
     * Clear statistics cache only
     */
    public static function clearStatisticsCache(): void
    {
        Cache::forget(self::DASHBOARD_STATISTICS);
    }

    /**
     * Clear map cache only
     */
    public static function clearMapCache(): void
    {
        Cache::forget(self::MAP_MARKERS);
    }

    /**
     * Warm up caches by pre-loading data
     */
    public static function warmUpCaches(): void
    {
        self::getDashboardStatistics();
        self::getMapMarkers();
        self::getRecentComplaints();
    }

    /**
     * Get cache statistics for monitoring
     */
    public static function getCacheStats(): array
    {
        return [
            'dashboard_statistics_cached' => Cache::has(self::DASHBOARD_STATISTICS),
            'map_markers_cached' => Cache::has(self::MAP_MARKERS),
            'recent_complaints_cached' => Cache::has(self::RECENT_COMPLAINTS . '_5'),
        ];
    }
}