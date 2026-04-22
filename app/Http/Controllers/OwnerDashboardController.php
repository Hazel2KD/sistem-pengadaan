<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pengadaan;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        // 1. Data
        $totalBarang = Barang::count();
        $totalPengadaan = Pengadaan::count();
        $totalSupplier = Pengadaan::distinct('nama_supplier')->count('nama_supplier');
        $hariIni = Pengadaan::whereDate('created_at', today())->count();
        $pengadaanTerbaru = Pengadaan::with('barang')->latest()->take(5)->get();

        $totalPengeluaran = Pengadaan::where('status', 'Diterima')->sum('total_biaya');
        $totalVolume = Pengadaan::where('status', 'Diterima')->sum('jumlah');

        $dataGrafik = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $labels[] = $bulan->format('M');

            
            $total = Pengadaan::where(function ($query) use ($bulan) {
                $query->where(function ($q) use ($bulan) {
                    $q->whereYear('tanggal_pemesanan', $bulan->year)
                        ->whereMonth('tanggal_pemesanan', $bulan->month);
                })
                    ->orWhere(function ($q) use ($bulan) {
                        $q->whereYear('created_at', $bulan->year)
                            ->whereMonth('created_at', $bulan->month);
                    });
            })->sum('jumlah');

            $dataGrafik[] = (float)$total;
        }

        return view('owner.dashboard', compact(
            'totalBarang',
            'totalPengadaan',
            'totalSupplier',
            'hariIni',
            'pengadaanTerbaru',
            'totalPengeluaran',
            'totalVolume',
            'dataGrafik',
            'labels'
        ));
    }
}
