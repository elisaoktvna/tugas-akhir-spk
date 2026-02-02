<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perangkingan extends Model
{
    use HasFactory;

    protected $table = 'perangkingan';

    protected $fillable = [
        'id_proses_seleksi', 'id_warga', 'nilai_warga', 'status'
    ];

    public function prosesSeleksi()
    {
        return $this->belongsTo(ProsesSeleksi::class, 'id_proses_seleksi');
    }

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga');
    }
}
