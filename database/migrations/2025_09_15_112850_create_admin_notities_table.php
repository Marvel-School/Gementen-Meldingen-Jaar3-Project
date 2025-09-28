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
        Schema::create('admin_notities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('klacht_id')->constrained('klachten')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('notitie');
            $table->timestamps();
            
            // Index for performance optimization
            $table->index('klacht_id', 'idx_admin_notities_klacht_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_notities');
    }
};
