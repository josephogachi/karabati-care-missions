<x-public-layout>
    {{-- Toned-Down Professional Hero --}}
<section class="relative py-16 bg-white overflow-hidden border-b border-gray-100">
    {{-- Ultra-Subtle Dotted Grid instead of busy patterns --}}
    <div class="absolute inset-0 z-0 opacity-[0.15]" style="background-image: radial-gradient(#d1d5db 1px, transparent 1px); background-size: 30px 30px;"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-7">
                <div class="flex items-center gap-3 mb-6">
                    <span class="h-px w-8 bg-brand-red"></span>
                    <span class="text-brand-blue font-bold uppercase tracking-[0.2em] text-[11px]">
                        Our Story & Mission
                    </span>
                </div>
                
                <h1 class="text-5xl md:text-6xl font-black text-gray-900 mb-6 leading-[1.1] tracking-tight">
                    Driven by <span class="text-brand-red">Compassion</span>.<br> 
                    Rooted in <span class="text-brand-green">Community</span>.
                </h1>
                
                <p class="text-lg text-gray-500 max-w-xl leading-relaxed">
                    Karabati Care Missions is a direct-impact initiative. We bridge the gap between resources and those who need them most in Kenya's underserved regions.
                </p>
            </div>

            {{-- Simplified Image Section --}}
            <div class="hidden lg:block lg:col-span-5">
                <div class="relative">
                    {{-- Clean Solid Color Accents instead of blurry blobs --}}
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-brand-green/10 rounded-full"></div>
                    <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-brand-red/10 rounded-full"></div>
                    
                    <div class="relative rounded-2xl overflow-hidden shadow-xl border-4 border-white">
                         <img src="{{ asset('images/about-hero.jpg') }}" 
                              alt="Karabati Hero" 
                              class="w-full h-72 object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
    {{-- Mission & Vision: The "Split" Design --}}
    <section class="grid grid-cols-1 md:grid-cols-2">
    {{-- Mission --}}
    <div class="bg-brand-blue py-16 px-8 md:px-16 text-white relative overflow-hidden">
        {{-- Reduced the giant number size and opacity --}}
        <span class="absolute top-6 right-8 text-white opacity-5 text-7xl font-bold">01</span>
        
        <h3 class="text-2xl font-bold uppercase mb-6 flex items-center gap-3">
            <span class="w-8 h-1 bg-brand-green"></span> 
            Our Mission
        </h3>
        
        <p class="text-lg leading-relaxed font-normal text-blue-50/90">
            To provide <span class="font-bold text-white">immediate, transparent, and life-saving relief</span> to underserved communities by tackling the root causes of poverty through water, food, and education.
        </p>
    </div>

    {{-- Vision --}}
    <div class="bg-brand-red py-16 px-8 md:px-16 text-white relative overflow-hidden">
        {{-- Reduced the giant number size and opacity --}}
        <span class="absolute top-6 right-8 text-white opacity-5 text-7xl font-bold">02</span>
        
        <h3 class="text-2xl font-bold uppercase mb-6 flex items-center gap-3">
            <span class="w-8 h-1 bg-white"></span> 
            Our Vision
        </h3>
        
        <p class="text-lg leading-relaxed font-normal text-red-50/90">
            A Kenya where every individual has access to <span class="font-bold text-white">basic human needs</span> and the opportunity to build a sustainable future for their family.
        </p>
    </div>
</section>

    {{-- How It Started: Offset Content --}}
    <section class="py-24 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="w-full lg:w-1/2 relative">
                    <div class="relative z-10 border-[12px] border-white shadow-2xl">
                        <img src="{{ asset('images/about-story.jpg') }}" alt="Our Story" class="w-full h-[500px] object-cover">
                    </div>
                    {{-- Large African Pattern behind image --}}
                    <div class="absolute -top-10 -left-10 w-full h-full bg-brand-green/20 -z-10 transform -rotate-3"></div>
                </div>
                
                <div class="w-full lg:w-1/2">
                    <h3 class="text-brand-red font-black uppercase tracking-widest text-sm mb-4">The Genesis</h3>
                    <h4 class="text-4xl font-black text-gray-900 mb-8 leading-tight">It started with a single <span class="text-brand-blue">village</span>.</h4>
                    <div class="prose prose-lg text-gray-600 font-medium leading-relaxed">
                        <p>
                            It started with a single vision in Keroka, Kisii County: to change the trajectory of vulnerable lives. Rev. Enoch Anyona founded Karabati Care Missions on a singular principle—the act of Karabati (restoration).
                        </p>
                        <p>
                            We believe in fixing what is broken in our society, starting with the most precious among us. From our humble roots in Kisii, our mission has expanded its borders, welcoming children from every corner of the country into our family. We are no longer just a local initiative; we are a sanctuary of restoration for Kenya’s next generation.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Values: The "Bold Grid" --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h3 class="text-5xl font-black text-gray-900 uppercase">Our Core <span class="text-brand-green">Values</span></h3>
                <p class="text-gray-400 font-bold uppercase tracking-widest mt-4">The DNA of Karabati Missions</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 border-4 border-gray-900">
                <div class="p-12 border-b-4 md:border-b-0 md:border-r-4 border-gray-900 hover:bg-brand-red hover:text-white transition-all group">
                    <h5 class="text-2xl font-black uppercase mb-4">Integrity</h5>
                    <p class="text-gray-500 group-hover:text-red-50 transition-colors">Every shilling accounted for. Every project documented. We believe transparency is the foundation of trust.</p>
                </div>
                <div class="p-12 border-b-4 md:border-b-0 md:border-r-4 border-gray-900 hover:bg-brand-blue hover:text-white transition-all group">
                    <h5 class="text-2xl font-black uppercase mb-4">Dignity</h5>
                    <p class="text-gray-500 group-hover:text-blue-50 transition-colors">We serve with respect. Our goal is to empower people to stand on their own feet, not to create dependency.</p>
                </div>
                <div class="p-12 hover:bg-brand-green hover:text-white transition-all group">
                    <h5 class="text-2xl font-black uppercase mb-4">Speed</h5>
                    <p class="text-gray-500 group-hover:text-green-50 transition-colors">In a crisis, time is life. We cut through red tape to deliver help exactly when and where it is needed.</p>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>