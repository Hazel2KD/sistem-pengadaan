<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900 uppercase tracking-tight">
            {{ __('Informasi Profil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Perbarui informasi profil akun dan alamat email Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama')" class="!text-black !opacity-100 font-bold text-sm" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full bg-white border-gray-300 text-gray-900 focus:border-[#1a3a32] focus:ring-[#1a3a32] rounded-lg shadow-sm"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="mt-6">
            <x-input-label for="email" :value="__('Email')" class="!text-black !opacity-100 font-bold text-sm" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full bg-white border-gray-300 text-gray-900 focus:border-[#1a3a32] focus:ring-[#1a3a32] rounded-lg shadow-sm"
                :value="old('email', $user->email)"
                required
                autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        {{-- Tombol Save --}}
        <div class="flex items-center gap-4">
            <x-primary-button class="bg-[#1a3a32] hover:bg-[#2d5c50] text-white px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest shadow-md transition">
                {{ __('Simpan') }}
            </x-primary-button>
        </div>
    </form>
</section>