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
        Schema::create('klachten', function (Blueprint $table) {
            $table->id();
            $table->string('naam', 100);
            $table->string('email', 255);
            $table->enum('categorie', ['straatverlichting', 'zwerfvuil', 'groenvoorziening', 'wegdek', 'overig']);
            $table->text('beschrijving');
            $table->string('adres', 255)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status', ['open', 'in_behandeling', 'gesloten'])->default('open');
            $table->string('ip_adres', 45);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            
            // Indexes for performance optimization
            $table->index('status', 'idx_status');
            $table->index('categorie', 'idx_categorie');
            $table->index('created_at', 'idx_created_at');
            $table->index('archived_at', 'idx_archived_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klachten');
    }
};
