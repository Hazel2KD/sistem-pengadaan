<section>
    <header>
        <h2 class="text-lg font-bold text-gray-900 uppercase tracking-tight">
            {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Pastikan menggunakan password yang acak.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" :value="__('Password Saat Ini')" class="!text-black !opacity-100 font-bold text-sm"/>
            <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900 rounded-lg" autocomplete="current-password" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password Baru')" class="!text-black !opacity-100 font-bold text-sm" />
            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900 rounded-lg" autocomplete="new-password" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="!text-black !opacity-100 font-bold text-sm" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900 rounded-lg" autocomplete="new-password" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="bg-[#1a3a32] hover:bg-[#2d5c50] text-white px-6 py-2 rounded-xl font-black text-xs uppercase tracking-widest transition">
                {{ __('Update Password') }}
            </x-primary-button>
        </div>
    </form>
</section>