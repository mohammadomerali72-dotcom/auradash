<x-app-layout>
    <div class="max-w-[1400px] mx-auto space-y-10 animate-fade-in pb-20 p-10">
        
        <!-- Stats Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Sessions -->
            <div class="bg-[#050505] border border-white/5 p-10 rounded-[3.5rem] shadow-2xl relative overflow-hidden group">
                <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest">Neural Sessions</p>
                <h3 class="text-6xl font-black mt-4 text-white italic tracking-tighter">{{ $stats['total_chats'] ?? 0 }}</h3>
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-600/5 rounded-full blur-[80px]"></div>
            </div>

            <!-- Founder Identity -->
            <div class="bg-[#050505] border border-white/5 p-10 rounded-[3.5rem] shadow-2xl">
                <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest">Operator Identity</p>
                <h3 class="text-3xl font-black mt-4 text-white uppercase tracking-tight">{{ auth()->user()->name }}</h3>
                <div class="mt-4 flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-[9px] text-blue-400 font-black uppercase italic tracking-widest">Verified Founder Access</span>
                </div>
            </div>

            <!-- Pro Card -->
            <div class="bg-gradient-to-br from-blue-600 to-indigo-950/40 p-1 rounded-[3.5rem] border border-white/10 shadow-2xl">
                <div class="bg-[#050505]/40 rounded-[3.4rem] p-10 h-full flex flex-col justify-center items-center">
                    <p class="text-blue-400 text-[10px] font-black uppercase tracking-widest mb-2">Core Status</p>
                    <h3 class="text-2xl font-black text-white italic underline decoration-blue-600 decoration-4 underline-offset-8 uppercase">Pro Active</h3>
                </div>
            </div>
        </div>

        <!-- Central Action Area -->
        <div class="mt-12 bg-[#050505] border border-white/5 rounded-[4.5rem] p-20 text-center shadow-2xl relative overflow-hidden">
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 40px 40px;"></div>
            
            <h2 class="text-5xl font-black mb-12 tracking-tighter italic text-white uppercase">Neural Command</h2>
            
            <div class="max-w-4xl mx-auto relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-[3rem] blur opacity-10 group-focus-within:opacity-40 transition duration-1000"></div>
                <div class="relative flex bg-[#0a0a0a] rounded-[2.8rem] border border-white/10 p-3">
                    <input type="text" placeholder="QUERY NEURAL ENGINE..." class="flex-1 bg-transparent border-none px-8 py-5 text-xl text-white focus:ring-0 italic font-bold placeholder:text-gray-900">
                    <a href="{{ route('ai-chat') }}" class="px-14 bg-white text-black flex items-center justify-center rounded-[2.5rem] font-black uppercase tracking-widest text-xs hover:bg-gray-200 transition-all shadow-2xl">
                        START
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>