<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BagianTerkait;

class BagianTerkaitSeeder extends Seeder
{
    public function run()
    {
        $bagianTerkait = [
            [
                'nama_bagian' => 'Bagian Akademik',
                'pic' => 'Dr. Ahmad Susanto, M.Pd',
                'jam_operasional' => '08:00 - 16:00',
                'no_telp' => '021-7654321',
                'email' => 'akademik@university.ac.id',
                'status' => 'aktif',
                'lokasi' => 'Gedung Rektorat Lantai 2, Ruang 201'
            ],
            [
                'nama_bagian' => 'Bagian Kemahasiswaan',
                'pic' => 'Drs. Budi Santoso, M.Si',
                'jam_operasional' => '08:00 - 15:30',
                'no_telp' => '021-7654322',
                'email' => 'kemahasiswaan@university.ac.id',
                'status' => 'aktif',
                'lokasi' => 'Gedung Student Center Lantai 1'
            ],
            [
                'nama_bagian' => 'Bagian Keuangan',
                'pic' => 'Siti Aminah, S.E., M.M',
                'jam_operasional' => '08:00 - 14:00',
                'no_telp' => '021-7654323',
                'email' => 'keuangan@university.ac.id',
                'status' => 'aktif',
                'lokasi' => 'Gedung Administrasi Lantai 1, Ruang 105'
            ]
        ];

        foreach ($bagianTerkait as $bagian) {
            BagianTerkait::create($bagian);
        }
    }
}