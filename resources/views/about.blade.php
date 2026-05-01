<x-public-layout>
    {{-- 1. HERO SECTION: Clean & Faith-Driven --}}
    <section class="relative py-20 lg:py-28 bg-white overflow-hidden border-b border-gray-100">
        {{-- Ultra-Subtle Dotted Grid --}}
        <div class="absolute inset-0 z-0 opacity-[0.15]" style="background-image: radial-gradient(#d1d5db 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-7">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="h-px w-8 bg-brand-red"></span>
                        <span class="text-brand-blue font-bold uppercase tracking-[0.2em] text-[11px]">
                            Who We Are
                        </span>
                    </div>
                    
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-gray-900 mb-6 leading-[1.1] tracking-tight">
                        Faith, <span class="text-brand-red">Compassion</span><br> 
                        & <span class="text-brand-green">Service</span>.
                    </h1>
                    
                    <p class="text-lg md:text-xl text-gray-600 max-w-xl leading-relaxed mb-8">
                        Karabati Mission Care Africa is a Christ-centered organization devoted to uplifting orphans, widows, and the less privileged through holistic care and spiritual empowerment. We believe that every life is precious in God’s eyes.
                    </p>
                </div>

                {{-- Hero Image --}}
                <div class="hidden lg:block lg:col-span-5">
                    <div class="relative">
                        <div class="absolute -top-4 -right-4 w-24 h-24 bg-brand-green/10 rounded-full"></div>
                        <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-brand-red/10 rounded-full"></div>
                        
                        <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white">
                             <img src="{{ asset('images/about-hero.jpg') }}" 
                                  alt="Karabati Mission Care" 
                                  class="w-full h-[400px] object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. MISSION & VISION: The Vibrant "Color-Pop" Cards --}}
    <section class="py-24 relative overflow-hidden bg-[#0f172a]">
        
        {{-- Glowing Background Blobs --}}
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-brand-blue/10 rounded-full blur-[120px] -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-red/10 rounded-full blur-[120px] translate-x-1/2 translate-y-1/2 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">
                
                {{-- MISSION CARD (SKY BLUE) --}}
                <div class="group bg-white rounded-[2rem] shadow-2xl hover:shadow-brand-blue/20 transition-all duration-500 flex flex-col h-full border-t-[8px] border-brand-blue transform hover:-translate-y-2">
                    <div class="p-10 md:p-14 flex-1 flex flex-col">
                        
                        {{-- Vibrant Header Badge --}}
                        <div class="flex items-center gap-6 mb-10">
                            <div class="w-16 h-16 shrink-0 rounded-full bg-blue-50 border-2 border-brand-blue flex items-center justify-center shadow-sm">
                                <span class="text-3xl font-black text-brand-blue">M</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-widest text-gray-900">
                                Our Mission
                            </h3>
                        </div>
                        
                        {{-- Body Text --}}
                        <div class="space-y-6 text-lg leading-relaxed text-gray-600 mb-14">
                            <p>
                                Karabati Mission Care Africa exists to glorify God by serving the most vulnerable orphans, widows, and the less privileged through both humanitarian and spiritual outreach.
                            </p>
                            <p>
                                Rooted in faith and compassion, our mission is to restore dignity, inspire hope, and empower communities.
                            </p>
                        </div>

                        {{-- Sky Blue Quote Box --}}
                        <div class="mt-auto relative">
                            {{-- Overlapping Quote Icon --}}
                            <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-blue rounded-full flex items-center justify-center shadow-lg text-white font-serif text-4xl font-black pt-3 z-20">
                                “
                            </div>
                            
                            {{-- Tinted Container --}}
                            <div class="relative z-10 bg-blue-50/50 rounded-2xl p-8 pt-10 border border-brand-blue/20">
                                <p class="italic text-gray-700 font-medium mb-4 leading-relaxed">
                                    Whatever you did for one of the least of these brothers and sisters of mine, you did for me.”
                                </p>
                                <span class="text-[11px] font-black text-brand-blue uppercase tracking-widest">
                                    — Matthew 25:40
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- VISION CARD (RED) --}}
                <div class="group bg-white rounded-[2rem] shadow-2xl hover:shadow-brand-red/20 transition-all duration-500 flex flex-col h-full border-t-[8px] border-brand-red transform hover:-translate-y-2">
                    <div class="p-10 md:p-14 flex-1 flex flex-col">
                        
                        {{-- Vibrant Header Badge --}}
                        <div class="flex items-center gap-6 mb-10">
                            <div class="w-16 h-16 shrink-0 rounded-full bg-red-50 border-2 border-brand-red flex items-center justify-center shadow-sm">
                                <span class="text-3xl font-black text-brand-red">V</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-widest text-gray-900">
                                Our Vision
                            </h3>
                        </div>
                        
                        {{-- Body Text --}}
                        <div class="space-y-6 text-lg leading-relaxed text-gray-600 mb-14">
                            <p>
                                We envision a community where orphans, widows, and the less privileged are embraced with love, dignity, and opportunity.
                            </p>
                            <p>
                                Guided by faith, we strive to build a future where no one is left behind where every child grows with hope, every widow finds strength, and every disadvantaged person discovers their God-given potential.
                            </p>
                        </div>

                        {{-- Red Quote Box --}}
                        <div class="mt-auto relative">
                            {{-- Overlapping Quote Icon --}}
                            <div class="absolute -top-6 left-8 w-12 h-12 bg-brand-red rounded-full flex items-center justify-center shadow-lg text-white font-serif text-4xl font-black pt-3 z-20">
                                “
                            </div>
                            
                            {{-- Tinted Container --}}
                            <div class="relative z-10 bg-red-50/50 rounded-2xl p-8 pt-10 border border-brand-red/20">
                                <p class="italic text-gray-700 font-medium mb-4 leading-relaxed">
                                    For I know the plans I have for you," declares the Lord, "plans to prosper you and not to harm you, plans to give you hope and a future.”
                                </p>
                                <span class="text-[11px] font-black text-brand-red uppercase tracking-widest">
                                    — Jeremiah 29:11
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. STATEMENT OF FAITH: Clean & Editorial --}}
    <section class="py-24 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <div class="flex items-center justify-center space-x-4 mb-4">
                    <span class="w-8 h-1 bg-brand-blue rounded-full"></span>
                    <h2 class="text-brand-blue font-bold tracking-widest uppercase text-sm">Our Foundation</h2>
                    <span class="w-8 h-1 bg-brand-blue rounded-full"></span>
                </div>
                <h3 class="text-4xl md:text-5xl font-black text-gray-900 tracking-tight">
                    Statement of Faith
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-10">
                
                {{-- Belief 1 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-blue shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> that there is one God, creator of all, eternally existent in three Persons: Father, Son and Holy Spirit.
                        </p>
                        <span class="text-xs font-bold text-brand-blue uppercase tracking-widest">— John 1:1-5, Matthew 28:18-20</span>
                    </div>
                </div>

                {{-- Belief 2 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-red shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> in the Lord Jesus Christ: His Deity, His virgin birth, His sinless life and His vicarious and atoning death.
                        </p>
                        <span class="text-xs font-bold text-brand-red uppercase tracking-widest">— Philippians 2:8</span>
                    </div>
                </div>

                {{-- Belief 3 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-green shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> in Jesus Christ’s bodily resurrection, in His ascension to the right hand of the Father and in His future return to power and glory.
                        </p>
                        <span class="text-xs font-bold text-brand-green uppercase tracking-widest">— 1 Corinthians 15:12-19</span>
                    </div>
                </div>

                {{-- Belief 4 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-blue shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> that all persons are sinners in need of redemption, which comes only through belief in Jesus Christ as savior.
                        </p>
                        <span class="text-xs font-bold text-brand-blue uppercase tracking-widest">— 2 Corinthians 5:21, Romans 3:21-26</span>
                    </div>
                </div>

                {{-- Belief 5 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-red shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> that persons who live apart from Jesus Christ will be eternally separated from God, while the redeemed shall live and reign with Him forever.
                        </p>
                        <span class="text-xs font-bold text-brand-red uppercase tracking-widest">— 2 Thessalonians 1:8-10</span>
                    </div>
                </div>

                {{-- Belief 6 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-green shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> the Bible to be the inspired and authoritative Word of God.
                        </p>
                        <span class="text-xs font-bold text-brand-green uppercase tracking-widest">— 2 Timothy 3:16</span>
                    </div>
                </div>

                {{-- Belief 7 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-blue shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> in the continuing ministry of the Holy Spirit.
                        </p>
                        <span class="text-xs font-bold text-brand-blue uppercase tracking-widest">— John 16:5-15</span>
                    </div>
                </div>

                {{-- Belief 8 --}}
                <div class="flex items-start gap-4">
                    <div class="w-2.5 h-2.5 mt-2.5 rounded-full bg-brand-red shrink-0"></div>
                    <div>
                        <p class="text-gray-700 text-lg leading-relaxed mb-2">
                            <strong class="text-gray-900">We believe</strong> in the spiritual unity of believers in Christ as the Church.
                        </p>
                        <span class="text-xs font-bold text-brand-red uppercase tracking-widest">— Romans 15:5</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 4. OUR MINISTRY: Core Pillars Grid --}}
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h3 class="text-4xl md:text-5xl font-black text-gray-900 mb-6 tracking-tight">Our Ministry in <span class="text-brand-green">Action</span></h3>
                <p class="text-xl text-gray-600">Through faith-driven action, we restore dignity, inspire hope, and build resilient communities across our five core pillars.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                {{-- Pillar 1 --}}
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-brand-red/10 text-brand-red rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-3">Orphan & Widow Care</h4>
                    <p class="text-gray-600 mb-6">Providing shelter, food, education, and emotional support to the most vulnerable.</p>
                    <div class="bg-slate-50 p-4 rounded-xl border-l-2 border-brand-red">
                        <p class="text-xs text-gray-500 italic">“Religion that God our Father accepts as pure and faultless is this: to look after orphans and widows in their distress…”</p>
                        <p class="text-[10px] font-bold text-gray-900 uppercase mt-2">— James 1:27</p>
                    </div>
                </div>

                {{-- Pillar 2 --}}
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-3">Bible Distribution</h4>
                    <p class="text-gray-600 mb-6">Ensuring that God’s Word reaches homes, schools, and communities hungry for spiritual nourishment.</p>
                    <div class="bg-slate-50 p-4 rounded-xl border-l-2 border-brand-blue mt-auto">
                        <p class="text-xs text-gray-500 italic">“Your word is a lamp to my feet and a light to my path.”</p>
                        <p class="text-[10px] font-bold text-gray-900 uppercase mt-2">— Psalm 119:105</p>
                    </div>
                </div>

                {{-- Pillar 3 --}}
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-brand-green/10 text-brand-green rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-3">Evangelism Outreaches</h4>
                    <p class="text-gray-600 mb-6">Sharing the Gospel of Christ through community missions, crusades, and discipleship programs.</p>
                    <div class="bg-slate-50 p-4 rounded-xl border-l-2 border-brand-green mt-auto">
                        <p class="text-xs text-gray-500 italic">“Go into all the world and preach the gospel to all creation.”</p>
                        <p class="text-[10px] font-bold text-gray-900 uppercase mt-2">— Mark 16:15</p>
                    </div>
                </div>

                {{-- Pillar 4 --}}
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-brand-red/10 text-brand-red rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-3">Free Medical Camps</h4>
                    <p class="text-gray-600 mb-6">Offering healthcare services to underserved communities, restoring health and dignity.</p>
                    <div class="bg-slate-50 p-4 rounded-xl border-l-2 border-brand-red mt-auto">
                        <p class="text-xs text-gray-500 italic">“He heals the brokenhearted and binds up their wounds.”</p>
                        <p class="text-[10px] font-bold text-gray-900 uppercase mt-2">— Psalm 147:3</p>
                    </div>
                </div>

                {{-- Pillar 5 --}}
                <div class="bg-white rounded-3xl p-8 shadow-lg border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                    <div class="w-14 h-14 bg-brand-blue/10 text-brand-blue rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-black text-gray-900 mb-3">Pastors Training</h4>
                    <p class="text-gray-600 mb-6">Equipping church leaders with biblical knowledge, leadership skills, and resources to strengthen congregations.</p>
                    <div class="bg-slate-50 p-4 rounded-xl border-l-2 border-brand-blue mt-auto">
                        <p class="text-xs text-gray-500 italic">“And the things you have heard me say… entrust to reliable people who will also be qualified to teach others.”</p>
                        <p class="text-[10px] font-bold text-gray-900 uppercase mt-2">— 2 Timothy 2:2</p>
                    </div>
                </div>

                {{-- Join Us Call to Action Card --}}
                <div class="bg-gray-900 rounded-3xl p-8 shadow-lg flex flex-col justify-center items-center text-center hover:-translate-y-2 transition-transform duration-300">
                    <h4 class="text-2xl font-black text-white mb-4">A World of Restored Hope.</h4>
                    <p class="text-gray-400 mb-8">Partner with us to create resilient families and thriving communities.</p>
                    <a href="{{ url('/donate') }}" class="bg-brand-green hover:bg-brand-red text-white px-8 py-3 rounded-full font-bold uppercase tracking-widest transition-colors shadow-lg">
                        Support Our Mission
                    </a>
                </div>

            </div>
        </div>
    </section>
</x-public-layout>