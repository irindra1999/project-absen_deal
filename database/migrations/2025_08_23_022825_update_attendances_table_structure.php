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
        Schema::table('attendances', function (Blueprint $table) {
            // Drop old column
            $table->dropColumn('keterangan');
            
            // Add new columns to match the model
            $table->enum('status', ['ontime', 'late', 'absent'])->nullable()->after('distance');
            $table->enum('reason', ['izin', 'sakit', 'cuti'])->nullable()->after('status');
            $table->text('reason_description')->nullable()->after('reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Reverse the changes
            $table->dropColumn(['status', 'reason', 'reason_description']);
            $table->enum('keterangan', ['ontime', 'late', 'absent'])->nullable();
        });
    }
};
