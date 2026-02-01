<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id('id_pendaftaran');
            
            $table->string('nis');
            $table->foreign('nis')->references('nis')->on('siswa')->onDelete('cascade');
            
            $table->string('kode_prodi');
            $table->foreign('kode_prodi')->references('kode_prodi')->on('jurusan');

            $table->string('pilihan_jurusan_2')->nullable();
            // It might be better to reference jurusan table again if we want consistency, but string is okay for now if not strictly enforced DB-side or enforced by application logic.
            // Let's enforce it for better integrity if possible, but nullable.
            // $table->foreign('pilihan_jurusan_2')->references('kode_prodi')->on('jurusan'); // Optional enforcement
            
            $table->enum('jalur_pendaftaran', ['Zonasi', 'Prestasi', 'Afirmasi', 'Perpindahan Orang Tua']);
            $table->date('tanggal_pendaftaran');
            $table->enum('status_pendaftaran', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            
            $table->unsignedBigInteger('id_panitia')->nullable(); // Panitia assigns this later
            $table->foreign('id_panitia')->references('id_panitia')->on('panitia_pendaftaran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
