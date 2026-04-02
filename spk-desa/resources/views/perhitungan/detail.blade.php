@extends('layout.app')

@section('content')
@php
    // Definisikan pasangan kriteria untuk tampilan tabel
    $pairs = [
        ['C1', 'Pendapatan', 'C2', 'Tanggungan'], ['C1', 'Pendapatan', 'C3', 'Status Rumah'],
        ['C1', 'Pendapatan', 'C4', 'Kepemilikan Aset'], ['C1', 'Pendapatan', 'C5', 'Pekerjaan'],
        ['C1', 'Pendapatan', 'C6', 'Usia Kepala Keluarga'], ['C2', 'Tanggungan', 'C3', 'Status Rumah'],
        ['C2', 'Tanggungan', 'C4', 'Kepemilikan Aset'], ['C2', 'Tanggungan', 'C5', 'Pekerjaan'],
        ['C2', 'Tanggungan', 'C6', 'Usia Kepala Keluarga'], ['C3', 'Status Rumah', 'C4', 'Kepemilikan Aset'],
        ['C3', 'Status Rumah', 'C5', 'Pekerjaan'], ['C3', 'Status Rumah', 'C6', 'Usia Kepala Keluarga'],
        ['C4', 'Kepemilikan Aset', 'C5', 'Pekerjaan'], ['C4', 'Kepemilikan Aset', 'C6', 'Usia Kepala Keluarga'],
        ['C5', 'Pekerjaan', 'C6', 'Usia Kepala Keluarga'],
    ];

    // Kelompokkan data kuesioner berdasarkan pakar
    $groupedKuesioner = $dataKuesioner->groupBy('pakar_ke');
    $pakarList = $groupedKuesioner->keys()->sort();

    // Fungsi Helper untuk merapikan tampilan angka di Matriks
    function formatCrispMatrix($val) {
        if ($val == 1) return '1';

        // Jika nilai pecahan (Kebalikan/Kanan Menang)
        if ($val < 1 && $val > 0) {
            $pembagi = round(1 / $val);
            return "<span class='text-danger font-weight-bold'>1/$pembagi</span>";
        }

        // Jika nilai desimal hasil GeoMean (Kiri Menang)
        if ($val > 1 && floor($val) != $val) {
            $bulat = round($val);
            return "<span class='text-success font-weight-bold'>" . number_format($val, 2) . " <small class='text-muted'>($bulat)</small></span>";
        }

        // Jika nilai bulat sempurna (Kiri Menang telak)
        return "<span class='text-success font-weight-bold'>" . round($val) . "</span>";
    }

    // Fungsi Helper untuk tabel ringkasan
    function formatSkalaKuesioner($val) {
        if ($val == 1) return '1';
        if ($val < 1) {
            $pembagi = round(1 / $val);
            return "1/$pembagi";
        }
        return round($val);
    }
@endphp

<div class="page-header d-flex justify-content-between align-items-center">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('perbandingan.index') }}">Input Kriteria</a></li>
        <li class="breadcrumb-item active">Detail Tahapan Perhitungan F-AHP</li>
    </ol>
    <div class="d-print-none">
        <button onclick="window.print()" class="btn btn-outline-primary btn-sm rounded-pill font-weight-bold shadow-sm">
            <i class="icon-printer"></i> Cetak Laporan Perhitungan
        </button>
    </div>
</div>

