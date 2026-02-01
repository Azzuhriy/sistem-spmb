<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OrangTua;

class OrangTuaController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $orangTua = $siswa->orangTua;
        return view('siswa.orangtua', compact('orangTua'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'nama_ayah' => 'required',
            'nik_ayah' => 'required',
            'pekerjaan_ayah' => 'required',
            'pendidikan_ayah' => 'required',
            'no_hp_ayah' => 'required',
            'nama_ibu' => 'required',
            'nik_ibu' => 'required',
            'pekerjaan_ibu' => 'required',
            'pendidikan_ibu' => 'required',
            'no_hp_ibu' => 'required',
        ]);

        OrangTua::updateOrCreate(
            ['nis' => $siswa->nis],
            $request->except('_token')
        );

        return redirect()->back()->with('success', 'Data orang tua berhasil disimpan');
    }
}
