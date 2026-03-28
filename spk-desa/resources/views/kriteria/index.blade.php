@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Data Kriteria</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card">
            <div class="card-body">

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Data Kriteria</h5>
                    <a href="#" class="btn btn-success">
                        <i class="icon-plus"></i> Tambah Data
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">No</th>
                                <th width="100">Kode</th>
                                <th>Nama Kriteria</th>
                                <th width="150">Bobot Akhir</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kriterias as $index => $k)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="text-primary font-weight-bold">{{ $k->kode }}</span></td>
                                <td>{{ $k->nama }}</td>
                                <td>
                                    {{-- Perbaikan warna badge agar teks angka terbaca --}}
                                    <span class="badge {{ $k->bobot > 0 ? 'badge-info' : 'badge-light border' }}" style="font-size: 14px; padding: 5px 10px;">
                                        {{ number_format($k->bobot, 4) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('kriteria.edit', $k->id) }}" class="btn btn-primary btn-sm"><i class="icon-edit"></i> Edit</a>
                                    <button class="btn btn-danger btn-sm"><i class="icon-trash"></i> Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Data kriteria kosong. Silakan jalankan seeder.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
