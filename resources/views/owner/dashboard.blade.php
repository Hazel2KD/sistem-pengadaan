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

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                Dashboard Owner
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

            <!-- STAT CARDS -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white border-l-8 border-[#1a3a32] shadow-sm rounded-2xl p-6 transition hover:shadow-lg">
                    <p class="text-[10px] font-black text-[#1a3a32] uppercase tracking-widest">Total Barang</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalBarang }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#2d5a4e] shadow-sm rounded-2xl p-6 transition hover:shadow-lg">
                    <p class="text-[10px] font-black text-[#2d5a4e] uppercase tracking-widest">Total Supplier</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalSupplier }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#3b7a6a] shadow-sm rounded-2xl p-6 transition hover:shadow-lg">
                    <p class="text-[10px] font-black text-[#3b7a6a] uppercase tracking-widest">Total Pengadaan</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $totalPengadaan }}</p>
                </div>

                <div class="bg-white border-l-8 border-[#4ea28b] shadow-sm rounded-2xl p-6 transition hover:shadow-lg">
                    <p class="text-[10px] font-black text-[#4ea28b] uppercase tracking-widest">Input Hari Ini</p>
                    <p class="text-4xl font-black text-gray-900 mt-2">{{ $hariIni }}</p>
                </div>
            </div>

            <!-- GRAFIK & TABEL LAYOUT -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KIRI: GRAFIK (Lebar 2/3) -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 h-full flex flex-col">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="w-2 h-6 bg-[#1a3a32] rounded-full"></div>
                            <h3 class="text-lg font-black uppercase tracking-tight text-gray-800">Tren Pengadaan Kayu (Volume)</h3>
                        </div>

                        <div class="flex-grow" style="min-height: 300px;">
                            <canvas id="ownerChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- KANAN: TABEL PENGADAAN TERBARU (Lebar 1/3) -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-100 h-full flex flex-col">
                        <div class="p-6 text-gray-900 border-b border-gray-100 flex justify-between items-center bg-white">
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-6 bg-[#1a3a32] rounded-full"></div>
                                <h3 class="text-lg font-black uppercase tracking-tight text-gray-800">Pengadaan Terbaru</h3>
                            </div>
                        </div>

                        <div class="overflow-y-auto flex-grow p-4">
                            @forelse($pengadaanTerbaru as $p)
                            <div class="mb-4 p-4 rounded-2xl border border-gray-100 bg-gray-50 hover:bg-[#1a3a32]/5 transition flex justify-between items-center">
                                <div>
                                    <p class="text-[10px] font-black text-[#1a3a32] uppercase tracking-widest mb-1">{{ \Carbon\Carbon::parse($p->tanggal_pemesanan)->format('d M Y') }}</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $p->barang->nama_barang ?? 'N/A' }}</p>
                                    <p class="text-xs font-bold text-gray-500 mt-1">{{ $p->nama_supplier }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-black text-gray-800">{{ $p->jumlah }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase">m³</span>
                                    <div class="mt-1">
                                        <span class="px-2 py-1 text-[8px] font-black rounded-full uppercase tracking-widest {{ $p->status == 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                            {{ $p->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-8 text-gray-400 italic text-sm">
                                Belum ada pengadaan terbaru.
                            </div>
                            @endforelse
                        </div>
                        
                        <div class="p-4 border-t border-gray-100 bg-gray-50 text-center">
                            <a href="{{ route('pengadaan.index') }}" class="text-[10px] font-black text-[#1a3a32] hover:text-green-700 uppercase tracking-widest transition">
                                Lihat Semua Pengadaan →
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // JAM
            function updateClock() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                document.getElementById('currentTime').textContent = `${hours}:${minutes}:${seconds}`;
            }
            setInterval(updateClock, 1000);
            updateClock();

            // GRAFIK
            const labelsJS = JSON.parse('{!! json_encode($labels, JSON_HEX_APOS) !!}');
            const dataJS = JSON.parse('{!! json_encode($dataGrafik, JSON_HEX_APOS) !!}');
            const ctx = document.getElementById('ownerChart');

            if (ctx) {
                const context = ctx.getContext('2d');
                const gradient = context.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(26, 58, 50, 0.4)'); 
                gradient.addColorStop(1, 'rgba(26, 58, 50, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labelsJS,
                        datasets: [{
                            label: 'Pengadaan',
                            data: dataJS,
                            borderColor: '#1a3a32',
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#1a3a32',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: '#1a3a32',
                                titleColor: '#fff',
                                bodyColor: '#d1fae5',
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#9ca3af',
                                    font: { family: "'Inter', sans-serif", weight: 'bold' }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)',
                                    drawBorder: false
                                },
                                ticks: {
                                    color: '#9ca3af',
                                    font: { family: "'Inter', sans-serif", weight: 'bold' }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>