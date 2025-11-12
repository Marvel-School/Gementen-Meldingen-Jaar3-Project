<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('klachten', function (Blueprint $table) {
            // Add index for email lookups (GDPR requests)
            $table->index('email', 'idx_email');
            
            // Add index for user_id lookups (user dashboard)
            $table->index('user_id', 'idx_user_id');
            
            // Add composite index for common query patterns
            $table->index(['status', 'archived_at'], 'idx_status_archived');
            $table->index(['categorie', 'archived_at'], 'idx_categorie_archived');
            
            // Add index for tracking code lookups
            $table->index('tracking_code', 'idx_tracking_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('klachten', function (Blueprint $table) {
            $table->dropIndex('idx_email');
            $table->dropIndex('idx_user_id');
            $table->dropIndex('idx_status_archived');
            $table->dropIndex('idx_categorie_archived');
            $table->dropIndex('idx_tracking_code');
        });
    }
};
