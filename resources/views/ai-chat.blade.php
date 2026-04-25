<x-app-layout>
    <div class="flex h-[calc(100vh-5rem)] w-full overflow-hidden" x-data="{ 
        async wipeLogs() {
            if(!confirm('Initialize Neural Wipe?')) return;
            await fetch('{{ route('ai.clear') }}', { method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'} });
            window.location.reload();
        }
    }">
        <!-- Sidebar: Session History (Managed Width) -->
        <div class="w-80 border-r border-white/5 flex flex-col bg-[#050505] p-8 shrink-0 overflow-hidden">
            <div class="flex justify-between items-center mb-10">
                <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.3em]">Neural Logs</p>
                <button @click="wipeLogs()" class="text-[9px] font-black text-red-500 uppercase hover:underline italic">Wipe</button>
            </div>
            <div class="flex-1 overflow-y-auto space-y-3 custom-scrollbar pr-2">
                @foreach($messages->unique('user_message')->take(15) as $m)
                    <div class="p-5 bg-white/[0.02] border border-white/5 rounded-2xl text-[11px] text-gray-400 italic hover:border-blue-500/30 transition cursor-default">
                        "{{ $m->user_message }}"
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Main Area: Wide & Dominant Chat -->
        <div class="flex-1 flex flex-col relative bg-black">
            <div id="chat-box" class="flex-1 overflow-y-auto p-12 space-y-12 scroll-smooth custom-scrollbar pb-40">
                @foreach($messages as $msg)
                    <!-- User -->
                    <div class="flex justify-end animate-fade-in">
                        <div class="bg-blue-600 p-6 rounded-[2.5rem] rounded-tr-none text-white max-w-[60%] text-sm font-medium shadow-2xl">{{ $msg->user_message }}</div>
                    </div>
                    <!-- AI -->
                    <div class="flex gap-8 group">
                        <div class="w-12 h-12 bg-blue-600/10 rounded-2xl border border-blue-500/20 flex items-center justify-center shrink-0 shadow-xl"><i data-lucide="bot" class="text-blue-500 w-6 h-6"></i></div>
                        <div class="relative bg-white/[0.03] border border-white/5 p-8 rounded-[2.5rem] rounded-tl-none text-gray-300 max-w-[85%] leading-loose text-sm shadow-inner">
                             <div class="markdown-content">{!! \Illuminate\Support\Str::markdown($msg->ai_response) !!}</div>
                             <button onclick="copyContent(this)" class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition p-2 bg-white/5 rounded-xl hover:bg-white/10" title="Copy Log">
                                 <i data-lucide="copy" class="w-4 h-4 text-gray-500"></i>
                             </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Futuristic Floating Toolbar -->
            <div class="absolute bottom-0 left-0 w-full p-10 bg-gradient-to-t from-black via-black/90 to-transparent">
                <div class="max-w-4xl mx-auto">
                    <!-- Toolset -->
                    <div class="flex gap-6 mb-4 ml-10">
                        <label class="cursor-pointer text-gray-500 hover:text-blue-500 transition"><i data-lucide="image" class="w-5 h-5"></i><input type="file" class="hidden"></label>
                        <label class="cursor-pointer text-gray-500 hover:text-purple-500 transition"><i data-lucide="paperclip" class="w-5 h-5"></i><input type="file" class="hidden"></label>
                        <button class="text-gray-500 hover:text-red-400 transition" id="mic-btn"><i data-lucide="mic" class="w-5 h-5"></i></button>
                    </div>
                    <!-- Input -->
                    <div class="relative flex bg-[#080808] rounded-[2.5rem] border border-white/10 p-2 shadow-2xl focus-within:border-blue-600/50 transition-all">
                        <input type="text" id="chat-input" placeholder="READY FOR COMMAND..." class="flex-1 bg-transparent border-none px-8 py-5 text-white focus:ring-0 text-xs font-black tracking-widest placeholder:text-gray-900">
                        <button onclick="sendAction()" class="px-14 bg-white text-black font-black rounded-[2.2rem] hover:bg-blue-500 hover:text-white transition-all text-[11px] uppercase tracking-widest shadow-2xl">Execute</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 📋 Functional Copy
        function copyContent(btn) {
            navigator.clipboard.writeText(btn.parentElement.innerText);
            btn.innerHTML = '<i data-lucide="check" class="text-green-500"></i>'; lucide.createIcons();
            setTimeout(() => { btn.innerHTML = '<i data-lucide="copy"></i>'; lucide.createIcons(); }, 2000);
        }

        // 🧠 Functional Send with Typewriter
        async function sendAction() {
            const input = document.getElementById('chat-input'); const box = document.getElementById('chat-box');
            if(!input.value) return;

            window.dispatchEvent(new CustomEvent('ai-processing-start'));
            const val = input.value;
            box.innerHTML += `<div class="flex justify-end animate-fade-in"><div class="bg-blue-600 p-6 rounded-[2.5rem] rounded-tr-none text-white max-w-[60%] text-sm shadow-2xl">${val}</div></div>`;
            input.value = ""; box.scrollTop = box.scrollHeight;

            try {
                const res = await fetch('{{ route('ai.chat') }}', { method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'}, body: JSON.stringify({ message: val }) });
                const data = await res.json();
                window.dispatchEvent(new CustomEvent('ai-processing-stop'));

                const id = 'A' + Date.now();
                box.innerHTML += `<div class="flex gap-8 group"><div class="w-12 h-12 bg-blue-600/10 rounded-2xl border border-blue-500/20 flex items-center justify-center shrink-0 shadow-xl"><i data-lucide="bot" class="text-blue-500 w-6 h-6"></i></div><div id="${id}" class="bg-white/[0.03] border border-white/5 p-8 rounded-[2.5rem] rounded-tl-none text-gray-300 max-w-[85%] leading-loose text-sm shadow-inner markdown-content"></div></div>`;
                lucide.createIcons();

                let i = 0; let text = data.reply;
                function type() { if(i < text.length) { document.getElementById(id).innerHTML = marked.parse(text.substring(0, i+1)); i++; box.scrollTop = box.scrollHeight; setTimeout(type, 5); } }
                type();
            } catch(e) { window.dispatchEvent(new CustomEvent('ai-processing-stop')); }
        }
        document.getElementById('chat-input').addEventListener('keypress', (e) => { if(e.key === 'Enter') sendAction(); });
    </script>
</x-app-layout>