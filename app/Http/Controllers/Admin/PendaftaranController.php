<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\DokumenSiswa;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'jurusan'])->latest()->get();
        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'jurusan', 'siswa.dokumen', 'siswa.asalSekolah', 'siswa.akademik', 'siswa.orangTua', 'siswa.wali', 'kelas'])->findOrFail($id);
        $classes = \App\Models\Kelas::where('kode_prodi', $pendaftaran->kode_prodi)->get();
        return view('admin.pendaftaran.show', compact('pendaftaran', 'classes'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status_pendaftaran' => 'required|in:diterima,ditolak,menunggu',
            'id_kelas' => 'required_if:status_pendaftaran,diterima|nullable|exists:kelas,id_kelas',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $jurusan = $pendaftaran->jurusan;
        $oldStatus = $pendaftaran->status_pendaftaran;
        $newStatus = $request->status_pendaftaran;

        $pendaftaran = Pendaftaran::findOrFail($id);
        $jurusan = $pendaftaran->jurusan;
        $oldStatus = $pendaftaran->status_pendaftaran;
        $newStatus = $request->status_pendaftaran;

        if ($newStatus == 'diterima' && $request->id_kelas) {
            $kelas = \App\Models\Kelas::findOrFail($request->id_kelas);
            if ($kelas->sisa_kapasitas <= 0 && $pendaftaran->id_kelas != $request->id_kelas) {
                return redirect()->back()->with('error', 'Gagal: Kapasitas kelas ' . $kelas->nama_kelas . ' sudah penuh.');
            }
        }
        
        // Assign panitia who verified
        $panitia = Auth::user()->panitia; 
        
        $pendaftaran->update([
            'status_pendaftaran' => $newStatus,
            'id_panitia' => $panitia ? $panitia->id_panitia : null,
            'id_kelas' => $newStatus == 'diterima' ? $request->id_kelas : null, // Set class only if accepted
        ]);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui');
    }

    public function cetakFormulir($id)
    {
        $pendaftaran = Pendaftaran::with(['siswa', 'jurusan', 'siswa.asalSekolah', 'siswa.akademik', 'siswa.orangTua', 'siswa.wali', 'kelas'])->findOrFail($id);
        $settings = \App\Models\Pengaturan::all()->pluck('value', 'key');
        $panitia = \App\Models\PanitiaPendaftaran::with('user')->get();
        
        return view('admin.pendaftaran.cetak-formulir', compact('pendaftaran', 'settings', 'panitia'));
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        
        $pendaftaran->delete();

        return redirect()->back()->with('success', 'Data pendaftaran berhasil dihapus');
    }
}
