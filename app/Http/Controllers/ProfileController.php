<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil user
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'title' => 'Profil Saya',
            'menu'  => 'profile',
            'user'  => $request->user(),
        ]);
    }

    /**
     * Update data profil user
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with([
            'status'  => 'success',
            'title'   => 'Berhasil',
            'message' => 'Profil berhasil diperbarui',
        ]);
    }

    /**
     * Hapus akun user
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/')->with([
            'status'  => 'success',
            'title'   => 'Akun Dihapus',
            'message' => 'Akun Anda berhasil dihapus',
        ]);
    }
}
