<x-public-layout>
<section x-data="{ 
    activeSlide: 0, 
    slides: {{ json_encode(json_decode($site_settings['hero_images'] ?? '[]')) }},
    next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length },
    init() { if(this.slides.length > 1) setInterval(() => this.next(), 5000) }
}" class="relative w-full h-[600px] overflow-hidden bg-gray-900 border-b-4 border-brand-red">
    
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="activeSlide === index"
             x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 scale-110"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-1000"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0 z-0">
            <img :src="'/storage/' + slide" class="w-full h-full object-cover">
        </div>
    </template>

    <div x-show="slides.length === 0" class="absolute inset-0 bg-gray-800"></div>

    <div class="absolute inset-0 z-10 bg-gradient-to-r from-black/80 via-black/20 to-transparent"></div>

    <div class="relative z-20 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-start">
        <div class="max-w-2xl" 
             x-transition:enter="transition delay-500 duration-1000"
             x-transition:enter-start="translate-y-4 opacity-0">
            
            <h1 class="text-4xl md:text-6xl font-black text-white mb-4 leading-tight drop-shadow-lg">
                {{ $site_settings['hero_heading'] ?? 'Hope & Healing' }}
            </h1>

            <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-lg drop-shadow">
                {{ $site_settings['hero_subheading'] ?? 'Direct intervention for vulnerable communities.' }}
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="#donate" class="bg-brand-red hover:bg-red-700 text-white px-8 py-3 rounded-full font-bold uppercase tracking-wider transition transform hover:-translate-y-1 shadow-xl">
                    Donate Now
                </a>
                <a href="#projects" class="bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white px-8 py-3 rounded-full font-bold uppercase tracking-wider transition">
                    View Projects
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex space-x-3">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="activeSlide = index" 
                    :class="activeSlide === index ? 'bg-brand-red w-8' : 'bg-white/50 w-3'"
                    class="h-3 rounded-full transition-all duration-300"></button>
        </template>
    </div>
