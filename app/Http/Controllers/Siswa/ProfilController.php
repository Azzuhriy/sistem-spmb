<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        return view('siswa.profil', compact('user', 'siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn',
            'nik' => 'required|unique:siswa,nik',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
            'alamat' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
            'kode_pos' => 'required',
            'no_hp' => 'required',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle Photo Upload
        if ($request->hasFile('foto_profil')) {
            $path = $request->file('foto_profil')->store('uploads/images', 'public');
            Auth::user()->update(['foto_profil' => $path]);
        }

        Siswa::create([
            'user_id' => Auth::id(),
            'nisn' => $request->nisn,
            'nik' => $request->nik,
            'nama_siswa' => $request->nama_siswa,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'alamat' => $request->alamat,
            'kecamatan' => $request->kecamatan,
            'kabupaten' => $request->kabupaten,
            'provinsi' => $request->provinsi,
            'kode_pos' => $request->kode_pos,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->back()->with('success', 'Data pribadi berhasil disimpan');
    }

    public function update(Request $request)
    {
        $siswa = Auth::user()->siswa;
        
        $request->validate([
            'nisn' => 'required|unique:siswa,nisn,'.$siswa->nis.',nis',
            'nik' => 'required|unique:siswa,nik,'.$siswa->nis.',nis',
            'nama_siswa' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'agama' => 'required',
            'alamat' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
            'kode_pos' => 'required',
            'no_hp' => 'required',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle Photo Upload
        if ($request->hasFile('foto_profil')) {
            // Delete old photo if exists
            if (Auth::user()->foto_profil) {
                // Storage::disk('public')->delete(Auth::user()->foto_profil); // Optional: delete old
            }
            $path = $request->file('foto_profil')->store('uploads/images', 'public');
            Auth::user()->update(['foto_profil' => $path]);
        }
        
        // Also update Auth User Name/Email if provided in request (optional, but requested "edit akun")
        if($request->has('email') && $request->email != Auth::user()->email) {
             $request->validate(['email' => 'required|email|unique:users,email,'.Auth::id()]);
             Auth::user()->update(['email' => $request->email]);
        }
         if($request->has('username') && $request->username != Auth::user()->username) {
             $request->validate(['username' => 'required|unique:users,username,'.Auth::id()]);
             Auth::user()->update(['username' => $request->username]);
        }

        $siswa->update($request->except(['foto_profil', 'email', 'username']));

        return redirect()->back()->with('success', 'Data pribadi berhasil diperbarui');
    }
}
