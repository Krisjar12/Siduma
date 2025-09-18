<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\BagianTerkait;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Laporan
        $totalLaporan = Laporan::count();
        
        // Statistik bulanan 6 bulan terakhir (untuk chart)
        $statistikBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $jumlah = Laporan::whereYear('created_at', $bulan->year)
                           ->whereMonth('created_at', $bulan->month)
                           ->count();
            $statistikBulanan[] = [
                'bulan' => $bulan->format('M Y'),
                'jumlah' => $jumlah
            ];
        }
        
        // Siapkan data chart sesuai format yang dibutuhkan view
        $chartData = [
            'labels' => array_column($statistikBulanan, 'bulan'),
            'data' => array_column($statistikBulanan, 'jumlah')
        ];
        
        // Pengaduan berdasarkan status - PERBAIKAN: gunakan huruf kecil
        $totalChecking = Laporan::where('status', 'checking')->count();
        $totalProcess = Laporan::where('status', 'process')->count();
        $totalCompleted = Laporan::where('status', 'selesai')->count();
        $pengaduanDitolak = Laporan::where('status', 'rejected')->count();
        
        $persentaseChecking = $totalLaporan > 0 ? ($totalChecking / $totalLaporan) * 100 : 0;
        $persentaseProcess = $totalLaporan > 0 ? ($totalProcess / $totalLaporan) * 100 : 0;
        $persentaseCompleted = $totalLaporan > 0 ? ($totalCompleted / $totalLaporan) * 100 : 0;
        
        // Bagian Terkait dengan jumlah laporan masing-masing - PERBAIKAN: select field status
        $bagianTerkait = BagianTerkait::select('nama_bagian', 'status')
            ->withCount('laporan')
            ->orderByDesc('laporan_count')
            ->take(5)
            ->get();
        
        // Laporan terbaru
        $laporanTerbaru = Laporan::orderBy('created_at', 'desc')->take(5)->get();
        
        // Klasifikasi laporan untuk chart donat
        $totalAspirasi = Laporan::where('klasifikasi', 'aspirasi')->count();
        $totalPengaduan = Laporan::where('klasifikasi', 'pengaduan')->count();
        
        return view('admin.dashboard.index', [
            'totalLaporan' => $totalLaporan,
            'totalChecking' => $totalChecking,
            'persentaseChecking' => $persentaseChecking,
            'totalProcess' => $totalProcess,
            'persentaseProcess' => $persentaseProcess,
            'totalCompleted' => $totalCompleted,
            'persentaseCompleted' => $persentaseCompleted,
            'chartData' => $chartData,
            'bagianTerkait' => $bagianTerkait,
            'laporanTerbaru' => $laporanTerbaru,
            'totalAspirasi' => $totalAspirasi,
            'totalPengaduan' => $totalPengaduan
        ]);
    }
    public function getLatestAktivitas()
    {
        $aktivitas = Laporan::orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($laporan) {
                if (!is_null($laporan->rating) && $laporan->created_at != $laporan->updated_at) {
                    return [
                        'type' => 'rating',
                        'message' => 'Rating masuk untuk laporan ' . $laporan->judul_laporan,
                        'time' => $laporan->updated_at->diffForHumans(),
                    ];
                }

                return [
                    'type' => 'laporan',
                    'message' => 'Laporan baru: ' . $laporan->judul_laporan,
                    'time' => $laporan->created_at->diffForHumans(),
                ];
            });

        return response()->json($aktivitas);
    }

}