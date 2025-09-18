<?php
namespace App\Http\Controllers\User;
use App\Mail\KodeLaporanMail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Mail;

class KodeLupaController extends Controller
{
    public function index()
    {
        return view('user.lupa-kode.form');
    }

    public function send(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $laporan = Laporan::where('email', $request->email)->latest()->first();

    if (!$laporan) {
        return back()->with('error', 'Tidak ada laporan yang terkait dengan email ini.');
    }

    // Kirim email
    Mail::to($request->email)->send(new KodeLaporanMail($laporan->kd_laporan));

    return view('user.lupa-kode.kirim', ['kode' => $laporan->kd_laporan]);
}
}
