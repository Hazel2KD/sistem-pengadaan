<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pengadaan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Data
        $totalBarang = Barang::count();
        $totalPengadaan = Pengadaan::count();
        $totalSupplier = Pengadaan::distinct('nama_supplier')->count('nama_supplier');
        $hariIni = Pengadaan::whereDate('created_at', today())->count();
        $pengadaanTerbaru = Pengadaan::with('barang')->latest()->take(5)->get();

        // 3. ADMIN 
        return view('admin.dashboard', compact(
            'totalBarang',
            'totalPengadaan',
            'totalSupplier',
            'hariIni',
            'pengadaanTerbaru'
        ));
    }
}
