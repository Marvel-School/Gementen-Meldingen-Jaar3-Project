<?php

namespace App\Console\Commands;

use App\Models\Klacht;
use App\Models\KlachtStatusHistory;
use Illuminate\Console\Command;

class BackfillStatusHistory extends Command
{
    protected $signature = 'klachten:backfill-status-history';
    protected $description = 'Backfill status history for existing complaints';

    public function handle()
    {
        $this->info('Backfilling status history for existing complaints...');

        $klachten = Klacht::whereDoesntHave('statusHistory')->get();
        
        $bar = $this->output->createProgressBar($klachten->count());
        $bar->start();

        foreach ($klachten as $klacht) {
            KlachtStatusHistory::create([
                'klacht_id' => $klacht->id,
                'old_status' => null,
                'new_status' => $klacht->status,
                'changed_by' => $klacht->user_id,
                'note' => 'Klacht ingediend',
                'created_at' => $klacht->created_at,
                'updated_at' => $klacht->created_at,
            ]);
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully backfilled {$klachten->count()} complaints!");

        return 0;
    }
}
