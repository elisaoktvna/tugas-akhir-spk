@extends('layout.app')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">Home</li>
            <li class="breadcrumb-item active">Perangkingan</li>
        </ol>
    </div>
    
</div>

<div class="row gutters mt-4">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Hasil Perangkingan Calon Penerima Bantuan</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>Ranking</th>
                                <th>Nama Warga</th>
                                <th>Nilai Akhir</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Budi Santoso</td>
                                <td>0.878</td>
                                <td><span class="badge bg-success">Layak</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Siti Aminah</td>
                                <td>0.742</td>
                                <td><span class="badge bg-success">Layak</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Joko</td>
                                <td>0.532</td>
                                <td><span class="badge bg-warning">Tidak Layak</span></td>
                            </tr>
                            {{-- Tambahkan data dinamis dari controller jika tersedia --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
