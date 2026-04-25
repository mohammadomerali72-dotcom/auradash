<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-10 animate-fade-in pb-20">
        
        <!-- Header Hero -->
        <div class="p-12 bg-gradient-to-br from-blue-600/10 to-transparent border border-white/5 rounded-[4rem] relative overflow-hidden">
            <h2 class="text-4xl font-black italic tracking-tighter text-white uppercase">System Config</h2>
            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.4em] mt-3 italic">Identity & Access Management</p>
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-blue-600/10 rounded-full blur-3xl"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Information Form -->
            <div class="p-10 bg-white/[0.02] border border-white/5 rounded-[3rem] backdrop-blur-3xl shadow-2xl transition-all hover:border-blue-500/20">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-blue-600/20 rounded-2xl flex items-center justify-center text-blue-500 border border-blue-500/20"><i data-lucide="user-cog"></i></div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-white italic">Neural Identity</h3>
                </div>
                <div class="text-gray-300">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Password Form -->
            <div class="p-10 bg-white/[0.02] border border-white/5 rounded-[3rem] backdrop-blur-3xl shadow-2xl transition-all hover:border-purple-500/20">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-purple-600/20 rounded-2xl flex items-center justify-center text-purple-500 border border-purple-500/20"><i data-lucide="shield-check"></i></div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-white italic">Encryption Keys</h3>
                </div>
                <div class="text-gray-300">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="lg:col-span-2 p-10 bg-red-600/[0.02] border border-red-600/10 rounded-[3.5rem] relative overflow-hidden">
                <div class="max-w-xl mx-auto text-center relative z-10">
                    <div class="w-12 h-12 bg-red-600/20 rounded-2xl flex items-center justify-center text-red-500 border border-red-600/20 mx-auto mb-6"><i data-lucide="trash-2"></i></div>
                    <h3 class="text-xs font-black uppercase tracking-[0.5em] text-red-500 mb-6 italic">Protocol Termination</h3>
                    @include('profile.partials.delete-user-form')
                </div>
                <div class="absolute inset-0 bg-red-600/5 blur-[100px] -z-10"></div>
            </div>
        </div>
    </div>
</x-app-layout>