</section>

    <!-- 2. WHO WE ARE (African Map Mask & Creative Patterns) -->
    <section class="py-24 bg-orange-50 relative overflow-hidden">
        <!-- SVG Pattern Background -->
        <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z\' fill=\'%23000000\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-1 bg-brand-red"></div>
                        <h2 class="text-brand-red font-bold tracking-widest uppercase text-sm">Mission & Vision</h2>
                    </div>
                    <h3 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">Rooted in <span class="text-brand-green">Africa</span>, Driven by Compassion.</h3>
                    <p class="text-lg text-gray-700 mb-6 leading-relaxed">
                        Karabati Care Missions is dedicated to transforming lives through direct, culturally resonant intervention. Our vision is a community where every vulnerable individual has access to quality homecare, clean resources, and unwavering support.
                    </p>
                    <a href="/about" class="inline-flex items-center text-brand-blue font-bold text-lg hover:text-blue-800 transition">
                        Discover Our Cause
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
                <!-- Creative Image Frame (African Map Shape Mask) -->
                <div class="relative flex justify-center items-center h-96">
                    <!-- The mask-image CSS uses a standard SVG outline of Africa to shape the photo -->
                    <div class="w-full h-full bg-brand-green absolute transform translate-x-4 translate-y-4" style="mask-image: url('https://upload.wikimedia.org/wikipedia/commons/8/86/Africa_%28orthographic_projection%29.svg'); mask-size: contain; mask-repeat: no-repeat; mask-position: center; -webkit-mask-image: url('https://upload.wikimedia.org/wikipedia/commons/8/86/Africa_%28orthographic_projection%29.svg'); -webkit-mask-size: contain; -webkit-mask-repeat: no-repeat; -webkit-mask-position: center;"></div>
                    <img src="https://images.unsplash.com/photo-1518730518541-d0843268c287?auto=format&fit=crop&w=800&q=80" alt="African Community" class="w-full h-full object-cover shadow-2xl relative z-10" style="mask-image: url('https://upload.wikimedia.org/wikipedia/commons/8/86/Africa_%28orthographic_projection%29.svg'); mask-size: contain; mask-repeat: no-repeat; mask-position: center; -webkit-mask-image: url('https://upload.wikimedia.org/wikipedia/commons/8/86/Africa_%28orthographic_projection%29.svg'); -webkit-mask-size: contain; -webkit-mask-repeat: no-repeat; -webkit-mask-position: center;">
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 relative bg-gray-900 border-t-8 border-brand-green overflow-hidden">
    
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1920&q=80" alt="Impact Background" class="w-full h-full object-cover opacity-30 mix-blend-luminosity">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-900/90 to-black"></div>
    </div>

    <div class="absolute inset-0 z-0 opacity-10 pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\\'60\\' height=\\'60\\' viewBox=\\'0 0 60 60\\' xmlns=\\'http://www.w3.org/2000/svg\\'%3E%3Cg fill=\\'none\\' fill-rule=\\'evenodd\\'%3E%3Cg fill=\\'%23ffffff\\' fill-opacity=\\'1\\'%3E%3Cpath d=\\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="mb-16">
            <h2 class="text-brand-green font-bold tracking-widest uppercase text-sm mb-3 flex justify-center items-center">
                <span class="w-8 h-1 bg-brand-green mr-3"></span> Accountability <span class="w-8 h-1 bg-brand-green ml-3"></span>
            </h2>
            <h3 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight">Transparency & Impact</h3>
        </div>
        
        <div class="bg-gray-900/80 backdrop-blur-lg rounded-3xl border border-gray-700 shadow-2xl overflow-hidden relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green via-brand-blue to-brand-red"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-gray-700">
                
                <div x-data="{ count: 0, target: 15420 }" x-intersect.once="let i = setInterval(() => { count += Math.ceil(target/50); if(count >= target) { count = target; clearInterval(i); } }, 30)" class="p-10 relative group hover:bg-white/5 transition duration-500">
                    <div class="flex justify-center mb-6 text-brand-green">
                        <svg class="w-12 h-12 opacity-80 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="text-5xl lg:text-6xl font-black mb-2 text-white"><span x-text="count.toLocaleString()"></span>+</div>
                    <div class="text-lg font-semibold text-gray-400 uppercase tracking-wide">Lives Touched</div>
                </div>

                <div x-data="{ count: 0, target: 45 }" x-intersect.once="let i = setInterval(() => { count += 1; if(count >= target) { count = target; clearInterval(i); } }, 40)" class="p-10 relative group hover:bg-white/5 transition duration-500">
                    <div class="flex justify-center mb-6 text-brand-blue">
                        <svg class="w-12 h-12 opacity-80 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="text-5xl lg:text-6xl font-black mb-2 text-white"><span x-text="count"></span></div>
                    <div class="text-lg font-semibold text-gray-400 uppercase tracking-wide">Active Projects</div>
                </div>

                <div x-data="{ count: 0, target: 100 }" x-intersect.once="let i = setInterval(() => { count += 2; if(count >= target) { count = target; clearInterval(i); } }, 30)" class="p-10 relative group hover:bg-white/5 transition duration-500">
                    <div class="flex justify-center mb-6 text-brand-red">
                        <svg class="w-12 h-12 opacity-80 group-hover:scale-110 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div class="text-5xl lg:text-6xl font-black mb-2 text-white"><span x-text="count"></span>%</div>
                    <div class="text-lg font-semibold text-gray-400 uppercase tracking-wide">Public Transparency</div>
                </div>

            </div>
        </div>
        
        <div class="mt-12">
            <a href="/reports" class="inline-flex items-center text-gray-300 hover:text-white border border-gray-600 hover:border-white px-8 py-3 rounded-full text-sm font-bold uppercase tracking-wider transition group">
                <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Download Impact Statistics
            </a>
        </div>
    </div>
