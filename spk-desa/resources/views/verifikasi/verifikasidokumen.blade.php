@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Verifikasi Dokumen</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="mb-3 d-flex justify-content-between">
                    <h5 class="mb-0">Verifikasi Dokumen Pendukung</h5>
                </div>

                {{-- Tabel Verifikasi Dokumen --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Warga</th>
                                <th>Dokumen</th>
                                <th>Status Verifikasi</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Contoh statis --}}
                            <tr>
                                <td>1</td>
                                <td>Budi Santoso</td>
                                <td>
                                    <a href="#" target="_blank">SKTM.pdf</a><br>
                                    <a href="#" target="_blank">KK.pdf</a>
                                </td>
                                <td><span class="badge bg-warning">Menunggu</span></td>
                                <td>-</td>
                                <td>
                                    <a href="#" class="btn btn-success btn-sm">Setujui</a>
                                    <a href="#" class="btn btn-danger btn-sm">Tolak</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Siti Aminah</td>
                                <td><a href="#">Surat Keterangan Tidak Mampu.pdf</a></td>
                                <td><span class="badge bg-success">Terverifikasi</span></td>
                                <td>Dokumen lengkap dan sah</td>
                                <td>
                                    <a href="#" class="btn btn-secondary btn-sm" disabled>✔</a>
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
