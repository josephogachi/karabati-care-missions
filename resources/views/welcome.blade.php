<x-public-layout>
@php
    $rawSlides = $site_settings['hero_slides'] ?? '[]';
    $slidesArray = is_string($rawSlides) ? json_decode($rawSlides, true) : $rawSlides;
    if (is_string($slidesArray)) { 
        $slidesArray = json_decode($slidesArray, true); 
    }
    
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

<section id="hero-slider-section" class="relative w-full bg-black border-b-4 border-brand-red overflow-hidden" style="padding-top: 56.25%;">
    
    <div class="absolute inset-0 w-full h-full">
        @foreach($finalSlides as $index => $item)
            <div class="hero-slide absolute inset-0 flex items-center justify-center w-full h-full transition-opacity duration-1000 ease-in-out"
                 style="opacity: {{ $index === 0 ? '1' : '0' }}; z-index: {{ $index === 0 ? '20' : '10' }};">
                 
                <div class="absolute inset-0 z-0 bg-black">
                    @if($item['type'] === 'video' && !empty($item['bg']))
                        <video autoplay loop muted playsinline class="w-full h-full object-contain">
                            <source src="{{ $item['bg'] }}" type="video/mp4">
                        </video>
                    @elseif(!empty($item['bg']))
                        <img src="{{ $item['bg'] }}" alt="Hero Graphic" class="w-full h-full object-contain">
                    @endif
                </div>

                <div class="absolute inset-0 z-10 bg-black/40 pointer-events-none"></div>

                <div class="relative z-30 h-full w-full flex items-center justify-center px-4 sm:px-10">
                    <div class="max-w-4xl text-center slide-content transition-all duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
                        
                        @if(!empty($item['heading']))
                            <h1 class="text-white font-extrabold uppercase tracking-tight leading-none
                                       text-lg sm:text-3xl md:text-5xl lg:text-6xl drop-shadow-2xl">
                                {{ $item['heading'] }}
                            </h1>
                        @endif

                        @if(!empty($item['subheading']))
                            <p class="mt-2 md:mt-4 text-gray-100 font-medium drop-shadow-lg
                                      text-[10px] sm:text-base md:text-xl max-w-2xl mx-auto line-clamp-2 md:line-clamp-none">
                                {{ $item['subheading'] }}
                            </p>
                        @endif

                        @if($item['show_buttons'])
                            <div class="mt-3 md:mt-8 flex justify-center gap-2 md:gap-4">
                               <a href="{{ url('/#donate') }}" 
           class="bg-brand-red hover:bg-red-700 text-white font-bold py-2 px-5 md:py-4 md:px-10 rounded shadow-2xl text-[10px] md:text-base uppercase tracking-widest transition transform hover:-translate-y-1">
            Donate Now
        </a>
                                <a href="{{ url('/projects') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white border border-white font-bold py-1.5 px-4 md:py-3 md:px-8 rounded text-[10px] md:text-sm uppercase tracking-wider">
                                    Projects
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach

        @if(count($finalSlides) > 1)
            <div class="absolute bottom-2 md:bottom-6 left-0 right-0 z-40 flex justify-center space-x-2">
                @foreach($finalSlides as $index => $item)
                    <button type="button" 
                            onclick="goToSlide({{ $index }})"
                            class="hero-dot h-1 md:h-2 rounded-full transition-all duration-500 {{ $index === 0 ? 'bg-brand-red w-4 md:w-8' : 'bg-white/50 w-2 md:w-4' }}"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<script>
    let currentSlide = 0;
    let slideTimer;
    const allSlides = document.querySelectorAll('.hero-slide');
    const allDots = document.querySelectorAll('.hero-dot');
    const allText = document.querySelectorAll('.slide-content');

    function switchSlide(index) {
        if (!allSlides.length) return;
        
        allSlides.forEach((s, i) => {
            s.style.opacity = '0';
            s.style.zIndex = '10';
            if(allDots[i]) allDots[i].className = 'hero-dot h-1 md:h-2 w-2 md:w-4 bg-white/50 rounded-full transition-all duration-500';
            if(allText[i]) allText[i].style.opacity = '0';
        });

        allSlides[index].style.opacity = '1';
        allSlides[index].style.zIndex = '20';
        if(allDots[index]) allDots[index].className = 'hero-dot h-1 md:h-2 w-4 md:w-8 bg-brand-red rounded-full transition-all duration-500';
        if(allText[index]) allText[index].style.opacity = '1';
        
        currentSlide = index;
    }

    function goToSlide(index) {
        clearInterval(slideTimer);
        switchSlide(index);
        startAutoplay();
    }

    function startAutoplay() {
        if (allSlides.length > 1) {
            slideTimer = setInterval(() => {
                switchSlide((currentSlide + 1) % allSlides.length);
            }, 5000);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if(allSlides.length > 0) startAutoplay();
    });
