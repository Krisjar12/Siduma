<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\BagianTerkait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->get('tanggal_awal');
        $tanggalAkhir = $request->get('tanggal_akhir');
       
        $laporan = collect();
        $stats = null; // Initialize stats sebagai null
       
        if ($tanggalAwal && $tanggalAkhir) {
            $laporan = Laporan::with('bagianTerkait')
                ->whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            // Generate statistics hanya jika ada filter tanggal
            $stats = $this->generateStatistics($tanggalAwal, $tanggalAkhir);
        }
       
        return view('admin.laporan.index', compact('laporan', 'tanggalAwal', 'tanggalAkhir', 'stats'));
    }
   
    private function generateStatistics($tanggalAwal, $tanggalAkhir)
    {
        $baseQuery = Laporan::whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59']);

        $stats = [
            'total_laporan' => $baseQuery->count(),
            'total_pengaduan' => (clone $baseQuery)->where('klasifikasi', 'pengaduan')->count(),
            'total_aspirasi' => (clone $baseQuery)->where('klasifikasi', 'aspirasi')->count(),
            'status_checking' => (clone $baseQuery)->where('status', 'checking')->count(),
            'status_process' => (clone $baseQuery)->where('status', 'process')->count(),
            'status_completed' => (clone $baseQuery)->where('status', 'selesai')->count(),
            'status_rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),

            // Statistik rating
            'average_rating' => (clone $baseQuery)->whereNotNull('rating')->avg('rating'),
            'rated_count' => (clone $baseQuery)->whereNotNull('rating')->count(),
        ];

        $stats['top_bagian'] = Laporan::select('bagian_terkait')
            ->selectRaw('COUNT(*) as total')
            ->with('bagianTerkait')
            ->whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
            ->groupBy('bagian_terkait')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Monthly trend
        $monthlyTrend = [];
        $startDate = \Carbon\Carbon::parse($tanggalAwal);
        $endDate = \Carbon\Carbon::parse($tanggalAkhir);

        if ($endDate->diffInMonths($startDate) > 6) {
            $startTrendDate = $endDate->copy()->subMonths(5)->startOfMonth();
        } else {
            $startTrendDate = $startDate->copy()->startOfMonth();
        }

        $currentDate = $startTrendDate->copy();
        while ($currentDate->lte($endDate->endOfMonth())) {
            $count = Laporan::whereMonth('created_at', $currentDate->month)
                        ->whereYear('created_at', $currentDate->year)
                        ->whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
                        ->count();
            $monthlyTrend[] = [
                'month' => $currentDate->format('M Y'),
                'count' => $count
            ];
            $currentDate->addMonth();
        }

        $stats['monthly_trend'] = $monthlyTrend;

        return $stats;
    }

   
    public function cetak(Request $request)
    {
        $tanggalAwal = $request->get('tanggal_awal');
        $tanggalAkhir = $request->get('tanggal_akhir');
       
        if (!$tanggalAwal || !$tanggalAkhir) {
            return redirect()->back()->with('error', 'Silakan pilih rentang tanggal terlebih dahulu');
        }
       
        $laporan = Laporan::with('bagianTerkait')
            ->whereBetween('created_at', [$tanggalAwal . ' 00:00:00', $tanggalAkhir . ' 23:59:59'])
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();
       
        $stats = $this->generateStatistics($tanggalAwal, $tanggalAkhir);
       
        return view('admin.laporan.cetak', compact('laporan', 'tanggalAwal', 'tanggalAkhir', 'stats'));
    }
}