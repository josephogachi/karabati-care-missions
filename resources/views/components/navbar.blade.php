<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
</style>

<div class="bg-brand-blue text-white text-sm py-2 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center space-y-2 sm:space-y-0 z-50 relative">
    <div class="flex space-x-4 items-center">
        <a href="mailto:{{ $site_settings['site_email'] ?? 'info@karabaticaremissions.org' }}" class="flex items-center hover:text-gray-200 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="hidden sm:inline">{{ $site_settings['site_email'] ?? 'info@karabaticaremissions.org' }}</span>
        </a>
        <a href="tel:{{ str_replace(' ', '', $site_settings['site_phone'] ?? '+254725577274') }}" class="flex items-center hover:text-gray-200 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            {{ $site_settings['site_phone'] ?? '+254 725 577 274' }}
        </a>
    </div>

    @if(isset($site_settings['campaign_end_date']))
    <div x-data="countdown('{{ $site_settings['campaign_end_date'] }}')" class="font-bold flex items-center space-x-2 bg-brand-red px-3 py-1 rounded-full shadow-inner text-[10px] sm:text-xs">
        <span class="uppercase tracking-tighter">Urgent Campaign Ends In:</span>
        <span class="font-mono">
            <span x-text="days">0</span>d : <span x-text="hours">00</span>h : <span x-text="minutes">00</span>m : <span x-text="seconds">00</span>s
        </span>
    </div>
    @endif
</div>

<nav x-data="{ open: false }" @click.away="open = false" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center shrink-0">
                <a href="{{ url('/') }}" class="flex items-center group">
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

            <div class="hidden md:flex sm:items-center sm:space-x-8">
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('/') ? 'border-brand-blue' : 'border-transparent' }}">Home</a>
                <a href="{{ url('/about') }}" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('about*') ? 'border-brand-blue' : 'border-transparent' }}">About</a>
                <a href="{{ url('/projects') }}" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('projects*') ? 'border-brand-blue' : 'border-transparent' }}">Projects</a>
                <a href="{{ url('/contact') }}" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('contact*') ? 'border-brand-blue' : 'border-transparent' }}">Contact</a>
                <a href="{{ url('/impact') }}" class="text-gray-700 hover:text-brand-blue font-semibold transition border-b-2 {{ request()->is('contact*') ? 'border-brand-blue' : 'border-transparent' }}">Impact</a>
                
                <a href="{{ url('/') }}#donate" 
   class="block w-full text-center mt-4 bg-brand-red hover:bg-red-700 text-white px-6 py-4 rounded-md font-bold uppercase tracking-wider shadow transition duration-300">
    Donate Now
</a>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="open = !open" 
                        type="button" 
                        class="relative inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-brand-blue hover:bg-gray-100 focus:outline-none z-50">
                    <span class="sr-only">Open main menu</span>
                    <svg x-show="!open" class="block h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="block h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden bg-white border-t border-gray-100 absolute w-full shadow-2xl z-40">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <a href="{{ url('/') }}" class="block px-3 py-3 rounded-md text-base font-bold {{ request()->is('/') ? 'text-brand-blue bg-blue-50' : 'text-gray-700' }}">Home</a>
            <a href="{{ url('/about') }}" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">About</a>
            <a href="{{ url('/projects') }}" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">Projects</a>
            <a href="{{ url('/contact') }}" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">Contact</a>
            <a href="{{ url('/impact') }}" class="block px-3 py-3 rounded-md text-base font-semibold text-gray-700 hover:bg-gray-50">Our Impact</a>
            <a href="{{ url('/') }}#donate" 
   class="block w-full text-center mt-4 bg-brand-red hover:bg-red-700 text-white px-6 py-4 rounded-md font-bold uppercase tracking-wider shadow transition duration-300">
    Donate Now
</a>
        </div>
    </div>
</nav>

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