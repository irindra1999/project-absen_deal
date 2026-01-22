<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TimeManagement;

class TimeManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TimeManagement::create([
            'judul' => 'Jam Kerja Reguler',
            'waktu_mulai' => '08:00:00',
            'waktu_selesai' => '16:00:00',
        ]);
    }
}
