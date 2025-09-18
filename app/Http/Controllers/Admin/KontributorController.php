<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KontributorController extends Controller
{
            public function index(Request $request)
        {
            $semester = $request->get('semester', 'ganjil');
            $tahun = $request->get('tahun', date('Y'));
            $show = $request->get('show', 10);

            // Tentukan range bulan berdasarkan semester
            if ($semester == 'ganjil') {
                $startMonth = 8; // Agustus
                $endMonth = 12; // Desember
                $startDate = "{$tahun}-{$startMonth}-01";
                $endDate = "{$tahun}-{$endMonth}-31";
            } else {
                $startMonth = 1; // Januari
                $endMonth = 7; // Juli
                $startDate = "{$tahun}-{$startMonth}-01";
                $endDate = "{$tahun}-{$endMonth}-31";
            }

            // Query dengan grouping berdasarkan NIM
            $kontributor = DB::table('laporan')
                ->select([
                    'nim',
                    DB::raw('GROUP_CONCAT(DISTINCT nama ORDER BY nama SEPARATOR ", ") as nama_lengkap'),
                    DB::raw('GROUP_CONCAT(DISTINCT email ORDER BY email SEPARATOR ", ") as email_lengkap'),
                    DB::raw('COUNT(*) as total_aduan'),
                    DB::raw('SUM(CASE WHEN klasifikasi = "pengaduan" THEN 1 ELSE 0 END) as total_pengaduan'),
                    DB::raw('SUM(CASE WHEN klasifikasi = "aspirasi" THEN 1 ELSE 0 END) as total_aspirasi'),
                    DB::raw('MAX(is_anonim) as is_anonim')
                ])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereNotNull('nim')
                ->where('nim', '!=', '')
                ->groupBy('nim')
                ->orderBy('total_aduan', 'desc')
                ->get()
                ->map(function ($item, $index) {
                    // Tentukan badge berdasarkan ranking
                    if ($index == 0) {
                        $item->badge = 'gold';
                    } elseif ($index == 1) {
                        $item->badge = 'silver';
                    } elseif ($index == 2) {
                        $item->badge = 'bronze';
                    } else {
                        $item->badge = 'participant';
                    }
                    
                    $item->rank = $index + 1;
                    return $item;
                })
                ->take($show);

            return view('admin.kontributor.index', compact('kontributor', 'semester', 'tahun', 'show'));
        }

    public function show($nim, Request $request)
    {
        $semester = $request->get('semester', 'ganjil');
        $tahun = $request->get('tahun', date('Y'));

        // Determine semester months
        if ($semester == 'ganjil') {
            $startDate = $tahun . '-08-01';
            $endDate = $tahun . '-12-31';
        } else {
            $startDate = $tahun . '-01-01';
            $endDate = $tahun . '-07-31';
        }

        $kontributor = Laporan::select('nim', 'nama', 'email')
            ->selectRaw('COUNT(*) as total_aduan')
            ->selectRaw('GROUP_CONCAT(DISTINCT nama ORDER BY created_at DESC) as nama_variants')
            ->selectRaw('SUM(CASE WHEN klasifikasi = "pengaduan" THEN 1 ELSE 0 END) as total_pengaduan')
            ->selectRaw('SUM(CASE WHEN klasifikasi = "aspirasi" THEN 1 ELSE 0 END) as total_aspirasi')
            ->where('nim', $nim)
            ->where('is_anonim', false)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('nim', 'nama', 'email')
            ->first();

        if (!$kontributor) {
            return response()->json(['error' => 'Kontributor tidak ditemukan'], 404);
        }

        // Get ranking
        $ranking = Laporan::select('nim')
            ->selectRaw('COUNT(*) as total_aduan')
            ->where('is_anonim', false)
            ->whereNotNull('nim')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('nim', 'nama', 'email')
            ->orderByDesc('total_aduan')
            ->get();

        $rank = $ranking->search(function ($item) use ($nim) {
            return $item->nim == $nim;
        }) + 1;

        // Add badge
        if ($rank == 1) {
            $kontributor->badge = 'gold';
            $kontributor->badge_icon = 'fas fa-trophy text-warning';
        } elseif ($rank == 2) {
            $kontributor->badge = 'silver';
            $kontributor->badge_icon = 'fas fa-medal text-secondary';
        } elseif ($rank == 3) {
            $kontributor->badge = 'bronze';
            $kontributor->badge_icon = 'fas fa-award text-warning';
        } else {
            $kontributor->badge = 'participant';
            $kontributor->badge_icon = 'fas fa-certificate text-info';
        }

        $kontributor->rank = $rank;

        return response()->json($kontributor);
    }

    /**
     * Get detailed information about a contributor
     * This method should be identical to show() method
     */
    public function detail($nim, Request $request)
    {
        $semester = $request->get('semester', 'ganjil');
        $tahun = $request->get('tahun', date('Y'));

        // Debug logging
        \Log::info("Detail method called", [
            'nim' => $nim,
            'semester' => $semester,
            'tahun' => $tahun
        ]);

        // Determine semester months
        if ($semester == 'ganjil') {
            $startDate = $tahun . '-08-01';
            $endDate = $tahun . '-12-31';
        } else {
            $startDate = $tahun . '-01-01';
            $endDate = $tahun . '-07-31';
        }

        try {
            $kontributor = Laporan::select('nim', 'nama', 'email')
                ->selectRaw('COUNT(*) as total_aduan')
                ->selectRaw('GROUP_CONCAT(DISTINCT nama ORDER BY created_at DESC) as nama_variants')
                ->selectRaw('SUM(CASE WHEN klasifikasi = "pengaduan" THEN 1 ELSE 0 END) as total_pengaduan')
                ->selectRaw('SUM(CASE WHEN klasifikasi = "aspirasi" THEN 1 ELSE 0 END) as total_aspirasi')
                ->where('nim', $nim)
                ->where('is_anonim', false)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('nim', 'nama', 'email')
                ->first();

            \Log::info("Query result", ['kontributor' => $kontributor]);

            if (!$kontributor) {
                \Log::warning("Kontributor not found", ['nim' => $nim]);
                return response()->json(['error' => 'Kontributor tidak ditemukan'], 404);
            }

            // Get ranking
            $ranking = Laporan::select('nim')
                ->selectRaw('COUNT(*) as total_aduan')
                ->where('is_anonim', false)
                ->whereNotNull('nim')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('nim', 'nama', 'email')
                ->orderByDesc('total_aduan')
                ->get();

            $rank = $ranking->search(function ($item) use ($nim) {
                return $item->nim == $nim;
            }) + 1;

            // Add badge based on rank
            if ($rank == 1) {
                $kontributor->badge = 'gold';
                $kontributor->badge_icon = 'fas fa-trophy text-warning';
            } elseif ($rank == 2) {
                $kontributor->badge = 'silver';
                $kontributor->badge_icon = 'fas fa-medal text-secondary';
            } elseif ($rank == 3) {
                $kontributor->badge = 'bronze';
                $kontributor->badge_icon = 'fas fa-award text-warning';
            } else {
                $kontributor->badge = 'participant';
                $kontributor->badge_icon = 'fas fa-certificate text-info';
            }

            $kontributor->rank = $rank;

            \Log::info("Final response", ['kontributor' => $kontributor]);

            return response()->json($kontributor, 200, [
                'Content-Type' => 'application/json'
            ]);

        } catch (\Exception $e) {
            \Log::error("Error in detail method", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Terjadi kesalahan server',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menampilkan halaman detail kontributor (modal view)
     */
    public function modal($nim, Request $request)
{
    $semester = $request->get('semester', 'ganjil');
    $tahun = $request->get('tahun', date('Y'));

    // Tentukan range bulan berdasarkan semester
    if ($semester == 'ganjil') {
        $startMonth = 8;
        $endMonth = 12;
        $startDate = "{$tahun}-{$startMonth}-01";
        $endDate = "{$tahun}-{$endMonth}-31";
    } else {
        $startMonth = 1;
        $endMonth = 7;
        $startDate = "{$tahun}-{$startMonth}-01";
        $endDate = "{$tahun}-{$endMonth}-31";
    }

    // Get kontributor detail dengan grouping
    $kontributor = DB::table('laporan')
        ->select([
            'nim',
            DB::raw('GROUP_CONCAT(DISTINCT nama ORDER BY nama SEPARATOR ", ") as nama'),
            DB::raw('GROUP_CONCAT(DISTINCT email ORDER BY email SEPARATOR ", ") as email'),
            DB::raw('COUNT(*) as total_aduan'),
            DB::raw('SUM(CASE WHEN klasifikasi = "pengaduan" THEN 1 ELSE 0 END) as total_pengaduan'),
            DB::raw('SUM(CASE WHEN klasifikasi = "aspirasi" THEN 1 ELSE 0 END) as total_aspirasi'),
            DB::raw('MAX(is_anonim) as is_anonim')
        ])
        ->where('nim', $nim)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->groupBy('nim')
        ->first();

    // Hitung ranking
    if ($kontributor) {
        $allKontributor = DB::table('laporan')
            ->select([
                'nim',
                DB::raw('COUNT(*) as total_aduan')
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('nim')
            ->where('nim', '!=', '')
            ->groupBy('nim')
            ->orderBy('total_aduan', 'desc')
            ->get();

        $rank = $allKontributor->search(function ($item) use ($nim) {
            return $item->nim == $nim;
        }) + 1;

        $kontributor->rank = $rank;

        // Tentukan badge
        if ($rank == 1) {
            $kontributor->badge = 'gold';
        } elseif ($rank == 2) {
            $kontributor->badge = 'silver';
        } elseif ($rank == 3) {
            $kontributor->badge = 'bronze';
        } else {
            $kontributor->badge = 'participant';
        }
    }

    return view('admin.kontributor.modal', compact('kontributor', 'semester', 'tahun'));
}
}