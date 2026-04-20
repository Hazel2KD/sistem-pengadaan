<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard Utama') }}
            </h2>

            <div class="text-right">
                <p class="text-sm font-bold text-gray-600 uppercase tracking-widest">
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    <span class="mx-2">|</span>
                    <span style="color:red; font-size:20px;">
                        TEST JAM
                    </span>
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Welcome Message --}}
            <div class="mb-8 p-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-emerald-500">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h1>
                <p class="text-gray-600 dark:text-gray-400">Berikut adalah ringkasan sistem pengadaan barang hari ini.</p>
            </div>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center text-white">
                        <div>
                            <p class="text-sm font-semibold opacity-80 uppercase tracking-wider">Total Barang</p>
                            <p class="text-4xl font-bold mt-2">10</p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-lg text-white">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 p-6 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center text-white">
                        <div>
                            <p class="text-sm font-semibold opacity-80 uppercase tracking-wider">Total Pengadaan</p>
                            <p class="text-4xl font-bold mt-2">5</p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-6 rounded-xl shadow-lg transform hover:scale-105 transition duration-300">
                    <div class="flex justify-between items-center text-white">
                        <div>
                            <p class="text-sm font-semibold opacity-80 uppercase tracking-wider">Total Supplier</p>
                            <p class="text-4xl font-bold mt-2">3</p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Info --}}
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700 font-bold text-gray-800 dark:text-white">
                    Aktivitas Terakhir
                </div>
                <div class="p-6 text-gray-600 dark:text-gray-400">
                    Semua sistem berjalan dengan normal. Tidak ada masalah yang ditemukan.
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            function startClock() {

                const element = document.getElementById('currentTimeAdmin');

                // kalau belum ada, coba lagi
                if (!element) {
                    setTimeout(startClock, 200);
                    return;
                }

                function updateClockAdmin() {
                    const now = new Date();

                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const seconds = String(now.getSeconds()).padStart(2, '0');

                    element.textContent = `${hours}:${minutes}:${seconds}`;
                }

                updateClockAdmin();
                setInterval(updateClockAdmin, 1000);
            }

            startClock();

        });
    </script>
    @endpush
</x-app-layout>