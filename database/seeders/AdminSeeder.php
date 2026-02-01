<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\PanitiaPendaftaran;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin exists
        if (!User::where('email', 'admin@gmail.com')->exists()) {
            $user = User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);

            PanitiaPendaftaran::create([
                'user_id' => $user->id,
                'nama_panitia' => 'Administrator Utama',
                'jenis_kelamin' => 'L',
                'alamat' => 'Kantor Sekolah',
            ]);

            $this->command->info('Admin created: admin@gmail.com / password');
        }
    }
}
