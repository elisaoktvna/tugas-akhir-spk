@extends('layout.app')

@section('content')
@php
    $pairs = [
        ['C1', 'Pendapatan', 'C2', 'Tanggungan'],
        ['C1', 'Pendapatan', 'C3', 'Status Rumah'],
        ['C1', 'Pendapatan', 'C4', 'Kepemilikan Aset'],
        ['C1', 'Pendapatan', 'C5', 'Pekerjaan'],
        ['C1', 'Pendapatan', 'C6', 'Usia Kepala Keluarga'],
        ['C2', 'Tanggungan', 'C3', 'Status Rumah'],
        ['C2', 'Tanggungan', 'C4', 'Kepemilikan Aset'],
        ['C2', 'Tanggungan', 'C5', 'Pekerjaan'],
        ['C2', 'Tanggungan', 'C6', 'Usia Kepala Keluarga'],
        ['C3', 'Status Rumah', 'C4', 'Kepemilikan Aset'],
        ['C3', 'Status Rumah', 'C5', 'Pekerjaan'],
        ['C3', 'Status Rumah', 'C6', 'Usia Kepala Keluarga'],
        ['C4', 'Kepemilikan Aset', 'C5', 'Pekerjaan'],
        ['C4', 'Kepemilikan Aset', 'C6', 'Usia Kepala Keluarga'],
        ['C5', 'Pekerjaan', 'C6', 'Usia Kepala Keluarga'],
    ];

    // Ambil daftar pakar unik dari DB
    $existingPakar = \App\Models\Perbandingan::distinct()->pluck('pakar_ke')->toArray();
    if(empty($existingPakar)) $existingPakar = [1];
    sort($existingPakar);

    $allData = \App\Models\Perbandingan::all();

    // Mapping Skala Saaty untuk Label Dropdown Kiri
    $saatyLabels = [
        1 => 'Sama Penting (1)',
        2 => 'Mendekati Sedikit Lebih Penting (2)',
        3 => 'Sedikit Lebih Penting (3)',
        4 => 'Mendekati Lebih Penting (4)',
        5 => 'Lebih Penting (5)',
        6 => 'Mendekati Sangat Penting (6)',
        7 => 'Sangat Penting (7)',
        8 => 'Mendekati Mutlak Penting (8)',
        9 => 'Mutlak Lebih Penting (9)',
    ];

    // List Opsi untuk Kriteria Kanan (Resiprokal/Pecahan)
    $bOptions = [
        ['val' => 0.5,   'lbl' => '1/2', 'name' => 'Mendekati Sedikit Lebih Penting (2)'],
        ['val' => 0.333, 'lbl' => '1/3', 'name' => 'Sedikit Lebih Penting (3)'],
        ['val' => 0.25,  'lbl' => '1/4', 'name' => 'Mendekati Lebih Penting (4)'],
        ['val' => 0.2,   'lbl' => '1/5', 'name' => 'Lebih Penting (5)'],
        ['val' => 0.167, 'lbl' => '1/6', 'name' => 'Mendekati Sangat Penting (6)'],
        ['val' => 0.143, 'lbl' => '1/7', 'name' => 'Sangat Penting (7)'],
        ['val' => 0.125, 'lbl' => '1/8', 'name' => 'Mendekati Mutlak Penting (8)'],
        ['val' => 0.111, 'lbl' => '1/9', 'name' => 'Mutlak Lebih Penting (9)'],
    ];
@endphp

<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Perbandingan Kriteria (F-AHP Multi-Pakar)</li>
    </ol>
</div>

