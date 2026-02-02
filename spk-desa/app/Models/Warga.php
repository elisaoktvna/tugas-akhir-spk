<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warga extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik', 'nama', 'alamat', 'rt', 'rw',
        'c1_pendapatan', 'c2_tanggungan', 'c3_status_rumah',
        'c4_aset', 'c5_pekerjaan', 'c6_usia',
        'file_dokumen', 'status_verifikasi', 'catatan',
        'verified_by', 'skor_akhir'
    ];

    /**
     * Relasi untuk mengetahui siapa Verifikatornya
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

}
