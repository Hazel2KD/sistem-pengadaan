<?php

namespace App\Http\Controllers;

use App\Models\Pengadaan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengadaan::with('barang')->where('status', 'Diterima');

        // Filter berdasarkan tanggal jika diisi
        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('tanggal_pemesanan', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporans = $query->latest()->get();
        $totalPengeluaran = $laporans->sum('total_biaya');

        return view('laporan.index', compact('laporans', 'totalPengeluaran'));
    }

    public function cetak(Request $request)
    {
        // Fungsi ini nanti bisa diarahkan ke tampilan print browser (window.print)
        $query = Pengadaan::with('barang')->where('status', 'Diterima');

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('tanggal_pemesanan', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $laporans = $query->get();
        return view('laporan.cetak', compact('laporans'));
    }


    public function downloadPDF(Request $request)
    {
        $pengadaans = Pengadaan::where('status', 'Diterima')->get();
        $totalPengeluaran = $pengadaans->sum('total_biaya');

      
        $pdf = Pdf::loadView('laporan.pdf', compact('pengadaans', 'totalPengeluaran'));

        return $pdf->download('laporan-pengadaan.pdf');
    }
}
