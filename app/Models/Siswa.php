<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($siswa) {
            if (!$siswa->nis) {
                $year = date('y'); // 26
                $lastSiswa = self::where('nis', 'like', $year . '%')
                                 ->orderBy('nis', 'desc')
                                 ->first();
                
                if ($lastSiswa) {
                    $lastNumber = intval(substr($lastSiswa->nis, 2));
                    $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '0001';
                }
                
                $siswa->nis = $year . $newNumber;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asalSekolah()
    {
        return $this->hasOne(AsalSekolah::class, 'nis', 'nis');
    }

    public function akademik()
    {
        return $this->hasOne(AkademikSiswa::class, 'nis', 'nis');
    }

    public function orangTua()
    {
        return $this->hasOne(OrangTua::class, 'nis', 'nis');
    }

    public function wali()
    {
        return $this->hasOne(Wali::class, 'nis', 'nis');
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class, 'nis', 'nis');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenSiswa::class, 'nis', 'nis');
    }
}
