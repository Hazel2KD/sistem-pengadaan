<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Pengadaan;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {

        $totalBarang = Barang::count();
        $totalSupplier = Pengadaan::distinct('nama_supplier')->count('nama_supplier');
        $totalPengadaan = Pengadaan::count();
        $hariIni = Pengadaan::whereDate('created_at', today())->count();
        $pengadaanTerbaru = Pengadaan::with('barang')->latest()->take(5)->get();

        //  UNTUK GRAFIK OWNER ---
        $dataGrafik = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);

            // Menghitung total volume kayu (jumlah_biji) per bulan
            $totalVolume = Pengadaan::whereYear('tanggal_pemesanan', $bulan->year)
                ->whereMonth('tanggal_pemesanan', $bulan->month)
                ->sum('jumlah');

            $dataGrafik[] = $totalVolume;
            $labels[] = $bulan->format('M');
        }

        // Kirim semua (view dashboard)
        return view('owner.dashboard', compact(
            'totalBarang',
            'totalSupplier',
            'totalPengadaan',
            'hariIni',
            'pengadaanTerbaru',
            'dataGrafik', 
            'labels'      
        ));
    }
}
