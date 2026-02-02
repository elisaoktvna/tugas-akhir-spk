@extends('layout.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">Home</li>
            <li class="breadcrumb-item active">Riwayat Seleksi</li>
        </ol>
    </div>
</div>

<div class="row gutters mt-4">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Riwayat Seleksi Penerima Bantuan</h5>

                {{-- Tombol ekspor semua riwayat --}}
                <a href="#" class="btn btn-danger mb-3">
                    <i class="icon-printer"></i> Unduh Semua Riwayat (PDF)
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Tanggal Seleksi</th>
                                <th>Jumlah Warga</th>
                                <th>Petugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Data dummy --}}
                            <tr>
                                <td>1</td>
                                <td>2025-06-25</td>
                                <td>3 orang</td>
                                <td>Admin A</td>
                                <td>
                                    <a href="#" class="btn btn-info btn-sm">Lihat</a>
                                    <a href="#" class="btn btn-danger btn-sm">Unduh PDF</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>2025-06-20</td>
                                <td>2 orang</td>
                                <td>Admin B</td>
                                <td>
                                    <a href="#" class="btn btn-info btn-sm">Lihat</a>
                                    <a href="#" class="btn btn-danger btn-sm">Unduh PDF</a>
                                </td>
                            </tr>
                            {{-- Tambahkan data dari controller jika tersedia --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
