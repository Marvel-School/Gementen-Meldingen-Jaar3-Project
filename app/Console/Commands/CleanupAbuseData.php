<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CleanupAbuseData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'security:cleanup-abuse-data {--dry-run : Show what would be cleaned without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old abuse detection and rate limiting data from cache';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        $this->info('Starting abuse data cleanup...');
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No changes will be made');
        }
        
        $cleanedCount = 0;
        
        // Get all cache keys (this is implementation-dependent)
        // For file cache, we can scan the cache directory
        $cacheKeys = $this->getCacheKeys();
        
        foreach ($cacheKeys as $key) {
            if ($this->isAbuseRelatedKey($key)) {
                if ($dryRun) {
                    $this->line("Would clean cache key: {$key}");
                } else {
                    Cache::forget($key);
                    $this->line("Cleaned cache key: {$key}");
                }
                $cleanedCount++;
            }
        }
        
        if ($dryRun) {
            $this->info("DRY RUN COMPLETE: Would have cleaned {$cleanedCount} cache entries.");
        } else {
            $this->info("Successfully cleaned {$cleanedCount} cache entries.");
        }
        
        return 0;
    }
    
    /**
     * Get cache keys (simplified implementation)
     */
    private function getCacheKeys(): array
    {
        // This is a simplified implementation
        // In production, you might want to use a more sophisticated approach
        // depending on your cache driver (Redis, Memcached, etc.)
        
        $keys = [];
        
        // For demonstration, we'll return some common patterns
        // In a real implementation, you'd scan your actual cache store
        
        return $keys;
    }
    
    /**
     * Check if a cache key is related to abuse detection
     */
    private function isAbuseRelatedKey(string $key): bool
    {
        $patterns = [
            'rate_limit_complaints_',
            'rapid_fire_',
            'request_pattern_',
            'blocked_ip_'
        ];
        
        foreach ($patterns as $pattern) {
            if (strpos($key, $pattern) === 0) {
                return true;
            }
        }
        
        return false;
    }
}