</section>

 @php
        $donationImages = [
            'https://images.unsplash.com/photo-1509059852496-f3822ae057bf?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=1000&q=80'
        ];
        $exchangeRate = 135; 
    @endphp

    <!-- 4. CREATIVE DONATION CTA -->
    <section id="donate" class="py-20 bg-gray-200 relative overflow-hidden">
        
        <!-- Extracted SVG Pattern Background for Stability -->
        <div class="absolute inset-0 z-0 opacity-70 pointer-events-none flex justify-center items-center overflow-hidden">
            <svg class="w-full h-full text-white" fill="currentColor" opacity="0.4" xmlns="http://www.w3.org/2000/svg">
                <!-- A simple repeating geometric pattern -->
                <defs><pattern id="african-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z" fill-rule="evenodd"/></pattern></defs>
                <rect x="0" y="0" width="100%" height="100%" fill="url(#african-pattern)" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-gray-300">
                
                <!-- Left: Dynamic Image Carousel -->
                <div class="w-full lg:w-1/2 relative min-h-[400px] lg:min-h-full bg-gray-900" 
                     x-data="{ activeIndex: 0, images: {{ json_encode($donationImages) }} }"
                     x-init="setInterval(() => { activeIndex = (activeIndex + 1) % images.length }, 5000)">
                    
                    <template x-for="(image, index) in images" :key="index">
                        <img :src="image" alt="Charity Work" 
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out"
                             :class="activeIndex === index ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                    </template>
                    
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex flex-col justify-end p-10 z-20">
                        <h3 class="text-3xl font-bold text-white mb-2 tracking-tight">Your Support Changes Everything.</h3>
                        <p class="text-gray-300 text-lg">Help us bring direct relief to those who need it today.</p>
                        
                        <div class="flex space-x-2 mt-6">
                            <template x-for="(image, index) in images" :key="index">
                                <button @click="activeIndex = index" class="w-2 h-2 rounded-full transition-all duration-300" :class="activeIndex === index ? 'bg-brand-green w-6' : 'bg-white/50 hover:bg-white'"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Right: Form with Explicit Math Functions -->
                <div class="w-full lg:w-1/2 p-8 sm:p-12 relative bg-white" 
                     x-data="{ 
                        type: 'One Time',
                        method: 'mpesa',
                        rate: {{ $exchangeRate }},
                        kesInput: 5000,
                        usdInput: 37.04,
                        
                        calculateUSD() {
                            if(!this.kesInput) { this.usdInput = ''; return; }
                            this.usdInput = (parseFloat(this.kesInput) / this.rate).toFixed(2);
                        },
                        calculateKES() {
                            if(!this.usdInput) { this.kesInput = ''; return; }
                            this.kesInput = Math.round(parseFloat(this.usdInput) * this.rate);
                        },
                        setPreset(amount) {
                            this.kesInput = amount;
                            this.calculateUSD();
                        }
                     }">
                     
                    <div class="flex justify-between items-end mb-6 border-b pb-4">
                        <h3 class="text-2xl font-bold text-gray-900">Make a Contribution</h3>
                        <span class="text-xs font-semibold text-gray-500 bg-gray-100 border px-2 py-1 rounded shadow-sm">
                            Live Rate: 1 USD = <span x-text="rate"></span> KES
                        </span>
                    </div>
                    
                    <!-- Frequency Toggle -->
                    <div class="flex space-x-2 mb-6 bg-gray-100 p-1 rounded-sm">
                        <button type="button" @click="type = 'One Time'" 
                                :class="type === 'One Time' ? 'bg-white shadow border-b-2 border-brand-blue text-brand-blue font-bold' : 'text-gray-500 hover:bg-gray-200'" 
                                class="flex-1 py-2 rounded-sm transition-all duration-200">
                            One Time
                        </button>
                        <button type="button" @click="type = 'Monthly'" 
                                :class="type === 'Monthly' ? 'bg-white shadow border-b-2 border-brand-blue text-brand-blue font-bold' : 'text-gray-500 hover:bg-gray-200'" 
                                class="flex-1 py-2 rounded-sm transition-all duration-200">
                            Monthly
                        </button>
                    </div>

                    <!-- KES Presets -->
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <button type="button" @click="setPreset(1000)" :class="kesInput == 1000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-300 text-gray-600 hover:bg-gray-50'" class="border rounded-sm py-3 font-bold text-lg transition">KES 1K</button>
                        <button type="button" @click="setPreset(5000)" :class="kesInput == 5000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-300 text-gray-600 hover:bg-gray-50'" class="border rounded-sm py-3 font-bold text-lg transition">KES 5K</button>
                        <button type="button" @click="setPreset(10000)" :class="kesInput == 10000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-300 text-gray-600 hover:bg-gray-50'" class="border rounded-sm py-3 font-bold text-lg transition">KES 10K</button>
                    </div>

                    <!-- Live Dual Currency Inputs (@keyup triggers the calculation) -->
                    <div class="flex space-x-4 mb-6">
                        <!-- KES Input -->
                        <div class="relative flex-1 group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold text-sm">KES</span>
                            </div>
                            <input type="number" 
                                   x-model="kesInput" 
                                   @keyup="calculateUSD"
                                   @change="calculateUSD"
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue font-bold text-gray-800 transition shadow-inner">
                        </div>
                        
                        <div class="flex items-center text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8M8 17h8M8 12h8"></path></svg>
                        </div>

                        <!-- USD Input -->
                        <div class="relative flex-1 group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold text-sm">$</span>
                            </div>
                            <input type="number" step="0.01" 
                                   x-model="usdInput" 
                                   @keyup="calculateKES"
                                   @change="calculateKES"
                                   class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue font-bold text-gray-800 transition shadow-inner">
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="space-y-3 mb-8">
                        <!-- Mpesa (Fixed Icon) -->
                        <label class="flex items-center p-3 border rounded-sm cursor-pointer transition hover:bg-gray-50" :class="method === 'mpesa' ? 'border-brand-green bg-green-50/50' : 'border-gray-200'">
                            <input type="radio" x-model="method" value="mpesa" class="hidden">
                            <div class="w-5 h-5 rounded-full border mr-3 flex items-center justify-center" :class="method === 'mpesa' ? 'border-brand-green' : 'border-gray-300'">
                                <div class="w-2.5 h-2.5 rounded-full bg-brand-green" x-show="method === 'mpesa'"></div>
                            </div>
                            <span class="font-bold text-gray-800 text-sm">M-Pesa</span>
                            <!-- Clean SVG text fallback for Mpesa to ensure it always loads -->
                            <div class="ml-auto font-bold text-brand-green tracking-tighter text-lg">M-PESA</div>
                        </label>
                        
                        <label class="flex items-center p-3 border rounded-sm cursor-pointer transition hover:bg-gray-50" :class="method === 'stripe' ? 'border-brand-blue bg-blue-50/50' : 'border-gray-200'">
                            <input type="radio" x-model="method" value="stripe" class="hidden">
                            <div class="w-5 h-5 rounded-full border mr-3 flex items-center justify-center" :class="method === 'stripe' ? 'border-brand-blue' : 'border-gray-300'">
                                <div class="w-2.5 h-2.5 rounded-full bg-brand-blue" x-show="method === 'stripe'"></div>
                            </div>
                            <span class="font-bold text-gray-800 text-sm">Credit / Debit Card (Stripe)</span>
                            <div class="ml-auto flex space-x-1">
                                <svg class="h-5 w-auto text-gray-400" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg>
                            </div>
                        </label>

                        <label class="flex items-center p-3 border rounded-sm cursor-pointer transition hover:bg-gray-50" :class="method === 'paypal' ? 'border-blue-600 bg-blue-50/50' : 'border-gray-200'">
                            <input type="radio" x-model="method" value="paypal" class="hidden">
                            <div class="w-5 h-5 rounded-full border mr-3 flex items-center justify-center" :class="method === 'paypal' ? 'border-blue-600' : 'border-gray-300'">
                                <div class="w-2.5 h-2.5 rounded-full bg-blue-600" x-show="method === 'paypal'"></div>
                            </div>
                            <span class="font-bold text-gray-800 text-sm">PayPal</span>
                            <div class="ml-auto font-bold text-blue-800 italic tracking-tighter text-lg">PayPal</div>
                        </label>
                    </div>

                    <!-- Dynamic Submit Button -->
                    <button class="w-full bg-brand-red hover:bg-red-700 text-white font-bold py-4 rounded-sm shadow-md transition transform hover:-translate-y-0.5 uppercase tracking-wide flex justify-center items-center">
                        Donate 
                        <span x-show="method === 'mpesa'" class="ml-1" x-text="'KES ' + Number(kesInput || 0).toLocaleString()"></span>
                        <span x-show="method !== 'mpesa'" class="ml-1" x-text="'$' + Number(usdInput || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})"></span>
                        <span class="ml-2 bg-white/20 px-2 py-0.5 rounded text-sm" x-text="type"></span>
                    </button>
                    
                    <p class="text-center text-xs text-gray-500 mt-4 flex justify-center items-center">
                        <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Secure Encrypted Transaction via <span x-text="method.charAt(0).toUpperCase() + method.slice(1)" class="ml-1 font-semibold"></span>
                    </p>
                </div>
            </div>
        </div>
    </section>

  @php
    /* 
       NOTE: If you are passing $projects from your Route (web.php), 
       you can delete this entire @php block. 
       If you want to keep it as a fallback, ensure the Route doesn't overwrite it.
    */
    if (!isset($projects) || $projects->isEmpty()) {
        $projects = \App\Models\Project::where('is_active', true)->latest()->take(3)->get();
    }