<div class="row">
    {{-- BAGIAN 1: REFERENSI TFN --}}
    <div class="col-xl-6 col-lg-12 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold"><i class="icon-book-open"></i> Referensi Skala TFN (Chang)</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0 text-center table-hover" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Skala Saaty</th>
                            <th>Linguistik</th>
                            <th>TFN (l, m, u)</th>
                            <th class="text-primary">Nilai Kebalikan (1/u, 1/m, 1/l)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td class="text-left">Sama Penting</td><td>(1, 1, 1)</td><td class="text-muted">(1.000, 1.000, 1.000)</td></tr>
                        <tr><td>2</td><td class="text-left">Mendekati Sedikit Lebih Penting</td><td>(0.5, 1, 1.5)</td><td class="text-muted">(0.667, 1.000, 2.000)</td></tr>
                        <tr><td>3</td><td class="text-left">Sedikit Lebih Penting</td><td>(1, 1.5, 2)</td><td class="text-muted">(0.500, 0.667, 1.000)</td></tr>
                        <tr><td>4</td><td class="text-left">Mendekati Lebih Penting</td><td>(1.5, 2, 2.5)</td><td class="text-muted">(0.400, 0.500, 0.667)</td></tr>
                        <tr><td>5</td><td class="text-left">Lebih Penting</td><td>(2, 2.5, 3)</td><td class="text-muted">(0.333, 0.400, 0.500)</td></tr>
                        <tr><td>6</td><td class="text-left">Mendekati Sangat Penting</td><td>(2.5, 3, 3.5)</td><td class="text-muted">(0.286, 0.333, 0.400)</td></tr>
                        <tr><td>7</td><td class="text-left">Sangat Penting</td><td>(3, 3.5, 4)</td><td class="text-muted">(0.250, 0.286, 0.333)</td></tr>
                        <tr><td>8</td><td class="text-left">Mendekati Mutlak Penting</td><td>(3.5, 4, 4.5)</td><td class="text-muted">(0.222, 0.250, 0.286)</td></tr>
                        <tr><td>9</td><td class="text-left">Mutlak Lebih Penting</td><td>(4, 4.5, 4.5)</td><td class="text-muted">(0.222, 0.222, 0.250)</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light py-2">
                <small class="text-muted font-italic">Sumber: Skala Triangular Fuzzy Number. Kolom kebalikan digunakan untuk kriteria yang kalah posisi.</small>
            </div>
        </div>
    </div>

    {{-- BAGIAN 2: RINGKASAN KUESIONER MULTI-PAKAR & KONSENSUS --}}
    <div class="col-xl-6 col-lg-12 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold"><i class="icon-list"></i> Ringkasan Kuesioner & Konsensus</h6>
            </div>
            <div class="card-body p-0">
                <div class="p-2 bg-light border-bottom">
                    {{-- NAVIGASI TAB RINGKASAN --}}
                    <ul class="nav nav-pills nav-sm" id="ringkasanTab" role="tablist">
                        @foreach($pakarList as $p)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }} font-weight-bold px-3 py-1 mr-1" data-toggle="pill" href="#ringkasan-pakar-{{ $p }}">Pakar {{ $p }}</a>
                        </li>
                        @endforeach
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold px-3 py-1 text-primary bg-white border border-primary ml-2" data-toggle="pill" href="#ringkasan-konsensus">
                                <i class="icon-layers"></i> Konsensus (GeoMean)
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" style="max-height: 335px; overflow-y: auto;">
                    {{-- Tab Untuk Masing-Masing Pakar --}}
                    @foreach($pakarList as $p)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="ringkasan-pakar-{{ $p }}">
                        <table class="table table-sm table-hover mb-0 text-center" style="font-size: 0.85rem;">
                            <thead class="table-light sticky-top shadow-sm">
                                <tr>
                                    <th class="text-left pl-3">Pasangan Kriteria</th>
                                    <th>Skala Asli</th>
                                    <th class="pr-3">Representasi TFN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupedKuesioner[$p] as $item)
                                <tr>
                                    <td class="text-left pl-3 font-weight-bold text-dark">{{ $item->kriteria_kiri }} vs {{ $item->kriteria_kanan }}</td>
                                    <td class="font-weight-bold text-success">{{ formatSkalaKuesioner($item->nilai_skala) }}</td>
                                    <td class="pr-3 text-muted">({{ number_format($item->tfn[0], 2) }}, {{ number_format($item->tfn[1], 2) }}, {{ number_format($item->tfn[2], 2) }})</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endforeach

                    {{-- Tab Khusus Konsensus (Geometric Mean) --}}
                    <div class="tab-pane fade" id="ringkasan-konsensus">
                        <table class="table table-sm table-hover mb-0 text-center" style="font-size: 0.85rem;">
                            <thead class="table-primary sticky-top shadow-sm">
                                <tr>
                                    <th class="text-left pl-3">Pasangan Kriteria</th>
                                    <th>Nilai GeoMean (Bulat)</th>
                                    <th class="pr-3">TFN Konsensus</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pairs as $pair)
                                @php
                                    $kiri = $pair[0];
                                    $kanan = $pair[2];
                                    $crispVal = $crispMatrix[$kiri][$kanan];
                                    $tfnVal = $matrix[$kiri][$kanan];

                                    // Rapikan tampilan GeoMean di tabel ringkasan
                                    if ($crispVal == 1) {
                                        $displayGeo = "1";
                                    } elseif ($crispVal < 1) {
                                        $displayGeo = "1/" . round(1/$crispVal);
                                    } else {
                                        $displayGeo = number_format($crispVal, 2) . " (" . round($crispVal) . ")";
                                    }
                                @endphp
                                <tr>
                                    <td class="text-left pl-3 font-weight-bold text-dark">{{ $kiri }} vs {{ $kanan }}</td>
                                    <td class="font-weight-bold text-primary">{{ $displayGeo }}</td>
                                    <td class="pr-3 font-weight-bold text-info">({{ number_format($tfnVal[0], 3) }}, {{ number_format($tfnVal[1], 3) }}, {{ number_format($tfnVal[2], 3) }})</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP AWAL: MATRIKS CRISP (SKALA ASLI KONSENSUS) -> UNTUK CONTEKAN EXCEL --}}
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold">Tahap Awal: Matriks Perbandingan Skala Konsensus (Untuk Uji Excel)</h6>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-dark">
                    <strong>Langkah Perhitungan:</strong> Ini adalah matriks awal (Crisp Matrix) hasil dari penggabungan seluruh pakar menggunakan <b>Geometric Mean</b>. Angka-angka inilah yang akan dikonversi menjadi bilangan Fuzzy. Nilai desimal ditampilkan bersama pembulatannya di dalam kurung.
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm mb-0 text-center" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th width="100">Kriteria</th>
                                @foreach($kodes as $k) <th width="100">{{ $k }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kodes as $i)
                            <tr>
                                <td class="table-light font-weight-bold">{{ $i }}</td>
                                @foreach($kodes as $j)
                                <td>
                                    {!! formatCrispMatrix($crispMatrix[$i][$j]) !!}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP 1: MATRIKS F-AHP --}}
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold">Tahap 1: Matriks Perbandingan Berpasangan Fuzzy (F-AHP)</h6>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-dark">
                    <strong>Langkah Perhitungan:</strong> Matriks ini dibentuk dari konversi nilai GeoMean di atas ke dalam skala TFN (l, m, u). Bagian bawah diagonal menggunakan rumus resiprokal M⁻¹ = (1/u, 1/m, 1/l). Cek tabel referensi di atas jika ragu.
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0 text-center" style="font-size: 0.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th width="100">Kriteria</th>
                                @foreach($kodes as $k) <th width="150">{{ $k }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kodes as $i)
                            <tr>
                                <td class="table-light font-weight-bold">{{ $i }}</td>
                                @foreach($kodes as $j)
                                @php $val = $matrix[$i][$j]; @endphp
                                <td>({{ number_format($val[0], 3) }}, {{ number_format($val[1], 3) }}, {{ number_format($val[2], 3) }})</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP 2 --}}
    <div class="col-xl-5 col-lg-5 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0 font-weight-bold">Tahap 2: Nilai Sintesis Fuzzy (Si)</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-light border small mb-3 text-dark">
                    <strong>Langkah Perhitungan:</strong> Menjumlahkan nilai TFN pada tiap baris, lalu dikalikan dengan invers dari total matriks.
                    <div class="mt-2 font-weight-bold font-italic text-center">Si = Σ Mgi × [ΣΣ Mgi]⁻¹</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0 text-center" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Kriteria</th>
                                <th>Vektor Si (l, m, u)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($si as $kode => $val)
                            <tr>
                                <td class="font-weight-bold text-info">{{ $kode }}</td>
                                <td class="font-family-monospace text-dark">
                                    ({{ number_format($val[0], 4) }}, {{ number_format($val[1], 4) }}, {{ number_format($val[2], 4) }})
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP 3 --}}
    <div class="col-xl-7 col-lg-7 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0 font-weight-bold">Tahap 3: Derajat Kemungkinan (V)</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-light border small mb-3 text-dark">
                    <strong>Langkah Perhitungan:</strong> Jika m2 ≥ m1 maka V = 1. Jika l1 ≥ u2 maka V = 0. Jika kondisi lain, gunakan rumus perpotongan ordinat.
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm text-center mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="bg-white font-weight-bold text-muted">V(Si ≥ Sk)</th>
                                @foreach($kodes as $k) <th>{{ $k }}</th> @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($vMatrix as $i => $rows)
                            <tr>
                                <td class="table-light font-weight-bold">{{ $i }}</td>
                                @foreach($rows as $val)
                                <td class="{{ $val == 1 ? 'text-success font-weight-bold' : ($val == 0 ? 'text-danger' : 'text-primary') }}">
                                    {{ number_format($val, 3) }}
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP 4 --}}
    <div class="col-12">
        <div class="card shadow-sm border-0 border-top-success" style="border-top: 4px solid #28a745 !important;">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 text-success font-weight-bold"><i class="icon-check-circle"></i> Tahap 4: Vektor Bobot (W') & Normalisasi (W)</h6>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-dark">
                    <strong>Langkah Perhitungan:</strong> Bobot awal d'(Ai) = min(V). Kemudian dilakukan normalisasi agar total bobot = 1.
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="pl-4">Kriteria</th>
                                <th>Nilai Minimal (d' = min V)</th>
                                <th>Bobot Normalisasi (W)</th>
                                <th class="pr-4">Tingkat Kepentingan (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $sumDPrime = array_sum($dPrime); @endphp
                            @foreach($dPrime as $kode => $minV)
                            @php $w = ($sumDPrime > 0) ? ($minV / $sumDPrime) : 0; @endphp
                            <tr>
                                <td class="pl-4 font-weight-bold text-dark">{{ $kode }}</td>
                                <td>{{ number_format($minV, 4) }}</td>
                                <td class="font-weight-bold text-primary">{{ number_format($w, 4) }}</td>
                                <td class="pr-4">
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2 font-weight-bold text-muted">{{ number_format($w * 100, 2) }}%</span>
                                        <div class="progress flex-grow-1 border" style="height: 8px; border-radius: 4px;">
                                            <div class="progress-bar bg-success" style="width: {{ $w * 100 }}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light font-weight-bold border-top">
                            <tr>
                                <td class="pl-4 text-uppercase text-muted">Total</td>
                                <td>{{ number_format($sumDPrime, 4) }}</td>
                                <td class="text-primary">1.0000</td>
                                <td class="pr-4 text-right text-success">100.00%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, .card-header h6, .table, .breadcrumb-item, .alert, .badge {
        font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif !important;
    }
    .font-family-monospace {
        font-family: 'Fira Code', 'Roboto Mono', 'Courier New', monospace !important;
    }
    @media print {
        .page-header, .sidebar-wrapper, .app-header, .d-print-none, .breadcrumb, .sticky-top { display: none !important; }
        .main-container { margin: 0 !important; padding: 0 !important; }
        .card { border: 1px solid #ddd !important; box-shadow: none !important; margin-bottom: 25px !important; }
        .table-responsive { overflow: visible !important; }
        .card-header { background-color: #f1f1f1 !important; color: #000 !important; border-bottom: 1px solid #ddd !important; }
        .progress { border: 1px solid #000 !important; }
        .progress-bar { background-color: #28a745 !important; -webkit-print-color-adjust: exact; }
        body { background: white !important; color: black !important; }
        .text-success { color: #28a745 !important; }
        .text-danger { color: #dc3545 !important; }
        .text-primary { color: #007bff !important; }
        .nav-pills { display: none !important; }
    }
</style>
@endsection
