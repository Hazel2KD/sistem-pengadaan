<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                Jenis Kayu
            </h2>
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('barang.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg transition">
                + TAMBAH JENIS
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
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">No</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Nama Barang</th>
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Stok</th>
                            @if(Auth::user()->role == 'admin')
                            <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">AKSI</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($barangs as $index => $barang)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="px-6 py-5 text-sm font-bold text-gray-400 text-center">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-gray-800 uppercase tracking-tighter">
                                    {{ $barang->nama_barang }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-center">
                                @if($barang->stok <= 5)
                                    <span class="px-3 py-1.5 text-[10px] font-black rounded-full uppercase tracking-widest bg-red-100 text-red-600 border border-red-200">
                                    {{ $barang->stok }}
                                    </span>
                                    @else
                                    <span class="px-3 py-1.5 text-[10px] font-black rounded-full uppercase tracking-widest bg-green-100 text-green-700 border border-green-200">
                                        {{ $barang->stok }}
                                    </span>
                                    @endif
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex justify-center items-center gap-2">
                                    {{-- Hanya Admin yang bisa melihat tombol Edit dan Hapus --}}
                                    @if(Auth::user()->role == 'admin')

                                    <a href="{{ route('barang.edit', $barang->id) }}"
                                        class="bg-amber-400 hover:bg-amber-500 text-white text-[9px] font-black uppercase px-3 py-2 rounded-lg transition shadow-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white text-[9px] font-black uppercase px-3 py-2 rounded-lg transition shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                    @else
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic text-sm">
                                Belum ada data jenis kayu yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>