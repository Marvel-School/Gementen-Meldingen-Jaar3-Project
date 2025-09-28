<?php

namespace App\Console\Commands;

use App\Services\KlachtFotoService;
use Illuminate\Console\Command;

class CleanupOrphanedFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'klacht:cleanup-orphaned-files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up orphaned photo files that have no database records';

    /**
     * Execute the console command.
     */
    public function handle(KlachtFotoService $fotoService)
    {
        $this->info('Starting cleanup of orphaned files...');
        
        $deletedCount = $fotoService->cleanupOrphanedFiles();
        
        if ($deletedCount > 0) {
            $this->info("Cleaned up {$deletedCount} orphaned files.");
        } else {
            $this->info('No orphaned files found.');
        }
        
        return Command::SUCCESS;
    }
}
