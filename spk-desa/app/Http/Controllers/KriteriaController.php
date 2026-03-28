<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        // Ambil semua data kriteria dari database hasil seeder
        $kriterias = Kriteria::all();

        // Kirim data ke view index
        return view('kriteria.index', compact('kriterias'));
    }

    public function edit($id)
{
    $kriteria = \App\Models\Kriteria::findOrFail($id);
    return view('kriteria.edit', compact('kriteria'));
}

// Menyimpan perubahan nama kriteria
public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:255',
    ]);

    $kriteria = \App\Models\Kriteria::findOrFail($id);
    $kriteria->update([
        'nama' => $request->nama
    ]);

    return redirect()->route('kriteria.index')->with('success', 'Nama Kriteria berhasil diperbarui!');
}
}
