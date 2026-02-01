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
        \DB::table('pengaturan')->insert([
            'key' => 'maps_link',
            'value' => 'https://maps.app.goo.gl/3fXvF9Y9G6D7X7V87', // Sample link
            'type' => 'text',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \DB::table('pengaturan')->where('key', 'maps_link')->delete();
    }
};
