<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-6 shadow sm:rounded-lg">

                <form method="POST" action="/barang">
                    @csrf

                    <div class="mb-4">
                        <label for="nama_barang" class="block font-medium text-sm text-gray-700 dark:text-gray-200">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_barang" id="nama_barang"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="kode_barang" class="block font-medium text-sm text-gray-700 dark:text-gray-200">
                            Kode Barang
                        </label>
                        <input type="text" name="kode_barang" id="kode_barang"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="block font-medium text-sm text-gray-700 dark:text-gray-200">
                            Stok
                        </label>
                        <input type="number" name="stok" id="stok"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Simpan Barang
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>