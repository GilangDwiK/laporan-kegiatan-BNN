<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardMasyarakatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PegawaiController;

/*
|--------------------------------------------------------------------------
| ROUTE HALAMAN PUBLIK (MASYARAKAT/PENGUNJUNG)
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardMasyarakatController::class, 'index'])->name('dashboard.masyarakat');
Route::get('/kegiatan', [DashboardMasyarakatController::class, 'kegiatan'])->name('kegiatan');
// Route untuk menyimpan kegiatan baru dari pengunjung
Route::post('/kegiatan/store', [DashboardMasyarakatController::class, 'store'])->name('kegiatan.store');

/*
|--------------------------------------------------------------------------
| ROUTE OTENTIKASI (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS ADMIN (FULL AKSES: CRUD KEGIATAN + KATEGORI + LAPORAN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // 1. Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // 2. Kelola Kegiatan (Admin)
    Route::get('/kegiatan', [AdminController::class, 'kegiatan'])->name('kegiatan');
    Route::post('/kegiatan/store', [AdminController::class, 'storeKegiatan'])->name('kegiatan.store');
    Route::put('/kegiatan/{id}', [AdminController::class, 'updateKegiatan'])->name('kegiatan.update'); // Edit
    Route::delete('/kegiatan/{id}', [AdminController::class, 'destroyKegiatan'])->name('kegiatan.destroy'); // Hapus

    // 3. Laporan (Admin)
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');

    // 4. Kelola Kategori (Khusus Admin)
    Route::post('/kategori/store', [AdminController::class, 'storeCategory'])->name('kategori.store');
    Route::delete('/kategori/{id}', [AdminController::class, 'destroyCategory'])->name('kategori.destroy');

    // 5. Export Laporan ke PDF
    Route::get('/laporan/pdf', [App\Http\Controllers\AdminController::class, 'exportPdf'])->name('laporan.pdf');
});

/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS PEGAWAI (BATAS AKSES: TAMBAH & EDIT SAJA)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('pegawai')->name('pegawai.')->group(function () {
    
    // 1. Dashboard Pegawai
    Route::get('/dashboard', [PegawaiController::class, 'dashboard'])->name('dashboard');

    // 2. Kelola Kegiatan (Tanpa Hapus & Tanpa Kategori)
    Route::get('/kegiatan', [PegawaiController::class, 'kegiatan'])->name('kegiatan');
    Route::post('/kegiatan/store', [PegawaiController::class, 'storeKegiatan'])->name('kegiatan.store');
    Route::put('/kegiatan/{id}', [PegawaiController::class, 'updateKegiatan'])->name('kegiatan.update'); // Edit

    // 3. Laporan (Read Only)
    Route::get('/laporan', [PegawaiController::class, 'laporan'])->name('laporan');

    // 4. Export Laporan ke PDF
    Route::get('/laporan/pdf', [App\Http\Controllers\PegawaiController::class, 'exportPdf'])->name('laporan.pdf');
});