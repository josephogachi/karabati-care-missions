<x-public-layout>
    <article class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Article Header --}}
            <header class="mb-10">
                <time class="text-brand-red font-black uppercase tracking-widest text-xs">
                    {{ $news->published_at ? $news->published_at->format('M d, Y') : $news->created_at->format('M d, Y') }}
                </time>
                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-4 leading-tight">
                    {{ $news->title }}
                </h1>
            </header>

            {{-- Featured Image --}}
            @if($news->image)
                <div class="rounded-xl overflow-hidden shadow-2xl mb-12">
                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-auto object-cover">
                </div>
            @endif

            {{-- Main Content (Rendered from Rich Editor) --}}
            <div class="prose prose-lg prose-slate max-w-none">
                {!! $news->content !!}
            </div>

            {{-- Back Button --}}
            <div class="mt-16 pt-8 border-t border-gray-100">
                <a href="/" class="group inline-flex items-center text-sm font-bold text-gray-400 hover:text-brand-blue transition-colors uppercase tracking-widest">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to News
                </a>
            </div>
        </div>
    </article>
</x-public-layout>