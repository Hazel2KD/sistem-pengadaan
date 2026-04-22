<div x-data="{ open: true }" class="flex shrink-0">
    <nav class="bg-[#1a3a32] w-64 h-full flex flex-col justify-between border-r border-white/10 shadow-xl transition-all duration-300">
        <div>
            <!-- Logo -->
            <div class="h-20 flex items-center justify-center border-b border-white/10 px-4">
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets/sv1.jpg') }}" class="h-14 w-auto object-contain" alt="Logo">
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="mt-6 flex flex-col space-y-2 px-4">
                @php
                    $navClasses = "flex items-center px-4 py-3 rounded-lg uppercase text-xs font-black tracking-widest transition-all duration-200";
                @endphp

                <a href="{{ route('admin.dashboard') }}" class="{{ $navClasses }} {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'bg-[#244d42] text-white shadow-md border-l-4 border-green-400' : 'text-gray-400 hover:text-white hover:bg-[#244d42]/50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    {{ __('Dashboard') }}
                </a>

                <a href="{{ route('barang.index') }}" class="{{ $navClasses }} {{ request()->routeIs('barang.*') ? 'bg-[#244d42] text-white shadow-md border-l-4 border-green-400' : 'text-gray-400 hover:text-white hover:bg-[#244d42]/50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    {{ __('Barang') }}
                </a>

                <a href="{{ route('pengadaan.index') }}" class="{{ $navClasses }} {{ request()->routeIs('pengadaan.*') ? 'bg-[#244d42] text-white shadow-md border-l-4 border-green-400' : 'text-gray-400 hover:text-white hover:bg-[#244d42]/50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17h6m-3-3v3m-7-5h14m-10 6h6"></path></svg>
                    {{ __('Pengadaan') }}
                </a>

                <a href="{{ route('laporan.index') }}" class="{{ $navClasses }} {{ request()->routeIs('laporan.*') ? 'bg-[#244d42] text-white shadow-md border-l-4 border-green-400' : 'text-gray-400 hover:text-white hover:bg-[#244d42]/50' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    {{ __('Laporan') }}
                </a>
            </div>
        </div>

        <!-- User & Logout -->
        <div class="p-4 border-t border-white/10 mb-2">
            <x-dropdown align="top" width="48">
                <x-slot name="trigger">
                    <button class="w-full flex items-center justify-between px-4 py-3 border border-white/10 text-xs font-black uppercase tracking-widest rounded-md text-white bg-[#244d42] hover:bg-[#2d5f52] focus:outline-none transition ease-in-out duration-150">
                        <div class="flex items-center">
                            <span class="bg-green-400 w-2 h-2 rounded-full me-2 shadow-[0_0_8px_rgba(74,222,128,0.5)]"></span>
                            {{ Auth::user()->name }}
                        </div>
                        <svg class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </nav>
</div>
