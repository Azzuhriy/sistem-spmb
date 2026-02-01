<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AkunSiswaController extends Controller
{
    public function index()
    {
        // Get all users with role 'siswa'
        $users = User::where('role', 'siswa')->latest()->get();
        return view('admin.user.siswa', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ];

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('uploads/images', 'public');
        }

        $user = User::create($data);

        // Create Siswa Record to ensure account is functional
        \App\Models\Siswa::create([
            'user_id' => $user->id,
            'nisn' => '-', // Added to fix SQL error
            'nik' => '-',  // Added to fix SQL error
            'nama_siswa' => $request->name,
            'jenis_kelamin' => 'L', // Default
            'tempat_lahir' => '-',
            'tanggal_lahir' => now(), 
            'agama' => 'Islam',
            'alamat' => '-',
            'kecamatan' => '-',
            'kabupaten' => '-',
            'provinsi' => '-',
            'kode_pos' => '-',
            'no_hp' => '-',
        ]);

        return redirect()->back()->with('success', 'Akun siswa berhasil dibuat');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('foto_profil')) {
            // Check if old photo exists and delete it (optional, but good practice)
            if ($user->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->foto_profil)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = $request->file('foto_profil')->store('uploads/images', 'public');
        }

        $user->save();

        return redirect()->back()->with('success', 'Akun siswa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Note: deleting user will cascade delete siswa data if configured in DB or Model
        $user->delete();
        
        return redirect()->back()->with('success', 'Akun siswa berhasil dihapus');
    }
}
