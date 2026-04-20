<x-guest-layout>
    <div class="fixed inset-0 w-full h-full flex flex-col justify-center items-center bg-slate-900">
        
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1546484396-fb3fc6f95f98?q=80&w=2070&auto=format&fit=crop" 
                 class="w-full h-full object-cover opacity-60" 
                 alt="Background Kayu">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/70"></div>
        </div>

        <div class="relative z-10 w-full max-w-md px-6 sm:px-0">
            <div class="bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl rounded-3xl p-8 sm:p-10">
                
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-black text-white tracking-tighter uppercase">
                        CV<span class="text-green-500">SUMBER</span>PINUS
                    </h1>
                    <div class="h-1 w-12 bg-green-500 mx-auto mt-2 rounded-full"></div>
                    <p class="text-gray-300 text-xs mt-4 uppercase tracking-[0.3em]">sistem Pengadaan</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-white mb-2 ml-1">Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                               class="w-full px-4 py-3 bg-white/5 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                               placeholder="admin@sumberpinus.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-white mb-2 ml-1">Password</label>
                        <input id="password" type="password" name="password" required 
                               class="w-full px-4 py-3 bg-white/5 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between text-xs text-gray-300 px-1">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-white/20 bg-white/5 text-green-600 focus:ring-green-500">
                            <span class="ml-2 italic">Remember me?</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="hover:text-white transition">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" 
                            class="w-full py-4 bg-green-600 hover:bg-green-500 text-white font-black text-sm uppercase tracking-widest rounded-xl shadow-lg shadow-green-900/40 transition-all active:scale-95">
                        LOGIN
                    </button>
                </form>
            </div>
        </div>

        <div class="relative z-10 mt-12 text-center">
            <p class="text-white/40 text-[10px] uppercase tracking-[0.4em]">
                © 2026 CV SUMBER PINUS — Kediri, Jawa Timur
            </p>
        </div>
    </div>
</x-guest-layout>