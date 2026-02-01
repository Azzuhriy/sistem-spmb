<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = \App\Models\Pendaftaran::with('siswa', 'jurusan')->latest()->get();
        
        $stats = [
            'total' => $laporan->count(),
            'diterima' => $laporan->where('status_pendaftaran', 'diterima')->count(),
            'ditolak' => $laporan->where('status_pendaftaran', 'ditolak')->count(),
            'menunggu' => $laporan->where('status_pendaftaran', 'menunggu')->count(),
        ];

        return view('admin.laporan.index', compact('laporan', 'stats'));
    }

    public function cetak()
    {
        $laporan = Pendaftaran::with(['siswa', 'jurusan'])->get();
        $settings = \App\Models\Pengaturan::all()->pluck('value', 'key');
        $panitia = \App\Models\PanitiaPendaftaran::with('user')->get();
        
        return view('admin.laporan.cetak', compact('laporan', 'settings', 'panitia'));
    }
}
