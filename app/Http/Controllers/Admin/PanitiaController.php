<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PanitiaPendaftaran;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PanitiaController extends Controller
{
    public function index()
    {
        $panitia = PanitiaPendaftaran::with('user')->get();
        return view('admin.panitia.index', compact('panitia'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_panitia' => 'required',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        $userData = [
            'name' => $request->nama_panitia,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ];

        if ($request->hasFile('foto_profil')) {
            $userData['foto_profil'] = $request->file('foto_profil')->store('uploads/images', 'public');
        }

        // Create User
        $user = User::create($userData);

        // Create Panitia
        PanitiaPendaftaran::create([
            'user_id' => $user->id,
            'nama_panitia' => $request->nama_panitia,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Panitia berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $panitia = PanitiaPendaftaran::findOrFail($id);
        $user = $panitia->user;

        $rules = [
            'nama_panitia' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto_profil' => 'nullable|image|max:2048',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'confirmed|min:6';
        }

        $request->validate($rules);

        $userUpdateData = [
            'name' => $request->nama_panitia,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
           $userUpdateData['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->foto_profil)) {
                 \Illuminate\Support\Facades\Storage::disk('public')->delete($user->foto_profil);
            }
            $userUpdateData['foto_profil'] = $request->file('foto_profil')->store('uploads/images', 'public');
        }

        $user->update($userUpdateData);

        $panitia->update([
            'nama_panitia' => $request->nama_panitia,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Data panitia berhasil diperbarui');
    }

    public function destroy($id)
    {
        $panitia = PanitiaPendaftaran::findOrFail($id);
        $panitia->user()->delete(); // Cascade
        return redirect()->back()->with('success', 'Panitia berhasil dihapus');
    }
}
