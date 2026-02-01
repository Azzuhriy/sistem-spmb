<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AkademikSiswa extends Model
{
    use HasFactory;

    protected $table = 'akademik_siswa';
    protected $primaryKey = 'id_akademik';
    
    protected $guarded = [];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }
}
