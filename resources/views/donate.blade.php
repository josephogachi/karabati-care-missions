<x-public-layout>
    {{-- Alpine.js Logic for Multi-step Form --}}
    <div x-data="{ 
        step: 1, 
        type: 'monthly', 
        amount: 35, 
        customAmount: '',
        get finalAmount() { return this.amount === 'custom' ? this.customAmount : this.amount; }
    }" class="bg-gray-50 min-h-screen font-sans antialiased">

        <section class="bg-white border-b border-gray-200 py-16">
            <div class="max-w-3xl mx-auto px-6 text-center">
                <h1 class="text-3xl md:text-4xl font-black text-gray-900 uppercase tracking-tight mb-4">
                    Child Sponsorship
                </h1>
                <div class="w-12 h-1 bg-brand-red mx-auto mb-8"></div>
                
                <p class="text-xl md:text-2xl text-gray-800 font-medium italic leading-snug mb-6">
                    "Child sponsorship can change a child's life. We have seen the impact that your sponsorship can have on a child at Karabati Mission Care."
                </p>
                
                <div class="text-gray-600 space-y-4 text-base md:text-lg leading-relaxed">
                    <p>
                        Your gift gives them the assurance that though their circumstances have dealt them a tough break, there is someone who loves them enough to ensure they have a warm place to sleep, food, education, and investment in their soul.
                    </p>
                    <p class="text-sm text-gray-500 italic bg-gray-50 p-4 rounded-lg border border-gray-200 inline-block">
                        Sponsorships are integrated with general operations to provide holistic care for every child.
                    </p>
                </div>
            </div>
        </section>

        <section class="py-12 md:py-20">
            <div class="max-w-xl mx-auto px-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    
                    <div class="flex border-b border-gray-100">
                        <div class="flex-1 py-3 text-center border-b-2 transition-colors duration-300" 
                             :class="step >= 1 ? 'border-brand-blue text-brand-blue' : 'border-transparent text-gray-300'">
                             <span class="text-[10px] font-bold uppercase tracking-widest">1. Amount</span>
                        </div>
                        <div class="flex-1 py-3 text-center border-b-2 transition-colors duration-300" 
                             :class="step >= 2 ? 'border-brand-blue text-brand-blue' : 'border-transparent text-gray-300'">
                             <span class="text-[10px] font-bold uppercase tracking-widest">2. Details</span>
                        </div>
                        <div class="flex-1 py-3 text-center border-b-2 transition-colors duration-300" 
                             :class="step >= 3 ? 'border-brand-blue text-brand-blue' : 'border-transparent text-gray-300'">
                             <span class="text-[10px] font-bold uppercase tracking-widest">3. Payment</span>
                        </div>
                    </div>

                    <div class="p-6 md:p-10">
                        
                        <div x-show="step === 1" x-transition.opacity>
                            <div class="flex p-1 bg-gray-100 rounded-lg mb-8">
                                <button @click="type = 'monthly'" :class="type === 'monthly' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'" class="flex-1 py-2 rounded-md font-bold text-sm transition-all">Monthly</button>
                                <button @click="type = 'once'" :class="type === 'once' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500'" class="flex-1 py-2 rounded-md font-bold text-sm transition-all">One-time</button>
                            </div>

                            <div class="grid grid-cols-3 gap-3 mb-6">
                                <template x-for="val in [35, 50, 75, 100, 250]">
                                    <button @click="amount = val; customAmount = ''" 
                                            :class="amount === val ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-900 hover:border-brand-blue'" 
                                            class="py-4 rounded-lg font-bold text-xl transition-all">
                                        $<span x-text="val"></span>
                                    </button>
                                </template>
                                <button @click="amount = 'custom'" 
                                        :class="amount === 'custom' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-900'" 
                                        class="py-4 rounded-lg font-bold text-xs uppercase tracking-widest">Other</button>
                            </div>

                            <div x-show="amount === 'custom'" class="mb-6">
                                <input type="number" x-model="customAmount" placeholder="Amount ($)" class="w-full p-4 border border-gray-300 rounded-lg text-lg focus:ring-1 focus:ring-brand-blue focus:border-brand-blue outline-none">
                            </div>

                            <button @click="if(finalAmount > 0) step = 2" class="w-full bg-brand-blue text-white py-4 rounded-lg font-bold uppercase tracking-widest text-sm hover:opacity-90 transition-all">
                                Continue
                            </button>
                        </div>

                        <div x-show="step === 2" x-cloak x-transition.opacity class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" placeholder="First Name" class="p-4 border border-gray-300 rounded-lg outline-none focus:border-brand-blue">
                                <input type="text" placeholder="Last Name" class="p-4 border border-gray-300 rounded-lg outline-none focus:border-brand-blue">
                            </div>
                            <input type="email" placeholder="Email Address" class="w-full p-4 border border-gray-300 rounded-lg outline-none focus:border-brand-blue">
                            
                            <div class="flex gap-4 pt-4">
                                <button @click="step = 1" class="text-gray-400 font-bold uppercase text-[10px] tracking-widest px-4">Back</button>
                                <button @click="step = 3" class="flex-1 bg-gray-900 text-white py-4 rounded-lg font-bold uppercase tracking-widest text-sm">Next</button>
                            </div>
                        </div>

                        <div x-show="step === 3" x-cloak x-transition.opacity class="space-y-6">
                            <div class="bg-gray-50 p-4 rounded-lg flex justify-between items-center">
                                <span class="text-sm text-gray-500 uppercase tracking-wide">Total Amount</span>
                                <span class="text-2xl font-black text-gray-900">$<span x-text="finalAmount"></span><span x-show="type === 'monthly'" class="text-sm font-normal">/mo</span></span>
                            </div>

                            <div class="space-y-2">
                                <label class="flex items-center p-4 border border-brand-blue bg-blue-50/20 rounded-lg cursor-pointer">
                                    <input type="radio" name="pay" checked class="text-brand-blue">
                                    <span class="ml-4 font-bold text-gray-900">Credit Card</span>
                                </label>
                                <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer">
                                    <input type="radio" name="pay" class="text-brand-blue">
                                    <span class="ml-4 font-bold text-gray-900">M-Pesa Global</span>
                                </label>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button @click="step = 2" class="text-gray-400 font-bold uppercase text-[10px] tracking-widest px-4">Back</button>
                                <button class="flex-1 bg-brand-green text-white py-4 rounded-lg font-bold uppercase tracking-widest text-sm">
                                    Complete Sponsorship
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <footer class="pb-20 text-center">
            <div class="max-w-2xl mx-auto px-6 border-t border-gray-200 pt-10">
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-[0.2em] mb-4">Secure Donation System</p>
                <p class="text-gray-500 text-sm">
                    Karabati Mission Care Africa ensures all donations are managed with full financial accountability. Your details are never shared with third parties.
                </p>
            </div>
        </footer>

    </div>
</x-public-layout>