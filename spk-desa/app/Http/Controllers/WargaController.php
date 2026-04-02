<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WargaController extends Controller
{
    /**
     * Menampilkan daftar warga (Admin & Verifikator bisa akses)
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $wargas = Warga::latest()->paginate($perPage);

        return view('warga.index', compact('wargas'));
    }

    /**
     * Menampilkan form tambah warga (Hanya Admin)
     */
    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin yang dapat menambah data.');
        }

        return view('warga.create');
    }

    /**
     * Menyimpan data warga baru (Hanya Admin)
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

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
            'files.*' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $validatedData;
        $paths = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('dokumen_warga', 'public');
                $paths[] = $path;
            }
        }

        $data['dokumen_pendukung'] = $paths;
        $data['status_verifikasi'] = 'pending';

        Warga::create($data);

        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Ditambahkan!');
    }

    /**
     * Menampilkan form edit warga (Hanya Admin)
     */
    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin yang dapat mengubah data.');
        }

        $warga = Warga::findOrFail($id);
        return view('warga.edit', compact('warga'));
    }

    /**
     * Memperbarui data warga (Hanya Admin)
     */
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $warga = Warga::findOrFail($id);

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

        $data = $validatedData;
        $paths = $warga->dokumen_pendukung ?? [];

        if ($request->has('hapus_dokumen')) {
            foreach ($request->hapus_dokumen as $fileToDelete) {
                if (Storage::disk('public')->exists($fileToDelete)) {
                    Storage::disk('public')->delete($fileToDelete);
                }
                $paths = array_diff($paths, [$fileToDelete]);
            }
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('dokumen_warga', 'public');
                $paths[] = $path;
            }
        }

        $data['dokumen_pendukung'] = array_values($paths);
        $warga->update($data);

        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Diperbarui!');
    }

    /**
     * Menghapus data warga (Hanya Admin)
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya Admin yang dapat menghapus data.');
        }

        $warga = Warga::findOrFail($id);

        if ($warga->dokumen_pendukung) {
            foreach ($warga->dokumen_pendukung as $file) {
                Storage::disk('public')->delete($file);
            }
        }

        $warga->delete();
        return redirect()->route('warga.index')->with('success', 'Data Warga Berhasil Dihapus!');
    }

    // --- Bagian Verifikasi (Admin & Verifikator bisa akses) ---

    public function verifikasiIndex()
    {
        $wargas = Warga::where('status_verifikasi', 'pending')->latest()->get();
        return view('verifikator.index', compact('wargas'));
    }

    public function verifikasiShow($id)
    {
        $warga = Warga::findOrFail($id);
        return view('verifikator.show', compact('warga'));
    }

    public function verifikasiProses(Request $request, $id)
    {
        $warga = Warga::findOrFail($id);

        $request->validate([
            'status' => 'required|in:setuju,tolak',
            'catatan' => 'nullable|string'
        ]);

        $warga->update([
            'status_verifikasi' => $request->status,
            'catatan' => $request->catatan,
            'verified_by' => auth()->id(),
        ]);

        $pesan = $request->status == 'setuju' ? 'Data berhasil disetujui!' : 'Data ditolak.';
        return redirect()->route('verifikasi.index')->with('success', $pesan);
    }
}
