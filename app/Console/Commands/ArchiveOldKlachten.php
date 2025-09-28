<?php

namespace App\Console\Commands;

use App\Models\Klacht;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ArchiveOldKlachten extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'klachten:archive-old {--dry-run : Show what would be archived without actually archiving}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive complaints older than 6 months for GDPR compliance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        $isDryRun = $this->option('dry-run');

        $this->info('Archiving complaints older than 6 months...');
        $this->info("Cutoff date: {$sixMonthsAgo->format('Y-m-d H:i:s')}");

        if ($isDryRun) {
            $this->warn('DRY RUN MODE - No changes will be made');
        }

        // Find complaints older than 6 months that are not already archived
        $oldKlachten = Klacht::where('created_at', '<', $sixMonthsAgo)
            ->whereNull('archived_at')
            ->get();

        if ($oldKlachten->isEmpty()) {
            $this->info('No complaints found that need archiving.');
            return 0;
        }

        $this->info("Found {$oldKlachten->count()} complaints to archive:");

        $bar = $this->output->createProgressBar($oldKlachten->count());
        $bar->start();

        $archivedCount = 0;

        foreach ($oldKlachten as $klacht) {
            if (!$isDryRun) {
                // Set archived_at timestamp
                $klacht->archived_at = Carbon::now();
                $klacht->save();

                // Also soft delete the complaint for additional privacy protection
                $klacht->delete();
            }

            $archivedCount++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        if ($isDryRun) {
            $this->info("Would archive {$archivedCount} complaints.");
        } else {
            $this->info("Successfully archived {$archivedCount} complaints.");
        }

        // Show some statistics
        $this->table(
            ['Status', 'Count'],
            [
                ['Total complaints', Klacht::withTrashed()->count()],
                ['Active complaints', Klacht::count()],
                ['Archived complaints', Klacht::onlyTrashed()->count()],
            ]
        );

        return 0;
    }
}
