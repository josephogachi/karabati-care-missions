<x-public-layout>
    {{-- Artistic Header Section --}}
    <section class="relative bg-gray-900 pt-24 pb-40 overflow-hidden">
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <pattern id="contact-grid" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
                <rect width="100%" height="100%" fill="url(#contact-grid)" />
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <span class="inline-block px-4 py-1 mb-6 border border-brand-green text-brand-green text-[10px] font-black uppercase tracking-[0.4em]">
                Direct Line
            </span>
            <h1 class="text-5xl md:text-8xl font-black text-white mb-6 tracking-tighter">
                LET'S <span class="text-brand-red italic">TALK.</span>
            </h1>
            <p class="text-gray-400 max-w-xl mx-auto text-lg">
                Whether you’re in Kisii or across the globe, our mission is built on communication. Reach out and let's create impact together.
            </p>
        </div>
    </section>

    {{-- The Floating Contact Interface --}}
    <section class="relative -mt-24 pb-20 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white shadow-2xl rounded-3xl overflow-hidden flex flex-col lg:flex-row">
                
                {{-- Info Sidebar (Brand Colors) --}}
                <div class="lg:w-1/3 bg-brand-blue p-12 text-white flex flex-col justify-between relative">
                    <div class="relative z-10">
                        <h2 class="text-3xl font-black uppercase mb-12 leading-none">Find<br>Us.</h2>
                        
                        <div class="space-y-10">
                            <div>
                                <h4 class="text-brand-green text-[10px] font-black uppercase tracking-widest mb-2">Headquarters</h4>
                                <p class="text-sm font-medium leading-relaxed opacity-90">
                                    872-40202, Keroka,<br>
                                    Kisii County, Kenya
                                </p>
                            </div>
                            <div>
                                <h4 class="text-brand-green text-[10px] font-black uppercase tracking-widest mb-2">Digital</h4>
                                <p class="text-sm font-medium opacity-90">info@karabati-care.org</p>
                                <p class="text-sm font-medium opacity-90">+254 (0) 700 000 000</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Large abstract shape --}}
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-brand-red opacity-20 rounded-full blur-3xl"></div>
                </div>

                {{-- The "Creative" Form --}}
                <div class="lg:w-2/3 p-8 md:p-16 bg-white">
                    @if(session('success'))
                        <div class="mb-8 p-4 bg-green-50 border-l-4 border-brand-green text-brand-green font-bold text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @csrf
                        <div class="relative">
                            <input type="text" name="name" required class="peer w-full border-b-2 border-gray-100 border-t-0 border-l-0 border-r-0 focus:border-brand-blue focus:ring-0 px-0 py-3 text-sm placeholder-transparent">
                            <label class="absolute left-0 top-3 text-gray-400 text-xs uppercase font-black tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-brand-blue peer-focus:text-[10px]">Your Name</label>
                        </div>

                        <div class="relative">
                            <input type="email" name="email" required class="peer w-full border-b-2 border-gray-100 border-t-0 border-l-0 border-r-0 focus:border-brand-blue focus:ring-0 px-0 py-3 text-sm placeholder-transparent">
                            <label class="absolute left-0 top-3 text-gray-400 text-xs uppercase font-black tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-brand-blue peer-focus:text-[10px]">Email Address</label>
                        </div>

                        <div class="md:col-span-2 relative mt-4">
                            <textarea name="message" rows="4" required class="peer w-full border-b-2 border-gray-100 border-t-0 border-l-0 border-r-0 focus:border-brand-blue focus:ring-0 px-0 py-3 text-sm placeholder-transparent resize-none"></textarea>
                            <label class="absolute left-0 top-3 text-gray-400 text-xs uppercase font-black tracking-widest transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:top-3 peer-focus:-top-4 peer-focus:text-brand-blue peer-focus:text-[10px]">How can we partner?</label>
                        </div>

                        <div class="md:col-span-2 pt-4">
                            <button type="submit" class="group relative inline-flex items-center justify-center px-10 py-4 font-black text-white transition-all duration-200 bg-brand-red hover:bg-gray-900 rounded-none focus:outline-none uppercase tracking-widest text-xs">
                                Send Message
                                <svg class="w-5 h-5 ml-3 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Full Width Map --}}
    <section class="h-96 w-full filter grayscale contrast-125 hover:grayscale-0 transition-all duration-1000">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15956.123!2d34.9450!3d-0.7760!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182b3a1a2b3c4d5e%3A0xabcdef123456789!2sKeroka%2C%20Kenya!5e0!3m2!1sen!2ske!4v1711890000000!5m2!1sen!2ske" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </section>
</x-public-layout>