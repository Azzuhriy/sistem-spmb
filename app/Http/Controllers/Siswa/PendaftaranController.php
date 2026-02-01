<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pendaftaran;
use App\Models\Jurusan;

class PendaftaranController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $pendaftaran = Pendaftaran::where('nis', $siswa->nis)->first();
        $jurusan = Jurusan::all();

        return view('siswa.pendaftaran', compact('pendaftaran', 'jurusan'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'kode_prodi' => 'required|exists:jurusan,kode_prodi',
            'jalur_pendaftaran' => 'required',
        ]);

        // Check documents completeness (basic check)
        $docCount = $siswa->dokumen()->where('status_verifikasi', 'valid')->count();
        // if ($docCount < 1) return back()->with('error', 'Upload dokumen terlebih dahulu');

        // Check Quota
        $jurusan = Jurusan::where('kode_prodi', $request->kode_prodi)->firstOrFail();
        if ($jurusan->sisa_kuota <= 0) {
            return redirect()->back()->with('error', 'Mohon maaf, kuota untuk jurusan ' . $jurusan->nama_prodi . ' sudah penuh. Silakan pilih jurusan lain.');
        }

        Pendaftaran::create([
            'nis' => $siswa->nis,
            'kode_prodi' => $request->kode_prodi,
            'pilihan_jurusan_2' => $request->pilihan_jurusan_2,
            'jalur_pendaftaran' => $request->jalur_pendaftaran,
            'tanggal_pendaftaran' => now(),
            'status_pendaftaran' => 'menunggu',
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran berhasil dikirim. Menunggu verifikasi.');
    }

    public function cetak()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $pendaftaran = Pendaftaran::with(['siswa', 'jurusan', 'siswa.asalSekolah', 'siswa.akademik', 'siswa.orangTua', 'siswa.wali', 'kelas'])->where('nis', $siswa->nis)->first();
        if (!$pendaftaran) return redirect()->route('siswa.pendaftaran.index')->with('error', 'Anda belum mendaftar');

        $settings = \App\Models\Pengaturan::all()->pluck('value', 'key');
        $panitia = \App\Models\PanitiaPendaftaran::with('user')->get();

        return view('admin.pendaftaran.cetak-formulir', compact('pendaftaran', 'settings', 'panitia'));
    }
}
