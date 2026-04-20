<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Edit Data Pengadaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-8 rounded-lg shadow-xl border border-gray-700">
                <form action="{{ route('pengadaan.update', $pengadaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Jenis Kayu</label>
                            <select name="barang_id" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg">
                                @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ $pengadaan->barang_id == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Nama Supplier</label>
                            <input type="text" name="nama_supplier" value="{{ $pengadaan->nama_supplier }}" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Jumlah</label>
                                <input type="number" name="jumlah" value="{{ $pengadaan->jumlah }}" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-300 mb-2">Harga Satuan (Rp)</label>
                                <input type="number" name="harga_satuan" value="{{ $pengadaan->harga_satuan }}" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Tanggal Pemesanan</label>
                            <input type="date" name="tanggal_pemesanan" value="{{ $pengadaan->tanggal_pemesanan }}" class="w-full bg-gray-900 text-white border-gray-700 rounded-lg" required>
                        </div>

                        <div class="flex justify-between mt-4">
                            <a href="{{ route('pengadaan.index') }}" class="text-gray-400 hover:text-white pt-2">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                                Update Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>