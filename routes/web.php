<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    KategoriController,
    DashboardController,
    SubKategoriController, 
    InventarisController,
    ProfileController,
    LokasiController,
    PeminjamanController,
    PeminjamController,
    TransaksiStokController,
};

// Halaman depan publik (tanpa auth)
Route::get('/', function () {
    return view('welcome'); // atau ganti dengan controller lain untuk halaman depan
});

// Dashboard hanya untuk user yang sudah login
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource Routes - PAKAI SEMUA METHOD
    Route::resource('kategori', KategoriController::class);
    Route::resource('sub-kategori', SubKategoriController::class);
    Route::resource('inventaris', InventarisController::class);
    Route::resource('lokasi', LokasiController::class);

    // Resource Routes
    Route::resource('peminjam', PeminjamController::class);
    Route::resource('transaksi-stok', TransaksiStokController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    
    // Custom route untuk update status peminjaman
    Route::post('peminjaman/{peminjaman}/update-status', [PeminjamanController::class, 'updateStatus'])
        ->name('peminjaman.update-status');
    
    // API untuk select2
    Route::get('api/peminjam', [PeminjamController::class, 'getPeminjamJson'])->name('api.peminjam');
});

require __DIR__.'/auth.php';