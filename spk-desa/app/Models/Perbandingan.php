<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perbandingan extends Model
{
    use HasFactory;
    protected $fillable = ['pakar_ke','kriteria_kiri', 'kriteria_kanan', 'nilai_skala'];
}
