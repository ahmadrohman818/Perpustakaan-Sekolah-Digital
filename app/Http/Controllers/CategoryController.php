<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Properti umum
     */
    protected string $title = 'Kategori';
    protected string $menu = 'category';
    protected string $directory = 'admin.category';

    /**
     * Menampilkan daftar kategori
     */
    public function index()
    {
        $data = [
            'title'      => $this->title,
            'menu'       => $this->menu,
            'categories' => Category::latest()->get(),
        ];

        return view($this->directory . '.index', $data);
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view($this->directory . '.create', [
            'title' => $this->title,
            'menu'  => $this->menu,
        ]);
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validatedData);

        return redirect()->route('category.index')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Kategori berhasil ditambahkan.',
        ]);
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit(Category $category)
    {
        return view($this->directory . '.edit', [
            'title'    => $this->title,
            'menu'     => $this->menu,
            'category' => $category,
        ]);
    }

    /**
     * Memperbarui kategori
     */
    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($validatedData);

        return redirect()->route('category.index')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Kategori berhasil diperbarui.',
        ]);
    }

    /**
     * Menghapus kategori
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return redirect()->route('category.index')->with([
                'status'  => 'success',
                'title'   => 'Berhasil',
                'message' => 'Kategori berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            return redirect()->route('category.index')->with([
                'status'  => 'danger',
                'title'   => 'Gagal',
                'message' => 'Kategori tidak dapat dihapus karena masih digunakan.',
            ]);
        }
    }
}
