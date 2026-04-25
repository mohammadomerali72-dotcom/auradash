<!DOCTYPE html>
<html lang="en" class="dark" x-data="{ searchOpen: false, notifyOpen: false, commandOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AuraDash - OS v3.3</title>
    
    <!-- 🚀 FAVICON FIX: Versioning helps browser clear cache -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ time() }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ time() }}">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #010413 !important; color: white; margin: 0; }
        .glass-sidebar { background: #050505; border-right: 1px solid rgba(255, 255, 255, 0.05); }
        .active-link { background: linear-gradient(90deg, #3b82f6 0%, transparent 100%); border-left: 4px solid #3b82f6; color: white !important; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased overflow-hidden">
    
    <div class="flex h-screen w-full overflow-hidden">
        <!-- 🚀 SIDEBAR -->
        <aside class="w-72 glass-sidebar flex flex-col shrink-0 z-50">
            <div class="p-10 flex flex-col items-center">
                <img src="{{ asset('images/logo.png') }}" class="h-14 w-auto brightness-125 drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                <span class="mt-4 text-[9px] font-black tracking-[0.4em] text-blue-500 uppercase opacity-40">Neural Link v1.1.4</span>
            </div>
            
            <nav class="flex-1 px-6 space-y-2 overflow-y-auto">
                @foreach([['r'=>'dashboard','i'=>'layout-dashboard','l'=>'Overview'],['r'=>'ai-chat','i'=>'message-circle','l'=>'Neural Chat'],['r'=>'analytics','i'=>'zap','l'=>'Analytics']] as $n)
                <a href="{{ route($n['r']) }}" class="flex items-center gap-4 px-6 py-4 rounded-xl transition-all {{ request()->routeIs($n['r']) ? 'active-link' : 'text-gray-500 hover:text-blue-400' }}">
                    <i data-lucide="{{ $n['i'] }}" class="w-4 h-4"></i>
                    <span class="font-bold text-xs uppercase tracking-widest">{{ $n['l'] }}</span>
                </a>
                @endforeach
            </nav>

            <!-- 🚪 LOGOUT SECTION -->
            <div class="p-8 border-t border-white/5 bg-white/[0.01]">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center font-black text-xs uppercase">{{ substr(Auth::user()->name, 0, 1) }}</div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-[10px] font-bold truncate text-white uppercase">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf 
                    <button type="submit" class="w-full py-3 bg-red-600/10 text-red-500 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all">
                        Terminate Link
                    </button>
                </form>
            </div>
        </aside>

        <!-- 🏁 MAIN -->
        <main class="flex-1 flex flex-col overflow-hidden relative">
            <header class="h-20 flex items-center justify-between px-10 border-b border-white/5 bg-black/40 backdrop-blur-md shrink-0">
                <div class="w-96 p-2.5 bg-white/5 border border-white/10 rounded-xl text-[10px] text-gray-500 cursor-pointer flex justify-between items-center" @click="searchOpen = true">
                    <span>SEARCH NEURAL CORE...</span><span class="bg-white/10 px-2 py-1 rounded text-blue-500 italic font-black text-[8px]">CTRL+K</span>
                </div>

                <div class="flex gap-8 items-center text-gray-500">
                    <button @click="notifyOpen = !notifyOpen" class="hover:text-white transition relative">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute top-0 right-0 w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                    </button>
                    <i data-lucide="command" class="w-5 h-5 cursor-pointer hover:text-white" @click="searchOpen = true"></i>
                </div>
            </header>
            
            <div class="flex-1 overflow-y-auto">
                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- 🔍 SEARCH MODAL -->
    <div x-show="searchOpen" x-cloak class="fixed inset-0 z-[100] flex items-start justify-center pt-20 px-4">
        <div class="fixed inset-0 bg-black/95 backdrop-blur-md" @click="searchOpen = false"></div>
        <div class="relative w-full max-w-2xl bg-[#080808] border border-white/10 rounded-[3rem] p-8 shadow-2xl animate-fade-in">
            <input type="text" autofocus placeholder="COMMAND..." class="w-full bg-transparent border-none text-white focus:ring-0 text-xl font-black uppercase italic">
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>