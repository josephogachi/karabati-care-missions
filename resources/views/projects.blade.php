<x-public-layout>
    {{-- Project Hero --}}
    <section class="py-16 bg-gray-900 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <h2 class="text-brand-green font-bold uppercase tracking-[0.3em] text-xs mb-4">Our Footprint</h2>
            <h1 class="text-4xl md:text-6xl font-black mb-6">Current <span class="text-brand-red">&</span> Past Missions</h1>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                From water boreholes in the north to education centers in the city, every project is a step toward a self-reliant Kenya.
            </p>
        </div>
    </section>

    {{-- Projects Grid --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            
            @if($projects->isEmpty())
                <div class="text-center py-20">
                    <p class="text-gray-500 italic">No projects found. Check back soon!</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach($projects as $project)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col">
                            
                            {{-- Image Container --}}
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('storage/' . $project->image) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                
                                {{-- Status Badge (Assuming you have a status column) --}}
                                <div class="absolute top-4 left-4">
                                    <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest text-brand-blue shadow-sm">
                                        {{ $project->status ?? 'Active Mission' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="p-8 flex-1 flex flex-col">
                                <h3 class="text-2xl font-black text-gray-900 mb-3 leading-tight group-hover:text-brand-red transition-colors">
                                    {{ $project->title }}
                                </h3>
                                
                                <p class="text-gray-500 text-sm leading-relaxed mb-6 flex-1">
                                    {{ Str::limit($project->description, 120) }}
                                </p>

                                {{-- Progress / Meta --}}
                                <div class="pt-6 border-t border-gray-100 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-brand-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">{{ $project->location ?? 'Kenya' }}</span>
                                    </div>
                                    
                                    <a href="#" class="text-brand-blue font-black text-xs uppercase tracking-widest hover:underline">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </section>

    {{-- CTA: Call to Action --}}
    <section class="py-20 bg-brand-green relative overflow-hidden">
    {{-- Subtle background texture for a premium feel --}}
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg width="100%" height="100%"><rect width="100%" height="100%" fill="url(#mudcloth)"/></svg>
    </div>

    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 text-white">
        {{-- Small Badge-style Label --}}
        <span class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-6">
            Join the Mission
        </span>

        {{-- Balanced Heading (No italics, cleaner weight) --}}
        <h3 class="text-4xl md:text-5xl font-black mb-6 leading-tight tracking-tight uppercase">
            Partner with us to <span class="text-white/80">expand our impact</span>
        </h3>
        
        {{-- Trust-focused Paragraph --}}
        <p class="text-green-50 text-lg mb-10 max-w-2xl mx-auto leading-relaxed">
            Your support fuels our on-the-ground execution. We ensure that 
            <span class="font-bold border-b border-white/30">100% of your donation</span> 
            is directed specifically toward project materials and community resources.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
            {{-- Primary Action --}}
            <a href="/#donate" class="bg-white text-brand-green px-12 py-4 font-black uppercase tracking-widest text-xs hover:bg-gray-100 transition shadow-2xl flex items-center gap-3 group">
                Donate to a Mission
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
            
            {{-- Trust Indicator --}}
            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-green-100">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                Verified Direct Impact
            </div>
        </div>
    </div>
</section>
</x-public-layout>