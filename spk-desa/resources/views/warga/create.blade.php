@extends('layout.app')

@section('content')
    <div class="page-header">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Home</li>
            <li class="breadcrumb-item"><a href="{{ route('warga.index') }}">Data Warga</a></li>
            <li class="breadcrumb-item active">Tambah Warga</li>
        </ol>
    </div>

    <div class="row gutters">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="card-title">Pendaftaran Penerima Bantuan Sosial</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('warga.store') }}" method="POST" enctype="multipart/form-data" id="formWarga">
                        @csrf

                        <div class="row gutters">
                            <div class="col-12">
                                <h6 class="mb-3 text-success font-weight-bold">I. Identitas Diri</h6>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>NIK (16 Digit)</label>
                                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}" placeholder="3512..." required maxlength="16">
                                    @error('nik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8 col-12">
                                <div class="form-group">
                                    <label>Nama Lengkap Kepala Keluarga</label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Sesuai KTP" required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8 col-12">
                                <div class="form-group">
                                    <label>Alamat Domisili</label>
                                    <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat') }}" placeholder="Nama Dusun / Jalan" required>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-2 col-6">
                                <div class="form-group">
                                    <label>RT</label>
                                    <input type="text" name="rt" class="form-control @error('rt') is-invalid @enderror" value="{{ old('rt') }}" placeholder="001" required>
                                    @error('rt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-2 col-6">
                                <div class="form-group">
                                    <label>RW</label>
                                    <input type="text" name="rw" class="form-control @error('rw') is-invalid @enderror" value="{{ old('rw') }}" placeholder="001" required>
                                    @error('rw')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                    <input type="number" name="c1_pendapatan" class="form-control @error('c1_pendapatan') is-invalid @enderror" value="{{ old('c1_pendapatan') }}" placeholder="Misal: 800000" required>
                                    @error('c1_pendapatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <small class="text-muted">Isi angka tanpa titik/koma</small>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>C2: Jumlah Tanggungan (Jiwa)</label>
                                    <input type="number" name="c2_tanggungan" class="form-control @error('c2_tanggungan') is-invalid @enderror" value="{{ old('c2_tanggungan') }}" placeholder="Contoh: 4" required>
                                    @error('c2_tanggungan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>C3: Status Tempat Tinggal</label>
                                    <select name="c3_status_rumah" class="form-control @error('c3_status_rumah') is-invalid @enderror" required>
                                        <option value="" disabled {{ old('c3_status_rumah') == '' ? 'selected' : '' }}>Pilih Kepemilikan</option>
                                        <option value="Milik Sendiri" {{ old('c3_status_rumah') == 'Milik Sendiri' ? 'selected' : '' }}>Milik Sendiri</option>
                                        <option value="Sewa/Kontrak" {{ old('c3_status_rumah') == 'Sewa/Kontrak' ? 'selected' : '' }}>Sewa/Kontrak</option>
                                        <option value="Menumpang" {{ old('c3_status_rumah') == 'Menumpang' ? 'selected' : '' }}>Menumpang (Keluarga/Lainnya)</option>
                                    </select>
                                    @error('c3_status_rumah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>C4: Kepemilikan Aset</label>
                                    <select name="c4_aset" class="form-control @error('c4_aset') is-invalid @enderror" required>
                                        <option value="" disabled {{ old('c4_aset') == '' ? 'selected' : '' }}>Pilih Kategori Aset</option>
                                        <option value="Tidak Memiliki Aset" {{ old('c4_aset') == 'Tidak Memiliki Aset' ? 'selected' : '' }}>Tidak Memiliki Aset</option>
                                        <option value="Hanya Elektronik" {{ old('c4_aset') == 'Hanya Elektronik' ? 'selected' : '' }}>Hanya Aset Elektronik (TV/HP)</option>
                                        <option value="Memiliki Motor" {{ old('c4_aset') == 'Memiliki Motor' ? 'selected' : '' }}>Memiliki Kendaraan Motor</option>
                                        <option value="Memiliki Mobil" {{ old('c4_aset') == 'Memiliki Mobil' ? 'selected' : '' }}>Memiliki Mobil / Lahan Luas</option>
                                    </select>
                                    @error('c4_aset')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>C5: Jenis Pekerjaan Utama</label>
                                    <select name="c5_pekerjaan" class="form-control @error('c5_pekerjaan') is-invalid @enderror" required>
                                        <option value="" disabled {{ old('c5_pekerjaan') == '' ? 'selected' : '' }}>Pilih Kategori Pekerjaan</option>
                                        <option value="Tidak Bekerja/Lansia" {{ old('c5_pekerjaan') == 'Tidak Bekerja/Lansia' ? 'selected' : '' }}>Tidak Bekerja / Lansia</option>
                                        <option value="Buruh Tani/Serabutan" {{ old('c5_pekerjaan') == 'Buruh Tani/Serabutan' ? 'selected' : '' }}>Buruh Tani / Pekerja Serabutan</option>
                                        <option value="Karyawan/Wiraswasta" {{ old('c5_pekerjaan') == 'Karyawan/Wiraswasta' ? 'selected' : '' }}>Karyawan / Wiraswasta</option>
                                    </select>
                                    @error('c5_pekerjaan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label>C6: Usia Kepala Keluarga</label>
                                    <input type="number" name="c6_usia" class="form-control @error('c6_usia') is-invalid @enderror" value="{{ old('c6_usia') }}" placeholder="Contoh: 55" required>
                                    @error('c6_usia')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row gutters">
                            <div class="col-12">
                                <h6 class="mb-2 text-success font-weight-bold">III. Berkas Pendukung (Multiple Upload)</h6>
                            </div>
                            <div class="col-12">
                                <div class="form-group p-4 text-center" style="border: 2px dashed #32be8f; border-radius: 12px; background: #fafffd;">
                                    <div id="file-preview-container" class="row mb-3 justify-content-center"></div>

                                    <i class="icon-plus-circle h1 text-success opacity-50 d-block"></i>
                                    <label class="d-block mt-2 font-weight-bold" style="cursor: pointer;" for="file-selector">
                                        Pilih Dokumen (KTP, KK, Foto Rumah, dll)
                                    </label>

                                    <input type="file" id="file-selector" class="form-control-file d-none" multiple accept=".jpg,.jpeg,.png,.pdf">
                                    <input type="file" name="files[]" id="real-file-input" class="d-none" multiple>

                                    <small class="text-muted d-block mt-2">Anda dapat menambah file satu per satu atau sekaligus.</small>
                                    @error('files.*')
                                        <div class="text-danger mt-1 small font-weight-bold">File tidak valid (Maks 2MB, Format JPG/PNG/PDF).</div>
                                    @enderror
                                    @error('files')
                                        <div class="text-danger mt-1 small font-weight-bold">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row gutters mt-4">
                            <div class="col-12 text-right">
                                <a href="{{ route('warga.index') }}" class="btn btn-outline-secondary px-4 me-2">Batal</a>
                                <button type="submit" class="btn btn-success px-5" style="background-color: #32be8f; border: none;">
                                    <i class="icon-save"></i> Simpan Data Riil
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT UNTUK HANDLE PREVIEW DAN MULTIPLE ADD --}}
    <script>
        const fileSelector = document.getElementById('file-selector');
        const realFileInput = document.getElementById('real-file-input');
        const previewContainer = document.getElementById('file-preview-container');

        // Objek DataTransfer untuk menampung semua file
        let dataStorage = new DataTransfer();

        fileSelector.addEventListener('change', function() {
            const files = Array.from(this.files);

            files.forEach(file => {
                // Tambahkan ke storage internal
                dataStorage.items.add(file);

                const reader = new FileReader();
                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-2 col-sm-4 col-6 mb-3 position-relative';

                    let icon = file.type === 'application/pdf' ?
                        '<i class="icon-file-text text-danger" style="font-size: 40px; margin-top:15px; margin-bottom:15px;"></i>' :
                        `<img src="${e.target.result}" class="img-thumbnail" style="height: 80px; width: 100%; object-fit: cover;">`;

                    col.innerHTML = `
                    <div class="p-2 border rounded bg-white shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
                        ${icon}
                        <small class="d-block text-truncate mt-1 w-100 text-center" title="${file.name}">${file.name}</small>
                        <button type="button" class="btn btn-danger btn-sm position-absolute rounded-circle btn-remove"
                                data-name="${file.name}" style="top: -5px; right: 5px; padding: 0px 6px;">&times;</button>
                    </div>
                `;
                    previewContainer.appendChild(col);
                }
                reader.readAsDataURL(file);
            });

            // Sinkronisasi ke input file asli
            realFileInput.files = dataStorage.files;
            // Reset selector agar bisa pilih file yang sama berulang kali
            this.value = '';
        });

        // Event Delegation untuk tombol hapus
        previewContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-remove')) {
                const fileName = e.target.getAttribute('data-name');
                const newDataTransfer = new DataTransfer();

                Array.from(dataStorage.files).forEach(file => {
                    if (file.name !== fileName) {
                        newDataTransfer.items.add(file);
                    }
                });

                dataStorage = newDataTransfer;
                realFileInput.files = dataStorage.files;
                e.target.closest('.col-md-2').remove();
            }
        });
    </script>
@endsection
