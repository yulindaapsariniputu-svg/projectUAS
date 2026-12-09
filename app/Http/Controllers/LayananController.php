<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // READ: Menampilkan data
    public function index()
    {
        $layanan = Layanan::all();

        return view('layanan.index', compact('layanan'));
    }

    // CREATE: Form tambah
    public function create()
    {
        return view('layanan.create');
    }

    // CREATE: Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
            'harga_layanan' => 'required|numeric|min:0'
        ]);

        Layanan::create($request->only(
            'nama_layanan',
            'harga_layanan'
        ));

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan!');
    }

    // UPDATE: Form edit
    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('layanan.edit', compact('layanan'));
    }

    // UPDATE: Simpan perubahan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|max:100',
            'harga_layanan' => 'required|numeric|min:0'
        ]);

        $layanan = Layanan::findOrFail($id);

        $layanan->update($request->only(
            'nama_layanan',
            'harga_layanan'
        ));

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil diperbarui!');
    }

    // DELETE: Hapus data
    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil dihapus!');
    }
}