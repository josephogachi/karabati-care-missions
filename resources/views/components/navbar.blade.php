<!-- Top Bar: Dynamic Contacts & Countdown -->
<div class="bg-brand-blue text-white text-sm py-2 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0 z-50 relative">
    <div class="flex space-x-4 items-center">
        {{-- Email --}}
        <a href="mailto:{{ $site_settings['site_email'] ?? 'info@karabaticare.org' }}" class="flex items-center hover:text-gray-200 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="hidden sm:inline">{{ $site_settings['site_email'] ?? 'info@karabaticare.org' }}</span>
        </a>
        {{-- Phone --}}
        <a href="tel:{{ str_replace(' ', '', $site_settings['site_phone'] ?? '+254700000000') }}" class="flex items-center hover:text-gray-200 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            {{ $site_settings['site_phone'] ?? '+254 700 000 000' }}
        </a>
    </div>

    <!-- Alpine.js Countdown Timer (Pulls from DB) -->
    @if(isset($site_settings['campaign_end_date']))
    <div x-data="countdown('{{ $site_settings['campaign_end_date'] }}')" class="font-bold flex items-center space-x-2 bg-brand-red px-3 py-1 rounded-full shadow-inner text-[10px] sm:text-xs">
        <span class="uppercase tracking-tighter">Urgent Campaign Ends In:</span>
        <span class="font-mono">
            <span x-text="days"></span>d : <span x-text="hours"></span>h : <span x-text="minutes"></span>m : <span x-text="seconds"></span>s
        </span>
    </div>
    @endif
</div>

<!-- Main Navbar -->
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <!-- Dynamic Logo -->
            <div class="flex items-center shrink-0">
                <a href="/" class="flex items-center group">
                    @if(isset($site_settings['site_logo']))
                        <img src="{{ asset('storage/' . $site_settings['site_logo']) }}" 
                             alt="{{ $site_settings['site_name'] ?? 'Karabati Care' }}" 
                             class="h-12 w-auto transition transform group-hover:scale-105">
                    @else
                        <span class="text-2xl font-extrabold text-brand-green tracking-tight">
                            Karabati<span class="text-brand-blue">Care</span>
                        </span>
                    @endif
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex sm:items-center sm:space-x-8">
                <a href="/" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('/') ? 'border-brand-blue' : 'border-transparent hover:border-brand-blue/30' }}">Home</a>
                <a href="#about" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 border-transparent hover:border-brand-blue/30">About</a>
                <a href="#projects" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 border-transparent hover:border-brand-blue/30">Projects</a>
                <a href="#impact" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 border-transparent hover:border-brand-blue/30">Impact</a>
                <a href="#contact" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 border-transparent hover:border-brand-blue/30">Contact</a>
                
                <a href="#donate" class="bg-brand-red hover:bg-red-700 text-white px-8 py-3 rounded-md font-bold uppercase tracking-wider shadow-lg transition transform hover:-translate-y-0.5">
                    Donate Now
                </a>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="text-gray-500 hover:text-brand-blue focus:outline-none p-2">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="md:hidden bg-white border-t border-gray-100 absolute w-full shadow-xl">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <a href="/" class="block px-3 py-3 rounded-md text-base font-bold text-brand-blue bg-blue-50">Home</a>
            <a href="#about" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">About</a>
            <a href="#projects" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">Projects</a>
            <a href="#contact" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">Contact</a>
            <a href="#donate" class="block w-full text-center mt-4 bg-brand-red hover:bg-red-700 text-white px-6 py-4 rounded-md font-bold uppercase tracking-wider shadow">
                Donate Now
            </a>
        </div>
    </div>
</nav>

<!-- Alpine Countdown Script (Updated for dynamic target) -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('countdown', (targetDateString) => ({
            now: new Date().getTime(),
            target: new Date(targetDateString).getTime(),
            get distance() { 
                const dist = this.target - this.now; 
                return dist > 0 ? dist : 0;
            },
            get days() { return Math.floor(this.distance / (1000 * 60 * 60 * 24)); },
            get hours() { return Math.floor((this.distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)); },
            get minutes() { return Math.floor((this.distance % (1000 * 60 * 60)) / (1000 * 60)); },
            get seconds() { return Math.floor((this.distance % (1000 * 60)) / 1000); },
            init() { 
                setInterval(() => { this.now = new Date().getTime(); }, 1000); 
            }
        }));
    });
</script>