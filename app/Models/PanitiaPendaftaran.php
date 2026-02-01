<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PanitiaPendaftaran extends Model
{
    use HasFactory;

    protected $table = 'panitia_pendaftaran';
    protected $primaryKey = 'id_panitia';
    
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
