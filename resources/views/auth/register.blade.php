<x-guest-layout>
    <div class="w-full max-w-[420px] auth-card rounded-[3rem] p-10 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black italic text-white uppercase">Register</h1>
            <p class="text-[9px] font-bold tracking-[0.3em] text-blue-500 uppercase mt-1">Create Identity</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 mb-1 block">Full Name</label>
                <input type="text" name="name" :value="old('name')" required autofocus class="w-full bg-[#080808] border border-white/10 rounded-2xl px-6 py-3.5 text-sm text-white focus:border-blue-600 focus:ring-0 transition-all" placeholder="Enter name">
            </div>

            <div>
                <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 mb-1 block">Email</label>
                <input type="email" name="email" :value="old('email')" required class="w-full bg-[#080808] border border-white/10 rounded-2xl px-6 py-3.5 text-sm text-white focus:border-blue-600 focus:ring-0 transition-all" placeholder="name@example.com">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 block">Password</label>
                    <input type="password" name="password" required class="w-full bg-[#080808] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-blue-600">
                </div>
                <div>
                    <label class="text-[9px] font-black uppercase tracking-widest text-gray-500 ml-4 block">Confirm</label>
                    <input type="password" name="password_confirmation" required class="w-full bg-[#080808] border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-blue-600">
                </div>
            </div>

            <button type="submit" class="w-full py-4 mt-4 bg-blue-600 hover:bg-blue-500 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all">
                Initialize Account
            </button>

            <div class="text-center pt-6 border-t border-white/5">
                <a href="{{ route('login') }}" class="text-[9px] font-black text-gray-500 hover:text-white uppercase tracking-widest">
                    Existing Unit? <span class="text-blue-500 underline underline-offset-4 ml-1">Login</span>
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>