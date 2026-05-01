<x-public-layout>
    {{-- 1. Hero: The "Transparency" Promise --}}
    <section class="relative py-20 bg-white overflow-hidden border-b border-gray-100">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-brand-green/5 -skew-x-12 transform translate-x-20"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-block bg-brand-red text-white text-[10px] font-black uppercase tracking-[0.3em] px-3 py-1 mb-6">
                    Our Track Record
                </span>
                <h1 class="text-5xl md:text-7xl font-black text-gray-900 mb-6 leading-none tracking-tighter">
                    Every Shilling <br><span class="text-brand-blue italic">Accounted For.</span>
                </h1>
                <p class="text-xl text-gray-500 leading-relaxed max-w-2xl">
                    We measure our success not by the money raised, but by the lives sustained. Explore the direct results of our collective missions across Kenya.
                </p>
            </div>
        </div>
    </section>

    {{-- 2. The "Big Numbers" Grid --}}
    <section class="py-12 bg-white -mt-10">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Stat 1 --}}
                <div class="bg-brand-blue p-8 text-white rounded-2xl shadow-xl">
                    <span class="block text-5xl font-black mb-2">12k+</span>
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-200">Meals Distributed</span>
                </div>
                {{-- Stat 2 --}}
                <div class="bg-brand-green p-8 text-white rounded-2xl shadow-xl">
                    <span class="block text-5xl font-black mb-2">08</span>
                    <span class="text-xs font-bold uppercase tracking-widest text-green-100">Active Boreholes</span>
                </div>
                {{-- Stat 3 --}}
                <div class="bg-brand-red p-8 text-white rounded-2xl shadow-xl">
                    <span class="block text-5xl font-black mb-2">450</span>
                    <span class="text-xs font-bold uppercase tracking-widest text-red-100">Students Supported</span>
                </div>
                {{-- Stat 4 --}}
                <div class="bg-gray-900 p-8 text-white rounded-2xl shadow-xl">
                    <span class="block text-5xl font-black mb-2">100%</span>
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-400">Direct Impact</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Visual Impact Pillars --}}
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-20">
                <h2 class="text-4xl font-black text-gray-900 uppercase">How we <span class="text-brand-green">Allocate</span> Resources</h2>
                <div class="w-24 h-1 bg-brand-red mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Pillar 1: Water --}}
                <div class="relative group">
                    <div class="absolute -inset-2 bg-brand-blue/10 rounded-2xl scale-95 group-hover:scale-100 transition-transform"></div>
                    <div class="relative bg-white p-10 rounded-xl shadow-sm">
                        <div class="w-14 h-14 bg-blue-50 text-brand-blue rounded-full flex items-center justify-center mb-6">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4 uppercase tracking-tight">Clean Water Access</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">By installing solar-powered boreholes, we've reduced water-borne diseases by 60% in the target Marsabit regions.</p>
                        <div class="mt-6 flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="w-[85%] h-full bg-brand-blue"></div>
                            </div>
                            <span class="text-[10px] font-black text-brand-blue">85% REACH</span>
                        </div>
                    </div>
                </div>

                {{-- Pillar 2: Food --}}
                <div class="relative group">
                    <div class="absolute -inset-2 bg-brand-red/10 rounded-2xl scale-95 group-hover:scale-100 transition-transform"></div>
                    <div class="relative bg-white p-10 rounded-xl shadow-sm">
                        <div class="w-14 h-14 bg-red-50 text-brand-red rounded-full flex items-center justify-center mb-6">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4 uppercase tracking-tight">Emergency Relief</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Our "Mobile Kitchen" initiative provides 1,500 emergency meal packs weekly during severe drought months.</p>
                        <div class="mt-6 flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="w-[92%] h-full bg-brand-red"></div>
                            </div>
                            <span class="text-[10px] font-black text-brand-red">92% DELIVERY</span>
                        </div>
                    </div>
                </div>

                {{-- Pillar 3: Education --}}
                <div class="relative group">
                    <div class="absolute -inset-2 bg-brand-green/10 rounded-2xl scale-95 group-hover:scale-100 transition-transform"></div>
                    <div class="relative bg-white p-10 rounded-xl shadow-sm">
                        <div class="w-14 h-14 bg-green-50 text-brand-green rounded-full flex items-center justify-center mb-6">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4 uppercase tracking-tight">Student Bursaries</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">We provide tuition fees and school uniforms for orphans in Nairobi's informal settlements.</p>
                        <div class="mt-6 flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="w-[78%] h-full bg-brand-green"></div>
                            </div>
                            <span class="text-[10px] font-black text-brand-green">78% FUNDED</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
{{-- 4. The "Where we Work" Map Mockup --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2">
                <img src="{{ asset('images/kenya-map-impact.jpg') }}" alt="Impact Map" class="w-full h-auto opacity-80 grayscale hover:grayscale-0 transition-all duration-700 shadow-2xl rounded-2xl">
            </div>
            <div class="lg:w-1/2">
                <h3 class="text-4xl font-black text-gray-900 mb-6 uppercase tracking-tight">Our Growing <span class="text-blue-600">Footprint</span></h3>
                <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                    What began as <strong>Rev. Enoch Anyona’s</strong> vision for the vulnerable children of <strong>Keroka</strong> has evolved into a movement of restoration. From our heartbeat in Kisii County, we have expanded our reach to admit and empower young lives from across the nation.
                </p>
                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-3 h-3 bg-red-600 rounded-full shadow-[0_0_10px_rgba(220,38,38,0.5)]"></div>
                        <div>
                            <span class="block text-sm font-black text-gray-900 uppercase tracking-widest">Keroka, Kisii: The Foundation</span>
                            <p class="text-sm text-gray-500 mt-1">Our birthplace and core sanctuary for vulnerable local children.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-3 h-3 bg-amber-500 rounded-full shadow-[0_0_10px_rgba(245,158,11,0.5)]"></div>
                        <div>
                            <span class="block text-sm font-black text-gray-900 uppercase tracking-widest">Kisii County: Regional Impact</span>
                            <p class="text-sm text-gray-500 mt-1">Expanding our care to reach every sub-county within the region.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="mt-1 w-3 h-3 bg-blue-600 rounded-full shadow-[0_0_10px_rgba(37,99,235,0.5)]"></div>
                        <div>
                            <span class="block text-sm font-black text-gray-900 uppercase tracking-widest">National: A Network of Hope</span>
                            <p class="text-sm text-gray-500 mt-1">Admitting children from across Kenya into our restoration program.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- 5. Transparency CTA --}}
    <section class="py-20 bg-gray-900 text-white border-t-8 border-brand-green">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h3 class="text-3xl md:text-5xl font-black mb-8 leading-tight">WANT TO SEE THE <span class="text-brand-green">FULL REPORT?</span></h3>
            <p class="text-gray-400 mb-10 italic">We believe in radical transparency. Every project is audited and documented.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/contact" class="bg-brand-red text-white px-12 py-4 font-black uppercase tracking-widest text-xs hover:bg-red-700 transition">Request Financials</a>
                <a href="/projects" class="border border-white/20 text-white px-12 py-4 font-black uppercase tracking-widest text-xs hover:bg-white hover:text-gray-900 transition">View All Projects</a>
            </div>
        </div>
    </section>
</x-public-layout>