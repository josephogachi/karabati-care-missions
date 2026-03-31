<x-filament-widgets::widget class="fi-account-widget">
    {{-- Force a dark container for the banner to keep brand colors consistent --}}
    <div class="space-y-6">
        {{-- Main Banner --}}
        <div class="relative overflow-hidden rounded-2xl bg-[#0a1120] bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-800 p-8 shadow-xl shadow-blue-900/20">
            <div class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-white leading-none">
                        {{ $this->getGreeting() }}, {{ explode(' ', auth()->user()->name)[0] }}! 
                    </h2>
                    <p class="mt-3 text-lg text-blue-100/80 font-medium">
                        Karabati Care Missions <span class="mx-2 opacity-30 text-white">|</span> Management Portal
                    </p>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-200/60">System Status</p>
                        <p class="flex items-center justify-end gap-2 text-sm font-bold text-white mt-1">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Operational
                        </p>
                    </div>
                    <div class="h-12 w-px bg-white/10 hidden md:block"></div>
                    <div class="inline-flex items-center rounded-xl bg-white/10 px-4 py-2.5 text-xs font-bold uppercase tracking-widest text-white border border-white/10 backdrop-blur-md">
                        <x-heroicon-s-shield-check class="mr-2 h-5 w-5 text-blue-300" />
                        {{ auth()->user()->role ?? 'Staff' }}
                    </div>
                </div>
            </div>

            {{-- Decorative Blurs --}}
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 h-64 w-64 rounded-full bg-blue-400/10 blur-3xl"></div>
        </div>

        {{-- Action Cards (Modified for Light/Dark contrast) --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            
            <div class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:shadow-xl dark:border-white/5 dark:bg-[#0f172a] dark:backdrop-blur-md">
                <div>
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                        <x-heroicon-o-document-plus class="h-6 w-6" />
                    </div>
                    <h4 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">Managing News</h4>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                        Upload mission updates. Use <span class="text-blue-600 dark:text-blue-400 font-bold">1200x800px</span> for the best quality.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-xs font-bold uppercase tracking-widest text-blue-600 dark:text-blue-400">
                    Go to News <x-heroicon-m-arrow-small-right class="ml-2 h-4 w-4" />
                </div>
            </div>

            <div class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:shadow-xl dark:border-white/5 dark:bg-[#0f172a] dark:backdrop-blur-md">
                <div>
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                        <x-heroicon-o-heart class="h-6 w-6" />
                    </div>
                    <h4 class="mt-4 text-xl font-bold text-gray-900 dark:text-white">Success Stories</h4>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                        Pin stories to the home ribbon by toggling the <span class="text-amber-600 dark:text-amber-500 font-bold">Featured</span> switch.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-xs font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                    Edit Stories <x-heroicon-m-arrow-small-right class="ml-2 h-4 w-4" />
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl border border-blue-100 bg-blue-50 p-6 dark:border-blue-500/10 dark:bg-blue-500/5">
                <div>
                    <h4 class="text-xl font-bold text-blue-900 dark:text-blue-300">Orbit Support</h4>
                    <p class="mt-2 text-sm leading-relaxed text-blue-800/70 dark:text-blue-400/70">
                        Need technical help? Reach out to the Orbit Kenya development team.
                    </p>
                </div>
                <a href="mailto:dev@orbitakenya.com" class="mt-6 flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/30 transition-all hover:bg-blue-500 active:scale-95">
                    <x-heroicon-m-envelope class="h-5 w-5" />
                    Contact Developer
                </a>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>