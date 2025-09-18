<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Str;
use App\Notifications\LaporanTerkirim;
use Illuminate\Support\Facades\Notification;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::latest()->paginate(10);
        return view('user.laporan.aktif', compact('laporan'));
    }

    public function create()
    {
        $bagian = \App\Models\BagianTerkait::all();
        return view('user.laporan.buat', compact('bagian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'klasifikasi' => 'required',
            'judul_laporan' => 'required',
            'isi_laporan' => 'required',
            'lokasi_kejadian' => 'required',
            'email' => 'required|email',
            'bagian_terkait' => 'required',
        ]);

        $kd_laporan = 'C' . strtoupper(Str::random(16));

        $nama = $request->has('anonim') ? null : $request->nama;
        $nim = $request->has('anonim') ? null : $request->nim;

        $filePath = null;
        if ($request->hasFile('file_pendukung')) {
            $filePath = $request->file('file_pendukung')->store('uploads/file_pendukung', 'public');
        }

        $laporan = Laporan::create([
            'klasifikasi' => $request->klasifikasi,
            'nama' => $nama,
            'nim' => $nim,
            'judul_laporan' => $request->judul_laporan,
            'isi_laporan' => $request->isi_laporan,
            'lokasi_kejadian' => $request->lokasi_kejadian,
            'email' => $request->email,
            'file_pendukung' => $filePath,
            'bagian_terkait' => $request->bagian_terkait,
            'status' => 'checking',
            'kd_laporan' => $kd_laporan,
            'is_anonim' => $request->has('anonim') ? 1 : 0
        ]);

        // Kirim notifikasi ke email
        Notification::route('mail', $laporan->email)
            ->notify(new LaporanTerkirim($laporan));

        return view('user.laporan.kode', compact('kd_laporan'));
    }

    public function show($kode)
    {
        $laporan = Laporan::where('kd_laporan', $kode)->firstOrFail();
        $tanggapan = \App\Models\Tanggapan::where('kd_laporan', $kode)->get();

        return view('user.laporan.detail', compact('laporan', 'tanggapan'));
    }

    public function simpanRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->rating = $request->rating;
        $laporan->komentar = $request->komentar;
        $laporan->save();

        return redirect()->back()->with('success', 'Rating berhasil dikirim!');
    }
}
