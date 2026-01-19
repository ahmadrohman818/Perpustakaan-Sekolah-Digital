<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Halaman utama (Public / Welcome)
     * Menampilkan daftar buku + filter & pencarian
     */
    public function index(Request $request)
    {
        // 1. Data Kategori untuk Filter
        $categories = \App\Models\Category::all();

        // 2. Query Utama Buku dengan Eager Loading
        $query = \App\Models\Buku::with([
            'category',
            'peminjamanTerakhir.user'
        ]);

        // 3. Fitur Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('unique_code', 'like', "%{$search}%");
            });
        }

        // 4. Filter Kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 5. Eksekusi Query dengan PAGINATION (8 buku per halaman)
        // withQueryString() memastikan filter pencarian tidak hilang saat pindah halaman
        $bukus = $query->latest()->paginate(8)->withQueryString();

        // 6. Data untuk Section Trending/Terbaru (Tetap ambil 4)
        $bukuTerbaru = \App\Models\Buku::latest()->take(4)->get();

        return view('welcome', compact(
            'bukus',
            'categories',
            'bukuTerbaru'
        ));
    }
}