{{-- Tampilkan Pesan Sukses & Error --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="icon-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="icon-alert-triangle"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row gutters">
    {{-- BAGIAN KIRI: INPUT FORM MULTI-PAKAR --}}
    <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Input Hasil Kuesioner Pakar</h5>
                <button type="button" class="btn btn-light btn-sm font-weight-bold shadow-sm" id="btnAddPakar">
                    <i class="icon-plus"></i> Tambah Pakar Baru
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted small">Tentukan tingkat kepentingan antar kriteria. Pengisian data matriks ini membutuhkan verifikasi <b>PIN Keamanan</b> dari Kepala Desa / Pakar terkait.</p>

                {{-- NAVIGASI TAB PAKAR --}}
                <ul class="nav nav-pills mb-4 bg-light p-2 rounded shadow-sm" id="pakarTab" role="tablist">
                    @foreach($existingPakar as $index => $p)
                    <li class="nav-item">
                        <a class="nav-link {{ $index == 0 ? 'active' : '' }} font-weight-bold" id="pakar{{ $p }}-tab" data-toggle="pill" href="#pakar{{ $p }}" role="tab">
                            Pakar {{ $p }}
                        </a>
                    </li>
                    @endforeach
                </ul>

                <div class="tab-content" id="pakarTabContent">
                    @foreach($existingPakar as $index => $pakar)
                    <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="pakar{{ $pakar }}" role="tabpanel">

                        {{-- FORM SIMPAN --}}
                        <form action="{{ route('perbandingan.hitung') }}" method="POST" id="formPakar{{ $pakar }}">
                            @csrf
                            <input type="hidden" name="pakar_ke" value="{{ $pakar }}">

                            <div class="table-responsive">
                                <table class="table table-hover table-bordered align-middle">
                                    <thead class="table-light text-center small text-uppercase">
                                        <tr>
                                            <th>Kriteria A (Kiri)</th>
                                            <th width="380">Skala Saaty (Pakar {{ $pakar }})</th>
                                            <th>Kriteria B (Kanan)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pairs as $idx => $pair)
                                            @php
                                                $savedValue = $allData->where('pakar_ke', $pakar)
                                                                      ->where('kriteria_kiri', $pair[0])
                                                                      ->where('kriteria_kanan', $pair[2])
                                                                      ->first()->nilai_skala ?? 1;
                                            @endphp
                                        <tr>
                                            <td class="text-left py-3">
                                                <span class="badge badge-pill badge-outline-success mr-1">{{ $pair[0] }}</span>
                                                <span class="font-weight-bold text-dark small">{{ $pair[1] }}</span>
                                            </td>
                                            <td>
                                                <select name="p{{ $idx+1 }}" class="form-control form-control-sm border-success shadow-sm">
                                                    <option value="1" {{ $savedValue == 1 ? 'selected' : '' }}>1 - Sama Penting</option>

                                                    <optgroup label="A (Kiri) Lebih Penting">
                                                        @foreach($saatyLabels as $val => $label)
                                                            @if($val > 1)
                                                            <option value="{{ $val }}" {{ $savedValue == $val ? 'selected' : '' }}>
                                                                {{ $label }}
                                                            </option>
                                                            @endif
                                                        @endforeach
                                                    </optgroup>

                                                    <optgroup label="B (Kanan) Lebih Penting">
                                                        @foreach($bOptions as $opt)
                                                            <option value="{{ $opt['val'] }}" {{ abs($savedValue - $opt['val']) < 0.01 ? 'selected' : '' }}>
                                                                {{ $opt['lbl'] }} - {{ $opt['name'] }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                </select>
                                            </td>
                                            <td class="text-right py-3">
                                                <span class="font-weight-bold text-dark small">{{ $pair[3] }}</span>
                                                <span class="badge badge-pill badge-outline-success ml-1">{{ $pair[2] }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- VERIFIKASI PIN --}}
                            <div class="d-flex justify-content-center align-items-center mt-4 p-3 bg-light rounded border border-warning shadow-sm">
                                <div class="mr-3 text-right">
                                    <h6 class="mb-0 text-danger font-weight-bold"><i class="icon-lock"></i> Kunci Keamanan</h6>
                                    <small class="text-muted">Masukkan PIN untuk merubah data</small>
                                </div>
                                <input type="password" name="pin_rahasia" class="form-control text-center font-weight-bold" style="width: 150px; letter-spacing: 5px;" placeholder="***" required>
                            </div>

                            <div class="text-center mt-4 d-flex justify-content-center" style="gap: 15px;">
                                <button type="submit" class="btn btn-success px-4 shadow-sm font-weight-bold">
                                    <i class="icon-save"></i> Simpan Data Pakar {{ $pakar }}
                                </button>
                        </form> {{-- Tutup Form Simpan --}}

                                {{-- FORM HAPUS PAKAR (Sembunyikan untuk Pakar 1) --}}
                                @if($pakar != 1)
                                <form action="{{ route('perbandingan.hapus_pakar') }}" method="POST" class="form-hapus-pakar" onsubmit="return confirm('PENTING: Masukkan PIN rahasia di atas terlebih dahulu, lalu klik OK untuk menghapus Pakar {{ $pakar }}.')">
                                    @csrf
                                    <input type="hidden" name="pakar_dihapus" value="{{ $pakar }}">
                                    {{-- Menggunakan Javascript untuk menyalin PIN dari input sebelah --}}
                                    <input type="hidden" name="pin_rahasia" class="hidden-pin-delete">
                                    <button type="submit" class="btn btn-danger px-4 shadow-sm font-weight-bold btn-hapus">
                                        <i class="icon-trash-2"></i> Hapus Pakar {{ $pakar }}
                                    </button>
                                </form>
                                @endif
                            </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- BAGIAN KANAN: RINGKASAN BOBOT FINAL --}}
    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Hasil Bobot Konsensus</h5>
            </div>
            <div class="card-body">
                @php
                    $kriterias = \App\Models\Kriteria::orderBy('bobot', 'desc')->get();
                    $lastUpdateRaw = \App\Models\Kriteria::max('updated_at');
                    $lastUpdate = $lastUpdateRaw ? \Carbon\Carbon::parse($lastUpdateRaw)->timezone('Asia/Jakarta') : null;
                @endphp

                @if($kriterias->sum('bobot') > 0)
                    <div class="text-center mb-4 p-2 bg-light rounded border">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 10px;">Update Terakhir (WIB):</small>
                        <span class="text-dark font-weight-bold">{{ $lastUpdate ? $lastUpdate->translatedFormat('d F Y') : '-' }}</span>
                        <small class="text-muted d-block" style="font-size: 11px;">Pukul {{ $lastUpdate ? $lastUpdate->format('H:i') : '-' }} WIB</small>
                    </div>

                    @foreach($kriterias as $k)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="font-weight-bold text-dark small">{{ $k->nama }}</span>
                                <span class="text-info font-weight-bold small">{{ number_format($k->bobot * 100, 2) }}%</span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 10px;">
                                <div class="progress-bar bg-info progress-bar-striped progress-bar-animated" style="width: {{ $k->bobot * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="{{ route('perangkingan.index') }}" class="btn btn-primary btn-block shadow-sm mb-2 font-weight-bold font-size-sm">Lihat Ranking Warga</a>
                        <a href="{{ route('perbandingan.detail') }}" class="btn btn-outline-info btn-block shadow-sm font-weight-bold font-size-sm">Detail Perhitungan</a>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="icon-info h1 opacity-20"></i>
                        <p class="mt-2">Belum ada data bobot.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Menyalin isi PIN ke hidden input Form Hapus secara Real-time
    document.querySelectorAll('input[name="pin_rahasia"]').forEach(function(input) {
        input.addEventListener('input', function() {
            let hiddenInput = this.closest('.tab-pane').querySelector('.hidden-pin-delete');
            if(hiddenInput) hiddenInput.value = this.value;
        });
    });

    // Fitur Tambah Pakar Dinamis
    document.getElementById('btnAddPakar').addEventListener('click', function() {
        let pakarTab = document.getElementById('pakarTab');
        let pakarTabContent = document.getElementById('pakarTabContent');

        let currentTabs = pakarTab.querySelectorAll('li').length;
        let nextPakar = currentTabs + 1;

        let newTab = `
            <li class="nav-item">
                <a class="nav-link font-weight-bold" id="pakar${nextPakar}-tab" data-toggle="pill" href="#pakar${nextPakar}" role="tab">
                    Pakar ${nextPakar}
                </a>
            </li>`;
        pakarTab.insertAdjacentHTML('beforeend', newTab);

        let firstPane = document.querySelector('.tab-pane');
        let newPane = firstPane.cloneNode(true);

        newPane.id = `pakar${nextPakar}`;
        newPane.classList.remove('show', 'active');

        // Reset Identitas dan Input
        newPane.querySelector('input[name="pakar_ke"]').value = nextPakar;
        newPane.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        newPane.querySelector('input[type="password"]').value = '';

        // Hapus Tombol Delete di Tab Baru (karena data belum ada di database)
        let formHapus = newPane.querySelector('.form-hapus-pakar');
        if(formHapus) formHapus.remove();

        // Update teks tombol Simpan
        let btnSimpan = newPane.querySelector('button[type="submit"]');
        btnSimpan.innerHTML = `<i class="icon-save"></i> Simpan Data Pakar ${nextPakar}`;

        pakarTabContent.appendChild(newPane);
        $(`#pakar${nextPakar}-tab`).tab('show');
    });
</script>
@endsection
