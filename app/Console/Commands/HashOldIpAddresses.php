<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Klacht;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HashOldIpAddresses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'privacy:hash-old-ips {--dry-run : Show what would be hashed without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hash IP addresses in complaints older than 30 days for privacy compliance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $daysToHash = config('security.privacy.ip_hash_after_days', 30);
        $cutoffDate = Carbon::now()->subDays($daysToHash);
        
        $this->info('Starting IP address hashing process...');
        $this->info("Processing complaints older than: {$cutoffDate->format('Y-m-d H:i:s')} ({$daysToHash} days)");
        
        if ($dryRun) {
            $this->warn('DRY RUN MODE - No changes will be made');
        }
        
        // Find complaints with unhashed IP addresses older than configured days
        $klachten = Klacht::where('created_at', '<', $cutoffDate)
            ->where('ip_adres', 'NOT LIKE', 'hashed_%')
            ->whereNotNull('ip_adres')
            ->get();
            
        if ($klachten->isEmpty()) {
            $this->info('No IP addresses found that need hashing.');
            return 0;
        }
        
        $this->info("Found {$klachten->count()} complaints with IP addresses to hash.");
        
        if (!$dryRun && !$this->confirm('Do you want to proceed with hashing these IP addresses?')) {
            $this->info('Operation cancelled.');
            return 0;
        }
        
        $hashedCount = 0;
        $errorCount = 0;
        
        foreach ($klachten as $klacht) {
            try {
                $originalIp = $klacht->ip_adres;
                
                if ($dryRun) {
                    $this->line("Would hash IP for complaint #{$klacht->id}: {$originalIp}");
                } else {
                    // Create a hash of the IP address with salt for privacy
                    $hashedIp = 'hashed_' . hash('sha256', $originalIp . config('app.key'));
                    
                    $klacht->update(['ip_adres' => $hashedIp]);
                    
                    $this->line("Hashed IP for complaint #{$klacht->id}");
                }
                
                $hashedCount++;
                
            } catch (\Exception $e) {
                $this->error("Failed to hash IP for complaint #{$klacht->id}: " . $e->getMessage());
                $errorCount++;
            }
        }
        
        if ($dryRun) {
            $this->info("DRY RUN COMPLETE: Would have hashed {$hashedCount} IP addresses.");
        } else {
            $this->info("Successfully hashed {$hashedCount} IP addresses.");
        }
        
        if ($errorCount > 0) {
            $this->error("Encountered {$errorCount} errors during processing.");
            return 1;
        }
        
        return 0;
    }
}
