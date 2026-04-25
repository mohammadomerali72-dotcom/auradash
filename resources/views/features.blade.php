<x-guest-layout>
    <div class="max-w-[1450px] mx-auto px-6 lg:px-12 animate-fade-in py-10">
        <div class="text-center mb-20 relative">
            <div class="flex justify-center mb-10"><img src="{{ asset('images/logo.png') }}" class="h-28 w-auto brightness-150 drop-shadow-[0_0_20px_rgba(59,130,246,0.5)]" /></div>
            <h1 class="text-6xl md:text-8xl font-black text-white italic tracking-tighter leading-none uppercase">Neural <span class="text-blue-500">Horizon.</span></h1>
            <p class="text-gray-500 mt-6 text-sm font-black uppercase tracking-[0.6em] italic">Core Infrastructure v1.1.4</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[250px]">
            <div class="md:col-span-2 group relative overflow-hidden bg-[#050505] border border-white/5 rounded-[3.5rem] p-12 transition-all hover:border-blue-500/40 shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-b from-blue-500/10 to-transparent h-full w-full -translate-y-full group-hover:translate-y-full transition-all duration-[3s] linear infinite opacity-30"></div>
                <div class="relative z-10 flex h-full items-center gap-10">
                    <div class="w-20 h-20 bg-blue-600/10 rounded-[2.5rem] flex items-center justify-center border border-blue-500/20 shrink-0"><i data-lucide="cpu" class="text-blue-400 w-10 h-10"></i></div>
                    <div><h3 class="text-3xl font-black text-white italic uppercase mb-2">Neural Engine</h3><p class="text-gray-500 text-xs leading-relaxed max-w-sm">Local-first processing ensuring zero data leakage and sub-second latency.</p></div>
                </div>
            </div>

            <div class="group relative overflow-hidden bg-white/[0.01] border border-white/5 rounded-[3.5rem] p-10 hover:border-cyan-500/30">
                <h3 class="text-[10px] font-black text-white uppercase italic tracking-[0.3em] mb-10">Model Swap</h3>
                <div class="space-y-6">
                    <div class="flex items-center gap-3 p-3 bg-blue-600/10 rounded-xl border border-blue-500/20"><span class="text-[9px] font-black text-blue-400">LL3.1</span><div class="h-1 flex-1 bg-blue-600 rounded-full"></div></div>
                    <div class="flex items-center gap-3 p-3 bg-white/5 rounded-xl border border-white/5 opacity-40"><span class="text-[9px] font-black text-gray-500">T-LL</span><div class="h-1 flex-1 bg-white/10 rounded-full"></div></div>
                </div>
            </div>

            <div class="group relative overflow-hidden bg-gradient-to-br from-purple-600/10 to-transparent border border-white/5 rounded-[3.5rem] p-10 hover:border-purple-500/30">
                <i data-lucide="bar-chart-3" class="text-purple-400 w-6 h-6 mb-4"></i>
                <svg class="w-full h-24 opacity-60" viewBox="0 0 100 40"><path d="M0 20 Q 20 5, 40 20 T 80 20 T 120 20" fill="none" stroke="#a855f7" stroke-width="3"><animate attributeName="d" dur="3s" repeatCount="indefinite" values="M0 20 Q 20 5, 40 20 T 80 20 T 120 20; M0 20 Q 20 35, 40 20 T 80 20 T 120 20; M0 20 Q 20 5, 40 20 T 80 20 T 120 20" /></path></svg>
                <h3 class="text-[9px] font-black text-white uppercase italic text-center mt-6 tracking-widest">Pulse Monitor</h3>
            </div>
        </div>

        <div class="mt-20 text-center border-t border-white/5 pt-16">
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <a href="{{ route('register') }}" class="min-w-[280px] px-10 py-7 bg-white text-black font-black rounded-3xl text-xs uppercase tracking-widest hover:scale-105 transition-all">Initialize Link</a>
                <a href="/" class="min-w-[280px] px-10 py-7 bg-white/5 border border-white/15 text-white font-black rounded-3xl text-xs uppercase tracking-widest backdrop-blur-md">Return to Base</a>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</x-guest-layout>