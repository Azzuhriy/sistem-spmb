<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('admin.jurusan.index', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_prodi' => 'required|unique:jurusan,kode_prodi',
            'nama_prodi' => 'required',
            'kuota' => 'required|integer',
            'kapasitas_per_kelas' => 'required|integer',
        ]);

        Jurusan::create($request->all());

        return redirect()->back()->with('success', 'Jurusan berhasil ditambahkan');
    }

    public function update(Request $request, $kode_prodi)
    {
        $request->validate([
            'nama_prodi' => 'required',
            'kuota' => 'required|integer',
            'kapasitas_per_kelas' => 'required|integer',
        ]);

        $jurusan = Jurusan::findOrFail($kode_prodi);
        $jurusan->update($request->all());

        return redirect()->back()->with('success', 'Jurusan berhasil diperbarui');
    }

    public function destroy($kode_prodi)
    {
        Jurusan::findOrFail($kode_prodi)->delete();
        return redirect()->back()->with('success', 'Jurusan berhasil dihapus');
    }

    // Class Management
    public function storeKelas(Request $request, $kode_prodi)
    {
        $jurusan = Jurusan::findOrFail($kode_prodi);
        
        $request->validate([
            'nama_kelas' => 'required',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $currentTotalKapasitas = $jurusan->kelas->sum('kapasitas');
        if (($currentTotalKapasitas + $request->kapasitas) > $jurusan->kuota) {
            return redirect()->back()->with('error', 'Gagal: Total kapasitas kelas (' . ($currentTotalKapasitas + $request->kapasitas) . ') melebihi kuota jurusan (' . $jurusan->kuota . ').');
        }

        \App\Models\Kelas::create([
            'kode_prodi' => $kode_prodi,
            'nama_kelas' => $request->nama_kelas,
            'kapasitas' => $request->kapasitas,
        ]);

        return redirect()->back()->with('success', 'Kelas berhasil ditambahkan');
    }

    public function updateKelas(Request $request, $id_kelas)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $kelas = \App\Models\Kelas::findOrFail($id_kelas);
        $jurusan = $kelas->jurusan;
        
        $otherClassesKapasitas = $jurusan->kelas->where('id_kelas', '!=', $id_kelas)->sum('kapasitas');
        if (($otherClassesKapasitas + $request->kapasitas) > $jurusan->kuota) {
            return redirect()->back()->with('error', 'Gagal: Total kapasitas kelas (' . ($otherClassesKapasitas + $request->kapasitas) . ') melebihi kuota jurusan (' . $jurusan->kuota . ').');
        }

        $kelas->update($request->all());

        return redirect()->back()->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroyKelas($id_kelas)
    {
        \App\Models\Kelas::findOrFail($id_kelas)->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus');
    }
}
