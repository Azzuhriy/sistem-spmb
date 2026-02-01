<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DokumenSiswa;

class DokumenController extends Controller
{


    public function verify(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:valid,ditolak',
            'keterangan' => 'nullable|string',
        ]);

        $dokumen = DokumenSiswa::findOrFail($id);
        $dokumen->update([
            'status_verifikasi' => $request->status_verifikasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diverifikasi');
    }
}
