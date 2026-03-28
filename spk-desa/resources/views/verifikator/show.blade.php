@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Verifikator</li>
        <li class="breadcrumb-item"><a href="{{ route('verifikasi.index') }}">Antrean</a></li>
        <li class="breadcrumb-item active">Detail Verifikasi</li>
    </ol>
</div>

<div class="row gutters">
    {{-- SISI KIRI: DATA WARGA --}}
    <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <div class="card-title text-dark">Data Calon Penerima</div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="150" class="font-weight-bold">Nama</td><td>: {{ $warga->nama }}</td></tr>
                    <tr><td class="font-weight-bold">NIK</td><td>: {{ $warga->nik }}</td></tr>
                    <tr><td class="font-weight-bold">Alamat</td><td>: {{ $warga->alamat }} (RT {{ $warga->rt }} / RW {{ $warga->rw }})</td></tr>
                </table>
                <hr>
                <h6 class="text-success font-weight-bold mb-3">Variabel Kriteria</h6>
                <div class="row">
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C1: Pendapatan</small>
                        <strong>Rp {{ number_format($warga->c1_pendapatan, 0, ',', '.') }}</strong>
                    </div>
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C2: Tanggungan</small>
                        <strong>{{ $warga->c2_tanggungan }} Orang</strong>
                    </div>
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C3: Status Rumah</small>
                        <strong>{{ $warga->c3_status_rumah }}</strong>
                    </div>
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C4: Kepemilikan Aset</small>
                        <strong>{{ $warga->c4_aset }}</strong>
                    </div>
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C5: Pekerjaan</small>
                        <strong>{{ $warga->c5_pekerjaan }}</strong>
                    </div>
                    <div class="col-6 mb-2">
                        <small class="text-muted d-block">C6: Usia</small>
                        <strong>{{ $warga->c6_usia }} Tahun</strong>
                    </div>
                </div>

                <hr>
                {{-- FORM KEPUTUSAN --}}
                <form action="{{ route('verifikasi.proses', $warga->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="font-weight-bold">Catatan Verifikator</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Foto KTP sesuai, kondisi rumah sesuai kriteria."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status" value="setuju" class="btn btn-success flex-grow-1 mr-2">
                            <i class="icon-check"></i> SETUJU
                        </button>
                        <button type="submit" name="status" value="tolak" class="btn btn-danger flex-grow-1">
                            <i class="icon-x"></i> TOLAK
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SISI KANAN: DOKUMEN PENDUKUNG --}}
    <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <div class="card-title text-dark">Lampiran Berkas ({{ count($warga->dokumen_pendukung ?? []) }})</div>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($warga->dokumen_pendukung ?? [] as $file)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-2 text-center bg-white shadow-xs">
                                @php $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp

                                @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                    <a href="{{ asset('storage/' . $file) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $file) }}" class="img-fluid rounded mb-2" style="max-height: 200px; object-fit: cover;">
                                    </a>
                                @else
                                    <div class="py-5">
                                        <i class="icon-file-text h1 text-danger"></i>
                                        <p class="small mb-0">Dokumen PDF</p>
                                    </div>
                                @endif
                                <br>
                                <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-outline-info btn-xs px-3">
                                    <i class="icon-eye"></i> Lihat Fullscreen
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Tidak ada dokumen yang dilampirkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
