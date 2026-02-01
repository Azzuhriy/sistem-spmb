<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalJurusan = Jurusan::count();
        $totalPendaftar = Pendaftaran::count();
        $totalDiterima = Pendaftaran::where('status_pendaftaran', 'diterima')->count();

        // Data for Chart
        $grafikJurusan = Jurusan::withCount('pendaftaran')->get();
        $chartLabels = $grafikJurusan->pluck('nama_prodi'); // Fixed column name
        $chartData = $grafikJurusan->pluck('pendaftaran_count');

        return view('admin.dashboard', compact(
            'totalSiswa', 'totalJurusan', 'totalPendaftar', 'totalDiterima',
            'chartLabels', 'chartData'
        ));
    }
}
