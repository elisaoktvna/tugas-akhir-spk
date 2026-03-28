<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WargaController extends Controller
{
    /**
     * Menampilkan daftar warga (Tampilan Admin)
     */
    public function index(Request $request)
    {
        // Ambil jumlah per page dari dropdown (default 10)
        $perPage = $request->get('per_page', 10);

        // Gunakan paginate() sebagai pengganti get()
        $wargas = Warga::latest()->paginate($perPage);

        // Kirim data ke view
        return view('warga.index', compact('wargas'));
    }

    /**
     * Menampilkan form tambah warga
     */
    public function create()
    {
        return view('warga.create');
    }

    /**
     * Menyimpan data warga baru beserta banyak dokumen
     */
    public function store(Request $request)
    {
        // 1. Lakukan validasi dan simpan hasilnya di variabel $validatedData
        $validatedData = $request->validate([
            'nik' => 'required|digits:16|unique:wargas,nik',
            'nama' => 'required|string|max:255',
            'alamat' => 'required',
            'rt' => 'required|max:3',
            'rw' => 'required|max:3',
            'c1_pendapatan' => 'required|numeric',
            'c2_tanggungan' => 'required|integer',
            'c3_status_rumah' => 'required|string',
            'c4_aset' => 'required|string',
            'c5_pekerjaan' => 'required|string',
            'c6_usia' => 'required|integer',
            'files.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048', // Validasi tiap file
        ]);

        // 2. Gunakan data yang TERVALIDASI, bukan lagi $request->all()
        $data = $validatedData;
        $paths = [];

        // 3. Proses upload banyak file jika ada
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                // Simpan ke folder public/dokumen_warga
                $path = $file->store('dokumen_warga', 'public');
                $paths[] = $path;
            }
        }

        // 4. Tambahkan data ekstra (path file & status default)
        $data['dokumen_pendukung'] = $paths; // Simpan array path ke kolom JSON/Text
        $data['status_verifikasi'] = 'pending'; // Status awal selalu pending

        // 5. Simpan ke database
        Warga::create($data);

        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Ditambahkan!');
    }

    /**
     * Menampilkan form edit warga
     */
    public function edit($id)
    {
        $warga = Warga::findOrFail($id);

        return view('warga.edit', compact('warga'));
    }

    /**
     * Memperbarui data warga dan mengelola dokumen (Tambah/Hapus)
     */
    public function update(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);

        // 1. Lakukan validasi dan simpan hasilnya di variabel $validatedData
        $validatedData = $request->validate([
            'nik' => 'required|digits:16|unique:wargas,nik,'.$id,
            'nama' => 'required|string|max:255',
            'alamat' => 'required',
            'rt' => 'required|max:3',
            'rw' => 'required|max:3',
            'c1_pendapatan' => 'required|numeric',
            'c2_tanggungan' => 'required|integer',
            'c3_status_rumah' => 'required|string',
            'c4_aset' => 'required|string',
            'c5_pekerjaan' => 'required|string',
            'c6_usia' => 'required|integer',
            'files.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // 2. Gunakan data yang TERVALIDASI, bukan lagi $request->all()
        $data = $validatedData;

        // 3. Ambil daftar dokumen lama dari database
        $paths = $warga->dokumen_pendukung ?? [];

        // 4. LOGIKA HAPUS: Cek apakah ada request hapus_dokumen dari checkbox
        if ($request->has('hapus_dokumen')) {
            foreach ($request->hapus_dokumen as $fileToDelete) {
                // Hapus file fisik dari folder storage/public/dokumen_warga
                if (Storage::disk('public')->exists($fileToDelete)) {
                    Storage::disk('public')->delete($fileToDelete);
                }

                // Buang path tersebut dari array $paths
                $paths = array_diff($paths, [$fileToDelete]);
            }
        }

        // 5. LOGIKA TAMBAH: Jika ada upload file baru
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('dokumen_warga', 'public');
                $paths[] = $path;
            }
        }

        // 6. Reset index array agar urut kembali (mencegah error JSON array)
        $data['dokumen_pendukung'] = array_values($paths);

        // 7. Update database
        $warga->update($data);

        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Diperbarui!');
    }

    /**
     * Menghapus data warga beserta seluruh filenya di storage
     */
    public function destroy($id)
    {
        $warga = Warga::findOrFail($id);

        // Hapus semua file fisik dari folder storage agar tidak menumpuk
        if ($warga->dokumen_pendukung) {
            foreach ($warga->dokumen_pendukung as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $warga->delete();

        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Dihapus!');
    }

    // Menampilkan daftar warga yang butuh verifikasi
    public function verifikasiIndex()
    {
        $wargas = Warga::where('status_verifikasi', 'pending')->latest()->get();

        return view('verifikator.index', compact('wargas'));
    }

    // Melihat detail data dan berkas sebelum diputuskan
    public function verifikasiShow($id)
    {
        $warga = Warga::findOrFail($id);

        return view('verifikator.show', compact('warga'));
    }

    // Menyimpan keputusan (Setuju/Tolak)
    public function verifikasiProses(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);

        // Catatan: Walaupun untuk verifikasi ini sederhana, lebih aman tetap divalidasi
        $request->validate([
            'status' => 'required|in:setuju,tolak',
            'catatan' => 'nullable|string'
        ]);

        $warga->update([
            'status_verifikasi' => $request->status, // 'setuju' atau 'tolak'
            'catatan' => $request->catatan,
            'verified_by' => auth()->id(),
        ]);

        $pesan = $request->status == 'setuju' ? 'Data berhasil disetujui!' : 'Data ditolak.';

        return redirect()->route('verifikasi.index')->with('success', $pesan);
    }
}
