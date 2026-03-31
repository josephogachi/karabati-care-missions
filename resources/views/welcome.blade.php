<x-public-layout>
@php
    // 1. Grab the Repeater data
    $rawSlides = $site_settings['hero_slides'] ?? '[]';
    
    // 2. Decode it safely
    $slidesArray = is_string($rawSlides) ? json_decode($rawSlides, true) : $rawSlides;
    if (is_string($slidesArray)) { 
        $slidesArray = json_decode($slidesArray, true); 
    }
    
    // 3. Format perfectly for Blade
    $finalSlides = [];
    if (is_array($slidesArray)) {
        foreach($slidesArray as $slide) {
            $type = $slide['media_type'] ?? 'image';
            $bg = '';
            
            if ($type === 'image' && !empty($slide['image_path'])) {
                $bg = asset('storage/' . ltrim($slide['image_path'], '/'));
            } elseif ($type === 'video' && !empty($slide['video_url'])) {
                $bg = $slide['video_url'];
            }

            $finalSlides[] = [
                'type' => $type,
                'bg' => $bg,
                'heading' => $slide['heading'] ?? null,
                'subheading' => $slide['subheading'] ?? null,
                'show_buttons' => (bool) ($slide['show_buttons'] ?? false),
            ];
        }
    }
@endphp

<!-- 1. HERO SECTION -->
<section id="hero-slider-section" class="relative w-full h-[80vh] min-h-[650px] overflow-hidden bg-gray-900 border-b-4 border-brand-red">
    
    <div class="absolute inset-0 z-0">
        
        <!-- Generate Slides -->
        @foreach($finalSlides as $index => $item)
            <div class="hero-slide absolute inset-0 flex items-center justify-start w-full h-full transition-opacity duration-1000 ease-in-out"
                 style="opacity: {{ $index === 0 ? '1' : '0' }}; z-index: {{ $index === 0 ? '10' : '0' }};">
                 
                <!-- Background Media -->
                <div class="absolute inset-0 z-0 bg-gray-900">
                    @if($item['type'] === 'video' && !empty($item['bg']))
                        <video autoplay loop muted playsinline class="w-full h-full object-cover">
                            <source src="{{ $item['bg'] }}" type="video/mp4">
                        </video>
                    @elseif(!empty($item['bg']))
                        <img src="{{ $item['bg'] }}" alt="Hero Graphic" class="w-full h-full object-cover">
                    @endif
                </div>

                <!-- Dark Gradient Overlay -->
                <div class="absolute inset-0 z-10 bg-gradient-to-r from-black/80 via-black/40 to-transparent pointer-events-none"></div>

                <!-- Text & Buttons -->
                <div class="relative z-20 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-start w-full">
                    <div class="max-w-xl slide-content transform transition-all duration-1000 {{ $index === 0 ? 'translate-y-0 opacity-100 delay-300' : 'translate-y-8 opacity-0' }}">
                        
                        @if(!empty($item['heading']))
                            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-3 leading-tight drop-shadow-md">
                                {{ $item['heading'] }}
                            </h1>
                        @endif

                        @if(!empty($item['subheading']))
                            <p class="text-lg sm:text-xl text-gray-200 mb-8 drop-shadow font-medium max-w-lg">
                                {{ $item['subheading'] }}
                            </p>
                        @endif

                        @if($item['show_buttons'])
                            <div class="flex flex-wrap gap-3">
                                <a href="#donate" class="bg-brand-red hover:bg-red-700 text-white px-8 py-3 rounded text-sm font-bold uppercase tracking-wider shadow-lg transition transform hover:-translate-y-0.5">
                                    Donate Now
                                </a>
                                <a href="#projects" class="bg-black/30 hover:bg-black/50 backdrop-blur-sm border border-white/40 text-white px-8 py-3 rounded text-sm font-bold uppercase tracking-wider transition">
                                    View Projects
                                </a>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @endforeach

        <!-- Slide Indicator Dots -->
        @if(count($finalSlides) > 1)
            <div class="absolute bottom-8 left-0 right-0 z-50 flex justify-center space-x-3">
                @foreach($finalSlides as $index => $item)
                    <button type="button" 
                            onclick="goToSlide({{ $index }})"
                            class="hero-dot h-3 rounded-full transition-all duration-500 shadow-md cursor-pointer {{ $index === 0 ? 'bg-brand-red w-8' : 'bg-white/50 w-3 hover:bg-white' }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Bulletproof Vanilla JS Slider Logic -->
