<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                {{ __('Tambah Pengadaan Kayu') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <form action="{{ route('pengadaan.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Pilih Jenis Kayu Jati</label>
                            <select name="barang_id" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                                @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (Stok Saat Ini: {{ $barang->stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Supplier (Perhutani / Rakyat)</label>
                            <input type="text" name="nama_supplier" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" placeholder="Contoh: Perhutani Unit I" required>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jenis Kendaraan</label>
                                <select name="jenis_kendaraan" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3">
                                    <option value="Truk Colt Diesel">Truk Colt Diesel</option>
                                    <option value="Truk Fuso">Truk Fuso</option>
                                    <option value="Pick Up">Pick Up</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nomor Polisi (Nopol)</label>
                                <input type="text" name="nopol" placeholder="Contoh: AG 1234 AB" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold uppercase px-4 py-3">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Volume (m3)</label>
                                <input type="number" step="0.01" name="jumlah" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" placeholder="Contoh: 1.5" required>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Jumlah Fisik (Batang)</label>
                                <input type="number" name="jumlah_biji" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" placeholder="Contoh: 10" required>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Harga Satuan (Rp)</label>
                            <input type="text" id="harga_satuan_display" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required placeholder="Contoh: 150000">
                            <input type="hidden" name="harga_satuan" id="harga_satuan">
                        </div>
                        
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Pemesanan</label>
                            <input type="date" name="tanggal_pemesanan" class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                        </div>

                        <div class="flex justify-end mt-4">
                            <button type="submit" class="bg-[#1a3a32] hover:bg-[#122822] text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg transition">
                                Simpan & Set Status Pending
                            </button>
                        </div>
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