</script>

   <section class="pt-12 pb-0 bg-orange-50 relative overflow-hidden border-b border-gray-100">
    {{-- Subtle pattern overlay --}}
    <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20h2V0h2v20h2V0h2v20h2V0h2v20h2V0h2v20h2v2H20v-1.5zM0 20h2v20H0V20zm4 0h2v20H4V20zm4 0h2v20H8V20zm4 0h2v20h-2V20zm4 0h2v20h-2V20zm4 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2zm0 4h20v2H20v-2z\' fill=\'%23000000\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 lg:gap-8 items-end">
            
            {{-- Text Content --}}
            <div class="py-12 lg:py-20"> 
                <div class="flex items-center space-x-2 mb-4">
                    <div class="w-8 h-1 bg-brand-red"></div>
                    <h2 class="text-brand-red font-bold tracking-widest uppercase text-sm">Who We Are</h2>
                </div>
                <h3 class="text-4xl sm:text-5xl font-extrabold text-gray-900 mb-6 leading-tight">
                    Born out of tears, ashes, and <span class="text-brand-blue">faith.</span>
                </h3>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed max-w-lg space-y-4">
                    <span class="block mb-4">Karabati Mission Care Africa was founded in the wake of crisis to rescue orphans, protect widows, and restore broken families who had nowhere else to turn.</span>
                    <span class="block">Guided by Christ's compassion, our mission is to provide shelter, education, and spiritual empowerment. We envision a future where no one is left behind—where every vulnerable life is embraced with dignity and given the opportunity to discover their God-given potential.</span>
                </p>
                <a href="/about" class="inline-flex items-center text-brand-blue font-bold text-lg hover:text-blue-800 transition group">
                    Read Our Full Story 
                    <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            {{-- Grounded Image Container - Now visible everywhere --}}
            <div class="relative flex justify-center lg:justify-end items-end h-[350px] sm:h-[450px] lg:h-full">
                <img src="{{ asset('images/kids-hanging.png') }}" 
                     alt="Karabati Children" 
                     class="relative z-20 w-auto h-full max-h-[110%] lg:max-h-[115%] object-contain pointer-events-none mb-[-0px]">
                
                {{-- Glow effect centered on mobile, right-aligned on desktop --}}
                <div class="absolute bottom-0 right-1/2 translate-x-1/2 lg:right-0 lg:translate-x-0 w-64 h-64 bg-brand-green/5 rounded-full blur-3xl -z-10"></div>
            </div>
        </div>
    </div>
    
    {{-- Decorative Bottom Border (The "Floor") --}}
    <div class="h-2 w-full bg-gradient-to-r from-brand-green via-brand-red to-brand-blue absolute bottom-0 z-30"></div>
</section>



 <section id="our-story" class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-12">
            <div class="flex items-center space-x-4 mb-4">
                <span class="w-12 h-1 bg-brand-red"></span>
                <h2 class="text-brand-red font-bold tracking-widest uppercase text-sm">Our Story</h2>
            </div>
            <h3 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 tracking-tight leading-tight">
                Karabati Mission Care Africa was born out of tears, ashes, and faith.
            </h3>
        </div>

        <div class="prose prose-lg md:prose-xl text-gray-700 max-w-none space-y-6 leading-relaxed">
            <p>
                In 2007, Kenya was torn apart by post-election violence. Families in the tea plantations were slaughtered; homes were set ablaze, leaving parents and children consumed by fire. In one night, countless children became orphans, staring at a world that had stolen their safety and love.
            </p>
            
            <p>
                As the HIV/AIDS pandemic spread, more families collapsed under its weight. Mothers and fathers were taken, leaving behind total orphans with no one to care for them. Many of these children ran into the streets, searching for food, shelter, and hope, only to find hunger and rejection.
            </p>
            
            <p>
                The suffering did not end there. Land disputes robbed children of their inheritance, chasing them from the only homes they had ever known. With nowhere to go, they joined the growing number of street children, vulnerable to abuse, exploitation, and despair.
            </p>
            
            <p>
                And in the shadows of this brokenness, young girls faced unspeakable pain. Defiled, raped, and stripped of their innocence, they carried wounds no child should ever bear. Their cries echoed in silence, their dignity stolen, their futures shattered. Yet even in their brokenness, we saw the face of Christ calling us to act.
            </p>
            
            <p>
                It was in this darkness that Karabati Mission Care Africa was born. We could not stand by as children cried themselves to sleep on empty stomachs, as widows wept with no one to comfort them, as young girls carried scars of sexual abuse, and as families crumbled under grief. We chose to be the hands and heart of Christ offering shelter, food, education, love, and protection to those the world had forgotten.
            </p>
            
            <p>
                Every child we embrace carries a story of pain, but also a spark of hope. Every widow we support reminds us that God’s love restores broken hearts. Every girl we protect testifies that dignity can be restored, and every community we serve proves that light can shine even in the deepest night.
            </p>
            
            <blockquote class="border-l-4 border-brand-green pl-6 md:pl-10 py-6 my-12 bg-slate-50 rounded-r-2xl">
                <p class="text-2xl md:text-3xl italic text-gray-900 font-medium leading-relaxed m-0">
                    “The Lord is close to the brokenhearted and saves those who are crushed in spirit.”
                </p>
                <span class="text-sm font-bold text-brand-green uppercase tracking-widest mt-4 block">
                    (Psalm 34:18)
                </span>
            </blockquote>
            
            <p>
                This is not just our story, it is a cry for compassion. When you support Karabati Mission Care Africa, you are not giving charity; you are giving life. You are wiping tears, protecting innocence, filling empty plates, restoring dignity, and rewriting the future of children who would otherwise be lost to the streets.
            </p>
            
            <p>
                We invite you to stand with us. Let your compassion move from your heart into your hands. Together, we can turn sorrow into joy, ashes into beauty, and despair into hope.
            </p>
        </div>

        <div class="mt-14 border-t border-gray-100 pt-10">
            <a href="{{ url('/donate') }}" class="inline-flex items-center justify-center bg-gray-900 hover:bg-brand-red text-white px-12 py-5 rounded-full font-bold uppercase tracking-widest text-sm transition-colors duration-300 shadow-xl hover:shadow-2xl">
                Stand With Us Today
                <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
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