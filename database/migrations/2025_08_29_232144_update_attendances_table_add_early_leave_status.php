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
        // Check if column exists before dropping
        if (Schema::hasColumn('attendances', 'keterangan')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn('keterangan');
            });
        }
        
        Schema::table('attendances', function (Blueprint $table) {
            // Add the new enum column with additional status
            $table->enum('keterangan', ['ontime', 'late', 'absent', 'early_leave'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Drop the new enum column
            $table->dropColumn('keterangan');
        });
        
        Schema::table('attendances', function (Blueprint $table) {
            // Restore the original enum column
            $table->enum('keterangan', ['ontime', 'late', 'absent'])->nullable();
        });
    }
};
