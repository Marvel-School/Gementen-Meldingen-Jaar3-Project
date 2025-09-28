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
        Schema::create('klacht_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('klacht_id')->constrained('klachten')->onDelete('cascade');
            $table->string('bestandsnaam', 255);
            $table->string('originele_naam', 255);
            $table->timestamps();
            
            // Index for performance optimization
            $table->index('klacht_id', 'idx_klacht_fotos_klacht_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klacht_fotos');
    }
};
