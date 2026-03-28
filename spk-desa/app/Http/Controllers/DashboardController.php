<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Warga;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        return view('admin.dashboard', $this->getDashboardData());
    }

    public function verifikatorDashboard()
    {
        return view('verifikator.dashboard', $this->getDashboardData());
    }

    // Fungsi private agar tidak perlu menulis kode yang sama dua kali
    private function getDashboardData()
    {
        $bobot = Kriteria::pluck('bobot', 'kode')->toArray();
        $wargas = Warga::all();

        // Hitung Kelayakan untuk Grafik
        $layak = 0;
        $tidakLayak = 0;
        $threshold = 0.65;

        foreach ($wargas as $w) {
            if ($w->status_verifikasi == 'setuju' && array_sum($bobot) > 0) {
                // Gunakan logika scoring yang sama dengan RankingController
                $score = $this->calculateScore($w, $bobot);
                $score >= $threshold ? $layak++ : $tidakLayak++;
            }
        }

        return [
            'user' => Auth::user(),
            'countUser' => User::count(),
            'countWarga' => Warga::count(),
            'countVerif' => Warga::where('status_verifikasi', 'setuju')->count(),
            'countPending' => Warga::where('status_verifikasi', 'pending')->count(),
            'countTolak' => Warga::where('status_verifikasi', 'tolak')->count(),
            'countRanking' => Warga::where('status_verifikasi', 'setuju')->count(),
            'chartLayak' => $layak,
            'chartTidakLayak' => $tidakLayak
        ];
    }

    private function calculateScore($w, $bobot) {
        // Logika scoring sederhana (harus sama dengan di RankingController)
        $s1 = $w->c1_pendapatan <= 500000 ? 5 : ($w->c1_pendapatan <= 1000000 ? 4 : 1);
        $s2 = $w->c2_tanggungan >= 5 ? 5 : ($w->c2_tanggungan >= 3 ? 3 : 1);
        $s3 = $w->c3_status_rumah == 'Menumpang' ? 5 : ($w->c3_status_rumah == 'Sewa/Kontrak' ? 3 : 1);
        $s4 = $w->c4_aset == 'Tidak Memiliki Aset' ? 5 : 2;
        $s5 = $w->c5_pekerjaan == 'Tidak Bekerja' ? 5 : 3;
        $s6 = $w->c6_usia >= 60 ? 5 : 3;

        return (($s1 * $bobot['C1']) + ($s2 * $bobot['C2']) + ($s3 * $bobot['C3']) +
                ($s4 * $bobot['C4']) + ($s5 * $bobot['C5']) + ($s6 * $bobot['C6'])) / 5;
    }
}
