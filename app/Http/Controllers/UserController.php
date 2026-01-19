<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $title     = 'User';
    protected $menu      = 'users';
    protected $directory = 'admin.users';

    /**
     * Menampilkan daftar user
     */
    public function index()
    {
        $data = [
            'title' => $this->title,
            'menu'  => $this->menu,
            'users' => User::latest()->get(),
        ];

        return view($this->directory . '.index', $data);
    }

    /**
     * Form tambah user
     */
    public function create()
    {
        return view($this->directory . '.create', [
            'title' => $this->title,
            'menu'  => $this->menu,
        ]);
    }

    /**
     * Simpan user baru
     */
    public function store(Request $request)
    {
        // =============================
        // Validasi Dasar
        // =============================
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:Admin,Siswa',
        ];

        // =============================
        // Validasi Dinamis Berdasarkan Role
        // =============================
        if ($request->role === 'Admin') {
            $rules['nip']   = 'required|numeric|unique:users,nip';
            $rules['kelas'] = 'nullable';
        } else {
            $rules['kelas'] = 'required|string';
            $rules['nip']   = 'nullable';
        }

        $validated = $request->validate($rules);

        // =============================
        // Simpan Data
        // =============================
        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($request->password),
            'role'     => $validated['role'],
            'nip'      => ($request->role === 'Admin') ? $validated['nip'] : null,
            'kelas'    => ($request->role === 'Siswa') ? $validated['kelas'] : null,
        ]);

        return redirect()->route('users.index')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Data ' . $request->role . ' berhasil ditambahkan!',
        ]);
    }

    /**
     * Form edit user
     */
    public function edit(string $id)
    {
        return view($this->directory . '.edit', [
            'title' => $this->title,
            'menu'  => $this->menu,
            'user'  => User::findOrFail($id),
        ]);
    }

    /**
     * Update data user
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // =============================
        // Validasi Dasar
        // =============================
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8',
            'role'     => 'required|in:Admin,Siswa',
        ];

        // =============================
        // Validasi Dinamis Berdasarkan Role
        // =============================
        if ($request->role === 'Admin') {
            $rules['nip']   = 'required|numeric|unique:users,nip,' . $id;
            $rules['kelas'] = 'nullable';
        } else {
            $rules['kelas'] = 'required|string';
            $rules['nip']   = 'nullable';
        }

        $validated = $request->validate($rules);

        // =============================
        // Data Update
        // =============================
        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
            'nip'   => ($request->role === 'Admin') ? $validated['nip'] : null,
            'kelas' => ($request->role === 'Siswa') ? $validated['kelas'] : null,
        ];

        // Update password jika diisi
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Data berhasil diubah!',
        ]);
    }

    /**
     * Hapus user
     */
    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('users.index')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Data berhasil dihapus!',
        ]);
    }
}
