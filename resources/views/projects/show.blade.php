<x-public-layout>
    <article class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Project Header --}}
            <header class="mb-10">
                <div class="flex items-center space-x-3 mb-4">
                    <span class="w-8 h-1 bg-brand-green rounded-full"></span>
                    <span class="text-brand-green font-black uppercase tracking-widest text-xs">
                        Full Project Details
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight">
                    {{ $project->title }}
                </h1>
            </header>

            {{-- Featured Image --}}
            @if($project->image)
                <div class="rounded-2xl overflow-hidden shadow-2xl mb-12 border border-gray-100">
                    @php 
                        $imagePath = str_starts_with($project->image, 'http') 
                            ? $project->image 
                            : asset('storage/' . $project->image);
                    @endphp
                    <img src="{{ $imagePath }}" alt="{{ $project->title }}" class="w-full h-auto max-h-[600px] object-cover">
                </div>
            @endif

            {{-- MAIN CONTENT: This now pulls the full information from the admin --}}
            <div class="prose prose-lg prose-slate max-w-none text-gray-700 leading-relaxed">
                {{-- 
                   We check for 'content' first, then 'description'. 
                   {!! !!} is used to render HTML/formatting from the Admin Rich Editor. 
                --}}
                {!! $project->content ?? $project->description ?? $project->excerpt !!}
            </div>

            {{-- Support Call to Action --}}
            <div class="mt-16 p-8 bg-slate-50 rounded-3xl border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Support this initiative</h3>
                    <p class="text-gray-600">Your contribution directly impacts the field operations for this project.</p>
                </div>
                <a href="/donate" class="shrink-0 bg-brand-blue hover:bg-gray-900 text-white px-8 py-4 rounded-full font-bold uppercase tracking-widest transition-all shadow-lg transform hover:-translate-y-1">
                    Donate Now
                </a>
            </div>

            {{-- Navigation Footer --}}
            <div class="mt-12 pt-8 border-t border-gray-100 flex justify-between items-center">
                <a href="/projects" class="group inline-flex items-center text-sm font-bold text-gray-400 hover:text-brand-blue transition-colors uppercase tracking-widest">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Projects
                </a>
            </div>
        </div>
    </article>
</x-public-layout>