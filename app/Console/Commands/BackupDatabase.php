<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup
                            {--keep=7 : Number of backups to keep}
                            {--path=backups : Backup directory path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a database backup';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🗄️  Starting database backup...');

        try {
            $connection = config('database.default');
            $database = config("database.connections.{$connection}.database");
            $username = config("database.connections.{$connection}.username");
            $password = config("database.connections.{$connection}.password");
            $host = config("database.connections.{$connection}.host");
            
            $timestamp = now()->format('Y-m-d_His');
            $backupPath = $this->option('path');
            
            // Create backup directory if it doesn't exist
            $fullPath = storage_path('app' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $backupPath));
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0755, true);
                $this->info("   └─ Created backup directory: {$fullPath}");
            }

            // Determine file extension and database name based on database type
            $extension = $connection === 'sqlite' ? 'sqlite' : 'sql';
            // Use basename for SQLite to remove path components
            $dbName = $connection === 'sqlite' ? pathinfo($database, PATHINFO_FILENAME) : $database;
            $filename = "backup_{$dbName}_{$timestamp}.{$extension}";
            $outputFile = $fullPath . DIRECTORY_SEPARATOR . $filename;

            // Determine database type and create appropriate backup command
            if ($connection === 'mysql') {
                $command = sprintf(
                    'mysqldump --user=%s --password=%s --host=%s %s > %s 2>&1',
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($host),
                    escapeshellarg($database),
                    escapeshellarg($outputFile)
                );
            } elseif ($connection === 'pgsql') {
                $command = sprintf(
                    'PGPASSWORD=%s pg_dump --username=%s --host=%s %s > %s 2>&1',
                    escapeshellarg($password),
                    escapeshellarg($username),
                    escapeshellarg($host),
                    escapeshellarg($database),
                    escapeshellarg($outputFile)
                );
            } elseif ($connection === 'sqlite') {
                // For SQLite, just copy the database file
                $sqliteDb = config("database.connections.{$connection}.database");
                
                // Always convert to absolute path
                if (!str_starts_with($sqliteDb, '/') && !preg_match('/^[A-Z]:/i', $sqliteDb)) {
                    // It's a relative path, convert to absolute
                    $sqliteDb = base_path($sqliteDb);
                }
                
                // Ensure the source file exists
                if (!file_exists($sqliteDb)) {
                    $this->error("   ✗ SQLite database file not found: {$sqliteDb}");
                    return Command::FAILURE;
                }
                
                // Copy the database file
                if (!copy($sqliteDb, $outputFile)) {
                    $this->error("   ✗ Failed to copy SQLite database");
                    return Command::FAILURE;
                }
                
                $fileSize = $this->formatBytes(filesize($outputFile));
                $this->info("   ✓ SQLite database copied ({$fileSize})");
            } else {
                $this->error("   ✗ Unsupported database connection: {$connection}");
                return Command::FAILURE;
            }

            // Execute backup command (except for SQLite which is already handled)
            if ($connection !== 'sqlite') {
                $this->info("   └─ Running backup command...");
                exec($command, $output, $returnCode);

                if ($returnCode !== 0) {
                    $this->error("   ✗ Backup failed with return code: {$returnCode}");
                    $this->error("   Output: " . implode("\n", $output));
                    return Command::FAILURE;
                }
            }

            // Verify backup file was created
            if (!file_exists($outputFile)) {
                $this->error("   ✗ Backup file was not created: {$outputFile}");
                return Command::FAILURE;
            }

            $fileSize = $this->formatBytes(filesize($outputFile));
            $this->info("   ✓ Backup created: {$filename} ({$fileSize})");

            // Compress the backup
            if (extension_loaded('zlib')) {
                $this->info("   └─ Compressing backup...");
                $gzFile = "{$outputFile}.gz";
                
                $fp = fopen($outputFile, 'r');
                $gz = gzopen($gzFile, 'w9');
                
                while (!feof($fp)) {
                    gzwrite($gz, fread($fp, 1024 * 512));
                }
                
                fclose($fp);
                gzclose($gz);
                
                unlink($outputFile); // Remove uncompressed version
                
                $compressedSize = $this->formatBytes(filesize($gzFile));
                $this->info("   ✓ Backup compressed: {$filename}.gz ({$compressedSize})");
                $filename .= '.gz';
            }

            // Clean up old backups
            $this->cleanupOldBackups($fullPath, $this->option('keep'));

            $this->newLine();
            $this->info("✅ Database backup completed successfully!");
            $this->info("   Location: {$backupPath}/{$filename}");
            
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Backup failed: ' . $e->getMessage());
            $this->error('   Stack trace: ' . $e->getTraceAsString());
            
            return Command::FAILURE;
        }
    }

    /**
     * Clean up old backup files
     */
    protected function cleanupOldBackups(string $path, int $keep): void
    {
        $this->info("   └─ Cleaning up old backups (keeping last {$keep})...");
        
        $files = glob("{$path}/backup_*.sql*");
        
        if (count($files) <= $keep) {
            $this->info("      ✓ No cleanup needed");
            return;
        }

        // Sort by modification time
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        // Keep only the specified number of backups
        $filesToDelete = array_slice($files, $keep);
        $deletedCount = 0;

        foreach ($filesToDelete as $file) {
            if (unlink($file)) {
                $deletedCount++;
            }
        }

        $this->info("      ✓ Deleted {$deletedCount} old backup(s)");
    }

    /**
     * Format bytes to human-readable format
     */
    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor((strlen($bytes) - 1) / 3);
        
        return sprintf("%.2f %s", $bytes / pow(1024, $factor), $units[$factor]);
    }
}
