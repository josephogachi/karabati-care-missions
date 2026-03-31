<x-public-layout>
    {{-- Partner Hero --}}
    <section class="relative py-24 bg-slate-50 border-b border-gray-200 overflow-hidden">
        {{-- Subtle Grid Pattern --}}
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#000 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-16">
                <div>
                    <span class="text-brand-red font-black uppercase tracking-widest text-xs mb-4 block">Strategic Alliances</span>
                    <h1 class="text-5xl md:text-7xl font-black text-gray-900 leading-none mb-6">Scale the <br><span class="text-brand-blue">Impact.</span></h1>
                    <p class="text-lg text-gray-600 leading-relaxed">We partner with corporations, NGOs, and foundations to implement sustainable infrastructure and relief systems across Kenya.</p>
                </div>
                <div class="relative">
                    <div class="absolute -top-6 -right-6 w-32 h-32 bg-brand-green/20 rounded-full blur-2xl"></div>
                    <img src="{{ asset('images/partnership-hero.jpg') }}" alt="Partner" class="rounded-2xl shadow-2xl relative z-10 border-8 border-white">
                </div>
            </div>
        </div>
    </section>

    {{-- Partnership Pillars --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-10 bg-gray-50 rounded-xl border-t-4 border-brand-blue">
                    <h3 class="font-black text-xl mb-4">CSR Integration</h3>
                    <p class="text-sm text-gray-500">Align your corporate social responsibility goals with our measurable field projects.</p>
                </div>
                <div class="p-10 bg-gray-50 rounded-xl border-t-4 border-brand-red">
                    <h3 class="font-black text-xl mb-4">Program Grants</h3>
                    <h3 class="font-black text-xl mb-4"></h3>
                    <p class="text-sm text-gray-500">Fund specific initiatives like solar boreholes or mobile health clinics.</p>
                </div>
                <div class="p-10 bg-gray-50 rounded-xl border-t-4 border-brand-green">
                    <h3 class="font-black text-xl mb-4">Logistics Support</h3>
                    <p class="text-sm text-gray-500">Provide in-kind resources, technology, or transportation for our missions.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Partnership Section: Forced Deep Green Background --}}
<section class="py-24 relative overflow-hidden bg-slate-950" style="background: linear-gradient(135deg, #020617 0%, #062c1b 50%, #020617 100%);">
    
    {{-- Subtle texture overlay --}}
    <div class="absolute inset-0 opacity-[0.05] pointer-events-none" style="background-image: url('{{ asset('images/pattern-light.svg') }}'); background-size: 200px;"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            {{-- Left Side: High Visibility Text --}}
            <div class="lg:w-1/2 text-center lg:text-left">
                <div class="inline-flex items-center gap-3 mb-6">
                    <span class="w-12 h-1 bg-brand-green"></span>
                    <span class="text-brand-green font-black uppercase tracking-[0.4em] text-xs">Strategic Partnership</span>
                </div>
                
                {{-- Heading with explicit colors for visibility --}}
                <h2 class="text-5xl md:text-7xl font-black text-white leading-[0.9] uppercase mb-8">
                    Partner for <br>
                    <span class="text-brand-green">Sustainable</span><br>
                    <span class="text-white">Impact.</span>
                </h2>
                
                <p class="text-gray-300 text-lg leading-relaxed max-w-xl mb-10">
                    Karabati Care Missions collaborates with organizations to implement data-driven, transparent relief projects. 
                </p>

                {{-- Trust Badges --}}
                <div class="flex flex-wrap justify-center lg:justify-start gap-8 opacity-60">
                   <div class="flex items-center gap-2 text-white font-bold uppercase text-[10px] tracking-widest">
                       <svg class="w-5 h-5 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                       Audited Reports
                   </div>
                   <div class="flex items-center gap-2 text-white font-bold uppercase text-[10px] tracking-widest">
                       <svg class="w-5 h-5 text-brand-green" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 015.25-2.906z"></path></svg>
                       Community Driven
                   </div>
                </div>
            </div>

            {{-- Right Side: The Classic Professional Form --}}
            <div class="lg:w-1/2 w-full">
                <div class="bg-white p-8 md:p-12 rounded-xl shadow-2xl border-t-8 border-brand-green">
                    <h3 class="text-2xl font-black text-gray-900 uppercase mb-8">Inquiry Form</h3>
                    
                    <form action="{{ route('inquiry.send') }}" method="POST" class="space-y-6 text-left">
                        @csrf
                        <input type="hidden" name="subject" value="Partnership Inquiry">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Organization Name</label>
                                <input type="text" name="company" placeholder="e.g. Orbit Kenya" required 
                                    class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 text-gray-900 focus:ring-2 focus:ring-brand-green focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Representative Name</label>
                                <input type="text" name="contact_person" placeholder="John Doe" required 
                                    class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 text-gray-900 focus:ring-2 focus:ring-brand-green focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Official Email</label>
                            <input type="email" name="email" placeholder="contact@organization.com" required 
                                class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 text-gray-900 focus:ring-2 focus:ring-brand-green focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 tracking-widest mb-2">Collaboration Goals</label>
                            <textarea name="message" rows="4" placeholder="How can we work together?" 
                                class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 text-gray-900 focus:ring-2 focus:ring-brand-green focus:border-transparent resize-none"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-brand-green text-white font-black uppercase py-5 rounded-lg tracking-widest hover:bg-gray-900 transition-all duration-300 shadow-lg">
                            Submit Partnership Inquiry
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
</x-public-layout>