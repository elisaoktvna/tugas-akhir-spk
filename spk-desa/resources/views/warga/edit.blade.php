@extends('layout.app')

@section('content')
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item"><a href="{{ route('warga.index') }}">Data Warga</a></li>
        <li class="breadcrumb-item active">Edit Warga</li>
    </ol>
</div>

<div class="row gutters">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="card-title">Edit Pendaftaran Penerima Bantuan Sosial</div>
            </div>
            <div class="card-body">
                <form action="{{ route('warga.update', $warga->id) }}" method="POST" enctype="multipart/form-data" id="formWarga">
                    @csrf
                    @method('PUT')

                    <div class="row gutters">
                        <div class="col-12">
                            <h6 class="mb-3 text-success font-weight-bold">I. Identitas Diri</h6>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>NIK (16 Digit)</label>
                                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $warga->nik) }}" placeholder="3512..." required maxlength="16">
                                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-8 col-12">
                            <div class="form-group">
                                <label>Nama Lengkap Kepala Keluarga</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $warga->nama) }}" placeholder="Sesuai KTP" required>
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-8 col-12">
                            <div class="form-group">
                                <label>Alamat Domisili</label>
                                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $warga->alamat) }}" placeholder="Nama Dusun / Jalan" required>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="form-group">
                                <label>RT</label>
                                <input type="text" name="rt" class="form-control" value="{{ old('rt', $warga->rt) }}" placeholder="001" required>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="form-group">
                                <label>RW</label>
                                <input type="text" name="rw" class="form-control" value="{{ old('rw', $warga->rw) }}" placeholder="001" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row gutters">
                        <div class="col-12">
                            <h6 class="mb-3 text-success font-weight-bold">II. Variabel Kriteria Seleksi (Data Riil)</h6>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C1: Pendapatan Total (Rp/Bulan)</label>
                                <input type="number" name="c1_pendapatan" class="form-control" value="{{ old('c1_pendapatan', $warga->c1_pendapatan) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C2: Jumlah Tanggungan (Jiwa)</label>
                                <input type="number" name="c2_tanggungan" class="form-control" value="{{ old('c2_tanggungan', $warga->c2_tanggungan) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C3: Status Tempat Tinggal</label>
                                <select name="c3_status_rumah" class="form-control" required>
                                    @foreach(['Milik Sendiri', 'Sewa/Kontrak', 'Menumpang'] as $opt)
                                        <option value="{{ $opt }}" {{ old('c3_status_rumah', $warga->c3_status_rumah) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C4: Kepemilikan Aset</label>
                                <select name="c4_aset" class="form-control" required>
                                    @foreach(['Tidak Memiliki Aset', 'Hanya Elektronik', 'Memiliki Motor', 'Memiliki Mobil/Lahan'] as $opt)
                                        <option value="{{ $opt }}" {{ old('c4_aset', $warga->c4_aset) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C5: Jenis Pekerjaan Utama</label>
                                <select name="c5_pekerjaan" class="form-control" required>
                                    @foreach(['Tidak Bekerja', 'Buruh/Serabutan', 'Pedagang Kecil', 'Karyawan/Wiraswasta'] as $opt)
                                        <option value="{{ $opt }}" {{ old('c5_pekerjaan', $warga->c5_pekerjaan) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-12">
                            <div class="form-group">
                                <label>C6: Usia Kepala Keluarga</label>
                                <input type="number" name="c6_usia" class="form-control" value="{{ old('c6_usia', $warga->c6_usia) }}" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row gutters">
                        <div class="col-12">
                            <h6 class="mb-2 text-success font-weight-bold">III. Berkas Pendukung (Lama & Baru)</h6>
                        </div>
                        <div class="col-12">
                            <div class="form-group p-4 text-center" style="border: 2px dashed #32be8f; border-radius: 12px; background: #fafffd;">

                                {{-- Area Preview --}}
                                <div id="file-preview-container" class="row mb-3 justify-content-center">
                                    {{-- TAMPILKAN FILE LAMA DARI DATABASE --}}
                                    @if($warga->dokumen_pendukung && is_array($warga->dokumen_pendukung))
                                        @foreach($warga->dokumen_pendukung as $file)
                                        <div class="col-md-2 col-sm-4 col-6 mb-3">
                                            <div class="p-2 border rounded bg-white shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
                                                @if(Str::endsWith($file, '.pdf'))
                                                    <i class="icon-file-text text-danger" style="font-size: 40px;"></i>
                                                @else
                                                    <img src="{{ asset('storage/' . $file) }}" class="img-thumbnail" style="height: 80px; width: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/80?text=Error'">
                                                @endif
                                                <small class="d-block text-truncate mt-1 w-100 text-center">{{ basename($file) }}</small>

                                                {{-- Checkbox Hapus --}}
                                                <div class="custom-control custom-checkbox mt-2">
                                                    <input type="checkbox" name="hapus_dokumen[]" value="{{ $file }}" class="custom-control-input" id="del-{{ $loop->index }}">
                                                    <label class="custom-control-label text-danger small" for="del-{{ $loop->index }}" style="cursor:pointer">Hapus</label>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>

                                <i class="icon-plus-circle h1 text-success opacity-50 d-block"></i>
                                <label class="d-block mt-2 font-weight-bold" style="cursor: pointer;" for="file-selector">
                                    Pilih Dokumen Baru (Tambah Satu Per Satu)
                                </label>

                                <input type="file" id="file-selector" class="form-control-file d-none" multiple accept=".jpg,.jpeg,.png,.pdf">
                                <input type="file" name="files[]" id="real-file-input" class="d-none" multiple>

                                <small class="text-muted d-block mt-2">Ceklis <b>Hapus</b> jika ingin membuang file lama.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row gutters mt-4">
                        <div class="col-12 text-right">
                            <a href="{{ route('warga.index') }}" class="btn btn-outline-secondary px-4 me-2">Batal</a>
                            <button type="submit" class="btn btn-success px-5" style="background-color: #32be8f; border: none;">
                                <i class="icon-save"></i> Update Data Warga
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT UNTUK PREVIEW FILE BARU --}}
<script>
    const fileSelector = document.getElementById('file-selector');
    const realFileInput = document.getElementById('real-file-input');
    const previewContainer = document.getElementById('file-preview-container');
    let dataStorage = new DataTransfer();

    fileSelector.addEventListener('change', function() {
        const files = Array.from(this.files);
        files.forEach(file => {
            dataStorage.items.add(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-2 col-sm-4 col-6 mb-3 position-relative new-file-item';
                let icon = file.type === 'application/pdf'
                    ? '<i class="icon-file-text text-danger" style="font-size: 40px;"></i>'
                    : `<img src="${e.target.result}" class="img-thumbnail" style="height: 80px; width: 100%; object-fit: cover;">`;

                col.innerHTML = `
                    <div class="p-2 border border-success rounded bg-white shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
                        ${icon}
                        <small class="d-block text-truncate mt-1 w-100 text-success text-center">Baru: ${file.name}</small>
                        <button type="button" class="btn btn-danger btn-sm position-absolute rounded-circle btn-remove"
                                data-name="${file.name}" style="top: -5px; right: 5px; padding: 0px 6px;">&times;</button>
                    </div>
                `;
                previewContainer.appendChild(col);
            }
            reader.readAsDataURL(file);
        });
        realFileInput.files = dataStorage.files;
        this.value = '';
    });

    // Menghapus preview file baru (bukan file lama dari DB)
    previewContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            const fileName = e.target.getAttribute('data-name');
            const newDataTransfer = new DataTransfer();
            Array.from(dataStorage.files).forEach(file => {
                if (file.name !== fileName) newDataTransfer.items.add(file);
            });
            dataStorage = newDataTransfer;
            realFileInput.files = dataStorage.files;
            e.target.closest('.new-file-item').remove();
        }
    });
</script>
@endsection
