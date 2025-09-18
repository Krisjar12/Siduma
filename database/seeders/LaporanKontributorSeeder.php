<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;
use Carbon\Carbon;

class LaporanKontributorSeeder extends Seeder
{
    public function run()
    {
        $currentYear = date('Y');
        $laporanData = [
            // Kontributor dengan banyak laporan (Gold)
            [
                'nim' => '20210001',
                'nama' => 'Ahmad Fadhil Rahman',
                'email' => 'ahmad.fadhil@student.university.ac.id',
                'reports_count' => 15,
                'is_anonim' => false
            ],
            // Kontributor Silver
            [
                'nim' => '20210002',
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@student.university.ac.id',
                'reports_count' => 12,
                'is_anonim' => false
            ],
            // Kontributor Bronze
            [
                'nim' => '20210003',
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@student.university.ac.id',
                'reports_count' => 8,
                'is_anonim' => false
            ],
            // Kontributor lainnya
            [
                'nim' => '20210004',
                'nama' => 'Dewi Sartika',
                'email' => 'dewi.sartika@student.university.ac.id',
                'reports_count' => 6,
                'is_anonim' => false
            ],
            [
                'nim' => '20210005',
                'nama' => 'Rizky Pratama',
                'email' => 'rizky.pratama@student.university.ac.id',
                'reports_count' => 4,
                'is_anonim' => false
            ],
            // Beberapa laporan anonim (tidak akan masuk ranking)
            [
                'nim' => '20210006',
                'nama' => 'Anonim',
                'email' => 'anonymous@university.ac.id',
                'reports_count' => 3,
                'is_anonim' => true
            ]
        ];

        $klasifikasi = ['pengaduan', 'aspirasi'];
        $bagianTerkait = ['Akademik', 'Kemahasiswaan', 'Keuangan'];
        $status = ['checking', 'process', 'selesai', 'rejected'];
        $locations = [
            'Gedung Rektorat Lt. 2',
            'Fakultas Teknik Ruang 201',
            'Perpustakaan Pusat',
            'Gedung Kuliah Umum',
            'Kantin Kampus',
            'Laboratorium Komputer',
            'Aula Utama',
            'Parkiran Kampus'
        ];

        foreach ($laporanData as $kontributor) {
            for ($i = 0; $i < $kontributor['reports_count']; $i++) {
                // Generate random date in current semester
                $month = rand(8, 12); // Semester ganjil (Agustus - Desember)
                $day = rand(1, 28);
                $createdAt = Carbon::create($currentYear, $month, $day, rand(8, 17), rand(0, 59));

                $selectedKlasifikasi = $klasifikasi[array_rand($klasifikasi)];
                $selectedBagian = $bagianTerkait[array_rand($bagianTerkait)];
                $selectedStatus = $status[array_rand($status)];
                $selectedLocation = $locations[array_rand($locations)];

                // Generate kode laporan
                $kode = 'SDM' . $currentYear . sprintf('%04d', Laporan::count() + 1);

                // Add some name variations for the same NIM
                $namaVariations = [
                    $kontributor['nama'],
                    strtoupper($kontributor['nama']),
                    ucwords(strtolower($kontributor['nama']))
                ];
                $selectedNama = $kontributor['is_anonim'] ? 'Anonim' : $namaVariations[array_rand($namaVariations)];

                $judulTemplates = [
                    'pengaduan' => [
                        'Keluhan mengenai ' . $selectedBagian,
                        'Masalah pelayanan di ' . $selectedBagian,
                        'Ketidakpuasan terhadap layanan ' . $selectedBagian,
                        'Permasalahan di bagian ' . $selectedBagian,
                        'Komplain terkait ' . $selectedBagian
                    ],
                    'aspirasi' => [
                        'Saran peningkatan layanan ' . $selectedBagian,
                        'Usulan perbaikan untuk ' . $selectedBagian,
                        'Ide pengembangan ' . $selectedBagian,
                        'Rekomendasi untuk bagian ' . $selectedBagian,
                        'Masukan konstruktif ' . $selectedBagian
                    ]
                ];

                $isiTemplates = [
                    'pengaduan' => [
                        'Saya mengalami kesulitan dalam mengurus administrasi di bagian ini. Prosedur yang berlaku tidak jelas dan petugas kurang responsif.',
                        'Pelayanan di bagian ini sangat lambat dan tidak efisien. Saya sudah menunggu lebih dari 2 jam namun belum selesai.',
                        'Terdapat ketidaksesuaian informasi yang diberikan petugas dengan aturan yang berlaku. Hal ini sangat merugikan mahasiswa.',
                        'Fasilitas di area ini tidak terawat dengan baik dan mengganggu kenyamanan dalam beraktivitas.',
                        'Sistem online sering mengalami gangguan sehingga menyulitkan mahasiswa dalam mengakses layanan.'
                    ],
                    'aspirasi' => [
                        'Saya berharap dapat ditingkatkan pelayanan digital untuk mempermudah mahasiswa dalam mengurus administrasi.',
                        'Akan lebih baik jika jam operasional diperpanjang untuk mengakomodasi jadwal kuliah mahasiswa.',
                        'Perlu adanya pelatihan tambahan untuk petugas agar dapat memberikan pelayanan yang lebih optimal.',
                        'Saran untuk menambah fasilitas yang mendukung aktivitas mahasiswa di area ini.',
                        'Usulan untuk mengimplementasikan sistem antrian online agar lebih efisien dan terorganisir.'
                    ]
                ];

                $judul = $judulTemplates[$selectedKlasifikasi][array_rand($judulTemplates[$selectedKlasifikasi])];
                $isi = $isiTemplates[$selectedKlasifikasi][array_rand($isiTemplates[$selectedKlasifikasi])];

                Laporan::create([
                    'klasifikasi' => $selectedKlasifikasi,
                    'nama' => $selectedNama,
                    'nim' => $kontributor['is_anonim'] ? null : $kontributor['nim'],
                    'judul_laporan' => $judul,
                    'isi_laporan' => $isi,
                    'lokasi_kejadian' => $selectedLocation,
                    'email' => $kontributor['email'],
                    'file_pendukung' => null,
                    'bagian_terkait' => $selectedBagian,
                    'status' => $selectedStatus,
                    'kd_laporan' => $kode,
                    'is_anonim' => $kontributor['is_anonim'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);
            }
        }

        // Tambah beberapa laporan untuk semester genap (testing)
        $genapData = [
            [
                'nim' => '20210001',
                'nama' => 'Ahmad Fadhil Rahman',
                'email' => 'ahmad.fadhil@student.university.ac.id',
                'reports_count' => 5,
                'is_anonim' => false
            ],
            [
                'nim' => '20210007',
                'nama' => 'Maria Magdalena',
                'email' => 'maria.magdalena@student.university.ac.id',
                'reports_count' => 8,
                'is_anonim' => false
            ]
        ];

        foreach ($genapData as $kontributor) {
            for ($i = 0; $i < $kontributor['reports_count']; $i++) {
                $month = rand(1, 7); // Semester genap (Januari - Juli)
                $day = rand(1, 28);
                $createdAt = Carbon::create($currentYear, $month, $day, rand(8, 17), rand(0, 59));

                $selectedKlasifikasi = $klasifikasi[array_rand($klasifikasi)];
                $selectedBagian = $bagianTerkait[array_rand($bagianTerkait)];
                $selectedStatus = $status[array_rand($status)];
                $selectedLocation = $locations[array_rand($locations)];

                $kode = 'SDM' . $currentYear . sprintf('%04d', Laporan::count() + 1);

                Laporan::create([
                    'klasifikasi' => $selectedKlasifikasi,
                    'nama' => $kontributor['nama'],
                    'nim' => $kontributor['nim'],
                    'judul_laporan' => 'Laporan ' . $selectedKlasifikasi . ' periode genap',
                    'isi_laporan' => 'Ini adalah laporan untuk testing semester genap tahun akademik ' . $currentYear . '/' . ($currentYear + 1),
                    'lokasi_kejadian' => $selectedLocation,
                    'email' => $kontributor['email'],
                    'file_pendukung' => null,
                    'bagian_terkait' => $selectedBagian,
                    'status' => $selectedStatus,
                    'kd_laporan' => $kode,
                    'is_anonim' => $kontributor['is_anonim'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt
                ]);
            }
        }
    }
}