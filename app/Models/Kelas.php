<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    protected $guarded = [];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'kode_prodi', 'kode_prodi');
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'id_kelas', 'id_kelas');
    }

    public function getSiswaTerdaftarCountAttribute()
    {
        return $this->pendaftaran()->where('status_pendaftaran', 'diterima')->count();
    }

    public function getSisaKapasitasAttribute()
    {
        return max(0, $this->kapasitas - $this->siswa_terdaftar_count);
    }
}
