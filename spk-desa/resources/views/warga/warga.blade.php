@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Data Warga</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">

                {{-- Tombol Tambah Data --}}
                <div class="mb-3 d-flex justify-content-between">
                    <h5 class="mb-0">Data Warga</h5>
                    <div>
                        <a href="#" class="btn btn-success me-2">
                            <i class="icon-plus"></i> Tambah Data
                        </a>
                        <a href="#" class="btn btn-secondary">
                            <i class="icon-upload"></i> Tambah Data via Excel
                        </a>
                    </div>
                </div>

                {{-- Tabel Data Warga --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Warga</th>
                                <th>NIK</th>
                                <th>Alamat</th>
                                <th>Pendapatan</th>
                                <th>Jumlah Tanggungan</th>
                                <th>Status Tempat Tinggal</th>
                                <th>Kepemilikan Aset</th>
                                <th>Pekerjaan</th>
                                <th>Usia Kepala Keluarga</th>
                                <th>Dokumen</th>
                                <th>Status Verifikasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Contoh statis --}}
                            <tr>
                                <td>1</td>
                                <td>Budi Santoso</td>
                                <td>3512xxxxxxxxxxxx</td>
                                <td>Desa Bendelan RT 03 RW 01</td>
                                <td>Rp. 1.200.000</td>
                                <td>4</td>
                                <td>Sewa</td>
                                <td>Motor, Tanah</td>
                                <td>Buruh</td>
                                <td>47</td>
                                <td>
                                    <a href="#" target="_blank">SKTM.pdf</a><br>
                                    <a href="#" target="_blank">KK.pdf</a>
                                </td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Siti Aminah</td>
                                <td>3512xxxxxxxxxxxx</td>
                                <td>Desa Bendelan RT 01 RW 01</td>
                                <td>Rp. 500.000</td>
                                <td>4</td>
                                <td>Sewa</td>
                                <td>Motor</td>
                                <td>Buruh</td>
                                <td>57</td>
                                <td>
                                    <a href="#" target="_blank">Surat Keterangan Tidak Mampu.pdf</a>
                                </td>
                                <td><span class="badge bg-success">Terverifikasi</span></td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
