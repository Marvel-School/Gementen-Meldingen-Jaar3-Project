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
        Schema::table('admin_notities', function (Blueprint $table) {
            $table->boolean('is_public')->default(false)->after('notitie');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_notities', function (Blueprint $table) {
            $table->dropColumn('is_public');
        });
    }
};
