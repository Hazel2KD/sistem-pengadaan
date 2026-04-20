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
                Owner Dashboard: <span class="text-green-400">CV SUMBER PINUS</span>
            </h2>
            <div class="text-white/70 text-xs font-bold uppercase tracking-widest">
                <span id="currentDate">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
                <span class="mx-2">|</span>
                <span id="currentTime" class="text-green-400">00:00:00</span>
            </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#0f172a]">
        <div class="max-w-7xl mx-auto">

            <!-- CARD -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl">
                    <p class="text-gray-400 text-[10px] font-black uppercase">Stok Gudang</p>
                    <p class="text-4xl font-black text-white mt-2">{{ $totalBarang }}</p>
                </div>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl">
                    <p class="text-gray-400 text-[10px] font-black uppercase">Mitra Supplier</p>
                    <p class="text-4xl font-black text-green-400 mt-2">{{ $totalSupplier }}</p>
                </div>
                <div class="bg-[#1a3a32] p-6 rounded-3xl">
                    <p class="text-green-200 text-[10px] font-black uppercase">Total Masuk</p>
                    <p class="text-4xl font-black text-white mt-2">{{ $totalPengadaan }}</p>
                </div>
                <div class="bg-white/5 border border-white/10 p-6 rounded-3xl">
                    <p class="text-gray-400 text-[10px] font-black uppercase">Update Hari Ini</p>
                    <p class="text-4xl font-black text-white mt-2">{{ $hariIni }}</p>
                </div>
            </div>

            <!-- GRAFIK -->
            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h3 class="text-[#1a3a32] font-black uppercase text-sm mb-6">
                    Tren Pengadaan Kayu (Batang)
                </h3>

                <div style="height: 300px;">
                    <canvas id="ownerChart"></canvas>
                </div>
            </div>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const labelsJS = @json($labels);
            const dataJS = @json($dataGrafik);

            const ctx = document.getElementById('ownerChart');

            if (ctx) {

                const context = ctx.getContext('2d');

                const gradient = context.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
                gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labelsJS,
                        datasets: [{
                            label: 'Pengadaan',
                            data: dataJS,
                            borderColor: '#10b981',
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,

                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#10b981',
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
                                    color: '#9ca3af'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)',
                                    drawBorder: false
                                },
                                ticks: {
                                    color: '#9ca3af'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

</x-app-layout>