<script>
    let currentSlideIndex = 0;
    let heroSliderInterval;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const contents = document.querySelectorAll('.slide-content');

    function showHeroSlide(index) {
        if (slides.length === 0) return;

        // Reset all slides
        slides.forEach((slide, i) => {
            slide.style.opacity = '0';
            slide.style.zIndex = '0';
            
            // Reset text animations
            if(contents[i]) {
                contents[i].classList.remove('translate-y-0', 'opacity-100', 'delay-300');
                contents[i].classList.add('translate-y-8', 'opacity-0');
            }
            
            // Reset dots
            if(dots[i]) {
                dots[i].className = 'hero-dot h-3 w-3 bg-white/50 hover:bg-white rounded-full transition-all duration-500 shadow-md cursor-pointer';
            }
        });

        // Activate target slide
        slides[index].style.opacity = '1';
        slides[index].style.zIndex = '10';
        
        // Animate target text
        if(contents[index]) {
            setTimeout(() => {
                contents[index].classList.remove('translate-y-8', 'opacity-0');
                contents[index].classList.add('translate-y-0', 'opacity-100');
            }, 100);
        }

        // Activate target dot
        if(dots[index]) {
            dots[index].className = 'hero-dot h-3 w-8 bg-brand-red rounded-full transition-all duration-500 shadow-md cursor-pointer';
        }

        currentSlideIndex = index;
    }

    function goToSlide(index) {
        clearInterval(heroSliderInterval); // Pause auto-play when clicked
        showHeroSlide(index);
        startHeroSlider(); // Restart auto-play
    }

    function startHeroSlider() {
        if (slides.length > 1) {
            heroSliderInterval = setInterval(() => {
                let nextSlide = (currentSlideIndex + 1) % slides.length;
                showHeroSlide(nextSlide);
            }, 6000); // 6 seconds per slide
        }
    }

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', () => {
        if (slides.length > 0) {
            startHeroSlider();
        }
    });
</script>

    <!-- 2. WHO WE ARE -->
<section class="pt-12 pb-0 bg-orange-50 relative overflow-hidden border-b border-gray-100">
    {{-- Subtle pattern overlay --}}
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z\' fill=\'%23000000\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-8 items-end">
            
            {{-- Text Content --}}
            <div class="py-12 lg:py-20"> 
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-1 bg-brand-red"></div>
                    <h2 class="text-brand-red font-bold tracking-widest uppercase text-sm">Mission & Vision</h2>
                </div>
                <h3 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                    Rooted in <span class="text-brand-green">Africa</span>, Driven by Compassion.
                </h3>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed max-w-lg">
                    Karabati Care Missions is dedicated to transforming lives through direct, culturally resonant intervention. Our vision is a community where every vulnerable individual has access to quality homecare, clean resources, and unwavering support.
                </p>
                <a href="/about" class="inline-flex items-center text-brand-blue font-bold text-lg hover:text-blue-800 transition group">
                    Discover Our Cause 
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            {{-- Grounded Image Container - Now visible everywhere --}}
            <div class="relative flex justify-center lg:justify-end items-end h-[350px] sm:h-[450px] lg:h-full">
                <img src="{{ asset('images/kids-hanging.png') }}" 
                     alt="Karabati Children" 
                     class="relative z-20 w-auto h-full max-h-[110%] lg:max-h-[115%] object-contain pointer-events-none mb-[-41px]">
                
                {{-- Glow effect centered on mobile, right-aligned on desktop --}}
                <div class="absolute bottom-0 right-1/2 translate-x-1/2 lg:right-0 lg:translate-x-0 w-64 h-64 bg-brand-green/5 rounded-full blur-3xl -z-10"></div>
            </div>
        </div>
    </div>
    
    {{-- Decorative Bottom Border (The "Floor") --}}
    <div class="h-2 w-full bg-gradient-to-r from-brand-green via-brand-red to-brand-blue absolute bottom-0 z-30"></div>
