<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KelolaAkunController;
use App\Http\Controllers\Admin\DataSiswaController;
use App\Http\Controllers\Admin\PoinPrestasiController as AdminPoinPrestasiController;
use App\Http\Controllers\Admin\PelanggaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\InformasiController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\PoinPrestasiController as GuruPoinPrestasiController;
use App\Http\Controllers\Guru\PoinPelanggaranController;
use App\Http\Controllers\Siswa\SiswaDashboardController;

// ===================================
// HALAMAN LOGIN
// ===================================

Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===================================
// HALAMAN LUPA KATA SANDI
// ===================================

Route::get('/lupa-sandi', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/lupa-sandi', [AuthController::class, 'resetPassword'])->name('password.update');

// ===================================
// HALAMAN PILIH PENGGUNA
// ===================================

Route::get('/user', function () {
    return view('user');
});

// ===================================
// HALAMAN ADMIN
// ===================================

Route::prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Kelola Akun
    Route::get('/kelola-akun', [KelolaAkunController::class, 'index'])
        ->name('admin.kelola-akun');

    // Tambah Akun
    Route::post('/kelola-akun', [KelolaAkunController::class, 'store'])
        ->name('admin.kelola-akun.store');

    Route::put('/kelola-akun/{id}', [KelolaAkunController::class, 'update'])
        ->name('admin.kelola-akun.update');

    // Hapus Akun
    Route::delete('/kelola-akun/{id}', [KelolaAkunController::class, 'destroy'])
        ->name('admin.kelola-akun.destroy');

    // Halaman Tambah Akun (tetap dipertahankan)
    Route::get('/tambah-akun', function () {
        return view('admin.tambah-akun');
    });

    // Data Siswa
    Route::get('/data-siswa', [DataSiswaController::class, 'index'])
        ->name('admin.data-siswa');

    // Tambah Siswa
    Route::post('/data-siswa', [DataSiswaController::class, 'store'])
        ->name('admin.data-siswa.store');

    // Edit Siswa
    Route::put('/data-siswa/{id}', [DataSiswaController::class, 'update'])
        ->name('admin.data-siswa.update');

    // Arsipkan Siswa
    Route::patch('/data-siswa/{id}/arsip', [DataSiswaController::class, 'archive'])
        ->name('admin.data-siswa.archive');

    // Reset Poin
    Route::post('/data-siswa/reset-poin', [DataSiswaController::class, 'resetPoin'])
        ->name('admin.data-siswa.reset-poin');

    // Tambah Ruangan
    Route::post('/kelas', [DataSiswaController::class, 'storeRoom'])
        ->name('admin.kelas.store');

    // Hapus Ruangan
    Route::delete('/kelas/{id}', [DataSiswaController::class, 'destroyRoom'])
        ->name('admin.kelas.destroy');

    // Kenaikan Kelas
    Route::get('/kenaikan-kelas', [DataSiswaController::class, 'promotionIndex'])
        ->name('admin.kenaikan-kelas');

    Route::post('/kenaikan-kelas/proses', [DataSiswaController::class, 'processPromotion'])
        ->name('admin.kenaikan-kelas.proses');

    // Poin Prestasi
    Route::get('/poin-prestasi', [AdminPoinPrestasiController::class, 'index'])
        ->name('admin.poin-prestasi');

    // Simpan Catatan Prestasi
    Route::post('/poin-prestasi', [AdminPoinPrestasiController::class, 'store'])
        ->name('admin.poin-prestasi.store');

    // Hapus Catatan Prestasi
    Route::delete('/poin-prestasi/{id}', [AdminPoinPrestasiController::class, 'destroy'])
        ->name('admin.poin-prestasi.destroy');

    Route::post('/poin-prestasi/jenis', [AdminPoinPrestasiController::class, 'storeJenis'])
        ->name('admin.poin-prestasi.jenis.store');

    Route::delete('/poin-prestasi/jenis/{id}', [AdminPoinPrestasiController::class, 'destroyJenis'])
        ->name('admin.poin-prestasi.jenis.destroy');

    // Pelanggaran
    Route::get('/pelanggaran', [PelanggaranController::class, 'index'])
        ->name('admin.pelanggaran');

    Route::post('/pelanggaran', [PelanggaranController::class, 'store'])
        ->name('admin.pelanggaran.store');

    Route::delete('/pelanggaran/{id}', [PelanggaranController::class, 'destroy'])
        ->name('admin.pelanggaran.destroy');

    Route::post('/pelanggaran/jenis', [PelanggaranController::class, 'storeJenis'])
        ->name('admin.pelanggaran.jenis.store');

    Route::delete('/pelanggaran/jenis/{id}', [PelanggaranController::class, 'destroyJenis'])
        ->name('admin.pelanggaran.jenis.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('admin.laporan');

    // Informasi
    Route::get('/informasi', [InformasiController::class, 'index'])
        ->name('admin.informasi');

    // Arsip
    Route::get('/arsip', [ArsipController::class, 'index'])
        ->name('admin.arsip');
});


// ===============================
// ROUTE GURU
// ===============================
Route::prefix('guru')->group(function () {

    // Dashboard
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])
        ->name('guru.dashboard');

    // Data Siswa
    Route::get('/data-siswa', [DataSiswaController::class, 'guruIndex'])
        ->name('guru.data-siswa');

    // Catat Poin Prestasi
    Route::get('/poin-prestasi', [GuruPoinPrestasiController::class, 'index'])
        ->name('guru.poin-prestasi');
    Route::post('/poin-prestasi', [GuruPoinPrestasiController::class, 'store'])
        ->name('guru.poin-prestasi.store');

    // Pelanggaran
    Route::get('/pelanggaran', [PoinPelanggaranController::class, 'index'])
        ->name('guru.pelanggaran');
    Route::post('/pelanggaran', [PoinPelanggaranController::class, 'store'])
        ->name('guru.pelanggaran.store');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('guru.laporan');

    // Informasi
    Route::get('/informasi', [InformasiController::class, 'index'])
        ->name('guru.informasi');

});


// ===================================
// HALAMAN SISWA
// ===================================
Route::prefix('siswa')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
        ->name('siswa.dashboard');
});