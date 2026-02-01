<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('user', 'pendaftaran')->latest()->get();
        return view('admin.siswa.index', compact('siswa'));
    }

    public function getDetail($nis)
    {
        $siswa = Siswa::with(['user', 'asalSekolah', 'akademik', 'orangTua', 'wali', 'dokumen', 'pendaftaran.jurusan'])->findOrFail($nis);
        return response()->json($siswa);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nisn' => 'required|string|max:20|unique:siswa',
            'nik' => 'required|string|max:20|unique:siswa',
            'foto_profil' => 'nullable|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_profil')) {
             $file = $request->file('foto_profil');
             if ($file->isValid()) {
                 $fotoPath = $file->store('uploads/images', 'public');
             }
        }

        $user = \App\Models\User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'siswa',
            'foto_profil' => $fotoPath,
        ]);

        Siswa::create([
            'user_id' => $user->id,
            'nisn' => $request->nisn,
            'nik' => $request->nik,
            'nama_siswa' => $request->name,
            // Defaults
            'jenis_kelamin' => 'L', // Default, editable later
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

    public function update(Request $request, $nis)
    {
        $siswa = Siswa::findOrFail($nis);

        $request->validate([
            'nama_siswa' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nisn' => 'required|string|unique:siswa,nisn,'.$nis.',nis',
            'nik' => 'required|string|unique:siswa,nik,'.$nis.',nis',
            'foto_profil' => 'nullable|mimes:jpeg,png,jpg|max:2048',
            'tahun_lulus' => 'nullable|numeric|digits:4',
            // Validate Documents
            'foto_formal' => 'nullable|mimes:jpeg,png,jpg|max:2048',
            'kk' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'akta' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'ijazah_sd' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'ijazah_smp' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'raport' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'sertifikat' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'dokumen_lainnya' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'status_pendaftaran' => 'nullable|in:diterima,ditolak,menunggu_verifikasi',
            // Orang Tua/Wali validation
            'nama_ayah' => 'nullable|string|max:255',
            'nik_ayah' => 'nullable|string|max:20',
            'pekerjaan_ayah' => 'nullable|string|max:255',
            'pendidikan_ayah' => 'nullable|string|max:255',
            'pendapatan_ayah' => 'nullable|string|max:255',
            'no_hp_ayah' => 'nullable|string|max:20',
            'nama_ibu' => 'nullable|string|max:255',
            'nik_ibu' => 'nullable|string|max:20',
            'pekerjaan_ibu' => 'nullable|string|max:255',
            'pendidikan_ibu' => 'nullable|string|max:255',
            'pendapatan_ibu' => 'nullable|string|max:255',
            'no_hp_ibu' => 'nullable|string|max:20',
            'nama_wali' => 'nullable|string|max:255',
            'nik_wali' => 'nullable|string|max:20',
            'pekerjaan_wali' => 'nullable|string|max:255',
            'no_hp_wali' => 'nullable|string|max:20',
            'alamat_wali' => 'nullable|string|max:255',
            'provinsi' => 'nullable|string|max:255',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
        ]);
        
        // Handle Photo Profile (User Account) - Optional if they want to sync
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            if ($file->isValid()) {
                if ($siswa->user->foto_profil) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($siswa->user->foto_profil);
                }
                $path = $file->store('uploads/images', 'public');
                $siswa->user->update(['foto_profil' => $path]);
            }
        }
        
        // Update Table Siswa
        $siswa->update($request->only([
            'nama_siswa', 'nisn', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'no_hp',
            'provinsi', 'kabupaten', 'kecamatan', 'kode_pos'
        ]));

        // Update User Name/Email
        $siswa->user->update([
            'name' => $request->nama_siswa,
            'email' => $request->email
        ]);
        
        // Update Relations (Asal Sekolah)
        if($request->filled('nama_sekolah')) {
            $siswa->asalSekolah()->updateOrCreate(
                ['nis' => $siswa->nis],
                $request->only(['nama_sekolah', 'npsn', 'status_sekolah', 'tahun_lulus'])
            );
        }

         // Update Relations (Orang Tua)
        if($request->filled('nama_ayah') || $request->filled('nama_ibu')) {
            $siswa->orangTua()->updateOrCreate(
                ['nis' => $siswa->nis],
                $request->only([
                    'nama_ayah', 'nik_ayah', 'pekerjaan_ayah', 'pendidikan_ayah', 'pendapatan_ayah', 'no_hp_ayah',
                    'nama_ibu', 'nik_ibu', 'pekerjaan_ibu', 'pendidikan_ibu', 'pendapatan_ibu', 'no_hp_ibu'
                ])
            );
        }

        // Update Relations (Wali)
        if($request->filled('nama_wali')) {
            $siswa->wali()->updateOrCreate(
                ['nis' => $siswa->nis],
                $request->only(['nama_wali', 'nik_wali', 'pekerjaan_wali', 'no_hp_wali', 'alamat_wali'])
            );
        }

        // Update Status Pendaftaran if provided
        if($request->filled('status_pendaftaran')) {
            $pendaftaran = $siswa->pendaftaran->last();
            if($pendaftaran) {
                $pendaftaran->update(['status_pendaftaran' => $request->status_pendaftaran]);
            }
        }

        // Update Dokumen
        $dokumenTypes = [
            'foto_formal' => 'Foto Formal',
            'kk' => 'Kartu Keluarga',
            'akta' => 'Akta Kelahiran',
            'ijazah_sd' => 'Ijazah SD',
            'ijazah_smp' => 'Ijazah SMP',
            'raport' => 'Raport Terakhir',
            'sertifikat' => 'Sertifikat Prestasi',
            'dokumen_lainnya' => 'Dokumen Lainnya',
        ];

        foreach ($dokumenTypes as $inputName => $jenisDokumen) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                if ($file->isValid()) {
                    $path = $file->store('uploads/documents', 'public');
                    
                    // Update or Create Dokumen Record
                    \App\Models\DokumenSiswa::updateOrCreate(
                        [
                            'nis' => $siswa->nis,
                            'jenis_dokumen' => $jenisDokumen
                        ],
                        [
                            'nama_file' => $file->getClientOriginalName(),
                            'path_file' => $path,
                            'status_verifikasi' => 'menunggu', // Reset status on update
                            'nama_dokumen' => $inputName === 'dokumen_lainnya' ? $request->nama_dokumen_lainnya : null
                        ]
                    );
                }
            } elseif ($inputName === 'dokumen_lainnya' && $request->filled('nama_dokumen_lainnya')) {
                 // Check if existing dokumen lainnya needs name update (without file change)
                 $existingDoc = \App\Models\DokumenSiswa::where('nis', $siswa->nis)->where('jenis_dokumen', 'Dokumen Lainnya')->first();
                 if ($existingDoc) {
                     $existingDoc->update(['nama_dokumen' => $request->nama_dokumen_lainnya]);
                 }
            }
        }

        return redirect()->back()->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy($nis)
    {
        $siswa = Siswa::findOrFail($nis);
        $siswa->user()->delete(); // Cascade deletes siswa
        return redirect()->back()->with('success', 'Data siswa berhasil dihapus');
    }

    public function verifikasi(Request $request, $nis)
    {
        $siswa = Siswa::findOrFail($nis);
        $pendaftaran = $siswa->pendaftaran->last();
        
        if($pendaftaran) {
            $pendaftaran->update(['status_pendaftaran' => $request->status]);
            return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui');
        }

        return redirect()->back()->with('error', 'Siswa belum mendaftar');
    }

    public function exportPdf()
    {
        $siswa = Siswa::with('user', 'pendaftaran')->get();
        $pdf = \PDF::loadView('admin.siswa.pdf', compact('siswa'));
        return $pdf->download('data-siswa-ppdb.pdf');
    }

    public function exportExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\SiswaExport, 'data-siswa-ppdb.xlsx');
    }
}