</section>

    <!-- 3. IMPACT SECTION -->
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
    // Define the exact filenames in your public/images folder
    $donationImages = [
        asset('images/donation-01.jpg'),
        asset('images/donation-02.jpg'),
        asset('images/donation-03.jpg'),
    ];
    
    $exchangeRate = $exchangeRate ?? 135; 
@endphp

<section id="donate" class="py-20 bg-gray-100 relative overflow-hidden">
    {{-- Background Pattern --}}
    <div class="absolute inset-0 z-0 opacity-40 pointer-events-none flex justify-center items-center overflow-hidden">
        <svg class="w-full h-full text-white" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <defs><pattern id="african-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z" fill-rule="evenodd"/></pattern></defs>
            <rect x="0" y="0" width="100%" height="100%" fill="url(#african-pattern)" />
        </svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-white rounded-xl shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-gray-300">
            
            {{-- Left Side: Image Slider (Using Blade for direct rendering) --}}
            <div class="w-full lg:w-1/2 relative min-h-[450px] lg:min-h-full bg-gray-900 overflow-hidden" id="donation-slider-container">
                @foreach($donationImages as $index => $image)
                    <img src="{{ $image }}" 
                         alt="Donation Slide" 
                         class="donation-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out"
                         style="opacity: {{ $index === 0 ? '1' : '0' }}; z-index: {{ $index === 0 ? '10' : '5' }};">
                @endforeach
                
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent flex flex-col justify-end p-10 z-20">
                    <h3 class="text-3xl font-bold text-white mb-2 tracking-tight">Your Support Changes Everything.</h3>
                    <p class="text-gray-300 text-lg">Help us bring direct relief to those who need it today.</p>
                    
                    <div class="flex space-x-2 mt-6">
                        @foreach($donationImages as $index => $image)
                            <button onclick="setDonationSlide({{ $index }})" 
                                    class="donation-dot h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-brand-green w-6' : 'bg-white/50 w-2' }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right Side: Interactive Calculator & Payment Logos --}}
            <div class="w-full lg:w-1/2 p-8 sm:p-12 relative bg-white" 
                 x-data="{ 
                    type: 'One Time',
                    method: 'mpesa',
                    rate: {{ $exchangeRate }},
                    kesInput: 5000,
                    usdInput: 0,
                    init() { this.calculateUSD(); },
                    calculateUSD() { this.usdInput = (this.kesInput / this.rate).toFixed(2); },
                    calculateKES() { this.kesInput = Math.round(this.usdInput * this.rate); },
                    setPreset(amount) { this.kesInput = amount; this.calculateUSD(); }
                 }">
                 
                <div class="flex justify-between items-end mb-6 border-b pb-4">
                    <h3 class="text-2xl font-bold text-gray-900">Make a Contribution</h3>
                    <span class="text-xs font-semibold text-gray-500 bg-gray-100 border px-2 py-1 rounded">
                        1 USD = <span x-text="rate"></span> KES
                    </span>
                </div>
                
                {{-- Toggle One Time / Monthly --}}
                <div class="flex space-x-2 mb-6 bg-gray-100 p-1 rounded-sm">
                    <button type="button" @click="type = 'One Time'" 
                            :class="type === 'One Time' ? 'bg-white shadow text-brand-blue font-bold' : 'text-gray-500'" 
                            class="flex-1 py-2 rounded-sm text-xs font-bold uppercase tracking-widest transition-all">One Time</button>
                    <button type="button" @click="type = 'Monthly'" 
                            :class="type === 'Monthly' ? 'bg-white shadow text-brand-blue font-bold' : 'text-gray-500'" 
                            class="flex-1 py-2 rounded-sm text-xs font-bold uppercase tracking-widest transition-all">Monthly</button>
                </div>

                {{-- Presets --}}
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <button type="button" @click="setPreset(1000)" :class="kesInput == 1000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-200'" class="border rounded py-3 font-bold transition">1K</button>
                    <button type="button" @click="setPreset(5000)" :class="kesInput == 5000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-200'" class="border rounded py-3 font-bold transition">5K</button>
                    <button type="button" @click="setPreset(10000)" :class="kesInput == 10000 ? 'border-brand-blue bg-blue-50 text-brand-blue' : 'border-gray-200'" class="border rounded py-3 font-bold transition">10K</button>
                </div>

                {{-- Currency Inputs --}}
                <div class="flex flex-col sm:flex-row items-center gap-4 mb-8">
                    <div class="relative flex-1 w-full">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-xs">KES</span>
                        <input type="number" x-model="kesInput" @input="calculateUSD" class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded focus:border-brand-blue focus:ring-1 focus:ring-brand-blue font-bold text-gray-800">
                    </div>
                    <div class="relative flex-1 w-full">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-xs">$</span>
                        <input type="number" step="0.01" x-model="usdInput" @input="calculateKES" class="w-full pl-8 pr-4 py-3 border border-gray-200 rounded focus:border-brand-blue focus:ring-1 focus:ring-brand-blue font-bold text-gray-800">
                    </div>
                </div>

                {{-- Payment Methods with Logos --}}
                <div class="space-y-3 mb-8">
                    <label class="flex items-center p-3 border rounded cursor-pointer transition hover:bg-gray-50" :class="method === 'mpesa' ? 'border-brand-green bg-green-50/50' : 'border-gray-200'">
                        <input type="radio" x-model="method" value="mpesa" class="hidden">
                        <div class="w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center" :class="method === 'mpesa' ? 'border-brand-green' : 'border-gray-300'">
                            <div class="w-2 h-2 rounded-full bg-brand-green" x-show="method === 'mpesa'"></div>
                        </div>
                        <span class="font-bold text-gray-700 text-sm">M-Pesa Express</span>
                        <div class="ml-auto font-black text-brand-green italic tracking-tighter">M-PESA</div>
                    </label>
                    
                    <label class="flex items-center p-3 border rounded cursor-pointer transition hover:bg-gray-50" :class="method === 'stripe' ? 'border-brand-blue bg-blue-50/50' : 'border-gray-200'">
                        <input type="radio" x-model="method" value="stripe" class="hidden">
                        <div class="w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center" :class="method === 'stripe' ? 'border-brand-blue' : 'border-gray-300'">
                            <div class="w-2 h-2 rounded-full bg-brand-blue" x-show="method === 'stripe'"></div>
                        </div>
                        <span class="font-bold text-gray-700 text-sm">Credit Card (Stripe)</span>
                        <div class="ml-auto font-bold text-gray-400 text-xs">VISA / MC</div>
                    </label>

                    <label class="flex items-center p-3 border rounded cursor-pointer transition hover:bg-gray-50" :class="method === 'paypal' ? 'border-blue-600 bg-blue-50/50' : 'border-gray-200'">
                        <input type="radio" x-model="method" value="paypal" class="hidden">
                        <div class="w-4 h-4 rounded-full border-2 mr-3 flex items-center justify-center" :class="method === 'paypal' ? 'border-blue-600' : 'border-gray-300'">
                            <div class="w-2 h-2 rounded-full bg-blue-600" x-show="method === 'paypal'"></div>
                        </div>
                        <span class="font-bold text-gray-700 text-sm">PayPal</span>
                        <div class="ml-auto font-bold text-blue-700 italic">PayPal</div>
                    </label>
                </div>

                <button class="w-full bg-brand-red hover:bg-red-700 text-white font-bold py-4 rounded shadow-lg transition transform hover:-translate-y-0.5 uppercase tracking-widest flex justify-center items-center">
                    Donate 
                    <span x-show="method === 'mpesa'" class="ml-1" x-text="'KES ' + Number(kesInput || 0).toLocaleString()"></span>
                    <span x-show="method !== 'mpesa'" class="ml-1" x-text="'$' + Number(usdInput || 0).toLocaleString(undefined, {minimumFractionDigits: 2})"></span>
                </button>
                <p class="text-center text-[10px] text-gray-400 mt-4 uppercase tracking-[0.2em]">Secure SSL Encrypted Payment</p>
            </div>
        </div>
    </div>
