<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;

     protected $table = 'warga';

    protected $fillable = [
        'nama_warga',
        'nik',
        'alamat',
        'pendapatan',
        'jumlah_tanggungan',
        'status_tempat_tinggal',
        'kepemilikan_aset',
        'pekerjaan',
        'usia_kepala_keluarga',
        'dokumen',
        'status_verifikasi'
    ];

    public function verifikasiDokumen()
    {
        return $this->hasMany(VerifikasiDokumen::class, 'id_warga');
    }

    public function prosesSeleksi()
    {
        return $this->hasOne(ProsesSeleksi::class, 'id_warga');
    }

    public function perangkingan()
    {
        return $this->hasOne(Perangkingan::class, 'id_warga');
    }
}
