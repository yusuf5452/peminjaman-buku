<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminBukuController;
use App\Http\Controllers\Admin\AdminKategoriController;
use App\Http\Controllers\Admin\AdminAnggotaController;
use App\Http\Controllers\Admin\AdminTransaksiController;
use App\Http\Controllers\Admin\AdminDendaController;
use App\Http\Controllers\Admin\AdminSearchController;


use App\Http\Controllers\User\UserAllController;


Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// ROUTE KHUSUS SISWA
// ==========================================
Route::middleware(['auth', 'role:siswa'])->group(function () {
    
    
    // Tampilkan halaman Dashboard
    Route::get('/dashboard', [UserAllController::class, 'index'])->name('dashboard');
    
    // Eksekusi Simpan Peminjaman
    Route::post('/dashboard/pinjam', [UserAllController::class, 'pinjam'])->name('user.pinjam');

});
// ==========================================
// ROUTE KHUSUS ADMIN
// ==========================================
// Contoh di routes/web.php lo nanti
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/buku', AdminBukuController::class);
    Route::resource('/kategori', AdminKategoriController::class);
    Route::resource('/anggota', AdminAnggotaController::class);
    Route::resource('/transaksi', AdminTransaksiController::class);
    Route::resource('/denda', AdminDendaController::class);
    Route::get('/search', [AdminSearchController::class, 'search'])->name('search');
});



// ==========================================
// ROUTE UMUM (Bisa diakses Admin & Siswa)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';