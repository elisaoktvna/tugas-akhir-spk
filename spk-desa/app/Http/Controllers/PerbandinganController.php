<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Perbandingan;
use Illuminate\Http\Request;

class PerbandinganController extends Controller
{
    public function index()
    {
        return view('perhitungan.index');
    }

    public function hitung(Request $request)
    {
        // 1. Definisikan pasangan kriteria sesuai input di kuesioner
        $pairs = [
            'p1' => ['C1', 'C2'], 'p2' => ['C1', 'C3'], 'p3' => ['C1', 'C4'], 'p4' => ['C1', 'C5'], 'p5' => ['C1', 'C6'],
            'p6' => ['C2', 'C3'], 'p7' => ['C2', 'C4'], 'p8' => ['C2', 'C5'], 'p9' => ['C2', 'C6'],
            'p10' => ['C3', 'C4'], 'p11' => ['C3', 'C5'], 'p12' => ['C3', 'C6'],
            'p13' => ['C4', 'C5'], 'p14' => ['C4', 'C6'],
            'p15' => ['C5', 'C6'],
        ];

        // 2. Simpan atau perbarui data perbandingan ke database
        foreach ($pairs as $inputName => $kodes) {
            $nilai = $request->input($inputName);
            Perbandingan::updateOrCreate(
                ['kriteria_kiri' => $kodes[0], 'kriteria_kanan' => $kodes[1]],
                ['nilai_skala' => $nilai]
            );
        }

        $kodes = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
        $matrix = [];

        // 3. Inisialisasi Matriks Berpasangan (Diagonal 1,1,1)
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                $matrix[$i][$j] = [1.0, 1.0, 1.0];
            }
        }

        // 4. Isi Matriks TFN dan Hitung Nilai Kebalikan (Reciprocal)
        $dataDB = Perbandingan::all();
        foreach ($dataDB as $row) {
            $tfn = $this->mapToTfn($row->nilai_skala);
            $matrix[$row->kriteria_kiri][$row->kriteria_kanan] = $tfn;

            // Rumus Kebalikan: (1/u, 1/m, 1/l)
            $matrix[$row->kriteria_kanan][$row->kriteria_kiri] = [
                round(1 / $tfn[2], 3),
                round(1 / $tfn[1], 3),
                round(1 / $tfn[0], 3),
            ];
        }

        // 5. Hitung Nilai Synthetic Extent (Si) - Langkah b Chang
        $rowSums = [];
        $totalSum = [0.0, 0.0, 0.0];
        foreach ($kodes as $i) {
            $lSum = 0;
            $mSum = 0;
            $uSum = 0;
            foreach ($kodes as $j) {
                $lSum += $matrix[$i][$j][0];
                $mSum += $matrix[$i][$j][1];
                $uSum += $matrix[$i][$j][2];
            }
            $rowSums[$i] = [$lSum, $mSum, $uSum];
            $totalSum[0] += $lSum;
            $totalSum[1] += $mSum;
            $totalSum[2] += $uSum;
        }

        $si = [];
        foreach ($kodes as $i) {
            // Si = (sum_l_baris / sum_u_total, sum_m_baris / sum_m_total, sum_u_baris / sum_l_total)
            $si[$i] = [
                round($rowSums[$i][0] * (1 / $totalSum[2]), 4),
                round($rowSums[$i][1] * (1 / $totalSum[1]), 4),
                round($rowSums[$i][2] * (1 / $totalSum[0]), 4),
            ];
        }

        // 6. Hitung Matriks Derajat Kemungkinan (V) - Langkah c Chang
        $vMatrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                if ($i == $j) {
                    $vMatrix[$i][$j] = 1.0;

                    continue;
                }
                $vMatrix[$i][$j] = $this->calculateV($si[$i], $si[$j]);
            }
        }

        // 7. Hitung Nilai Minimal d' (Ordinat Defuzzifikasi)
        $dPrime = [];
        $sumDPrime = 0;
        foreach ($kodes as $i) {
            $minV = min($vMatrix[$i]);
            $dPrime[$i] = $minV;
            $sumDPrime += $minV;
        }

        // 8. Normalisasi Bobot Vektor (W) untuk mendapatkan Bobot Final
        foreach ($kodes as $kode) {
            $finalWeight = ($sumDPrime > 0) ? ($dPrime[$kode] / $sumDPrime) : 0;
            Kriteria::where('kode', $kode)->update(['bobot' => round($finalWeight, 4)]);
        }

        // Simpan data proses ke session agar bisa ditampilkan di Frontend detail
        return redirect()->back()->with([
            'success' => 'Perhitungan F-AHP Berhasil! Bobot Kriteria Telah Diperbarui.',
            'si_data' => $si,
            'v_matrix' => $vMatrix,
            'd_prime' => $dPrime,
        ]);
    }

    /**
     * Rumus Degree of Possibility V(M2 >= M1)
     * l1, m1, u1 = Data Kolom (Lawan)
     * l2, m2, u2 = Data Baris (Yang Sedang Diuji)
     */
    private function calculateV($si_baris, $si_kolom)
    {
        $l1 = $si_kolom[0];
        $m1 = $si_kolom[1];
        $u1 = $si_kolom[2];
        $l2 = $si_baris[0];
        $m2 = $si_baris[1];
        $u2 = $si_baris[2];

        if ($m2 >= $m1) {
            return 1.0;
        }
        if ($l1 >= $u2) {
            return 0.0;
        }

        $num = $l1 - $u2;
        $den = ($m2 - $u2) - ($m1 - $l1); // Variabel l1 sudah diperbaiki dengan tanda $

        return ($den == 0) ? 0 : round($num / $den, 4);
    }

    /**
     * Pemetaan Nilai Kuesioner ke Skala TFN
     * Berdasarkan Tabel Kuning Elisa
     */
    private function mapToTfn($val)
    {
        $map = [
            1 => [1.0, 1.0, 1.0],
            2 => [0.5, 1.0, 1.5],
            3 => [1.0, 1.5, 2.0],
            4 => [1.5, 2.0, 2.5],
            5 => [2.0, 2.5, 3.0],
            6 => [2.5, 3.0, 3.5],
            7 => [3.0, 3.5, 4.0],
            8 => [3.5, 4.0, 4.5],
            9 => [4.0, 4.5, 4.5],
        ];

        return $map[$val] ?? [1.0, 1.0, 1.0];
    }

    public function detail()
    {
        $kodes = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
        $matrix = [];

        // 1. Ambil data kuesioner dan "tempelkan" nilai TFN-nya secara langsung
        $dataKuesioner = Perbandingan::all()->map(function ($item) {
            $item->tfn = $this->mapToTfn($item->nilai_skala);

            return $item;
        });

        // Jika data kosong, suruh user input dulu di halaman awal
        if ($dataKuesioner->isEmpty()) {
            return redirect()->route('perbandingan.index')->with('error', 'Silakan isi kuesioner terlebih dahulu.');
        }

        // --- MULAI PROSES HITUNG ---

        // 2. Inisialisasi Matriks Identitas
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                $matrix[$i][$j] = [1.0, 1.0, 1.0];
            }
        }

        // 3. Isi Matriks TFN & Reciprocal
        // Kita gunakan dataKuesioner yang sudah diambil di langkah 1
        foreach ($dataKuesioner as $row) {
            $tfn = $row->tfn; // Mengambil tfn yang sudah kita tempelkan tadi
            $matrix[$row->kriteria_kiri][$row->kriteria_kanan] = $tfn;

            // Rumus Kebalikan: (1/u, 1/m, 1/l) [cite: 77]
            $matrix[$row->kriteria_kanan][$row->kriteria_kiri] = [
                round(1 / $tfn[2], 3),
                round(1 / $tfn[1], 3),
                round(1 / $tfn[0], 3),
            ];
        }

        // 4. Hitung Synthetic Extent (Si) [cite: 87]
        $rowSums = [];
        $totalSum = [0.0, 0.0, 0.0];
        foreach ($kodes as $i) {
            $lSum = 0;
            $mSum = 0;
            $uSum = 0;
            foreach ($kodes as $j) {
                $lSum += $matrix[$i][$j][0];
                $mSum += $matrix[$i][$j][1];
                $uSum += $matrix[$i][$j][2];
            }
            $rowSums[$i] = [$lSum, $mSum, $uSum];
            $totalSum[0] += $lSum;
            $totalSum[1] += $mSum;
            $totalSum[2] += $uSum;
        }

        $si = [];
        foreach ($kodes as $i) {
            // Si = (sum_l_baris / sum_u_total, sum_m_baris / sum_m_total, sum_u_baris / sum_l_total) [cite: 95]
            $si[$i] = [
                round($rowSums[$i][0] * (1 / $totalSum[2]), 4),
                round($rowSums[$i][1] * (1 / $totalSum[1]), 4),
                round($rowSums[$i][2] * (1 / $totalSum[0]), 4),
            ];
        }

        // 5. Hitung Matriks V (Derajat Kemungkinan) [cite: 101, 102]
        $vMatrix = [];
        foreach ($kodes as $i) {
            foreach ($kodes as $j) {
                $vMatrix[$i][$j] = ($i == $j) ? 1.0 : $this->calculateV($si[$i], $si[$j]);
            }
        }

        // 6. Hitung d' (Nilai Minimal) [cite: 104]
        $dPrime = [];
        foreach ($kodes as $i) {
            $dPrime[$i] = min($vMatrix[$i]);
        }

        // Kirim semua variabel termasuk dataKuesioner ke view detail
        return view('perhitungan.detail', compact('matrix', 'si', 'vMatrix', 'dPrime', 'kodes', 'dataKuesioner'));
    }
}
