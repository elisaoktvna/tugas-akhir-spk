<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Perbandingan;
// Jangan lupa import model Pengaturan jika kamu menggunakan tabel pengaturans
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PerbandinganController extends Controller
{
    public function index()
    {
        // Pastikan nama view sesuai dengan folder kamu (perhitungan atau perbandingan)
        return view('perhitungan.index');
    }

    public function hitung(Request $request)
    {
        // ==========================================
        // 1. SISTEM KEAMANAN: VERIFIKASI PIN
        // ==========================================
        // Mengambil PIN dari database (Tabel pengaturans).
        // Jika tabel belum ada/kosong, PIN default-nya adalah '123456'
        $pengaturan = Pengaturan::where('nama_pengaturan', 'pin_pakar')->first();
        $pinSistem = $pengaturan ? $pengaturan->nilai_pengaturan : '123456';

        // Cek apakah PIN yang diketik di form sama dengan PIN di sistem
        if ($request->input('pin_rahasia') !== $pinSistem) {
            return redirect()->back()->with('error', 'Akses Ditolak! PIN Keamanan yang dimasukkan salah.');
        }

        // ==========================================
        // 2. PROSES SIMPAN DATA JIKA PIN BENAR
        // ==========================================
        $pakarKe = $request->input('pakar_ke');

        $pairs = [
            'p1' => ['C1', 'C2'], 'p2' => ['C1', 'C3'], 'p3' => ['C1', 'C4'], 'p4' => ['C1', 'C5'], 'p5' => ['C1', 'C6'],
            'p6' => ['C2', 'C3'], 'p7' => ['C2', 'C4'], 'p8' => ['C2', 'C5'], 'p9' => ['C2', 'C6'],
            'p10' => ['C3', 'C4'], 'p11' => ['C3', 'C5'], 'p12' => ['C3', 'C6'],
            'p13' => ['C4', 'C5'], 'p14' => ['C4', 'C6'],
            'p15' => ['C5', 'C6'],
        ];

        foreach ($pairs as $inputName => $kodes) {
            $nilai = $request->input($inputName);
            Perbandingan::updateOrCreate(
                ['pakar_ke' => $pakarKe, 'kriteria_kiri' => $kodes[0], 'kriteria_kanan' => $kodes[1]],
                ['nilai_skala' => $nilai]
            );
        }

        // Jalankan perhitungan bobot konsensus
        $this->updateWeights();

        return redirect()->back()->with('success', "Data Pakar $pakarKe berhasil disimpan. Bobot konsensus telah diperbarui!");
    }

    /**
     * Fungsi Baru: Menghapus Data Pakar Tertentu
     */
    public function hapusPakar(Request $request)
    {
        $pakarDihapus = $request->input('pakar_dihapus');

        // Proteksi Tambahan: Cegah penghapusan Pakar 1 agar sistem tidak kosong total
        if ($pakarDihapus == 1) {
            return redirect()->back()->with('error', 'Aksi Ditolak! Pakar 1 adalah pakar utama dan tidak dapat dihapus.');
        }

        // Hapus data dari database
        Perbandingan::where('pakar_ke', $pakarDihapus)->delete();

        // Hitung ulang bobot konsensus tanpa pakar yang baru saja dihapus
        $this->updateWeights();

        return redirect()->back()->with('success', "Data Pakar $pakarDihapus berhasil dihapus! Bobot konsensus telah dihitung ulang secara otomatis.");
    }

    /**
     * Fungsi Privat untuk Menghitung Bobot Konsensus dari seluruh data yang ada
     */
    private function updateWeights()
    {
        $kodes = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
        $matrixConsensus = [];
        $allData = Perbandingan::all();

        // Jika data benar-benar kosong, hentikan proses (mencegah error bagi nol)
        if ($allData->isEmpty()) {
            Kriteria::query()->update(['bobot' => 0]);
            return;
        }

        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                if ($i == $j) {
                    $matrixConsensus[$i][$j] = [1.0, 1.0, 1.0];
                    continue;
                }

                $scores = $allData->where('kriteria_kiri', $i)->where('kriteria_kanan', $j)->pluck('nilai_skala')->toArray();

                if (count($scores) > 0) {
                    $geoMeanValue = pow(array_product($scores), 1/count($scores));
                    $matrixConsensus[$i][$j] = $this->mapToTfn($geoMeanValue);
                } else {
                    $matrixConsensus[$i][$j] = [1.0, 1.0, 1.0];
                }
            }
        }

        // Matriks Reciprocal (Kebalikan)
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                if (array_search($i, $kodes) > array_search($j, $kodes)) {
                    $tfnAtas = $matrixConsensus[$j][$i];
                    $matrixConsensus[$i][$j] = [
                        round(1 / $tfnAtas[2], 3),
                        round(1 / $tfnAtas[1], 3),
                        round(1 / $tfnAtas[0], 3),
                    ];
                }
            }
        }

        // Proses F-AHP Si, V, dPrime
        $totalSum = [0.0, 0.0, 0.0];
        $rowSums = [];
        foreach ($kodes as $i) {
            $rowSum = [0,0,0];
            foreach ($kodes as $j) {
                $rowSum[0] += $matrixConsensus[$i][$j][0];
                $rowSum[1] += $matrixConsensus[$i][$j][1];
                $rowSum[2] += $matrixConsensus[$i][$j][2];
            }
            $rowSums[$i] = $rowSum;
            $totalSum[0] += $rowSum[0];
            $totalSum[1] += $rowSum[1];
            $totalSum[2] += $rowSum[2];
        }

        // Cegah pembagian dengan nol
        if ($totalSum[0] == 0 || $totalSum[1] == 0 || $totalSum[2] == 0) return;

        $si = [];
        foreach ($kodes as $i) {
            $si[$i] = [
                round($rowSums[$i][0] * (1 / $totalSum[2]), 4),
                round($rowSums[$i][1] * (1 / $totalSum[1]), 4),
                round($rowSums[$i][2] * (1 / $totalSum[0]), 4),
            ];
        }

        $vMatrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                $vMatrix[$i][$j] = ($i == $j) ? 1.0 : $this->calculateV($si[$i], $si[$j]);
            }
        }

        $dPrime = [];
        foreach ($kodes as $i) { $dPrime[$i] = min($vMatrix[$i]); }
        $sumDPrime = array_sum($dPrime);

        foreach ($kodes as $kode) {
            $finalWeight = ($sumDPrime > 0) ? ($dPrime[$kode] / $sumDPrime) : 0;
            Kriteria::where('kode', $kode)->update(['bobot' => round($finalWeight, 4)]);
        }
    }

    private function calculateV($si_baris, $si_kolom)
    {
        $l1 = $si_kolom[0]; $m1 = $si_kolom[1]; $u1 = $si_kolom[2];
        $l2 = $si_baris[0]; $m2 = $si_baris[1]; $u2 = $si_baris[2];

        if ($m2 >= $m1) return 1.0;
        if ($l1 >= $u2) return 0.0;
        $num = $l1 - $u2;
        $den = ($m2 - $u2) - ($m1 - $l1);
        return ($den == 0) ? 0 : round($num / $den, 4);
    }

    private function mapToTfn($val)
    {
        $baseTFN = [
            1 => [1.0, 1.0, 1.0], 2 => [0.5, 1.0, 1.5], 3 => [1.0, 1.5, 2.0],
            4 => [1.5, 2.0, 2.5], 5 => [2.0, 2.5, 3.0], 6 => [2.5, 3.0, 3.5],
            7 => [3.0, 3.5, 4.0], 8 => [3.5, 4.0, 4.5], 9 => [4.0, 4.5, 4.5],
        ];

        // Normalisasi nilai jika sedikit di bawah 1 karena pembulatan floating point
        if ($val >= 0.99 && $val <= 1.01) return $baseTFN[1];

        if ($val > 1) {
            $key = (int) round($val);
            if ($key > 9) $key = 9;
            return $baseTFN[$key];
        } else {
            $originalKey = (int) round(1 / $val);
            if ($originalKey > 9) $originalKey = 9;
            if ($originalKey < 1) $originalKey = 1;

            $tfn = $baseTFN[$originalKey];
            return [round(1 / $tfn[2], 3), round(1 / $tfn[1], 3), round(1 / $tfn[0], 3)];
        }
    }

    public function detail()
    {
        $kodes = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
        $allData = Perbandingan::all();

        if ($allData->isEmpty()) {
            return redirect()->route('perbandingan.index')->with('error', 'Data masih kosong!');
        }

        // Ringkasan untuk tabel kuesioner di view
        $dataKuesioner = $allData->map(function ($item) {
            $item->tfn = $this->mapToTfn($item->nilai_skala);
            return $item;
        });

        // 1. Crisp Matrix (Geometric Mean)
        $crispMatrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                if ($i == $j) { $crispMatrix[$i][$j] = 1; continue; }
                $scores = $allData->where('kriteria_kiri', $i)->where('kriteria_kanan', $j)->pluck('nilai_skala')->toArray();
                $crispMatrix[$i][$j] = count($scores) > 0 ? pow(array_product($scores), 1/count($scores)) : 1;
            }
        }

        // 2. Matriks TFN
        $matrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                if (array_search($i, $kodes) <= array_search($j, $kodes)) {
                    $matrix[$i][$j] = $this->mapToTfn($crispMatrix[$i][$j]);
                } else {
                    $tfnAtas = $matrix[$j][$i];
                    $matrix[$i][$j] = [round(1/$tfnAtas[2], 3), round(1/$tfnAtas[1], 3), round(1/$tfnAtas[0], 3)];
                }
            }
        }

        // 3. Si
        $rowSums = []; $totalSum = [0,0,0];
        foreach ($kodes as $i) {
            $rSum = [0,0,0];
            foreach ($kodes as $j) {
                $rSum[0] += $matrix[$i][$j][0]; $rSum[1] += $matrix[$i][$j][1]; $rSum[2] += $matrix[$i][$j][2];
            }
            $rowSums[$i] = $rSum;
            $totalSum[0] += $rSum[0]; $totalSum[1] += $rSum[1]; $totalSum[2] += $rSum[2];
        }
        $si = [];
        foreach ($kodes as $i) {
            $si[$i] = [round($rowSums[$i][0]/$totalSum[2], 4), round($rowSums[$i][1]/$totalSum[1], 4), round($rowSums[$i][2]/$totalSum[0], 4)];
        }

        // 4. VMatrix & dPrime
        $vMatrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                $vMatrix[$i][$j] = ($i == $j) ? 1.0 : $this->calculateV($si[$i], $si[$j]);
            }
        }
        $dPrime = [];
        foreach ($kodes as $i) { $dPrime[$i] = min($vMatrix[$i]); }

        return view('perhitungan.detail', compact('crispMatrix', 'matrix', 'si', 'vMatrix', 'dPrime', 'kodes', 'dataKuesioner'));
    }
}
