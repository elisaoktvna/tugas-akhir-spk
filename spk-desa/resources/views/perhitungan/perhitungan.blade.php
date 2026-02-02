@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Proses Perhitungan Fuzzy AHP</li>
    </ol>
</div>

{{-- 1. PILIH WARGA --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Pilih Warga</h5>
    </div>
    <div class="card-body">
        <form id="formDataWarga">
            <div class="form-group mb-2">
                <label for="wargaSelect">Nama Warga</label>
                <select class="form-control" id="wargaSelect" name="warga">
                    <option value="">-- Pilih Warga --</option>
                    <option value="1">Budi Santoso</option>
                    <option value="2">Siti Aminah</option>
                    <option value="3">Rudi Sanjaya</option>
                </select>
            </div>

            {{-- DATA KRITERIA --}}
            <div id="dataKriteria" class="mt-3" style="display: none;">
                <div class="form-group"><strong>Pendapatan:</strong> <span id="pendapatanText"></span></div>
                <div class="form-group"><strong>Tanggungan:</strong> <span id="tanggunganText"></span></div>
                <div class="form-group"><strong>Status Tempat Tinggal:</strong> <span id="tempatTinggalText"></span></div>
                <div class="form-group"><strong>Kepemilikan Aset:</strong> <span id="asetText"></span></div>
                <div class="form-group"><strong>Pekerjaan:</strong> <span id="pekerjaanText"></span></div>
                <div class="form-group"><strong>Usia Kepala Keluarga:</strong> <span id="usiaText"></span></div>
            </div>
        </form>
    </div>
</div>

{{-- 2. INPUT MATRIKS PERBANDINGAN FUZZY --}}
<div class="card mb-4">
    <div class="card-header">
        <h5>Input Matriks Perbandingan Antar Kriteria (Skala AHP)</h5>
    </div>
    <div class="card-body">
        <p class="text-muted">Gunakan skala 1–9 sesuai tingkat kepentingan. Diisi dari baris ke kolom, misalnya: seberapa penting C1 dibanding C2</p>
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Kriteria</th>
                        @for($i = 1; $i <= 6; $i++)
                            <th>C{{ $i }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for($i = 1; $i <= 6; $i++)
                        <tr>
                            <td><strong>C{{ $i }}</strong></td>
                            @for($j = 1; $j <= 6; $j++)
                                <td>
                                    @if($i == $j)
                                        <input type="number" class="form-control text-center" value="1" readonly>
                                    @elseif($i < $j)
                                        <input type="number" class="form-control text-center" name="matrix[{{$i}}][{{$j}}]" min="1" max="9" placeholder="1-9">
                                    @else
                                        <input type="text" class="form-control text-center bg-light" value="auto" readonly>
                                    @endif
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 3. TOMBOL HITUNG & HASIL --}}
<div class="text-center mb-4">
    <button type="button" class="btn btn-success" id="btnHitung">Hitung Fuzzy AHP</button>
</div>

<div class="card" id="hasilPerhitungan" style="display: none;">
    <div class="card-header">
        <h5>Hasil Perhitungan</h5>
    </div>
    <div class="card-body">
        <p><strong>Nama Warga:</strong> <span id="hasilNama"></span></p>
        <p><strong>Nilai Akhir:</strong> <span id="hasilNilai"></span></p>
        <p><strong>Status:</strong> <span id="hasilStatus" class="badge bg-success">Layak</span></p>
        <button class="btn btn-primary">Simpan Hasil</button>
    </div>
</div>

{{-- SCRIPT SECTION --}}
<script>
    const dummyData = {
        1: { nama: 'Budi Santoso', pendapatan: 1200000, tanggungan: 4, tempat_tinggal: 'Sewa', aset: 'Motor', pekerjaan: 'Buruh', usia: 47 },
        2: { nama: 'Siti Aminah', pendapatan: 500000, tanggungan: 3, tempat_tinggal: 'Milik Sendiri', aset: 'Tanah', pekerjaan: 'Petani', usia: 52 },
        3: { nama: 'Rudi Sanjaya', pendapatan: 900000, tanggungan: 5, tempat_tinggal: 'Sewa', aset: 'Motor, Tanah', pekerjaan: 'Buruh', usia: 50 }
    };

    document.getElementById('wargaSelect').addEventListener('change', function () {
        const id = this.value;
        if (dummyData[id]) {
            const data = dummyData[id];
            document.getElementById('pendapatanText').textContent = 'Rp ' + data.pendapatan.toLocaleString();
            document.getElementById('tanggunganText').textContent = data.tanggungan;
            document.getElementById('tempatTinggalText').textContent = data.tempat_tinggal;
            document.getElementById('asetText').textContent = data.aset;
            document.getElementById('pekerjaanText').textContent = data.pekerjaan;
            document.getElementById('usiaText').textContent = data.usia;
            document.getElementById('dataKriteria').style.display = 'block';
            document.getElementById('hasilPerhitungan').style.display = 'none';
        } else {
            document.getElementById('dataKriteria').style.display = 'none';
        }
    });

    document.getElementById('btnHitung').addEventListener('click', function () {
        const id = document.getElementById('wargaSelect').value;
        if (dummyData[id]) {
            document.getElementById('hasilNama').textContent = dummyData[id].nama;
            document.getElementById('hasilNilai').textContent = '0.754'; // dummy skor akhir
            document.getElementById('hasilPerhitungan').style.display = 'block';
        } else {
            alert('Pilih warga terlebih dahulu.');
        }
    });
</script>
@endsection
