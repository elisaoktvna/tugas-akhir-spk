@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Data Pengguna</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <div class="mb-3 d-flex justify-content-between">
                    <h5 class="mb-0">Data Pengguna</h5>
                    <div>
                        <a href="#" class="btn btn-success me-2">
                            <i class="icon-plus"></i> Tambah Pengguna
                        </a>
                    </div>
                </div>

                {{-- Tabel Data Pengguna --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Alamat</th>
                                <th>Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Contoh statis --}}
                            <tr>
                                <td>1</td>
                                <td>Elisa Oktaviana</td>
                                <td>admin</td>
                                <td>Bendelan</td>
                                <td>Admin</td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Rey</td>
                                <td>verifikator</td>
                                <td>Bendelan</td>
                                <td>Verifikator</td>
                                <td>
                                    <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm">Hapus</a>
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
