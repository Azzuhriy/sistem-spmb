<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\AsalSekolahController;
use App\Http\Controllers\Siswa\AkademikController;
use App\Http\Controllers\Siswa\OrangTuaController;
use App\Http\Controllers\Siswa\WaliController;
use App\Http\Controllers\Siswa\PendaftaranController;
use App\Http\Controllers\Siswa\DokumenController;

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil', [ProfilController::class, 'store'])->name('profil.store');
    Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');

    // Asal Sekolah
    Route::get('/asal-sekolah', [AsalSekolahController::class, 'index'])->name('asal-sekolah.index');
    Route::post('/asal-sekolah', [AsalSekolahController::class, 'store'])->name('asal-sekolah.store');

    // Akademik
    Route::get('/akademik', [AkademikController::class, 'index'])->name('akademik.index');
    Route::post('/akademik', [AkademikController::class, 'store'])->name('akademik.store');

    // Orang Tua
    Route::get('/orangtua', [OrangTuaController::class, 'index'])->name('orangtua.index');
    Route::post('/orangtua', [OrangTuaController::class, 'store'])->name('orangtua.store');

    // Wali
    Route::get('/wali', [WaliController::class, 'index'])->name('wali.index');
    Route::post('/wali', [WaliController::class, 'store'])->name('wali.store');

    // Dokumen
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');
    Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::put('/dokumen/{id}', [DokumenController::class, 'update'])->name('dokumen.update');
    Route::delete('/dokumen/{id}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');

    // Pendaftaran
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/cetak', [PendaftaranController::class, 'cetak'])->name('pendaftaran.cetak');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
});
