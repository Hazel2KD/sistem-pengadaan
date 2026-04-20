<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use App\Models\Barang;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    public function index()
    {
        $pengadaans = Pengadaan::with('barang')->latest()->get();
        return view('pengadaan.index', compact('pengadaans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('pengadaan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'barang_id' => 'required',
            'nama_supplier' => 'required',
            'jenis_kendaraan' => 'required',
            'nopol' => 'required',
            'jumlah' => 'required|numeric',
            'jumlah_biji' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
            'tanggal_pemesanan' => 'required|date',
        ]);

        $total_biaya = $request->jumlah * $request->harga_satuan;

        Pengadaan::create([
            'barang_id' => $request->barang_id,
            'nama_supplier' => $request->nama_supplier,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'nopol' => $request->nopol,
            'jumlah' => $request->jumlah,
            'jumlah_biji' => $request->jumlah_biji,
            'harga_satuan' => $request->harga_satuan,
            'total_biaya' => $total_biaya,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
            'status' => 'Pending',
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Data pengadaan berhasil ditambah!');
    }

    public function edit($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);
        $barangs = Barang::all();
        return view('pengadaan.edit', compact('pengadaan', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'nama_supplier' => 'required',
            'jenis_kendaraan' => 'required',
            'nopol' => 'required',
            'jumlah' => 'required|numeric',
            'jumlah_biji' => 'required|numeric',
            'harga_satuan' => 'required|numeric',
            'tanggal_pemesanan' => 'required|date',
        ]);

        $pengadaan = Pengadaan::findOrFail($id);
        $total_biaya = $request->jumlah * $request->harga_satuan;

        $pengadaan->update([
            'barang_id' => $request->barang_id,
            'nama_supplier' => $request->nama_supplier,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'nopol' => $request->nopol,
            'jumlah' => $request->jumlah,
            'jumlah_biji' => $request->jumlah_biji,
            'harga_satuan' => $request->harga_satuan,
            'total_biaya' => $total_biaya,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
        ]);

        return redirect()->route('pengadaan.index')->with('success', 'Data pengadaan berhasil diperbarui!');
    }

    public function updateStatus($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);

        if ($pengadaan->status == 'Pending') {
            $barang = Barang::find($pengadaan->barang_id);

            if ($barang) {
                $stokBaru = $barang->stok + $pengadaan->jumlah_biji;
                $barang->update(['stok' => $stokBaru]);
                $pengadaan->update(['status' => 'Diterima']);

                return redirect()->back()->with('success', 'Status berhasil diperbarui dan stok bertambah!');
            }
        }

        return redirect()->back()->with('error', 'Gagal memproses data.');
    }

    public function destroy($id)
    {
        $pengadaan = Pengadaan::findOrFail($id);
        $pengadaan->delete();

        return redirect()->route('pengadaan.index')->with('success', 'Data berhasil dihapus');
    }
}
