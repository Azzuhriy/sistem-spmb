<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';
    
    protected $guarded = [];
    
    protected $casts = [
        'tanggal_pendaftaran' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'kode_prodi', 'kode_prodi');
    }

    public function panitia()
    {
        return $this->belongsTo(PanitiaPendaftaran::class, 'id_panitia', 'id_panitia');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    // Optional: relation to secondary choice if it adheres to strict foreign key
    // public function jurusanPilihan2()
    // {
    //     return $this->belongsTo(Jurusan::class, 'pilihan_jurusan_2', 'kode_prodi');
    // }
}
