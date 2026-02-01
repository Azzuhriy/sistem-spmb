<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wali;

class WaliController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $wali = $siswa->wali;
        return view('siswa.wali', compact('wali'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'nama_wali' => 'nullable',
            'nik_wali' => 'nullable',
            'pekerjaan_wali' => 'nullable',
            'no_hp_wali' => 'nullable',
        ]);

        Wali::updateOrCreate(
            ['nis' => $siswa->nis],
            $request->except('_token')
        );

        return redirect()->back()->with('success', 'Data wali berhasil disimpan');
    }
}
