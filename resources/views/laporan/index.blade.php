<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                Laporan Pengadaan Barang (Selesai)
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
                <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px] max-w-[300px]">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="w-full rounded-xl border-gray-200 text-gray-700 shadow-sm focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold bg-gray-50 px-4 py-2.5">
                    </div>
                    <div class="flex-1 min-w-[200px] max-w-[300px]">
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" class="w-full rounded-xl border-gray-200 text-gray-700 shadow-sm focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold bg-gray-50 px-4 py-2.5">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="bg-[#1a3a32] hover:bg-[#122822] text-white px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg transition">
                            FILTER DATA
                        </button>
                        <a href="{{ route('laporan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-6 py-2.5 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-sm transition">
                            RESET
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 mb-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[#1a3a32] flex flex-col justify-center">
                <p class="text-gray-400 text-[10px] uppercase font-black tracking-[0.2em] mb-1">Total Pengeluaran (Berdasarkan Filter)</p>
                <h3 class="text-[#1a3a32] text-3xl font-black tracking-tighter">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#1a3a32] text-white">
                        <tr>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Barang</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Supplier & Nopol</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Fisik</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-right">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($laporans as $l)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="px-6 py-5 text-sm font-bold text-gray-500 uppercase">{{ \Carbon\Carbon::parse($l->tanggal_pemesanan)->format('d/m/Y') }}</td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-gray-800 uppercase tracking-tighter">
                                    {{ $l->barang->nama_barang ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="font-black text-[#1a3a32] uppercase text-sm tracking-tight">
                                    {{ $l->nama_supplier }}
                                </div>
                                <div class="text-[10px] font-bold text-gray-400 mt-1 uppercase">
                                    {{ $l->jenis_kendaraan }} | {{ $l->nopol }}
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="text-sm font-black text-gray-800">{{ $l->jumlah_biji }}</span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase ml-1">Batang</span>
                            </td>
                            <td class="px-6 py-5 text-right font-bold text-gray-600">
                                Rp {{ number_format($l->total_biaya, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-sm">Tidak ada data laporan untuk periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex">
                <a href="{{ route('laporan.download') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg transition">
                    CETAK LAPORAN (PDF)
                </a>
            </div>

        </div>
    </div>
</x-app-layout>