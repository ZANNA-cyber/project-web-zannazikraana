<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN UTAMA (Saat pertama kali web dijalankan)
Route::get('/', function () {
    return view('welcome');
});

// 2. HALAMAN KHUSUS PEMBELI (Harus Login & Role: User)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Beranda Katalog Film Pembeli (Membaca file dashboard.blade.php pembeli)
    Route::get('/dashboard', [MovieController::class, 'index'])->name('dashboard');
    
    // 🔥 SUDAH DISESUAIKAN: Detail Pemesanan Tiket memakai ID biasa agar klop dengan Controller
    Route::get('/movies/{id}', [MovieController::class, 'show'])->name('movies.show');
    
    // Riwayat Pembelian Tiket & Kirim Komentar Review
    Route::get('/riwayat-saya', [ReviewController::class, 'myReviews'])->name('reviews.my');
    Route::post('/beli-tiket', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/submit-review/{review}', [ReviewController::class, 'submitReview'])->name('reviews.submit_review');
});

// 3. HALAMAN KHUSUS ADMIN (Harus Login & Terpisah dari User)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Utama Dashboard Panel Admin
    Route::get('/dashboard', function () {
        $movies = \App\Models\Movie::all();
        return view('admin.dashboard', compact('movies'));
    })->name('dashboard');
    
    // Proses Data CRUD Film Admin (Sudah klop dengan form action di dashboard admin kamu)
    Route::post('/movies', [MovieController::class, 'store'])->name('movies.store');
    Route::put('/movies/{id}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');
});

// 4. ROUTE PROFILE BAWAAN BREEZE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';