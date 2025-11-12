<?php

namespace App\Services;

use App\Services\Contracts\CacheServiceInterface;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use App\Models\Klacht;

class CacheService implements CacheServiceInterface
{
    /**
     * Cache keys used throughout the application
     */
    private const DASHBOARD_STATISTICS = 'dashboard_statistics';
    private const MAP_MARKERS = 'map_markers';
    private const RECENT_COMPLAINTS = 'recent_complaints';
    private const ARCHIVED_COUNT = 'archived_count';
    
    /**
     * Cache durations in seconds
     */
    private const STATISTICS_TTL = 300; // 5 minutes
    private const MAP_MARKERS_TTL = 600; // 10 minutes
    private const RECENT_COMPLAINTS_TTL = 180; // 3 minutes
    private const ARCHIVED_COUNT_TTL = 600; // 10 minutes

    public function __construct(
        private readonly CacheRepository $cache
    ) {}

    /**
     * Get or cache dashboard statistics
     */
    public function getDashboardStatistics(): array
    {
        return $this->cache->remember(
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
    public function getMapMarkers(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->cache->remember(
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
    public function getRecentComplaints(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = self::RECENT_COMPLAINTS . "_{$limit}";
        
        return $this->cache->remember(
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
    public function clearComplaintCaches(): void
    {
        $this->cache->forget(self::DASHBOARD_STATISTICS);
        $this->cache->forget(self::MAP_MARKERS);
        $this->cache->forget(self::ARCHIVED_COUNT);
        
        // Clear recent complaints cache with different limits
        for ($i = 1; $i <= 20; $i++) {
            $this->cache->forget(self::RECENT_COMPLAINTS . "_{$i}");
        }
    }

    /**
     * Clear statistics cache only
     */
    public function clearStatisticsCache(): void
    {
        $this->cache->forget(self::DASHBOARD_STATISTICS);
    }

    /**
     * Clear map cache only
     */
    public function clearMapCache(): void
    {
        $this->cache->forget(self::MAP_MARKERS);
    }

    /**
     * Warm up caches by pre-loading data
     */
    public function warmUpCaches(): void
    {
        $this->getDashboardStatistics();
        $this->getMapMarkers();
        $this->getRecentComplaints();
    }

    /**
     * Get or cache archived complaints count
     */
    public function getArchivedCount(): int
    {
        return $this->cache->remember(
            self::ARCHIVED_COUNT,
            self::ARCHIVED_COUNT_TTL,
            function () {
                return Klacht::whereNotNull('archived_at')->count();
            }
        );
    }

    /**
     * Clear archived count cache
     */
    public function clearArchivedCountCache(): void
    {
        $this->cache->forget(self::ARCHIVED_COUNT);
    }

    /**
     * Get cache statistics for monitoring
     */
    public function getCacheStats(): array
    {
        return [
            'dashboard_statistics_cached' => $this->cache->has(self::DASHBOARD_STATISTICS),
            'map_markers_cached' => $this->cache->has(self::MAP_MARKERS),
            'recent_complaints_cached' => $this->cache->has(self::RECENT_COMPLAINTS . '_5'),
            'archived_count_cached' => $this->cache->has(self::ARCHIVED_COUNT),
        ];
    }
}