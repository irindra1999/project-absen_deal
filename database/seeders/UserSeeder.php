<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ===== ADMIN =====
        // Admin dengan email dan password lengkap (langsung aktif)
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator SMK',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'plain_password' => 'admin123',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        // ===== GURU =====
        // Guru 1 - Sudah dibuat lengkap oleh admin (langsung aktif)
        User::updateOrCreate(
            ['email' => 'agus@gmail.com'],
            [
                'name' => 'Agus Setiawan, S.Pd',
                'email' => 'agus@gmail.com',
                'password' => Hash::make('guru123'),
                'plain_password' => 'guru123',
                'tmp_lahir' => '1985-03-15',
                'tempat_lahir' => 'Bandung',
                'gender' => 'Laki-laki',
                'alamat' => 'Jl. Merdeka No. 45, Tegalbuleud',
                'agama' => 'Islam',
                'nip' => '196503151990031001',
                'nuptk' => '1234567890123456',
                'status_jabatan' => 'PNS',
                'no_tlp' => '081234567890',
                'role' => 'guru',
                'status' => 'aktif',
            ]
        );

        // Guru 2 - Sudah dibuat lengkap oleh admin (langsung aktif)
        User::updateOrCreate(
            ['email' => 'siti@gmail.com'],
            [
                'name' => 'Siti',
                'email' => 'siti@gmail.com',
                'password' => Hash::make('guru123'),
                'plain_password' => 'guru123',
                'tmp_lahir' => '1988-08-12',
                'tempat_lahir' => 'Sukabumi',
                'gender' => 'Perempuan',
                'alamat' => 'Jl. Raya Tegalbuleud No. 78',
                'agama' => 'Islam',
                'nip' => '196808121992032002',
                'nuptk' => '2345678901234567',
                'status_jabatan' => 'PNS',
                'no_tlp' => '082345678901',
                'role' => 'guru',
                'status' => 'aktif',
            ]
        );

        // Guru 3 - Sudah dibuat lengkap oleh admin (langsung aktif)
        User::updateOrCreate(
            ['email' => 'budi.santoso@smkn1tegalbuleud.sch.id'],
            [
                'name' => 'bayu',
                'email' => 'bayu@gmail.com',
                'password' => Hash::make('guru123'),
                'plain_password' => 'guru123',
                'tmp_lahir' => '1990-12-05',
                'tempat_lahir' => 'Jakarta',
                'gender' => 'Laki-laki',
                'alamat' => 'Kp. Ciherang RT 02/05',
                'agama' => 'Islam',
                'nip' => '199012051995121001',
                'nuptk' => '3456789012345678',
                'status_jabatan' => 'Honorer',
                'no_tlp' => '083456789012',
                'role' => 'guru',
                'status' => 'aktif',
            ]
        );

        // ===== STAFF =====
        // Staff 1 - Sudah dibuat lengkap oleh admin (langsung aktif)
        User::updateOrCreate(
            ['email' => 'rina@gmail.com'],
            [
                'name' => 'rina',
                'email' => 'rina@gmail.com',
                'password' => Hash::make('staff123'),
                'plain_password' => 'staff123',
                'tmp_lahir' => '1990-07-22',
                'tempat_lahir' => 'Jakarta',
                'gender' => 'Laki-laki',
                'alamat' => 'Jl. Sudirman No. 123',
                'agama' => 'Kristen',
                'nip' => '199007221995031002',
                'nuptk' => '4567890123456789',
                'status_jabatan' => 'Honorer',
                'no_tlp' => '087654321098',
                'role' => 'staff',
                'status' => 'aktif',
            ]
        );

        // Staff 2 - Sudah dibuat lengkap oleh admin (langsung aktif)
        User::updateOrCreate(
            ['email' => 'indrarudiansyah@gmail.com'],
            [
                'name' => 'Indra Rudiansyah',
                'email' => 'indrarudiansyah@gmail.com',
                'password' => Hash::make('staff123'),
                'plain_password' => 'staff123',
                'tmp_lahir' => '1992-04-14',
                'tempat_lahir' => 'Sukabumi',
                'gender' => 'Laki-laki',
                'alamat' => 'Kp. Perumahan Tegalbuleud',
                'agama' => 'Islam',
                'nip' => '199204141998031001',
                'nuptk' => '5678901234567890',
                'status_jabatan' => 'Honorer',
                'no_tlp' => '085723232323',
                'role' => 'staff',
                'status' => 'aktif',
            ]
        );

        // Staff 3 - Tata Usaha
        User::updateOrCreate(
            ['email' => 'siska@gmail.com'],
            [
                'name' => 'siska',
                'email' => 'siska@gmail.com',
                'password' => Hash::make('staff123'),
                'plain_password' => 'staff123',
                'tmp_lahir' => '1987-11-30',
                'tempat_lahir' => 'Bogor',
                'gender' => 'Perempuan',
                'alamat' => 'Jl. Pahlawan No. 56',
                'agama' => 'Islam',
                'nip' => '198711301994032001',
                'nuptk' => '6789012345678901',
                'status_jabatan' => 'PNS',
                'no_tlp' => '081987654321',
                'role' => 'staff',
                'status' => 'aktif',
            ]
        );
    }
}
