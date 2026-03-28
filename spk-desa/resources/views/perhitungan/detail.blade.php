@extends('layout.app')

@section('content')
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
    <div class="col-xl-5 col-lg-6 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold"><i class="icon-book-open"></i> Referensi Skala TFN (Chang)</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0 text-center" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Skala Saaty</th>
                            <th>Linguistik</th>
                            <th>TFN (l, m, u)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>Sama Penting</td><td>(1, 1, 1)</td></tr>
                        <tr><td>2</td><td>Mendekati Sedikit Lebih Penting</td><td>(0.5, 1, 1.5)</td></tr>
                        <tr><td>3</td><td>Sedikit Lebih Penting</td><td>(1, 1.5, 2)</td></tr>
                        <tr><td>4</td><td>Mendekati Lebih Penting</td><td>(1.5, 2, 2.5)</td></tr>
                        <tr><td>5</td><td>Lebih Penting</td><td>(2, 2.5, 3)</td></tr>
                        <tr><td>6</td><td>Mendekati Sangat Penting</td><td>(2.5, 3, 3.5)</td></tr>
                        <tr><td>7</td><td>Sangat Penting</td><td>(3, 3.5, 4)</td></tr>
                        <tr><td>8</td><td>Mendekati Mutlak Penting</td><td>(3.5, 4, 4.5)</td></tr>
                        <tr><td>9</td><td>Mutlak Lebih Penting</td><td>(4, 4.5, 4.5)</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-light py-2">
                <small class="text-muted font-italic">Sumber: Skala Triangular Fuzzy Number.</small>
            </div>
        </div>
    </div>

    {{-- BAGIAN 2: RINGKASAN KUESIONER --}}
    <div class="col-xl-7 col-lg-6 col-md-12 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold"><i class="icon-list"></i> Ringkasan Isian Kuesioner Pakar</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 350px;">
                    <table class="table table-sm table-hover mb-0" style="font-size: 0.85rem;">
                        <thead class="table-light sticky-top shadow-sm">
                            <tr>
                                <th class="pl-3">Pasangan Kriteria</th>
                                <th>Skala Pilihan</th>
                                <th class="pr-3">Representasi TFN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dataKuesioner as $item)
                            <tr>
                                <td class="pl-3">{{ $item->kriteria_kiri }} vs {{ $item->kriteria_kanan }}</td>
                                <td class="font-weight-bold text-primary">{{ $item->nilai_skala }}</td>
                                <td class="pr-3 text-muted">({{ $item->tfn[0] }}, {{ $item->tfn[1] }}, {{ $item->tfn[2] }})</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TAHAP 1 --}}
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 font-weight-bold">Tahap 1: Matriks Perbandingan Berpasangan Fuzzy (F-AHP)</h6>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-dark">
                    <strong>Langkah Perhitungan:</strong> Membentuk matriks n × n. Nilai diagonal adalah (1, 1, 1). Untuk perbandingan terbalik, gunakan nilai resiprokal dengan rumus M⁻¹ = (1/u, 1/m, 1/l).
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
                                <td>({{ number_format($val[0], 2) }}, {{ number_format($val[1], 2) }}, {{ number_format($val[2], 2) }})</td>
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
                    <strong>Langkah Perhitungan:</strong> Menjumlahkan nilai TFN pada tiap baris, kemudian dikalikan dengan invers dari total seluruh nilai dalam matriks.
                    <div class="mt-2 font-weight-bold font-italic text-center">
                        Si = Σ Mgi × [ΣΣ Mgi]⁻¹
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0" style="font-size: 0.85rem;">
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
                    <strong>Langkah Perhitungan:</strong> Membandingkan derajat kemungkinan antar pasangan Si. Jika m2 ≥ m1 maka V = 1. Jika l1 ≥ u2 maka V = 0. Selain kondisi tersebut, digunakan rumus perpotongan ordinat.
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
                    <strong>Langkah Perhitungan:</strong> Menentukan nilai minimum derajat kemungkinan pada tiap baris sebagai bobot awal d'(Ai). Kemudian dilakukan normalisasi agar total seluruh bobot kriteria sama dengan 1 (100%).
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
        .page-header, .sidebar-wrapper, .app-header, .d-print-none, .breadcrumb, .sticky-top {
            display: none !important;
        }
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
    }
</style>
@endsection
