<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\BarangController;
use App\Models\Barang;
use App\Models\Pengadaan;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'proses_login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {



    // Dashboard Logic (Admin vs Owner)
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // 1. Data
        $totalBarang = Barang::count();
        $totalPengadaan = Pengadaan::count();
        $totalSupplier = Pengadaan::distinct('nama_supplier')->count('nama_supplier');
        $hariIni = Pengadaan::whereDate('created_at', today())->count();
        $pengadaanTerbaru = Pengadaan::with('barang')->latest()->take(5)->get();

        // Owner
        if ($user->role == 'owner') {
            $totalPengeluaran = Pengadaan::where('status', 'Diterima')->sum('total_biaya');
            $totalVolume = Pengadaan::where('status', 'Diterima')->sum('jumlah');

            $dataGrafik = [];
            $labels = [];

            for ($i = 5; $i >= 0; $i--) {
                $bulan = now()->subMonths($i);
                $labels[] = $bulan->format('M');

                // Gunakan query yang dikelompokkan agar orWhere tidak merusak hasil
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

        // 3. ADMIN 
        return view('dashboard', compact(
            'totalBarang',
            'totalPengadaan',
            'totalSupplier',
            'hariIni',
            'pengadaanTerbaru'
        ));
    })->name('dashboard');


    Route::resource('barang', BarangController::class);
    Route::resource('pengadaan', PengadaanController::class);


    Route::post('/pengadaan/{id}/update-status', [PengadaanController::class, 'updateStatus'])->name('pengadaan.updateStatus');
    Route::get('/laporan', [PengadaanController::class, 'laporan'])->name('pengadaan.laporan');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::middleware(['auth'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/laporan/download-pdf', [LaporanController::class, 'downloadPDF'])->name('laporan.download');
    });
});

require __DIR__ . '/auth.php';
