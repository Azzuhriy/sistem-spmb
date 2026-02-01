<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusan';
    protected $primaryKey = 'kode_prodi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['kode_prodi', 'nama_prodi', 'kuota', 'kapasitas_per_kelas'];

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'kode_prodi', 'kode_prodi');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'kode_prodi', 'kode_prodi');
    }

    public function getTerisiCountAttribute()
    {
        // Counts all students registered to this major WHO ARE NOT rejected
        return $this->pendaftaran()->where('status_pendaftaran', '!=', 'ditolak')->count();
    }

    public function getSisaKuotaAttribute()
    {
        return max(0, $this->kuota - $this->terisi_count);
    }
}
