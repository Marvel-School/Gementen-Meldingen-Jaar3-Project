<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes only if they don't exist
        $this->addIndexIfNotExists('klachten', ['categorie', 'status'], 'idx_categorie_status');
        $this->addIndexIfNotExists('klachten', ['latitude', 'longitude'], 'idx_coordinates');
        $this->addIndexIfNotExists('klachten', ['archived_at', 'status'], 'idx_archived_status');
        $this->addIndexIfNotExists('klachten', ['email'], 'idx_email');
        $this->addIndexIfNotExists('klachten', ['ip_adres'], 'idx_ip_adres');
        
        $this->addIndexIfNotExists('klacht_fotos', ['klacht_id', 'created_at'], 'idx_fotos_klacht_created');
        
        $this->addIndexIfNotExists('admin_notities', ['klacht_id', 'created_at'], 'idx_notities_klacht_created');
        $this->addIndexIfNotExists('admin_notities', ['user_id', 'created_at'], 'idx_notities_user_created');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropIndexIfExists('klachten', 'idx_categorie_status');
        $this->dropIndexIfExists('klachten', 'idx_coordinates');
        $this->dropIndexIfExists('klachten', 'idx_archived_status');
        $this->dropIndexIfExists('klachten', 'idx_email');
        $this->dropIndexIfExists('klachten', 'idx_ip_adres');
        
        $this->dropIndexIfExists('klacht_fotos', 'idx_fotos_klacht_created');
        
        $this->dropIndexIfExists('admin_notities', 'idx_notities_klacht_created');
        $this->dropIndexIfExists('admin_notities', 'idx_notities_user_created');
    }

    /**
     * Add index if it doesn't exist
     */
    private function addIndexIfNotExists(string $table, array $columns, string $indexName): void
    {
        try {
            Schema::table($table, function (Blueprint $table) use ($columns, $indexName) {
                $table->index($columns, $indexName);
            });
        } catch (\Exception $e) {
            // Index already exists, skip
            if (str_contains($e->getMessage(), 'already exists')) {
                return;
            }
            throw $e;
        }
    }

    /**
     * Drop index if it exists
     */
    private function dropIndexIfExists(string $table, string $indexName): void
    {
        try {
            Schema::table($table, function (Blueprint $table) use ($indexName) {
                $table->dropIndex($indexName);
            });
        } catch (\Exception $e) {
            // Index doesn't exist, skip
            return;
        }
    }
};