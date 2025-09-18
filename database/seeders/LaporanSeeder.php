<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;

class LaporanSeeder extends Seeder
{
    public function run()
    {
        $laporan = [
            [
                'klasifikasi' => 'pengaduan',
                'nama' => 'John Doe',
                'nim' => '20240001',
                'judul_laporan' => 'Fasilitas WiFi Kampus Sering Terputus',
                'isi_laporan' => 'WiFi di area perpustakaan sering terputus sehingga mengganggu proses pembelajaran online mahasiswa.',
                'lokasi_kejadian' => 'Perpustakaan Pusat Lantai 2',
                'email' => 'john.doe@student.ac.id',
                'file_pendukung' => null,
                'bagian_terkait' => 1,
                'status' => 'checking',
                'kd_laporan' => 'LP' . date('Ymd') . '0001',
                'is_anonim' => false
            ],
            [
                'klasifikasi' => 'aspirasi',
                'nama' => 'Anonim-1234',
                'nim' => null,
                'judul_laporan' => 'Penambahan Jadwal Bimbingan Skripsi',
                'isi_laporan' => 'Mohon untuk menambah jadwal bimbingan skripsi pada hari Sabtu karena banyak mahasiswa yang bekerja.',
                'lokasi_kejadian' => 'Fakultas Teknik',
                'email' => 'anonymous@student.ac.id',
                'file_pendukung' => null,
                'bagian_terkait' => 1,
                'status' => 'process',
                'kd_laporan' => 'LP' . date('Ymd') . '0002',
                'is_anonim' => true
            ],
            [
                'klasifikasi' => 'pengaduan',
                'nama' => 'Jane Smith',
                'nim' => '20240002',
                'judul_laporan' => 'Kerusakan AC di Ruang Kuliah',
                'isi_laporan' => 'AC di ruang kuliah 301 rusak dan sangat panas sehingga mengganggu konsentrasi belajar.',
                'lokasi_kejadian' => 'Gedung A Lantai 3 Ruang 301',
                'email' => 'jane.smith@student.ac.id',
                'file_pendukung' => 'evidence_ac_rusak.jpg',
                'bagian_terkait' => 2,
                'status' => 'checking',
                'kd_laporan' => 'LP' . date('Ymd') . '0003',
                'is_anonim' => false
            ]
        ];

        foreach ($laporan as $item) {
            Laporan::create($item);
        }
    }
}