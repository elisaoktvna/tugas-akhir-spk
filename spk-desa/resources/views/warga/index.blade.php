@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Data Warga</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 text-dark">Data Lengkap Calon Penerima Bantuan</h5>
                        <p class="text-muted small mb-0">Total Keseluruhan: <strong>{{ $wargas->total() }}</strong> Data</p>
                    </div>
                    {{-- HANYA ADMIN YANG BISA TAMBAH DATA --}}
                    @if(Auth::user()->role == 'admin')
                    <a href="{{ route('warga.create') }}" class="btn btn-success px-4">
                        <i class="icon-plus"></i> Tambah Data
                    </a>
                    @endif
                </div>

                <hr>

                {{-- Fitur Filter Per Page --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <span class="mr-2">Tampilkan</span>
                        <form action="{{ route('warga.index') }}" method="GET" id="perPageForm">
                            <select name="per_page" class="form-control form-control-sm" onchange="document.getElementById('perPageForm').submit()" style="width: auto;">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </form>
                        <span class="ml-2">data per halaman</span>
                    </div>
                </div>

                <style>
                    .table-wide { white-space: nowrap; }
                    .table-wide th { background-color: #f8f9fa; text-transform: uppercase; font-size: 12px; vertical-align: middle !important; }
                    .table-responsive::-webkit-scrollbar { height: 10px; }
                    .table-responsive::-webkit-scrollbar-thumb { background: #32be8f; border-radius: 10px; }
                    .sticky-col { position: sticky; left: 0; background-color: white !important; z-index: 1; border-right: 2px solid #dee2e6 !important; }
                    /* Styling Pagination */
                    .pagination { margin: 0; }
                    .page-item.active .page-link { background-color: #32be8f; border-color: #32be8f; }
                    .page-link { color: #32be8f; }
                </style>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-wide">
                        <thead class="text-center">
                            <tr>
                                <th width="50" class="sticky-col">No</th>
                                <th class="sticky-col">Nama Lengkap</th>
                                <th>NIK</th>
                                <th>Alamat Lengkap</th>
                                <th>RT/RW</th>
                                <th class="text-success">C1: Pendapatan</th>
                                <th>C2: Tanggungan</th>
                                <th>C3: Rumah</th>
                                <th>C4: Aset</th>
                                <th>C5: Pekerjaan</th>
                                <th>C6: Usia</th>
                                <th>Status Verifikasi</th>
                                <th>Catatan Verifikator</th>
                                <th>Dokumen Pendukung</th>
                                {{-- HANYA ADMIN YANG BISA LIHAT HEADER AKSI --}}
                                @if(Auth::user()->role == 'admin')
                                <th width="120">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($wargas as $index => $w)
                            <tr>
                                <td class="text-center sticky-col">{{ $wargas->firstItem() + $index }}</td>
                                <td class="font-weight-bold sticky-col text-dark">{{ $w->nama }}</td>
                                <td><code>{{ $w->nik }}</code></td>
                                <td>{{ $w->alamat }}</td>
                                <td class="text-center">{{ $w->rt }} / {{ $w->rw }}</td>
                                <td class="font-weight-bold">Rp {{ number_format($w->c1_pendapatan, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $w->c2_tanggungan }} Jiwa</td>
                                <td>{{ $w->c3_status_rumah }}</td>
                                <td>{{ $w->c4_aset }}</td>
                                <td>{{ $w->c5_pekerjaan }}</td>
                                <td class="text-center">{{ $w->c6_usia }} Thn</td>
                                <td class="text-center">
                                    @php
                                        $badges = ['pending' => 'badge-warning', 'setuju' => 'badge-success', 'tolak' => 'badge-danger'];
                                    @endphp
                                    <span class="badge {{ $badges[$w->status_verifikasi] ?? 'badge-secondary' }} p-2 text-white">
                                        {{ strtoupper($w->status_verifikasi) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $w->catatan ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($w->dokumen_pendukung && is_array($w->dokumen_pendukung))
                                        <div class="d-flex gap-1">
                                            @foreach($w->dokumen_pendukung as $key => $file)
                                                <a href="{{ asset('storage/' . $file) }}" target="_blank" class="btn btn-outline-info btn-xs mr-1">
                                                    Berkas {{ $key + 1 }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted small">Tidak ada dokumen</span>
                                    @endif
                                </td>
                                {{-- HANYA ADMIN YANG BISA LIHAT KOLOM TOMBOL EDIT/HAPUS --}}
                                @if(Auth::user()->role == 'admin')
                                <td class="text-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="{{ route('warga.edit', $w->id) }}" class="btn btn-primary btn-sm mr-1" title="Edit Data">
                                            <i class="icon-edit1"></i>
                                        </a>
                                        <form action="{{ route('warga.destroy', $w->id) }}" method="POST" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm btn-delete-confirm" title="Hapus Data">
                                                <i class="icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role == 'admin' ? 15 : 14 }}" class="text-center py-5">Data warga tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Area Pagination --}}
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Menampilkan {{ $wargas->firstItem() ?? 0 }} - {{ $wargas->lastItem() ?? 0 }} dari {{ $wargas->total() }} data
                    </div>
                    <div>
                        {{ $wargas->appends(['per_page' => request('per_page')])->links('pagination::bootstrap-4') }}
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Script SweetAlert2 & Delete Confirmation --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Konfirmasi Hapus SweetAlert
        const deleteButtons = document.querySelectorAll('.btn-delete-confirm');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('.delete-form');
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data warga dan file dokumen akan dihapus permanen dari sistem!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Notifikasi Sukses SweetAlert
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
    });
</script>
@endsection