@endphp

<!-- 5. ACTIVE PROJECTS SECTION -->
<section id="projects" class="py-24 relative bg-slate-50 border-t border-gray-200 overflow-hidden">
    
    <!-- Subtle Textured Background -->
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#00bcf2 1px, transparent 1px); background-size: 32px 32px;"></div>
    <div class="absolute inset-0 opacity-[0.02]" style="background-image: url('data:image/svg+xml,%3Csvg width=\x2260\x22 height=\x2260\x22 viewBox=\x220 0 60 60\x22 xmlns=\x22http://www.w3.org/2000/svg\x22%3E%3Cpath d=\x22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\x22 fill=\x22%23000000\x22 fill-rule=\x22evenodd\x22/%3E%3C/svg%3E');"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <div class="flex items-center justify-center space-x-4 mb-3">
                <span class="w-12 h-1 bg-brand-green rounded-full"></span>
                <h2 class="text-brand-green font-black tracking-widest uppercase text-sm">Our Work</h2>
                <span class="w-12 h-1 bg-brand-green rounded-full"></span>
            </div>
            <h3 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">Projects & Real Stories</h3>
            <p class="text-lg text-gray-600">See exactly where your contributions go. Every project below is actively managed and updated by our field teams.</p>
        </div>
        
        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($projects as $project)
                <div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                    
                    <!-- Image Container with Zoom Effect -->
                    <div class="relative h-64 overflow-hidden">
                        <div class="absolute inset-0 bg-brand-blue/10 group-hover:bg-transparent transition duration-500 z-10"></div>
                        
                        {{-- Logic to check if image is a URL or a uploaded file path --}}
                        @php 
                            $imagePath = str_starts_with($project->image, 'http') 
                                ? $project->image 
                                : asset('storage/' . $project->image);
                        @endphp

                        <img src="{{ $imagePath }}" 
                             alt="{{ $project->title }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">
                        
                        <!-- Premium Glassmorphism Badge -->
                        <div class="absolute top-4 left-4 z-20">
                            <span class="bg-white/90 backdrop-blur-sm text-brand-green text-xs font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm border border-white/50 flex items-center">
                                <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse mr-2"></span> Active
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content Container -->
                    <div class="p-8 flex-1 flex flex-col relative bg-white">
                        <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-brand-blue transition-colors duration-300">
                            {{ $project->title }}
                        </h4>
                        <p class="text-gray-600 mb-8 flex-1 leading-relaxed">
                            {{ $project->excerpt }}
                        </p>
                        
                        <!-- Creative, Uniform Button -->
                        <div class="mt-auto pt-6 border-t border-gray-100">
                            <a href="/projects/{{ $project->slug }}" class="inline-flex items-center justify-between w-full group/btn">
                                <span class="text-brand-blue font-bold uppercase tracking-wider text-sm border-b-2 border-transparent group-hover/btn:border-brand-blue transition-all duration-300">
                                    Read More & Support
                                </span>
                                <span class="w-10 h-10 rounded-full bg-blue-50 text-brand-blue flex items-center justify-center group-hover/btn:bg-brand-blue group-hover/btn:text-white transition-colors duration-300 shadow-sm">
                                    <svg class="w-5 h-5 transform group-hover/btn:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- View All Projects Button -->
        <div class="text-center mt-16">
            <a href="/projects" class="inline-flex items-center justify-center bg-gray-900 hover:bg-brand-blue text-white px-8 py-4 rounded-full font-bold uppercase tracking-wider shadow-lg transition-all duration-300 transform hover:-translate-y-1 group">
                View All Initiatives
                <svg class="w-5 h-5 ml-3 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

    </div>
