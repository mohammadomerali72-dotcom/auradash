<x-guest-layout>
    <div class="w-full max-w-[400px] auth-card rounded-[3rem] p-10 shadow-2xl">
        <div class="flex justify-center mb-10">
            <img src="{{ asset('images/logo.png') }}" class="h-16 w-auto brightness-150 drop-shadow-[0_0_15px_rgba(59,130,246,0.4)]">
        </div>

        <div class="text-center mb-8">
            <h1 class="text-xl font-black italic text-white uppercase">Initialize</h1>
            <p class="text-[9px] font-bold tracking-[0.3em] text-blue-500 uppercase mt-1">Access Neural Link</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 mb-1 block">Identifier</label>
                <input type="email" name="email" :value="old('email')" required autofocus class="w-full bg-[#080808] border border-white/10 rounded-2xl px-6 py-3.5 text-sm text-white focus:border-blue-600 focus:ring-0 transition-all" placeholder="Email Address">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-[9px] font-bold text-red-500 ml-4 uppercase" />
            </div>

            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 mb-1 block">Access Key</label>
                <input type="password" name="password" required class="w-full bg-[#080808] border border-white/10 rounded-2xl px-6 py-3.5 text-sm text-white focus:border-blue-600 focus:ring-0 transition-all" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl shadow-blue-600/20 transition-all active:scale-95">
                Authenticate
            </button>

            <div class="text-center pt-6 border-t border-white/5">
                <a href="{{ route('register') }}" class="text-[9px] font-black text-gray-500 hover:text-white transition uppercase tracking-widest">
                    New Unit? <span class="text-blue-500 underline underline-offset-4 ml-1">Register</span>
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>