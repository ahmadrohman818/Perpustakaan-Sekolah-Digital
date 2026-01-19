<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BukuController extends Controller
{
    /**
     * Properti umum
     */
    protected string $title = 'Buku';
    protected string $menu = 'buku';
    protected string $directory = 'admin.buku';

    /**
     * Menampilkan daftar buku
     */
    public function index()
    {
        $data = [
            'title' => $this->title,
            'menu'  => $this->menu,
            'bukus' => Buku::with(['category', 'peminjamanTerakhir.user'])
                ->latest()
                ->get(),
        ];

        return view($this->directory . '.index', $data);
    }

    /**
     * Menampilkan form tambah buku
     */
    public function create()
    {
        $data = [
            'title'      => $this->title,
            'menu'       => $this->menu,
            'categories' => Category::all(),
        ];

        return view($this->directory . '.create', $data);
    }

    /**
     * Menyimpan data buku baru
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'         => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'location'     => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'photo'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'unique_code'  => 'required|unique:bukus,unique_code',
            'condition'    => 'required|in:Baru,Baik,Rusak',
            'release_year' => 'required|numeric|min:1900|max:' . (date('Y') + 1),
            'stock'        => 'required|integer|min:0',
        ]);

        try {
            if ($request->hasFile('photo')) {
                $image = $request->file('photo');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('photos'), $imageName);

                $validatedData['photo'] = $imageName;
            }

            Buku::create($validatedData);

            return redirect()->route('buku.index')->with([
                'status'  => 'success',
                'title'   => 'Berhasil',
                'message' => 'Buku "' . $request->name . '" berhasil ditambahkan.',
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with([
                'status'  => 'danger',
                'title'   => 'Gagal',
                'message' => 'Terjadi kesalahan sistem saat menyimpan data.',
            ]);
        }
    }

    /**
     * Menampilkan form edit buku
     */
    public function edit(Buku $buku)
    {
        $data = [
            'title'      => $this->title,
            'menu'       => $this->menu,
            'buku'       => $buku,
            'categories' => Category::all(),
        ];

        return view($this->directory . '.edit', $data);
    }

    /**
     * Memperbarui data buku
     */
    public function update(Request $request, Buku $buku)
    {
        $validatedData = $request->validate([
            'name'         => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'location'     => 'required|string|max:255',
            'category_id'  => 'required|exists:categories,id',
            'photo'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'unique_code'  => 'required|unique:bukus,unique_code,' . $buku->id,
            'release_year' => 'required|numeric|min:1900|max:' . (date('Y') + 1),
            'condition'    => 'required|in:Baru,Baik,Rusak',
            'stock'        => 'required|integer|min:0',
        ]);

        try {
            if ($request->hasFile('photo')) {
                if ($buku->photo && File::exists(public_path('photos/' . $buku->photo))) {
                    File::delete(public_path('photos/' . $buku->photo));
                }

                $image = $request->file('photo');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('photos'), $imageName);

                $validatedData['photo'] = $imageName;
            }

            $buku->update($validatedData);

            return redirect()->route('buku.index')->with([
                'status'  => 'success',
                'title'   => 'Diperbarui',
                'message' => 'Informasi buku berhasil diperbarui.',
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with([
                'status'  => 'danger',
                'title'   => 'Gagal Update',
                'message' => 'Gagal memperbarui data buku.',
            ]);
        }
    }

    /**
     * Menghapus data buku
     */
    public function destroy(Buku $buku)
    {
        try {
            if ($buku->photo && File::exists(public_path('photos/' . $buku->photo))) {
                File::delete(public_path('photos/' . $buku->photo));
            }

            $buku->delete();

            return redirect()->route('buku.index')->with([
                'status'  => 'success',
                'title'   => 'Terhapus',
                'message' => 'Data buku berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return redirect()->route('buku.index')->with([
                'status'  => 'danger',
                'title'   => 'Gagal Hapus',
                'message' => 'Data tidak dapat dihapus karena masih terkait.',
            ]);
        }
    }
}
