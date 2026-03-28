@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Perbandingan Kriteria (F-AHP)</li>
    </ol>
</div>

{{-- Tampilkan Pesan Sukses --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="icon-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row gutters">
    {{-- BAGIAN KIRI: INPUT KUESIONER PAKAR --}}
    <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Input Hasil Kuesioner Pakar</h5>
            </div>
            <div class="card-body">
                <p class="text-muted small">Tentukan perbandingan tingkat kepentingan antar kriteria berdasarkan hasil kuesioner. Sistem akan memproses bobot menggunakan <strong>Fuzzy AHP</strong>.</p>

                <form action="{{ route('perbandingan.hitung') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Kriteria A</th>
                                    <th width="350">Skala Kepentingan (Saaty)</th>
                                    <th>Kriteria B</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $pairs = [
                                        ['C1', 'Pendapatan', 'C2', 'Tanggungan'],
                                        ['C1', 'Pendapatan', 'C3', 'Status Rumah'],
                                        ['C1', 'Pendapatan', 'C4', 'Kepemilikan Aset'],
                                        ['C1', 'Pendapatan', 'C5', 'Pekerjaan'],
                                        ['C1', 'Pendapatan', 'C6', 'Usia'],
                                        ['C2', 'Tanggungan', 'C3', 'Status Rumah'],
                                        ['C2', 'Tanggungan', 'C4', 'Kepemilikan Aset'],
                                        ['C2', 'Tanggungan', 'C5', 'Pekerjaan'],
                                        ['C2', 'Tanggungan', 'C6', 'Usia'],
                                        ['C3', 'Status Rumah', 'C4', 'Kepemilikan Aset'],
                                        ['C3', 'Status Rumah', 'C5', 'Pekerjaan'],
                                        ['C3', 'Status Rumah', 'C6', 'Usia'],
                                        ['C4', 'Kepemilikan Aset', 'C5', 'Pekerjaan'],
                                        ['C4', 'Kepemilikan Aset', 'C6', 'Usia'],
                                        ['C5', 'Pekerjaan', 'C6', 'Usia'],
                                    ];
                                    $existingData = \App\Models\Perbandingan::all();
                                @endphp

                                @foreach($pairs as $index => $p)
                                    @php
                                        $savedValue = $existingData->where('kriteria_kiri', $p[0])
                                                                    ->where('kriteria_kanan', $p[2])
                                                                    ->first()->nilai_skala ?? 1;
                                    @endphp
                                <tr>
                                    <td class="text-left py-3">
                                        <span class="badge badge-pill badge-outline-success mr-1">{{ $p[0] }}</span>
                                        <span class="font-weight-bold text-dark">{{ $p[1] }}</span>
                                    </td>
                                    <td>
                                        <select name="p{{ $index+1 }}" class="form-control form-control-sm shadow-sm border-success">
                                            <option value="1" {{ $savedValue == 1 ? 'selected' : '' }}>1 - Sama Penting</option>
                                            <option value="2" {{ $savedValue == 2 ? 'selected' : '' }}>2 - Mendekati Sedikit Lebih Penting</option>
                                            <option value="3" {{ $savedValue == 3 ? 'selected' : '' }}>3 - Sedikit Lebih Penting</option>
                                            <option value="4" {{ $savedValue == 4 ? 'selected' : '' }}>4 - Mendekati Lebih Penting</option>
                                            <option value="5" {{ $savedValue == 5 ? 'selected' : '' }}>5 - Lebih Penting</option>
                                            <option value="6" {{ $savedValue == 6 ? 'selected' : '' }}>6 - Mendekati Sangat Penting</option>
                                            <option value="7" {{ $savedValue == 7 ? 'selected' : '' }}>7 - Sangat Penting</option>
                                            <option value="8" {{ $savedValue == 8 ? 'selected' : '' }}>8 - Mendekati Mutlak Penting</option>
                                            <option value="9" {{ $savedValue == 9 ? 'selected' : '' }}>9 - Mutlak Lebih Penting</option>
                                        </select>
                                    </td>
                                    <td class="text-right py-3">
                                        <span class="font-weight-bold text-dark">{{ $p[3] }}</span>
                                        <span class="badge badge-pill badge-outline-success ml-1">{{ $p[2] }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5 shadow-lg rounded-pill">
                            <i class="icon-zap"></i> Simpan & Hitung Bobot F-AHP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- BAGIAN KANAN: RINGKASAN BOBOT & RIWAYAT WAKTU --}}
    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Hasil Bobot Prioritas</h5>
            </div>
            <div class="card-body">
                @php
                    $kriterias = \App\Models\Kriteria::orderBy('bobot', 'desc')->get();
                    $lastUpdateRaw = \App\Models\Kriteria::max('updated_at');
                    $lastUpdate = \Carbon\Carbon::parse($lastUpdateRaw)->timezone('Asia/Jakarta');
                @endphp

                @if($kriterias->sum('bobot') > 0)
                    {{-- INFO RIWAYAT PERHITUNGAN --}}
                    <div class="text-center mb-4 p-2 bg-light rounded border">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Pembaruan Terakhir (WIB):</small>
                        <span class="text-dark font-weight-bold">
                            {{ $lastUpdate->translatedFormat('d F Y') }}
                        </span>
                        <small class="text-muted d-block" style="font-size: 11px;">
                            Pukul {{ $lastUpdate->format('H:i') }} WIB
                        </small>
                    </div>

                    <p class="text-muted small mb-3 text-center">Urutan kriteria berdasarkan tingkat pengaruh:</p>

                    @foreach($kriterias as $k)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="font-weight-bold text-dark small">{{ $k->nama }}</span>
                                <span class="text-info font-weight-bold small">{{ number_format($k->bobot * 100, 2) }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-info progress-bar-striped progress-bar-animated"
                                     role="progressbar"
                                     style="width: {{ $k->bobot * 100 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="{{ route('perangkingan.index') }}" class="btn btn-primary btn-block shadow-sm mb-2">
                            <i class="icon-trending-up"></i> Lihat Ranking Warga
                        </a>
                        {{-- TOMBOL BARU UNTUK DETAIL PERHITUNGAN --}}
                        <a href="{{ route('perbandingan.detail') }}" class="btn btn-outline-info btn-block shadow-sm">
                            <i class="icon-eye"></i> Lihat Detail Perhitungan (Untuk Dosen)
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="icon-info h1 text-muted opacity-20"></i>
                        <p class="text-muted mt-2">Belum ada data bobot.<br>Silakan lakukan perhitungan pertama.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
