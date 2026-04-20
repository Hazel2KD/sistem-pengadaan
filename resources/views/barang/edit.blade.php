<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-black text-2xl text-white leading-tight uppercase tracking-widest">
                {{ __('Edit Jenis Kayu') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-8 bg-[#f4f7f6]">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">

                <form method="POST" action="{{ route('barang.update', $barang->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label for="nama_barang" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_barang" id="nama_barang" value="{{ $barang->nama_barang }}"
                            class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                    </div>

                    <div class="mb-6">
                        <label for="kode_barang" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">
                            Kode Barang
                        </label>
                        <input type="text" name="kode_barang" id="kode_barang" value="{{ $barang->kode_barang }}"
                            class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3">
                    </div>

                    <div class="mb-6">
                        <label for="stok" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">
                            Stok
                        </label>
                        <input type="number" name="stok" id="stok" value="{{ $barang->stok }}"
                            class="w-full bg-gray-50 text-gray-700 border-gray-200 rounded-xl focus:border-[#1a3a32] focus:ring focus:ring-[#1a3a32]/20 text-sm font-bold px-4 py-3" required>
                    </div>

                    <div class="flex items-center gap-4 pt-4 justify-end">
                        <a href="{{ route('barang.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-500 px-6 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-sm transition">
                            BATAL
                        </a>
                        <button type="submit" class="bg-[#1a3a32] hover:bg-[#122822] text-white px-8 py-3 rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg transition">
                            UPDATE JENIS KAYU
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>