</section>

<script>
    let dSlideIdx = 0;
    const dSlides = document.querySelectorAll('.donation-slide');
    const dDots = document.querySelectorAll('.donation-dot');

    function setDonationSlide(index) {
        dSlides.forEach((s, i) => {
            s.style.opacity = i === index ? '1' : '0';
            s.style.zIndex = i === index ? '10' : '5';
            dDots[i].className = i === index ? 'donation-dot h-2 w-6 bg-brand-green rounded-full transition-all' : 'donation-dot h-2 w-2 bg-white/50 rounded-full transition-all';
        });
        dSlideIdx = index;
    }

    setInterval(() => {
        let next = (dSlideIdx + 1) % dSlides.length;
        setDonationSlide(next);
    }, 5000);
</script>
    @php
        if (!isset($projects) || $projects->isEmpty()) {
            $projects = \App\Models\Project::where('is_active', true)->latest()->take(3)->get();
        }
    @endphp

    <!-- 5. ACTIVE PROJECTS SECTION -->
    <section id="projects" class="py-24 relative bg-slate-50 border-t border-gray-200 overflow-hidden">
        
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#00bcf2 1px, transparent 1px); background-size: 32px 32px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16 max-w-2xl mx-auto">
                <div class="flex items-center justify-center space-x-4 mb-3">
                    <span class="w-12 h-1 bg-brand-green rounded-full"></span>
                    <h2 class="text-brand-green font-black tracking-widest uppercase text-sm">Our Work</h2>
                    <span class="w-12 h-1 bg-brand-green rounded-full"></span>
                </div>
                <h3 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">Projects & Real Stories</h3>
                <p class="text-lg text-gray-600">See exactly where your contributions go. Every project below is actively managed and updated by our field teams.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach($projects as $project)
                    <div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                        
                        <div class="relative h-64 overflow-hidden">
                            <div class="absolute inset-0 bg-brand-blue/10 group-hover:bg-transparent transition duration-500 z-10"></div>
                            
                            @php 
                                $imagePath = str_starts_with($project->image, 'http') 
                                    ? $project->image 
                                    : asset('storage/' . $project->image);
                            @endphp

                            <img src="{{ $imagePath }}" 
                                 alt="{{ $project->title }}" 
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700 ease-in-out">
                            
                            <div class="absolute top-4 left-4 z-20">
                                <span class="bg-white/90 backdrop-blur-sm text-brand-green text-xs font-black px-4 py-1.5 rounded-full uppercase tracking-widest shadow-sm border border-white/50 flex items-center">
                                    <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse mr-2"></span> Active
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-8 flex-1 flex flex-col relative bg-white">
                            <h4 class="text-2xl font-bold text-gray-900 mb-3 group-hover:text-brand-blue transition-colors duration-300">
                                {{ $project->title }}
                            </h4>
                            <p class="text-gray-600 mb-8 flex-1 leading-relaxed">
                                {{ $project->excerpt }}
                            </p>
                            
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
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <div class="w-full lg:w-1/2 relative group">
                <div class="absolute -top-6 -left-6 w-32 h-32 bg-brand-green/10 rounded-sm transform rotate-12 transition-transform group-hover:rotate-45 duration-700"></div>
                
                <div class="relative z-10 border-[12px] border-white shadow-2xl rounded-sm overflow-hidden">
                    {{-- Updated image path below --}}
                    <img src="{{ asset('images/volunteer-banner.jpg') }}" 
                         alt="Join Karabati Volunteers" 
                         class="w-full h-[450px] object-cover filter grayscale hover:grayscale-0 transition duration-700">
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

    <!-- 7. NEWS & SUCCESS STORIES -->
    <section class="py-24 bg-white border-t border-gray-100 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            
            {{-- LEFT COLUMN: MISSION UPDATES --}}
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

                    @forelse($news as $article)
                        <div class="relative sm:pl-10 group">
                            <div class="absolute left-[-4px] top-1.5 w-2 h-2 rounded-full bg-gray-200 group-hover:bg-brand-red transition-colors hidden sm:block"></div>
                            
                            <div class="flex flex-col gap-1">
                                <time class="text-xs font-black text-brand-red uppercase tracking-widest">
                                    {{ $article->published_at ? $article->published_at->format('M d, Y') : $article->created_at->format('M d, Y') }}
                                </time>
                                <h4 class="text-xl font-bold text-gray-900 group-hover:text-brand-blue transition-colors leading-snug">
                                    <a href="/news/{{ $article->slug }}">{{ $article->title }}</a>
                                </h4>
                                <p class="text-gray-500 text-sm leading-relaxed mt-2 max-w-2xl">
                                    {{ $article->excerpt }}
                                </p>
                                <div class="mt-4">
                                    <a href="/news/{{ $article->slug }}" class="text-xs font-bold text-gray-400 group-hover:text-brand-blue uppercase tracking-widest flex items-center gap-2">
                                        Read More <span class="w-4 h-px bg-gray-200 group-hover:bg-brand-blue transition-all"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 italic sm:pl-10">No recent updates available.</p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT COLUMN: SUCCESS STORIES --}}
            <div class="lg:col-span-5">
                <div class="sticky top-32">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-[0.3em] mb-8 text-center lg:text-left">Success Stories</h3>
                    
                    @if($featuredStory)
                        <div class="relative bg-white border border-gray-100 shadow-2xl p-1 rounded-sm">
                            <div class="absolute -top-3 -right-3 w-20 h-20 bg-brand-green/5 rounded-full -z-10"></div>
                            
                            <div class="bg-slate-50 p-8 sm:p-10 border border-white relative overflow-hidden">
                                <span class="absolute top-[-20px] left-[-10px] text-gray-200 text-[120px] font-serif leading-none opacity-40 select-none">“</span>

                                <p class="text-xl font-medium text-gray-700 italic leading-relaxed mb-10 relative z-10">
                                    "{{ $featuredStory->quote }}"
                                </p>
                                
                                <div class="flex items-center justify-between border-t border-gray-200 pt-8">
                                    <div class="flex items-center">
                                        <div class="w-14 h-14 rounded-full border-2 border-brand-green p-1">
                                            @if($featuredStory->image)
                                                <img src="{{ asset('storage/' . $featuredStory->image) }}" alt="{{ $featuredStory->name }}" class="w-full h-full rounded-full object-cover">
                                            @else
                                                <div class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center text-gray-400 font-bold uppercase text-xs">{{ substr($featuredStory->name, 0, 2) }}</div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <p class="font-black text-gray-900 text-sm uppercase">{{ $featuredStory->name }}</p>
                                            <p class="text-brand-blue text-xs font-bold">{{ $featuredStory->role }}</p>
                                        </div>
                                    </div>
                                    <div class="hidden sm:flex items-center text-[10px] font-bold text-gray-400 uppercase tracking-tighter">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ $featuredStory->location }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-8 border border-dashed border-gray-200 rounded text-center text-gray-400 italic">
                            Upload a success story in the admin panel.
                        </div>
                    @endif
                    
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