<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BagianTerkait;
use Illuminate\Http\Request;

class BagianTerkaitController extends Controller
{
    public function index()
    {
        // Ganti get() dengan paginate() untuk mendukung pagination
        $bagianTerkait = BagianTerkait::withCount('laporan')
            ->orderBy('nama_bagian')
            ->paginate(10); // 10 data per halaman, bisa disesuaikan
            
        // Hitung statistik
        $totalBagian = BagianTerkait::count();
        $bagianAktif = BagianTerkait::where('status', 'aktif')->count();
        $bagianTidakAktif = BagianTerkait::where('status', '!=', 'aktif')->count();
        $totalAduan = BagianTerkait::withCount('laporan')->get()->sum('laporan_count');
        
        return view('admin.bagian-terkait.index', compact(
            'bagianTerkait', 
            'totalBagian', 
            'bagianAktif', 
            'bagianTidakAktif', 
            'totalAduan'
        ));
    }
    
    public function store(Request $request)
{
    try {
        $validatedData = $request->validate([
            'nama_bagian' => 'required|string|max:255',
            'pic' => 'nullable|string|max:255',
            'jam_operasional' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:aktif,nonaktif',
            'lokasi' => 'nullable|string'
        ]);

        BagianTerkait::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Bagian terkait berhasil ditambahkan'
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan sistem'
        ], 500);
    }
}

    
    public function show($id)
    {
        try {
            $bagianTerkait = BagianTerkait::withCount('laporan')->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $bagianTerkait
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }
    
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'nama_bagian' => 'required|string|max:255',
            'pic' => 'nullable|string|max:255',
            'jam_operasional' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'status' => 'required|in:aktif,nonaktif',
            'lokasi' => 'nullable|string'
        ]);

        try {
            $bagianTerkait = BagianTerkait::findOrFail($id);
            $bagianTerkait->update($validatedData);
            
            return response()->json([
                'success' => true,
                'message' => 'Bagian terkait berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data'
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $bagianTerkait = BagianTerkait::findOrFail($id);
           
            // Check if bagian terkait masih digunakan dalam laporan
            if ($bagianTerkait->laporan()->count() > 0) {
                return redirect()->route('admin.bagian-terkait.index')
                    ->with('error', 'Bagian terkait tidak dapat dihapus karena masih digunakan dalam laporan');
            }
            
            $bagianTerkait->delete();
            
            return redirect()->route('admin.bagian-terkait.index')
                ->with('success', 'Bagian terkait berhasil dihapus');
                
        } catch (\Exception $e) {
            return redirect()->route('admin.bagian-terkait.index')
                ->with('error', 'Terjadi kesalahan saat menghapus data');
        }
    }
}