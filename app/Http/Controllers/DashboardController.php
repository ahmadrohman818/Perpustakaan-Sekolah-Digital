<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Properti umum
     */
    protected string $title = 'Dashboard';
    protected string $menu = 'dashboard';
    protected string $directory = 'admin.dashboard';

    /**
     * Halaman profil siswa
     */
    public function profile()
    {
        $data = [
            'title' => 'Profil Saya',
            'menu'  => 'profile',
            'loans' => Loan::with('buku')
                ->where('user_id', Auth::id())
                ->latest()
                ->get(),
        ];

        return view('student.profile', $data);
    }

    /**
     * Dashboard admin
     */
    public function index()
    {
        $data = [
            'title'        => $this->title,
            'menu'         => $this->menu,
            'total_siswa'  => User::where('role', 'Siswa')->count(),
            'total_buku'   => Buku::count(),
            'total_loan'   => Loan::where('status', 'Dipinjam')->count(),
            'buku_terbaru' => Buku::with('category')->latest()->take(5)->get(),
        ];

        return view($this->directory . '.index', $data);
    }
}
