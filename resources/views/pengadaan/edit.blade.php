<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                {{ __('Edit Data Pengadaan') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <form action="{{ route('pengadaan.update', $pengadaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jenis Kayu</label>
                            <select name="barang_id" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3">
                                @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" {{ $pengadaan->barang_id == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->nama_barang }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Supplier</label>
                            <input type="text" name="nama_supplier" value="{{ $pengadaan->nama_supplier }}" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jumlah</label>
                                <input type="number" step="0.01" name="jumlah" value="{{ $pengadaan->jumlah }}" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                            </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Harga Satuan (Rp)</label>
                            <input type="text" id="harga_satuan_display" value="{{ number_format($pengadaan->harga_satuan, 0, '', '.') }}" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                            <input type="hidden" name="harga_satuan" id="harga_satuan" value="{{ $pengadaan->harga_satuan }}">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 mt-6">Tanggal Pemesanan</label>
                        <input type="date" name="tanggal_pemesanan" value="{{ $pengadaan->tanggal_pemesanan }}" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <a href="{{ route('pengadaan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-sm transition flex items-center justify-center">BATAL</a>
                        <button type="submit" class="bg-[#1a3a32] hover:bg-[#122822] text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg transition">
                            UPDATE DATA
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hargaDisplay = document.getElementById('harga_satuan_display');
            const hargaHidden = document.getElementById('harga_satuan');

            hargaDisplay.addEventListener('input', function(e) {
                // Hapus semua karakter selain angka
                let val = this.value.replace(/[^0-9]/g, '');
                
                // Set nilai asli ke input hidden
                hargaHidden.value = val;
                
                // Format dengan titik sebagai pemisah ribuan
                if(val) {
                    this.value = parseInt(val, 10).toLocaleString('id-ID');
                } else {
                    this.value = '';
                }
            });
        });
    </script>
</x-app-layout>