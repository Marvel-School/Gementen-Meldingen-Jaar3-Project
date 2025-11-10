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
            $table->string('tracking_code', 32)->nullable()->after('id');
            $table->index('tracking_code', 'idx_tracking_code');
        });
        
        // Generate tracking codes for existing klachten
        $klachten = \App\Models\Klacht::whereNull('tracking_code')->get();
        foreach ($klachten as $klacht) {
            $klacht->tracking_code = \App\Models\Klacht::generateTrackingCode();
            $klacht->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('klachten', function (Blueprint $table) {
            $table->dropIndex('idx_tracking_code');
            $table->dropColumn('tracking_code');
        });
    }
};
