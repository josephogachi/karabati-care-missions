<x-public-layout>
    {{-- Volunteer Hero --}}
    <section class="relative py-20 bg-brand-green overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: url('{{ asset('images/pattern-light.svg') }}'); background-size: 100px;"></div>
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center text-white">
            <h1 class="text-5xl md:text-7xl font-black mb-6 uppercase tracking-tighter">Your Hands, <br><span class="italic text-gray-900">Their Future.</span></h1>
            <p class="text-xl max-w-2xl mx-auto opacity-90">Join our team on the ground or remotely. Whether you're a medic, a teacher, or a storyteller, there's a place for you.</p>
        </div>
    </section>

    {{-- The Process Section --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div>
                    <div class="w-16 h-16 bg-brand-blue text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-black">1</div>
                    <h3 class="font-black uppercase mb-2">Apply</h3>
                    <p class="text-gray-500 text-sm">Tell us about your skills and why you want to join the Karabati mission.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-brand-red text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-black">2</div>
                    <h3 class="font-black uppercase mb-2">Vet</h3>
                    <p class="text-gray-500 text-sm">We'll have a brief chat to align your expertise with our current project needs.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-brand-green text-white rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-black">3</div>
                    <h3 class="font-black uppercase mb-2">Deploy</h3>
                    <p class="text-gray-500 text-sm">Head to the field or start your remote project and make a real difference.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Volunteer Form Overlay --}}
    <section class="pb-20">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-gray-900 rounded-3xl p-8 md:p-16 text-white shadow-2xl relative overflow-hidden">
                 <div class="relative z-10">
                    <h2 class="text-3xl font-black uppercase mb-8">Volunteer Application</h2>
                    <form action="{{ route('inquiry.send') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="subject" value="Volunteer Application">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <input type="text" name="contact_person" placeholder="Full Name" class="bg-white/10 border-none rounded-lg p-4 text-white placeholder-gray-500 focus:ring-2 focus:ring-brand-green">
                            <input type="email" name="email" placeholder="Email Address" class="bg-white/10 border-none rounded-lg p-4 text-white placeholder-gray-500 focus:ring-2 focus:ring-brand-green">
                        </div>
                        <select name="skill" class="w-full bg-white/10 border-none rounded-lg p-4 text-gray-400 focus:ring-2 focus:ring-brand-green">
                            <option>Primary Skillset</option>
                            <option>Medical/Healthcare</option>
                            <option>Education/Teaching</option>
                            <option>Construction/Engineering</option>
                            <option>Digital/Media</option>
                        </select>
                        <textarea name="message" rows="4" placeholder="Tell us a bit about yourself..." class="w-full bg-white/10 border-none rounded-lg p-4 text-white placeholder-gray-500 focus:ring-2 focus:ring-brand-green"></textarea>
                        <button class="w-full bg-brand-green hover:bg-green-600 text-gray-900 font-black uppercase py-4 rounded-lg transition">Submit Application</button>
                    </form>
                 </div>
            </div>
        </div>
    </section>
</x-public-layout>