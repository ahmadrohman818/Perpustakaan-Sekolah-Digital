<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LoanController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Fitur Keranjang Peminjaman (Siswa)
    |--------------------------------------------------------------------------
    */
    Route::get('/cart', [LoanController::class, 'viewCart'])->name('cart.index');
    Route::post('/cart/add/{id}', [LoanController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [LoanController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/checkout', [LoanController::class, 'checkoutPage'])->name('loan.checkout');
    Route::post('/cart/store', [LoanController::class, 'store_public'])->name('loan.store_public');

    /*
    |--------------------------------------------------------------------------
    | Tracking Peminjaman Siswa
    |--------------------------------------------------------------------------
    */
    Route::get('/peminjaman-saya', [LoanController::class, 'myLoans'])
        ->name('user.loan.index');

    /*
    |--------------------------------------------------------------------------
    | Profil Pengguna
    |--------------------------------------------------------------------------
    */
    Route::get('/profil', [DashboardController::class, 'profile'])
        ->name('profile.edit');

    Route::patch('/profil', [DashboardController::class, 'updateProfile'])
        ->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | Admin Area
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class);
        Route::resource('category', CategoryController::class);
        Route::resource('buku', BukuController::class);
        Route::resource('loan', LoanController::class);

        Route::post('/loan/{loan}/approve', [LoanController::class, 'approve'])
            ->name('admin.loan.approve');

        Route::post('/loan/{loan}/reject', [LoanController::class, 'reject'])
            ->name('admin.loan.reject');

        Route::put('/loan/{loan}/return', [LoanController::class, 'returnItem'])
            ->name('loan.return');
    });
});

require __DIR__ . '/auth.php';
