<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface CacheServiceInterface
{
    /**
     * Get or cache dashboard statistics
     */
    public function getDashboardStatistics(): array;

    /**
     * Get or cache map markers
     */
    public function getMapMarkers(): Collection;

    /**
     * Get or cache recent complaints for dashboard
     */
    public function getRecentComplaints(int $limit = 5): Collection;

    /**
     * Clear all complaint-related caches
     */
    public function clearComplaintCaches(): void;

    /**
     * Clear statistics cache only
     */
    public function clearStatisticsCache(): void;

    /**
     * Clear map cache only
     */
    public function clearMapCache(): void;

    /**
     * Warm up caches by pre-loading data
     */
    public function warmUpCaches(): void;

    /**
     * Get or cache archived complaints count
     */
    public function getArchivedCount(): int;

    /**
     * Clear archived count cache
     */
    public function clearArchivedCountCache(): void;

    /**
     * Get cache statistics for monitoring
     */
    public function getCacheStats(): array;
}
