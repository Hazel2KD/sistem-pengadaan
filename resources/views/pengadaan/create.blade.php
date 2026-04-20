<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Tambah Pengadaan Kayu') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-lg shadow-xl border border-gray-700">
                <form action="{{ route('pengadaan.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Pilih Jenis Kayu Jati</label>
                            <select name="barang_id" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg focus:ring-blue-500" required>
                                @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (Stok Saat Ini: {{ $barang->stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Nama Supplier (Perhutani / Rakyat)</label>
                            <input type="text" name="nama_supplier" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg focus:ring-blue-500" placeholder="Contoh: Perhutani Unit I" required>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white text-sm font-bold mb-2">Jenis Kendaraan</label>
                                <select name="jenis_kendaraan" class="w-full bg-gray-700 text-white rounded p-2 border border-gray-600">
                                    <option value="Truk Colt Diesel">Truk Colt Diesel</option>
                                    <option value="Truk Fuso">Truk Fuso</option>
                                    <option value="Pick Up">Pick Up</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-white text-sm font-bold mb-2">Nomor Polisi (Nopol)</label>
                                <input type="text" name="nopol" placeholder="Contoh: AG 1234 AB" class="w-full bg-gray-700 text-white rounded p-2 border border-gray-600 uppercase">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Volume (m3)</label>
                                <input type="number" step="0.01" name="jumlah" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" placeholder="Contoh: 1.5" required>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Jumlah Fisik (Batang)</label>
                                <input type="number" name="jumlah_biji" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" placeholder="Contoh: 10" required>
                            </div>
                        </div>
                        <label class="block text-sm font-bold text-gray-300 mb-2">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg focus:ring-blue-500" required>
                    </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">Tanggal Pemesanan</label>
                <input type="date" name="tanggal_pemesanan" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg focus:ring-blue-500" required>
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                    Simpan & Set Status Pending
                </button>
            </div>
        </div>
        </form>
    </div>
    </div>
    </div>
</x-app-layout>