<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Tampilkan semua review (untuk admin)
    public function index()
    {
        $reviews = Laporan::whereNotNull('rating')
                         ->with('bagianTerkait')
                         ->orderBy('updated_at', 'desc')
                         ->paginate(10);
       
        return view('admin.reviews.index', compact('reviews'));
    }
   
    // Update rating dan komentar (dari form yang udah ada)
    public function updateRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500'
        ]);
       
        $laporan = Laporan::findOrFail($id);
       
        $laporan->update([
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);
       
        return redirect()->back()->with('success', 'Rating berhasil diberikan!');
    }
   
    // Hapus review single
    public function destroy($id)
    {
        try {
            $laporan = Laporan::findOrFail($id);
           
            // Pastikan laporan memiliki review sebelum menghapus
            if (is_null($laporan->rating)) {
                return redirect()->back()->with('error', 'Review tidak ditemukan untuk laporan ini.');
            }
           
            // Reset rating dan komentar ke NULL
            $laporan->update([
                'rating' => null,
                'komentar' => null
            ]);
           
            return redirect()->back()->with('success', 'Review berhasil dihapus!');
           
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus review: ' . $e->getMessage());
        }
    }
}