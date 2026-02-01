<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum 'tidak_valid' to 'ditolak'
        DB::statement("ALTER TABLE dokumen_siswa MODIFY COLUMN status_verifikasi ENUM('menunggu', 'valid', 'ditolak', 'tidak_valid') DEFAULT 'menunggu'");
        DB::table('dokumen_siswa')->where('status_verifikasi', 'tidak_valid')->update(['status_verifikasi' => 'ditolak']);
        DB::statement("ALTER TABLE dokumen_siswa MODIFY COLUMN status_verifikasi ENUM('menunggu', 'valid', 'ditolak') DEFAULT 'menunggu'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE dokumen_siswa MODIFY COLUMN status_verifikasi ENUM('menunggu', 'valid', 'tidak_valid') DEFAULT 'menunggu'");
    }
};
