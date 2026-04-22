<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-white leading-tight uppercase tracking-widest">
                {{ __('Dashboard Sistem Pengadaan Barang') }}
            </h2>
            
            <div class="text-white/70 text-xs font-bold uppercase tracking-widest">
                <span id="currentDate">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
                <span class="mx-2">|</span>
                <span id="currentTime" class="text-green-400">00:00:00</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Stat Cards dengan Border Samping --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white border-l-8 border-[#1a3a32] shadow-sm rounded-xl p-6 transition hover:shadow-lg">
                    <p class="text-xs font-bold text-[#1a3a32] uppercase tracking-[0.2em]">Total Barang</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalBarang }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#2d5a4e] shadow-sm rounded-xl p-6 transition hover:shadow-lg">
                    <p class="text-xs font-bold text-[#2d5a4e] uppercase tracking-[0.2em]">Total Supplier</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalSupplier }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#3b7a6a] shadow-sm rounded-xl p-6 transition hover:shadow-lg">
                    <p class="text-xs font-bold text-[#3b7a6a] uppercase tracking-[0.2em]">Total Pengadaan</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalPengadaan }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#4ea28b] shadow-sm rounded-xl p-6 transition hover:shadow-lg">
                    <p class="text-xs font-bold text-[#4ea28b] uppercase tracking-[0.2em]">Input Hari Ini</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $hariIni }}</p>
                </div>
            </div>

            {{-- Tabel Data --}}
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
                <div class="p-6 text-gray-900 border-b border-gray-100 flex justify-between items-center bg-white">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-6 bg-[#1a3a32] rounded-full"></div>
                        <h3 class="text-lg font-black uppercase tracking-tight text-gray-800"> Pengadaan Kayu Terbaru</h3>
                    </div>
                    <a href="{{ route('pengadaan.index') }}" class="text-xs font-bold text-[#1a3a32] hover:text-green-700 uppercase tracking-widest border-b-2 border-[#1a3a32] pb-1 transition">
                        Lihat Semua →
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-[#1a3a32] text-white">
                            <tr>
                                <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Tanggal</th>
                                <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Nama Barang</th>
                                <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em]">Supplier & Logistik</th>
                                <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Volume</th>
                                <th class="px-6 py-4 text-[10px] uppercase font-black tracking-[0.2em] text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($pengadaanTerbaru as $p)
                            <tr class="hover:bg-green-50/30 transition duration-150">
                                <td class="px-6 py-5 text-sm font-bold text-gray-600 uppercase">
                                    {{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d M Y') }}
                                </td>
                                <td class="px-6 py-5 font-black text-gray-800 uppercase tracking-tighter">
                                    {{ $p->barang->nama_barang ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-5">
                                    <div class="font-black text-[#1a3a32] uppercase text-sm tracking-tight">{{ $p->nama_supplier }}</div>
                                    <div class="text-[10px] font-bold text-gray-400 mt-1 uppercase">
                                        {{ $p->jenis_kendaraan ?? '-' }} <span class="mx-1 text-gray-300">|</span> {{ $p->nopol ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="text-sm font-black text-gray-800">{{ $p->jumlah }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase align-top ml-0.5">m³</span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="px-3 py-1.5 text-[9px] font-black rounded-full uppercase tracking-widest {{ $p->status == 'Pending' ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-green-100 text-green-700 border border-green-200' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-sm">
                                    Belum ada data pengadaan kayu yang tercatat.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

   
<script>
    function updateClock() {
        const now = new Date();
        
    
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        
        document.getElementById('currentTime').textContent = timeString;
    }

    // Jalankan fungsi setiap 1 detik (1000 milidetik)
    setInterval(updateClock, 1000);
    updateClock();
</script>
</x-app-layout>