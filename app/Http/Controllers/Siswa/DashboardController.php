<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        
        $pendaftaran = null;
        $progress = 0;

        if ($siswa) {
            // Load relations to check completeness
            $siswa->load(['orangTua', 'wali', 'asalSekolah', 'akademik', 'dokumen']);

            // Calculate Progress
            // 1. Data Diri (Always true if $siswa exists) -> 20%
            $progress += 20;

            // 2. Data Orang Tua -> 20%
            if ($siswa->orangTua) $progress += 20;

            // 3. Asal Sekolah -> 20%
            if ($siswa->asalSekolah) $progress += 20;
            
            // 4. Dokumen (At least 3 core docs: Foto, KK, Ijazah/SKL) -> 20%
            // Simple check: if > 0 docs
            if ($siswa->dokumen->count() >= 3) $progress += 20; 

            // 5. Pendaftaran -> 20%
            $pendaftaran = Pendaftaran::with('jurusan')->where('nis', $siswa->nis)->latest()->first();
            if ($pendaftaran) $progress += 20;
        }

        return view('siswa.dashboard', compact('siswa', 'pendaftaran', 'progress'));
    }
}
