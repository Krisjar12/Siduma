<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Tanggapan;

class CekLaporanController extends Controller
{
    /**
     * Tampilkan halaman form cek laporan + statistik
     */
    public function index()
    {
        $jumlahPengaduan = Laporan::count();
        $jumlahTanggapan = Tanggapan::count();
        $jumlahValid     = Laporan::whereRaw('LOWER(status) = ?', ['selesai'])->count(); // handle case-insensitive

        return view('user.cek-laporan.index', compact('jumlahPengaduan', 'jumlahTanggapan', 'jumlahValid'));
    }

    /**
     * Cari laporan berdasarkan kode
     */
    public function search(Request $request)
    {
        $request->validate([
            'kd_laporan' => 'required|string'
        ]);

        $laporan = Laporan::where('kd_laporan', $request->kd_laporan)->first();

        if (!$laporan) {
            return back()->with('error', 'Kode laporan tidak ditemukan.');
        }

        /**
         * Mapping status -> langkah progress:
         * 1 = Laporan Dibuat
         * 2 = Rejected
         * 4 = Process (Dalam Pengerjaan)
         * 6 = Selesai
         */
        $statusSteps = [
            'checking' => 1,
            'rejected' => 2,
            'process'  => 4,
            'proses'   => 4, // dukung dua bentuk
            'selesai'  => 6
        ];

        $normalizedStatus = strtolower($laporan->status);
        $currentStep = $statusSteps[$normalizedStatus] ?? 1;

        return view('user.cek-laporan.hasil', compact('laporan', 'currentStep'));
    }

    /**
     * Simpan rating dan komentar dari user
     */
    public function simpanRating(Request $request, $id)
    {
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000'
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->rating   = $request->rating;
        $laporan->komentar = $request->komentar;
        $laporan->save();

        return redirect()->route('user.home')->with('success', 'Rating berhasil dikirim!');
    }
}
