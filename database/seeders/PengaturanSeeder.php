<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'nama_sekolah', 'value' => 'SMK SENOPATI SEDATI', 'type' => 'text'],
            ['key' => 'alamat_sekolah', 'value' => 'Jl. Senopati No. 123, Sedati, Sidoarjo, Jawa Timur', 'type' => 'text'],
            ['key' => 'email_sekolah', 'value' => 'info@smksenopati.sch.id', 'type' => 'text'],
            ['key' => 'telepon_sekolah', 'value' => '(031) 1234567', 'type' => 'text'],
            ['key' => 'website_sekolah', 'value' => 'www.smksenopati.sch.id', 'type' => 'text'],
            ['key' => 'maps_link', 'value' => 'https://maps.app.goo.gl/3fXvF9Y9G6D7X7V87', 'type' => 'text'],
            ['key' => 'logo_sekolah', 'value' => '', 'type' => 'image'],
        ];

        foreach ($settings as $setting) {
            Pengaturan::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
