<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Loan;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Properti umum
     */
    protected string $title = 'Peminjaman';
    protected string $menu = 'loan';
    protected string $directory = 'admin.loan';

    /* =====================================================
     | ADMIN AREA
     ===================================================== */

    /**
     * Menampilkan semua data pinjaman
     */
    public function index()
    {
        return view($this->directory . '.index', [
            'title' => $this->title,
            'menu'  => $this->menu,
            'loans' => Loan::with(['user', 'buku'])->latest()->get(),
        ]);
    }

    /**
     * Menampilkan detail pinjaman (Halaman Cetak Bukti)
     */
    public function show(Loan $loan)
    {
        return view($this->directory . '.show', [
            'title' => 'Detail Transaksi',
            'menu'  => $this->menu,
            'loan'  => $loan->load(['user', 'buku']),
        ]);
    }

    /**
     * Menampilkan form edit pinjaman
     */
    public function edit(Loan $loan)
    {
        return view($this->directory . '.edit', [
            'title'      => $this->title,
            'menu'       => $this->menu,
            'loan'       => $loan,
            'users'      => User::where('role', 'Siswa')->get(),
            'bukus'      => Buku::all(),
            'categories' => Category::all(),
        ]);
    }

    /**
     * Admin menyetujui pinjaman
     */
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'Pending') {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Status transaksi ini bukan Pending.',
            ]);
        }

        if ($loan->buku->stock <= 0) {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Stok buku habis.',
            ]);
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status'      => 'Dipinjam',
                'loan_date'   => now(),
                'return_date' => now()->addDays(7),
            ]);

            $loan->buku->decrement('stock');
        });

        return back()->with([
            'status'  => 'success',
            'message' => 'Pinjaman berhasil disetujui.',
        ]);
    }

    /**
     * Admin menolak pinjaman
     */
    public function reject(Loan $loan)
    {
        if ($loan->status !== 'Pending') {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Hanya status Pending yang bisa ditolak.',
            ]);
        }

        $loan->update(['status' => 'Ditolak']);

        return back()->with([
            'status'  => 'info',
            'message' => 'Permintaan pinjaman ditolak.',
        ]);
    }

    /**
     * Form input pinjaman manual (Admin)
     */
    public function create()
    {
        return view($this->directory . '.create', [
            'title'      => $this->title,
            'menu'       => $this->menu,
            'users'      => User::where('role', 'Siswa')->get(),
            'bukus'      => Buku::where('stock', '>', 0)
                ->where('condition', '!=', 'Rusak')
                ->get(),
            'categories' => Category::all(),
        ]);
    }

    /**
     * Simpan pinjaman manual (langsung Dipinjam)
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'buku_id'   => 'required|exists:bukus,id',
            'loan_date' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stock <= 0 || $buku->condition === 'Rusak') {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Stok buku habis atau rusak.',
            ]);
        }

        DB::transaction(function () use ($request, $buku) {
            Loan::create([
                'user_id'     => $request->user_id,
                'buku_id'     => $request->buku_id,
                'loan_date'   => $request->loan_date,
                'return_date' => Carbon::parse($request->loan_date)->addDays(7),
                'status'      => 'Dipinjam',
                'fine'        => 0,
            ]);

            $buku->decrement('stock');
        });

        return redirect()->route('loan.index')->with([
            'status'  => 'success',
            'message' => 'Peminjaman berhasil dicatat.',
        ]);
    }

    /**
     * Update pengembalian buku dan redirect ke halaman cetak (Show)
     */
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'status'             => 'required|in:Dipinjam,Dikembalikan',
            'actual_return_date' => 'nullable|date',
            'notes'              => 'nullable|string',
        ]);

        if ($loan->status === 'Dipinjam' && $request->status === 'Dikembalikan') {
            DB::transaction(function () use ($request, $loan) {
                // Gunakan tanggal input admin atau tanggal hari ini jika kosong
                $actualReturn = Carbon::parse($request->actual_return_date ?? now())->startOfDay();
                $deadline     = Carbon::parse($loan->return_date)->startOfDay();

                // Hitung selisih hari jika tanggal kembali melewati deadline
                $fine = 0;
                if ($actualReturn->gt($deadline)) {
                    $daysLate = $actualReturn->diffInDays($deadline);
                    $fine = $daysLate * 1000; // Contoh denda Rp 1.000 per hari
                }

                $loan->update([
                    'status'             => 'Dikembalikan',
                    'actual_return_date' => $actualReturn,
                    'fine'               => $fine,
                    'notes'              => $request->notes,
                ]);

                $loan->buku->increment('stock');
            });
        }

        // Redirect kembali ke index dengan pesan
        return redirect()->route('loan.index')->with([
            'status'  => 'success',
            'message' => 'Data pengembalian diperbarui.',
        ]);
    }

    /**
     * Hapus data pinjaman
     */
    public function destroy(Loan $loan)
    {
        if ($loan->status === 'Dipinjam') {
            $loan->buku->increment('stock');
        }

        $loan->delete();

        return redirect()->route('loan.index')->with([
            'status'  => 'success',
            'message' => 'Data berhasil dihapus.',
        ]);
    }

    /* =====================================================
     | SISWA (KERANJANG & PEMINJAMAN)
     ===================================================== */

    public function viewCart()
    {
        return view('cart', [
            'title'      => 'Keranjang Pinjaman',
            'menu'       => 'home',
            'cart'       => session()->get('cart', []),
            'categories' => Category::all(),
        ]);
    }

    public function addToCart($id)
    {
        $buku = Buku::findOrFail($id);
        $cart = session()->get('cart', []);

        if ($buku->stock <= 0 || $buku->condition === 'Rusak') {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Buku tidak tersedia.',
            ]);
        }

        if (isset($cart[$id])) {
            return back()->with([
                'status'  => 'info',
                'message' => 'Buku sudah ada di keranjang.',
            ]);
        }

        if (count($cart) >= 3) {
            return back()->with([
                'status'  => 'danger',
                'message' => 'Maksimal 3 buku.',
            ]);
        }

        $cart[$id] = [
            'id'           => $buku->id,
            'name'         => $buku->name,
            'photo'        => $buku->photo,
            'author'       => $buku->author,
            'release_year' => $buku->release_year,
            'category'     => $buku->category->name ?? 'Umum',
        ];

        session()->put('cart', $cart);

        return back()->with([
            'status'  => 'success',
            'message' => 'Buku ditambahkan ke keranjang.',
        ]);
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return back()->with([
            'status'  => 'success',
            'message' => 'Buku dihapus dari keranjang.',
        ]);
    }

    /**
     * Checkout siswa (status Pending)
     */
    public function store_public()
    {
        $cart = session()->get('cart');

        if (!$cart) {
            return redirect()->route('home')->with([
                'status'  => 'danger',
                'message' => 'Keranjang kosong.',
            ]);
        }

        DB::transaction(function () use ($cart) {
            foreach ($cart as $id => $item) {
                Loan::create([
                    'user_id'     => Auth::id(),
                    'buku_id'     => $id,
                    'loan_date'   => now(),
                    'return_date' => now()->addDays(7),
                    'status'      => 'Pending',
                    'fine'        => 0,
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('home')->with([
            'status'  => 'success',
            'message' => 'Permintaan peminjaman dikirim.',
        ]);
    }

    public function checkoutPage()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with([
                'status'  => 'danger',
                'message' => 'Pilih buku terlebih dahulu.',
            ]);
        }

        return view('checkout', [
            'title' => 'Konfirmasi Peminjaman',
            'menu'  => 'home',
            'cart'  => $cart,
        ]);
    }

    /**
     * Peminjaman milik user login
     */
    public function myLoans()
    {
        return view('user.my_loans', [
            'title' => 'Peminjaman Saya',
            'menu'  => 'peminjaman_saya',
            'loans' => Loan::with('buku')
                ->where('user_id', Auth::id())
                ->latest()
                ->get(),
        ]);
    }
}
