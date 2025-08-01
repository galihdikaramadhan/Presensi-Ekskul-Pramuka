<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;

// Arahkan halaman utama langsung ke daftar absensi
Route::get('/', [AbsensiController::class, 'index'])->name('absensi.index');

// Bisa juga diakses lewat /absensi
Route::get('/absensi', [AbsensiController::class, 'index']);

// Route untuk menyimpan data absensi (via form POST atau AJAX)
Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');

// API route untuk ambil data siswa via RFID atau QR code
Route::get('/api/siswa/{kode}', [AbsensiController::class, 'getSiswaByRFID']);

Route::get('/dashboard', function () {
    return view('dashboard'); // pastikan file dashboard.blade.php ada
})->name('dashboard');

use App\Http\Controllers\SiswaController;

Route::get('/tambah-data', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/tambah-data', [SiswaController::class, 'store'])->name('siswa.store');

use App\Http\Controllers\ImportController;
Route::get('/rekap-absensi', [RekapAbsensiController::class, 'index'])->name('rekap.absensi');
