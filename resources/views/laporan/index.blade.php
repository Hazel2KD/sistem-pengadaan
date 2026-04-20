<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Laporan Pengadaan Barang (Selesai)
        </h2>
    </x-slot>

    <div class="py-12 px-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md mb-6">
                <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm text-gray-400">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="rounded bg-gray-700 text-white border-gray-600 shadow-sm focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" class="rounded bg-gray-700 text-white border-gray-600 shadow-sm focus:border-blue-500">
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                        Filter Data
                    </button>
                    <a href="{{ route('laporan.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-blue-900 border-l-4 border-blue-500 p-4 mb-6 rounded shadow-md">
                <p class="text-blue-200 text-sm uppercase font-bold">Total Pengeluaran (Berdasarkan Filter):</p>
                <h3 class="text-white text-3xl font-bold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-700 text-gray-300 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Barang</th>
                                <th class="px-6 py-4">Supplier & Nopol</th>
                                <th class="px-6 py-4 text-center">Fisik</th>
                                <th class="px-6 py-4 text-right">Total Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700 text-gray-300">
                            @forelse($laporans as $l)
                            <tr class="hover:bg-gray-700/30">
                                <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($l->tanggal_pemesanan)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 font-bold text-white">{{ $l->barang->nama_barang }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-blue-400">{{ $l->nama_supplier }}</span><br>
                                    <span class="text-[10px] uppercase font-mono">{{ $l->jenis_kendaraan }} | {{ $l->nopol }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">{{ $l->jumlah_biji }} <span class="text-[10px]">BTG</span></td>
                                <td class="px-6 py-4 text-right font-bold text-green-400">Rp {{ number_format($l->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center italic text-gray-500">Tidak ada data laporan untuk periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('laporan.download') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-xs uppercase tracking-widest shadow-lg transition">
                    Cetak Laporan (PDF)
                </a>
            </div>

        </div>
    </div>
</x-app-layout>