</section>
    <!-- 6. VOLUNTEER & PARTNERSHIP BANNER -->
   <section class="py-24 bg-white relative overflow-hidden">
    
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\x2240\x22 height=\x2240\x22 viewBox=\x220 0 40 40\x22 xmlns=\x22http://www.w3.org/2000/svg\x22%3E%3Cpath d=\x22M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5z\x22 fill=\x22%2300bcf2\x22/%3E%3C/svg%3E');"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <div class="w-full lg:w-1/2 relative group">
                <div class="absolute -top-6 -left-6 w-32 h-32 bg-brand-green/10 rounded-sm transform rotate-12 transition-transform group-hover:rotate-45 duration-700"></div>
                
                <div class="relative z-10 border-[12px] border-white shadow-2xl rounded-sm overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1559023953-a12da096d4e1?auto=format&fit=crop&w=1000&q=80" alt="Volunteers" class="w-full h-[450px] object-cover filter grayscale hover:grayscale-0 transition duration-700">
                </div>

                <div class="absolute -bottom-8 -right-4 z-20 bg-brand-red text-white px-8 py-4 font-black uppercase tracking-tighter text-xl shadow-xl transform group-hover:scale-110 transition duration-500">
                    Join The Mission
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="inline-block px-3 py-1 bg-brand-blue/10 rounded-full mb-6">
                    <span class="text-brand-blue font-bold text-xs uppercase tracking-widest">Partnerships</span>
                </div>
                
                <h3 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 leading-tight">
                    Beyond Charity.<br>
                    <span class="text-brand-green">Direct Action.</span>
                </h3>
                
                <p class="text-gray-500 text-lg mb-10 leading-relaxed max-w-xl">
                    We believe in local empowerment and global collaboration. Whether you are an individual wanting to volunteer or a corporate partner looking to scale our impact, your seat at the table is ready.
                </p>
                
                <div class="flex flex-wrap gap-6">
                    <a href="/volunteer" class="group flex items-center gap-3">
                        <div class="w-14 h-14 rounded-full bg-gray-900 text-white flex items-center justify-center group-hover:bg-brand-red transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                        <span class="font-bold text-gray-900 uppercase tracking-wider text-sm border-b-2 border-transparent group-hover:border-brand-red transition-all">Start Onboarding</span>
                    </a>

                    <a href="/partners" class="group flex items-center gap-3">
                        <div class="w-14 h-14 rounded-full border-2 border-gray-200 text-gray-400 flex items-center justify-center group-hover:border-brand-blue group-hover:text-brand-blue transition duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <span class="font-bold text-gray-400 uppercase tracking-wider text-sm group-hover:text-brand-blue transition-all">Become a Partner</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

   <section class="py-24 bg-white border-t border-gray-100 relative">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-[0.02] pointer-events-none transform translate-x-1/2 -translate-y-1/2">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-brand-blue"><path d="M50 0L61.2257 38.7743L100 50L61.2257 61.2257L50 100L38.7743 61.2257L0 50L38.7743 38.7743L50 0Z" fill="currentColor"/></svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            <div class="lg:col-span-7">
                <div class="flex items-center justify-between mb-12 border-b-2 border-gray-50 pb-6">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-8 bg-brand-red rounded-full"></span>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">Mission Updates</h3>
                    </div>
                    <a href="/news" class="group flex items-center text-brand-blue font-bold text-sm uppercase tracking-widest">
                        All News 
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>

                <div class="space-y-12 relative">
                    <div class="absolute left-0 top-0 w-px h-full bg-gray-100 hidden sm:block"></div>

                    @foreach($news as $article)
                        <div class="relative sm:pl-10 group">
                            <div class="absolute left-[-4px] top-1.5 w-2 h-2 rounded-full bg-gray-200 group-hover:bg-brand-red transition-colors hidden sm:block"></div>
                            
                            <div class="flex flex-col gap-1">
                                <time class="text-xs font-black text-brand-red uppercase tracking-widest">{{ $article['date'] }}</time>
                                <h4 class="text-xl font-bold text-gray-900 group-hover:text-brand-blue transition-colors leading-snug">
                                    <a href="/news/{{ $article['slug'] }}">{{ $article['title'] }}</a>
                                </h4>
                                <p class="text-gray-500 text-sm leading-relaxed mt-2 max-w-2xl">
                                    {{ $article['excerpt'] }}
                                </p>
                                <div class="mt-4">
                                    <a href="/news/{{ $article['slug'] }}" class="text-xs font-bold text-gray-400 group-hover:text-brand-blue uppercase tracking-widest flex items-center gap-2">
                                        Read More <span class="w-4 h-px bg-gray-200 group-hover:bg-brand-blue transition-all"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="sticky top-32">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-[0.3em] mb-8 text-center lg:text-left">Success Stories</h3>
                    
                    <div class="relative bg-white border border-gray-100 shadow-2xl p-1 rounded-sm">
                        <div class="absolute -top-3 -right-3 w-20 h-20 bg-brand-green/5 rounded-full -z-10"></div>
                        
                        <div class="bg-slate-50 p-8 sm:p-10 border border-white relative overflow-hidden">
                            <span class="absolute top-[-20px] left-[-10px] text-gray-200 text-[120px] font-serif leading-none opacity-40 select-none">“</span>

                            <p class="text-xl font-medium text-gray-700 italic leading-relaxed mb-10 relative z-10">
                                "The clean water initiative completely changed our village. Our children are healthier, and we finally have hope for the future."
                            </p>
                            
                            <div class="flex items-center justify-between border-t border-gray-200 pt-8">
                                <div class="flex items-center">
                                    <div class="w-14 h-14 rounded-full border-2 border-brand-green p-1">
                                        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1bf98c?auto=format&fit=crop&w=150&q=80" alt="Amina K." class="w-full h-full rounded-full object-cover">
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-black text-gray-900 text-sm uppercase">Amina K.</p>
                                        <p class="text-brand-blue text-xs font-bold">Community Leader</p>
                                    </div>
                                </div>
                                <div class="hidden sm:flex items-center text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    Marsabit, KE
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-8 text-center lg:text-left">
                        <a href="/success-stories" class="group inline-flex items-center font-black text-xs uppercase tracking-widest text-gray-400 hover:text-brand-green transition-colors">
                            Discover more impact 
                            <div class="ml-3 w-8 h-8 rounded-full border border-gray-100 flex items-center justify-center group-hover:border-brand-green group-hover:bg-brand-green group-hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
</x-public-layout>