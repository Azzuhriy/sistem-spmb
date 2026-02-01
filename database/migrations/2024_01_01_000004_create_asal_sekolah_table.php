<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asal_sekolah', function (Blueprint $table) {
            $table->id('id_asal_sekolah');
            $table->string('nis');
            $table->foreign('nis')->references('nis')->on('siswa')->onDelete('cascade');
            $table->string('nama_sekolah');
            $table->enum('status_sekolah', ['Negeri', 'Swasta']);
            $table->string('npsn')->nullable();
            $table->year('tahun_lulus');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asal_sekolah');
    }
};
