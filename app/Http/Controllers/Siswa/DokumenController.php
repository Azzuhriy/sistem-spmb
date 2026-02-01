<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DokumenSiswa;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function index()
    {
        $siswa = Auth::user()->siswa;
        if (!$siswa) return redirect()->route('siswa.profil')->with('error', 'Isi data pribadi terlebih dahulu');

        $dokumen = $siswa->dokumen;
        return view('siswa.dokumen', compact('dokumen'));
    }

    public function store(Request $request)
    {
        $siswa = Auth::user()->siswa;
        $request->validate([
            'jenis_dokumen' => 'required',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'nama_dokumen' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads/documents', 'public');

        DokumenSiswa::create([
            'nis' => $siswa->nis,
            'jenis_dokumen' => $request->jenis_dokumen,
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $path,
            'status_verifikasi' => 'menunggu',
            'nama_dokumen' => $request->jenis_dokumen == 'Dokumen Lainnya' ? $request->nama_dokumen : null,
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diupload');
    }

    public function update(Request $request, $id)
    {
        $dokumen = DokumenSiswa::findOrFail($id);
        
        // Ensure belongs to current siswa
        if ($dokumen->nis !== Auth::user()->siswa->nis) abort(403);

        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Delete old file
        if (Storage::disk('public')->exists($dokumen->path_file)) {
            Storage::disk('public')->delete($dokumen->path_file);
        }

        $file = $request->file('file');
        $path = $file->store('uploads/documents', 'public');

        $dokumen->update([
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $path,
            'status_verifikasi' => 'menunggu', // Reset status validation
            'keterangan' => null, // Clear rejection reason if any
            'nama_dokumen' => $dokumen->jenis_dokumen == 'Dokumen Lainnya' ? $request->nama_dokumen : $dokumen->nama_dokumen
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diperbarui');
    }

    public function destroy($id)
    {
        $dokumen = DokumenSiswa::findOrFail($id);
        
        // Ensure belongs to current siswa
        if ($dokumen->nis !== Auth::user()->siswa->nis) abort(403);
        
        Storage::disk('public')->delete($dokumen->path_file);
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus');
    }
}
