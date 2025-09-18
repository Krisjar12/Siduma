<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class HomeController extends Controller
{
        public function index()
    {
        $jumlahPengaduan =  Laporan::count();
        $jumlahTanggapan = \App\Models\Tanggapan::count();
        $jumlahValid = Laporan::where('status', 'selesai')->count();

        // ambil 5 laporan terakhir yang memiliki komentar
        $laporan = Laporan::whereNotNull('komentar')->latest()->take(5)->get();

        return view('user.home', compact('jumlahPengaduan', 'jumlahTanggapan', 'jumlahValid', 'laporan'));
    }

}
