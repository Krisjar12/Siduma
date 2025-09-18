<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\BagianTerkait;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\TanggapanMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Query dasar dengan relasi
            $query = Laporan::with('bagianTerkait')
                            ->orderBy('created_at', 'desc');

            // Filter berdasarkan status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan klasifikasi
            if ($request->filled('klasifikasi')) {
                $query->where('klasifikasi', $request->klasifikasi);
            }

            // Filter berdasarkan bagian terkait
            if ($request->filled('bagian')) {
                $query->where('bagian_terkait', $request->bagian);
            }

            // Search berdasarkan berbagai field
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('judul_laporan', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('isi_laporan', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('kd_laporan', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('nama', 'LIKE', '%' . $searchTerm . '%');
                });
            }

            $laporan = $query->get();

            // Data untuk dropdown filter
            $bagianTerkait = BagianTerkait::aktif()->get();

            // Debug: Log jumlah data yang ditemukan
            Log::info('Jumlah laporan ditemukan: ' . $laporan->count());

            // Jika ini adalah AJAX request
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $laporan->load('bagianTerkait'),
                    'count' => $laporan->count()
                ]);
            }

            return view('admin.pengaduan.index', compact('laporan', 'bagianTerkait'));

        } catch (\Exception $e) {
            Log::error('Error in PengaduanController@index: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memuat data'
                ], 500);
            }

            return back()->with('error', 'Terjadi kesalahan saat memuat data pengaduan');
        }
    }

    public function show($id)
    {
        try {
            // Debug: Log ID yang diterima
            Log::info('Mencari laporan dengan ID: ' . $id);

            // Cek apakah ID valid
            if (!is_numeric($id)) {
                Log::error('ID tidak valid: ' . $id);
                return back()->with('error', 'ID laporan tidak valid');
            }

            // Cari laporan dengan relasi - PERBAIKAN: pastikan semua relasi dimuat
            $laporan = Laporan::with(['bagianTerkait', 'tanggapan.admin'])->find($id);

            // Debug: Log hasil pencarian
            if ($laporan) {
                Log::info('Laporan ditemukan: ' . $laporan->kd_laporan);
                Log::info('Jumlah tanggapan: ' . $laporan->tanggapan->count());

                // PERBAIKAN: Debug informasi bagian terkait
                if ($laporan->bagianTerkait) {
                    Log::info('Bagian terkait dari relasi: ' . $laporan->bagianTerkait->nama_bagian);
                } else {
                    Log::info('Bagian terkait dari relasi: NULL');
                    Log::info('Bagian terkait dari field: ' . $laporan->bagian_terkait);
                }
            } else {
                Log::warning('Laporan dengan ID ' . $id . ' tidak ditemukan di database');
            }

            // Cek apakah laporan ditemukan
            if (!$laporan) {
                return back()->with('error', 'Laporan tidak ditemukan');
            }

            // PERBAIKAN: Jika tidak ada relasi bagianTerkait, coba cari berdasarkan field bagian_terkait
            if (!$laporan->bagianTerkait && $laporan->bagian_terkait) {
                $laporan->load(['bagianTerkait' => function($query) use ($laporan) {
                    $query->where('nama_bagian', $laporan->bagian_terkait)
                          ->orWhere('id', $laporan->bagian_terkait);
                }]);
            }

            // Ambil semua bagian terkait untuk dropdown/modal
            $bagianTerkait = BagianTerkait::aktif()->get();

            // Debug: Log data yang akan dikirim ke view
            Log::info('Data laporan siap dikirim ke view', [
                'laporan_id' => $laporan->id,
                'kd_laporan' => $laporan->kd_laporan,
                'status' => $laporan->status,
                'bagian_terkait_field' => $laporan->bagian_terkait,
                'bagian_terkait_relasi' => $laporan->bagianTerkait ? $laporan->bagianTerkait->nama_bagian : 'NULL',
                'jumlah_tanggapan' => $laporan->tanggapan->count()
            ]);

            return view('admin.pengaduan.detail', compact('laporan', 'bagianTerkait'));

        } catch (\Exception $e) {
            Log::error('Error in PengaduanController@show: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan saat memuat detail laporan: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:checking,process,selesai,rejected'
            ]);

            $laporan = Laporan::findOrFail($id);

            Log::info('Updating status for laporan ID: ' . $id . ' to ' . $request->status);

            $laporan->update([
                'status' => $request->status
            ]);

            return redirect()->back()->with('success', 'Status laporan berhasil diperbarui');

        } catch (\Exception $e) {
            Log::error('Error updating status: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui status laporan');
        }
    }

    public function storeTanggapan(Request $request, $id)
{
    try {
        $request->validate([
            'tanggapan' => 'required|string'
        ]);

        $laporan = Laporan::findOrFail($id);
        $admin = Auth::guard('admin')->user();

        // Simpan tanggapan
        $tanggapan = Tanggapan::create([
            'laporan_id' => $laporan->id,
            'admin_id' => $admin->id,
            'tanggapan' => $request->tanggapan
        ]);

        // Update status laporan
        $laporan->status;
        $laporan->save();

        // Kirim email via SMTP
        Mail::to($laporan->email)->send(new TanggapanMail($tanggapan));

        return redirect()->back()->with('success', 'Tanggapan berhasil dikirim dan email telah dikirim ke pelapor.');
    } catch (\Exception $e) {
        Log::error('Gagal mengirim email SMTP: ' . $e->getMessage());
        return back()->with('error', 'Tanggapan tersimpan, tapi email gagal dikirim.');
    }
}


}
