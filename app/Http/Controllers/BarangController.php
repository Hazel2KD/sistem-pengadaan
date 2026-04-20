<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Menampilkan Semua Data
    public function index()
    {
{
    $barangs = \App\Models\Barang::latest()->get();
    return view('barang.index', compact('barangs'));
}
    }

    // 2. Form Tambah
    public function create()
    {
        return view('barang.create');
    }

    // 3. Simpan Data Baru
    public function store(Request $request)
    {
        Barang::create([
            'nama_barang' => $request->nama_barang,
            'kode_barang' => $request->kode_barang,
            'stok'        => $request->stok
        ]);

        return redirect('/barang')->with('success', 'Data berhasil ditambah');
    }

    // 4. Form Edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    // 5. Update Data
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kode_barang' => $request->kode_barang,
            'stok'        => $request->stok
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil diupdate!');
    }

    // 6. Hapus Data
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect('/barang')->with('success', 'Barang berhasil dihapus!');
    }

    // 7. Detail (Opsional)
    public function show($id)
    {
        $barang = Barang::findOrFail($id);
        return view('barang.show', compact('barang'));
    }
}
