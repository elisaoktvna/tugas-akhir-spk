<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiDokumen extends Model
{
    use HasFactory;

    protected $table = 'verifikasidokumen';

    protected $fillable = [
        'id_warga', 'dokumen', 'catatan', 'id_verifikator', 'tanggal'
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'id_verifikator');
    }
}
