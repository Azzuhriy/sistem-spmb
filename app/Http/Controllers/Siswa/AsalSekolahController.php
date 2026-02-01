<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AsalSekolah;

class AsalSekolahController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');
        
        $asalSekolah = $siswa->asalSekolah;
        return view('siswa.asal-sekolah', compact('asalSekolah'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'status_sekolah' => 'required|in:Negeri,Swasta',
            'tahun_lulus' => 'required|integer|digits:4|min:1950|max:' . (date('Y') + 1),
            'npsn' => 'nullable|string|max:20',
        ]);

        AsalSekolah::updateOrCreate(
            ['nis' => $siswa->nis],
            $request->except('_token')
        );

        return redirect()->back()->with('success', 'Data asal sekolah berhasil disimpan');
    }
}
