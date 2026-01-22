<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IpWhitelist;

class IpWhitelistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ipWhitelists = [
            [
                'ip_address' => '192.168.1.0/24',
                'keterangan' => 'Jaringan Sekolah Utama - Seluruh gedung sekolah'
            ],
            [
                'ip_address' => '10.0.0.0/24',
                'keterangan' => 'Jaringan Lab Komputer'
            ],
            [
                'ip_address' => '172.16.1.0/24',
                'keterangan' => 'Jaringan Ruang Guru dan Staff'
            ],
            [
                'ip_address' => '192.168.100.1',
                'keterangan' => 'Router Utama Sekolah'
            ],
            [
                'ip_address' => '192.168.1.10',
                'keterangan' => 'Komputer Admin - Ruang TU'
            ],
            [
                'ip_address' => '192.168.1.20',
                'keterangan' => 'Access Point Ruang Guru'
            ],
            [
                'ip_address' => '10.0.0.50',
                'keterangan' => 'Server Sekolah'
            ],
            [
                'ip_address' => '10.104.24.120',
                'keterangan' => 'Jaringan Samsung'
            ],
            [
                'ip_address' => '127.0.0.1',
                'keterangan' => 'Localhost - Development Server'
            ]
        ];

        foreach ($ipWhitelists as $ipData) {
            IpWhitelist::updateOrCreate(
                ['ip_address' => $ipData['ip_address']],
                $ipData
            );
        }

        $this->command->info('IP Whitelist seeder completed successfully!');
        $this->command->info('Total IP addresses seeded: ' . count($ipWhitelists));
    }
}