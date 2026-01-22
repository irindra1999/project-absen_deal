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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom NIP untuk guru/staff
            $table->string('nip')->nullable()->after('nuptk');
            
            // Menambahkan kolom status akun (aktif/tidak aktif)
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('tidak_aktif')->after('role');
            
            // Mengubah email menjadi nullable karena akan diisi saat registrasi
            $table->string('email')->nullable()->change();
            
            // Mengubah password menjadi nullable karena akan diisi saat registrasi
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom yang ditambahkan
            $table->dropColumn(['nip', 'status']);
            
            // Mengembalikan email dan password menjadi required
            $table->string('email')->nullable(false)->change();
            $table->string('password')->nullable(false)->change();
        });
    }
};
