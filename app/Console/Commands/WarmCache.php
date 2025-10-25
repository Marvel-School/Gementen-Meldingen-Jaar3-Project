<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Contracts\CacheServiceInterface;
use App\Repositories\KlachtRepositoryInterface;

class WarmCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:warm
                            {--force : Force cache warming even if cache exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up application caches for better performance';

    /**
     * Execute the console command.
     */
    public function handle(
        CacheServiceInterface $cacheService,
        KlachtRepositoryInterface $klachtRepository
    ): int {
        $this->info('🔥 Warming application caches...');

        try {
            // Warm dashboard statistics
            $this->info('   └─ Warming dashboard statistics cache...');
            $stats = $cacheService->getDashboardStatistics();
            $this->info("      ✓ Statistics cached: {$stats['total']} total complaints");

            // Warm map markers
            $this->info('   └─ Warming map markers cache...');
            $markers = $cacheService->getMapMarkers();
            $this->info("      ✓ Map markers cached: {$markers->count()} markers");

            // Warm recent complaints
            $this->info('   └─ Warming recent complaints cache...');
            $recent = $cacheService->getRecentComplaints(5);
            $this->info("      ✓ Recent complaints cached: {$recent->count()} items");

            $this->newLine();
            $this->info('✅ Cache warming completed successfully!');
            
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Cache warming failed: ' . $e->getMessage());
            $this->error('   Stack trace: ' . $e->getTraceAsString());
            
            return Command::FAILURE;
        }
    }
}
