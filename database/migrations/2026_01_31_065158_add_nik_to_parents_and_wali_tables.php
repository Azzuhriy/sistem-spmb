<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orang_tua', function (Blueprint $table) {
            $table->string('nik_ayah')->nullable()->after('nama_ayah');
            $table->string('nik_ibu')->nullable()->after('nama_ibu');
        });

        if (Schema::hasTable('wali')) {
            Schema::table('wali', function (Blueprint $table) {
                $table->string('nik_wali')->nullable()->after('nama_wali');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orang_tua', function (Blueprint $table) {
            $table->dropColumn(['nik_ayah', 'nik_ibu']);
        });

        if (Schema::hasTable('wali')) {
            Schema::table('wali', function (Blueprint $table) {
                $table->dropColumn(['nik_wali']);
            });
        }
    }
};
