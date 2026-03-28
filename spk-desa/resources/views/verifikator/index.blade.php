@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Verifikator</li>
        <li class="breadcrumb-item active">Antrean Verifikasi</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-12">
        <div class="card">
            <div class="card-header"><div class="card-title">Daftar Tunggu Verifikasi</div></div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Warga</th>
                            <th>Alamat</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wargas as $index => $w)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $w->nama }} <br> <small>{{ $w->nik }}</small></td>
                            <td>RT {{ $w->rt }} / RW {{ $w->rw }}</td>
                            <td>{{ $w->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('verifikasi.show', $w->id) }}" class="btn btn-primary btn-sm">
                                    <i class="icon-search"></i> Periksa Berkas
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Tidak ada antrean verifikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
