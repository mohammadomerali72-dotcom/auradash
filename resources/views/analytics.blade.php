<x-app-layout>
    <div class="max-w-[1400px] mx-auto space-y-10 animate-fade-in pb-20 p-10">
        
        <div class="flex justify-between items-end border-b border-white/5 pb-10">
            <div>
                <h2 class="text-4xl font-black italic tracking-tighter text-white uppercase">Neural Analytics</h2>
                <p class="text-gray-500 text-[10px] font-black uppercase tracking-[0.4em] mt-2 italic text-blue-500">System Pulse Tracking Active</p>
            </div>
            <div class="bg-blue-600/10 px-6 py-3 rounded-2xl border border-blue-500/20 shadow-[0_0_20px_rgba(59,130,246,0.1)]">
                <span class="text-[10px] font-black text-blue-400 uppercase tracking-widest flex items-center gap-2"><span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Node Stability: 99.9%</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-[#050505] border border-white/5 p-10 rounded-[3.5rem] shadow-2xl relative overflow-hidden group">
                <p class="text-[10px] font-black text-gray-600 uppercase tracking-widest">Total Neural Commands</p>
                <h3 class="text-6xl font-black mt-4 text-white italic tracking-tighter">{{ $totalExecutions ?? 0 }}</h3>
                <div class="absolute -right-4 -top-4 w-20 h-20 bg-blue-600/10 rounded-full blur-3xl group-hover:bg-blue-600/20 transition-all"></div>
            </div>

            <div class="bg-[#050505] border border-white/5 p-10 rounded-[3.5rem] shadow-2xl">
                <p class="text-[10px] font-black text-gray-600 uppercase tracking-widest">Network Latency</p>
                <h3 class="text-6xl font-black mt-4 text-blue-500 italic tracking-tighter">14<span class="text-xl">ms</span></h3>
            </div>

            <div class="bg-gradient-to-br from-blue-600/20 to-indigo-950/40 border border-white/5 p-10 rounded-[3.5rem] shadow-2xl">
                <p class="text-[10px] font-black text-white/50 uppercase tracking-widest">Model Distribution</p>
                <h3 class="text-2xl font-black mt-4 text-white italic underline decoration-blue-500 decoration-4">TINYLLAMA v1.1</h3>
            </div>
        </div>

        <div class="p-12 bg-[#050505] border border-white/5 rounded-[4rem] shadow-2xl relative">
            <h3 class="text-xl font-black italic text-white uppercase mb-12 tracking-widest">Neural Pulse history (7D)</h3>
            <div class="h-[400px] w-full">
                <canvas id="realNeuralChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new Chart(document.getElementById('realNeuralChart'), {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        data: @json($counts),
                        borderColor: '#3b82f6',
                        borderWidth: 5,
                        pointRadius: 0,
                        tension: 0.45,
                        fill: true,
                        backgroundColor: 'rgba(59, 130, 246, 0.03)'
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#475569', font: { weight: 'bold' } } },
                        y: { grid: { color: 'rgba(255,255,255,0.02)' }, ticks: { color: '#475569' } }
                    }
                }
            });
        });
    </script>
</x-app-layout>