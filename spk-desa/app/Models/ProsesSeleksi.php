<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProsesSeleksi extends Model
{
    use HasFactory;

    protected $table = 'proses_seleksi';

    protected $fillable = [
        'id_warga', 'nilai_total_fuzzy', 'tanggal'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga');
    }

    public function perangkingan()
    {
        return $this->hasOne(Perangkingan::class, 'id_proses_seleksi');
    }
}
