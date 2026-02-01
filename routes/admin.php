<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\PanitiaController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\DokumenController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil Admin
    Route::get('/profil', [App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('profil.index');
    Route::post('/profil', [App\Http\Controllers\Admin\ProfilController::class, 'update'])->name('profil.update');

    // Akun Siswa Management
    Route::resource('akun-siswa', \App\Http\Controllers\Admin\AkunSiswaController::class)->except(['show', 'create', 'edit']);

    // Siswa
    Route::get('/siswa/export/pdf', [SiswaController::class, 'exportPdf'])->name('siswa.export.pdf');
    Route::get('/siswa/export/excel', [SiswaController::class, 'exportExcel'])->name('siswa.export.excel');
    Route::get('/siswa/{nis}/detail', [SiswaController::class, 'getDetail'])->name('siswa.detail');
    Route::post('/siswa/{nis}/verifikasi', [SiswaController::class, 'verifikasi'])->name('siswa.verifikasi');
    
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{nis}', [SiswaController::class, 'show'])->name('siswa.show'); // Keep for fallback if needed
    Route::put('/siswa/{nis}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{nis}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // Jurusan
    Route::resource('jurusan', JurusanController::class)->except(['create', 'edit', 'show']);
    Route::post('/jurusan/{kode_prodi}/kelas', [JurusanController::class, 'storeKelas'])->name('jurusan.store-kelas');
    Route::put('/kelas/{id_kelas}', [JurusanController::class, 'updateKelas'])->name('kelas.update-kelas');
    Route::delete('/kelas/{id_kelas}', [JurusanController::class, 'destroyKelas'])->name('kelas.destroy-kelas');

    // Panitia
    Route::resource('panitia', PanitiaController::class)->except(['create', 'edit', 'show']);

    // Pendaftaran
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::get('/pendaftaran/{id}/cetak', [PendaftaranController::class, 'cetakFormulir'])->name('pendaftaran.cetak-formulir');
    Route::post('/pendaftaran/{id}/verify', [PendaftaranController::class, 'verify'])->name('pendaftaran.verify');

    // Dokumen (Verify only via Pendaftaran Detail)
    Route::post('/dokumen/{id}/verify', [DokumenController::class, 'verify'])->name('dokumen.verify');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    Route::post('/pengaturan/delete-brosur', [PengaturanController::class, 'deleteBrosur'])->name('pengaturan.delete-brosur');
});
