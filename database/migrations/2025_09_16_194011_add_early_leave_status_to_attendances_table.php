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
        // Drop the existing enum column
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        // Add the new enum column with additional status options
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('status', ['ontime', 'late', 'absent', 'early_leave', 'late_early_leave'])->nullable()->after('distance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the new enum column
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        
        // Restore the original enum column
        Schema::table('attendances', function (Blueprint $table) {
            $table->enum('status', ['ontime', 'late', 'absent'])->nullable()->after('distance');
        });
    }
};
