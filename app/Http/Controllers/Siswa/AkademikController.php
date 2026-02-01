<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AkademikSiswa;

class AkademikController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $akademik = $siswa->akademik;
        return view('siswa.akademik', compact('akademik'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'nilai_rata_rata' => 'required|numeric|min:0|max:100',
            'prestasi' => 'nullable|string',
        ]);

        AkademikSiswa::updateOrCreate(
            ['nis' => $siswa->nis],
            $request->except('_token')
        );

        return redirect()->back()->with('success', 'Data akademik berhasil disimpan');
    }
}
