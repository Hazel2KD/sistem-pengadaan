<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                Daftar Riwayat Pengadaan
            </h2>

            @if(Auth::user()->role == 'admin')
            <a href="{{ route('pengadaan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg transition">
                + INPUT PENGADAAN
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#1a3a32] text-white">
                        <tr>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Nama Barang</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Supplier & Logistik</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Volume</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Fisik</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Total Biaya</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Status</th>
                            {{-- Pengecekan Akses Kolom AKSI --}}
                            @if(Auth::user()->role == 'admin')
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">AKSI</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($pengadaans as $p)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="px-6 py-5 text-sm font-bold text-gray-500 uppercase">
                                {{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-gray-800 uppercase tracking-tighter">
                                    {{ $p->barang->nama_barang ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="px-6 py-5">
                                <div class="font-black text-[#1a3a32] uppercase text-sm tracking-tight">
                                    {{ $p->nama_supplier ?? '-' }}
                                </div>
                                <div class="text-[10px] font-bold text-gray-400 mt-1 uppercase">
                                    {{ $p->jenis_kendaraan ?? '-' }} <span class="mx-1 text-gray-300">|</span> {{ $p->nopol ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="text-sm font-black text-gray-800">{{ $p->jumlah }}</span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase ml-1">M³</span>
                            </td>

                            <td class="px-6 py-5 text-center">
                                <span class="text-sm font-black text-gray-800">{{ $p->jumlah_biji ?? 0 }}</span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase ml-1">Batang</span>
                            </td>

                            <td class="px-6 py-5 text-sm font-bold text-gray-600">
                                Rp {{ number_format($p->total_biaya, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-5 text-center">
                                @if($p->status == 'Pending')
                                <span class="px-3 py-1.5 text-[9px] font-black rounded-full uppercase tracking-widest bg-amber-100 text-amber-700 border border-amber-200">
                                    {{ $p->status }}
                                </span>
                                @else
                                <span class="px-3 py-1.5 text-[9px] font-black rounded-full uppercase tracking-widest bg-green-100 text-green-700 border border-green-200">
                                    {{ $p->status }}
                                </span>
                                @endif
                            </td>

                            {{-- Hanya render isi TD jika User adalah Admin --}}
                            @if(Auth::user()->role == 'admin')
                            <td class="px-6 py-5">
                                <div class="flex justify-center items-center gap-2">
                                    @if($p->status == 'Pending')
                                    <form action="{{ route('pengadaan.updateStatus', $p->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-[9px] font-black uppercase px-3 py-2 rounded-lg transition shadow-sm">
                                            Terima
                                        </button>
                                    </form>

                                    <a href="{{ route('pengadaan.edit', $p->id) }}" class="bg-amber-400 hover:bg-amber-500 text-white text-[9px] font-black uppercase px-3 py-2 rounded-lg transition shadow-sm">
                                        Edit
                                    </a>
                                    @endif

                                    <form action="{{ route('pengadaan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-[9px] font-black uppercase px-3 py-2 rounded-lg transition shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-400 italic text-sm">
                                Belum ada data pengadaan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>