<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuraDash - Neural OS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #010413; color: white; overflow: hidden; }
        
        /* 💎 TRUE WHITE GLASS EFFECT */
        .white-glass-btn { 
            background: rgba(255, 255, 255, 0.03); 
            backdrop-filter: blur(15px); 
            border: 1px solid rgba(255, 255, 255, 0.15); 
            color: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .white-glass-btn:hover { 
            background: rgba(255, 255, 255, 0.1); 
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .glow-blue { text-shadow: 0 0 30px rgba(59, 130, 246, 0.5); }
        .logo-glow { filter: drop-shadow(0 0 15px rgba(59, 130, 246, 0.4)); }
    </style>
</head>
<body class="antialiased">

    <!-- Navbar -->
    <nav class="flex justify-between items-center px-12 py-8 relative z-50">
        <div>
            <!-- LOGO: Professional & Large -->
            <img src="{{ asset('images/logo.png') }}" alt="AuraDash" 
                 class="h-20 w-auto brightness-125 logo-glow transition-all duration-500 hover:scale-105">
        </div>
        
        <div class="flex items-center gap-10">
            @if (Route::has('login'))
                <div class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 flex items-center gap-8">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-white hover:text-blue-400 transition underline underline-offset-8 decoration-blue-500 decoration-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
                        <a href="{{ route('register') }}" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-black shadow-lg hover:bg-blue-500 transition-all uppercase tracking-widest text-[9px]">Access Alpha</a>
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- Hero Section: Compact View -->
    <main class="relative flex flex-col items-center justify-center min-h-[75vh] text-center px-6 -mt-10">
        <!-- Background Aura -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-blue-600/5 rounded-full blur-[150px] -z-10"></div>

        <div class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 text-[9px] font-black tracking-[0.4em] text-blue-400 uppercase border border-blue-500/20 bg-blue-500/5 rounded-full">
            <span class="w-1 h-1 bg-blue-500 rounded-full animate-ping"></span>
            Neural Intelligence OS v1.0
        </div>

        <!-- Balanced & Professional Font Size -->
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-6 tracking-tighter leading-[1] text-white uppercase italic">
            Smart SaaS <br> 
            <span class="text-blue-500 glow-blue">Evolution.</span>
        </h1>

        <p class="text-gray-500 text-base md:text-lg max-w-2xl mb-12 font-medium leading-relaxed opacity-80">
            Architecting the future of data management through local neural links. <br class="hidden md:block"> 
            High-velocity analytics for the modern developer.
        </p>

        <!-- Balanced Buttons -->
        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
            @auth
                <a href="{{ url('/dashboard') }}" 
                   class="min-w-[220px] px-10 py-5 bg-white text-black font-black rounded-2xl hover:scale-105 hover:shadow-[0_0_40px_rgba(255,255,255,0.3)] transition-all duration-500 text-[10px] uppercase tracking-widest flex items-center justify-center gap-3">
                    <i data-lucide="terminal" class="w-4 h-4"></i> Enter Core
                </a>
            @else
                <a href="{{ route('register') }}" 
                   class="min-w-[220px] px-10 py-5 bg-white text-black font-black rounded-2xl hover:scale-105 hover:shadow-[0_0_40px_rgba(255,255,255,0.3)] transition-all duration-500 text-[10px] uppercase tracking-widest flex items-center justify-center gap-3">
                    <i data-lucide="sparkles" class="w-4 h-4"></i> Start Trial
                </a>
            @endauth

            <!-- 💎 THE TRUE WHITE GLASS BUTTON -->
            <a href="{{ route('features') }}" 
               class="min-w-[220px] px-10 py-5 white-glass-btn font-black rounded-2xl text-[10px] uppercase tracking-widest flex items-center justify-center gap-3 group">
                See Features 
                <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-2 transition-transform"></i>
            </a>
        </div>
    </main>

    <!-- Balanced Bottom Protocol -->
    <div class="absolute bottom-10 left-0 w-full text-center opacity-30">
        <p class="text-[8px] font-black text-white uppercase tracking-[1em]">Aura Neural Link Architecture © 2026</p>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>