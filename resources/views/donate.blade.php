<x-public-layout>
    <!-- Hero Section -->
    <div class="relative bg-sky-900">
        <div class="absolute inset-0">
            <!-- Replace this Unsplash link with your actual mission photo -->
            <img class="w-full h-full object-cover opacity-30" src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Children smiling">
            <div class="absolute inset-0 bg-gradient-to-t from-sky-900 via-sky-900/60 to-transparent"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 tracking-tight">Support a Child Today</h1>
            <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 md:p-8 rounded-2xl text-left shadow-2xl">
                <p class="text-lg text-sky-50 mb-4 leading-relaxed">
                    Child sponsorship can change a child's life. We have seen the impact that your sponsorship can have on a child at <span class="font-bold text-orange-400">Karabati Care Missions</span>. They know you are praying for them and they in return are praying for you. 
                </p>
                <p class="text-lg text-sky-50 mb-4 leading-relaxed">
                    Your gift gives them the assurance that though their circumstances have dealt them a tough break, there is someone in this world who loves them enough to ensure they have a warm place to sleep, food for their tummies, education for their mind, and investment in their soul.
                </p>
                <p class="text-sm text-sky-200 italic border-l-4 border-orange-500 pl-4 mt-6">
                    Donations for Child Sponsorships are integrated with the general operations fund to ensure adequate resources are provided to operate Karabati Care Missions and provide holistic care and education of each child.
                </p>
            </div>
        </div>
    </div>

    <!-- Alpine.js Application -->
    <div x-data="{ 
        step: 1,
        isRecurring: true,
        frequency: 'monthly',
        duration: 'until_stopped',
        amount: 40,
        customAmount: '',
        coverFee: false,
        isAnonymous: false,
        sameAsContact: true,

        // Dynamic Location Data
        selectedCountry: 'Kenya',
        selectedState: 'Nairobi',
        countryData: {
            'Kenya': ['Baringo', 'Bomet', 'Bungoma', 'Busia', 'Elgeyo-Marakwet', 'Embu', 'Garissa', 'Homa Bay', 'Isiolo', 'Kajiado', 'Kakamega', 'Kericho', 'Kiambu', 'Kilifi', 'Kirinyaga', 'Kisii', 'Kisumu', 'Kitui', 'Kwale', 'Laikipia', 'Lamu', 'Machakos', 'Makueni', 'Mandera', 'Marsabit', 'Meru', 'Migori', 'Mombasa', 'Murang\'a', 'Nairobi', 'Nakuru', 'Nandi', 'Narok', 'Nyamira', 'Nyandarua', 'Nyeri', 'Samburu', 'Siaya', 'Taita-Taveta', 'Tana River', 'Tharaka-Nithi', 'Trans Nzoia', 'Turkana', 'Uasin Gishu', 'Vihiga', 'Wajir', 'West Pokot'],
            'USA': ['Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut', 'Delaware', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio', 'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota', 'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia', 'Wisconsin', 'Wyoming'],
            'UK': ['England', 'Scotland', 'Wales', 'Northern Ireland']
        },
        
        get availableStates() { return this.countryData[this.selectedCountry] || []; },
        
        init() {
            this.$watch('selectedCountry', value => {
                this.selectedState = this.availableStates.length ? this.availableStates[0] : '';
            });
        },
        
        get baseAmount() { return this.amount === 'custom' ? (parseFloat(this.customAmount) || 0) : parseFloat(this.amount); },
        get processingFee() { return this.baseAmount > 0 ? ((this.baseAmount * 0.029) + 0.30) : 0; },
        get totalAmount() { return this.coverFee ? (this.baseAmount + this.processingFee) : this.baseAmount; },

        // Wizard Navigation Logic with Validation
        nextStep() {
            const currentSection = document.getElementById('step-section-' + this.step);
            const inputs = currentSection.querySelectorAll('[required]');
            let allValid = true;
            
            for (let input of inputs) {
                if (!input.checkValidity()) {
                    input.reportValidity();
                    allValid = false;
                    break;
                }
            }
            if (allValid) {
                this.step++;
                window.scrollTo({ top: document.getElementById('form-container').offsetTop - 50, behavior: 'smooth' });
            }
        },
        prevStep() {
            this.step--;
            window.scrollTo({ top: document.getElementById('form-container').offsetTop - 50, behavior: 'smooth' });
        }
    }" class="bg-slate-50 min-h-screen pb-20 font-sans text-gray-800" id="form-container">

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
            
            <!-- Unified Notification Center -->
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl p-5 mb-8 shadow-md flex items-start">
                    <svg class="w-6 h-6 text-emerald-500 mt-0.5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h3 class="font-bold text-emerald-900">Thank You!</h3>
                        <p class="mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any() || session('error'))
                <div class="bg-orange-50 border-l-4 border-orange-500 text-orange-900 rounded-r-xl p-5 mb-8 shadow-md flex items-start">
                    <svg class="w-6 h-6 text-orange-500 mt-0.5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <h3 class="font-bold text-orange-900">Please review your details:</h3>
                        <ul class="list-disc pl-5 mt-2 space-y-1 text-sm">
                            @if(session('error')) <li>{{ session('error') }}</li> @endif
                            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between relative">
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-gray-200 rounded-full z-0"></div>
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 h-1 bg-emerald-500 rounded-full z-0 transition-all duration-500" :style="'width: ' + ((step - 1) / 3 * 100) + '%'"></div>
                    
                    <!-- Steps -->
                    <template x-for="i in 4" :key="i">
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 shadow-sm border-2"
                                 :class="step === i ? 'bg-emerald-600 text-white border-emerald-600' : (step > i ? 'bg-sky-600 text-white border-sky-600' : 'bg-white text-gray-400 border-gray-200')">
                                <span x-show="step <= i" x-text="i"></span>
                                <svg x-show="step > i" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="absolute top-12 text-xs font-semibold whitespace-nowrap hidden sm:block"
                                  :class="step >= i ? 'text-gray-800' : 'text-gray-400'"
                                  x-text="['Gift Amount', 'Your Details', 'Preferences', 'Payment'][i-1]">
                            </span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Main Form -->
            <form action="{{ route('donate.process') }}" method="POST" id="donation-form" class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden sm:mt-12 mt-6">
                @csrf

                <!-- ==================== STEP 1 ==================== -->
                <div id="step-section-1" x-show="step === 1" x-transition.opacity.duration.300ms class="p-6 md:p-10">
                    <h2 class="text-2xl font-bold text-sky-900 border-b border-sky-100 pb-4 mb-8">Select Your Gift</h2>
                    
                    <div class="space-y-8">
                        <label class="inline-flex items-center space-x-3 cursor-pointer bg-sky-50 text-sky-900 px-5 py-4 rounded-xl border border-sky-200 hover:bg-sky-100 transition-colors w-full sm:w-auto">
                            <input type="checkbox" x-model="isRecurring" name="is_recurring" value="1" class="form-checkbox h-6 w-6 text-sky-600 border-sky-300 rounded focus:ring-sky-500">
                            <span class="font-bold text-lg">Make my donation a recurring gift</span>
                        </label>

                        <div x-show="isRecurring" x-collapse>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 p-6 bg-slate-50 rounded-xl border border-slate-200 border-l-4 border-l-orange-500">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Frequency</label>
                                    <select x-model="frequency" name="frequency" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3">
                                        <option value="monthly">Monthly</option>
                                        <option value="quarterly">Quarterly</option>
                                        <option value="yearly">Yearly</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Duration</label>
                                    <select x-model="duration" name="duration" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3">
                                        <option value="until_stopped">Until Stopped</option>
                                        <option value="12_times">12 Times</option>
                                        <option value="24_times">24 Times</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Amount</label>
                            
                            <!-- Monthly Tiers -->
                            <div x-show="frequency === 'monthly' || !isRecurring" class="grid grid-cols-2 gap-4">
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 40 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="40" class="hidden">
                                    <span class="text-3xl font-black">$40</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">1 Child</span>
                                </label>
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 80 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="80" class="hidden">
                                    <span class="text-3xl font-black">$80</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">2 Children</span>
                                </label>
                            </div>

                            <!-- Quarterly Tiers -->
                            <div x-show="frequency === 'quarterly' && isRecurring" class="grid grid-cols-2 gap-4">
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 120 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="120" class="hidden">
                                    <span class="text-3xl font-black">$120</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">1 Child</span>
                                </label>
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 240 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="240" class="hidden">
                                    <span class="text-3xl font-black">$240</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">2 Children</span>
                                </label>
                            </div>

                            <!-- Yearly Tiers -->
                            <div x-show="frequency === 'yearly' && isRecurring" class="grid grid-cols-2 gap-4">
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 480 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="480" class="hidden">
                                    <span class="text-3xl font-black">$480</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">1 Child</span>
                                </label>
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col items-center text-center transition-all" :class="amount == 960 ? 'border-sky-500 bg-sky-50 text-sky-900 shadow-md' : 'border-gray-200 hover:border-sky-300 text-gray-600'">
                                    <input type="radio" x-model="amount" value="960" class="hidden">
                                    <span class="text-3xl font-black">$960</span>
                                    <span class="text-sm mt-1 font-semibold text-orange-500">2 Children</span>
                                </label>
                            </div>

                            <!-- Custom Amount -->
                            <div class="mt-4">
                                <label class="cursor-pointer border-2 rounded-xl p-5 flex flex-col sm:flex-row items-center justify-between transition-all" :class="amount == 'custom' ? 'border-sky-500 bg-sky-50 shadow-md' : 'border-gray-200 hover:border-sky-300'">
                                    <div class="flex items-center w-full sm:w-auto">
                                        <input type="radio" x-model="amount" value="custom" class="form-radio h-5 w-5 text-sky-600 focus:ring-sky-500 mr-3">
                                        <span class="font-bold text-gray-800 text-lg">Custom Amount</span>
                                    </div>
                                    <div class="relative flex items-center mt-3 sm:mt-0 w-full sm:w-auto">
                                        <span class="absolute left-4 text-gray-500 font-bold">$</span>
                                        <input type="number" x-model="customAmount" :disabled="amount !== 'custom'" class="pl-8 pr-4 py-2 border-gray-300 rounded-lg w-full sm:w-32 focus:border-sky-500 focus:ring-sky-500 disabled:bg-gray-100 disabled:cursor-not-allowed text-xl font-bold" placeholder="0.00">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Add-ons -->
                        <div class="space-y-4 pt-6 border-t border-gray-100">
                            <label class="flex items-start space-x-3 cursor-pointer group bg-slate-50 p-4 rounded-lg border border-slate-200">
                                <div class="flex-shrink-0 mt-1">
                                    <input type="checkbox" x-model="coverFee" name="cover_fee" class="form-checkbox h-5 w-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                                </div>
                                <div>
                                    <span class="text-gray-800 font-bold">Include the processing fee <span x-text="'$' + processingFee.toFixed(2)"></span></span>
                                    <p class="text-sm text-gray-500 mt-1">This ensures 100% of your donation goes directly to the children.</p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer group pl-2">
                                <input type="checkbox" x-model="isAnonymous" name="is_anonymous" class="form-checkbox h-5 w-5 text-sky-600 border-gray-300 rounded focus:ring-sky-500">
                                <span class="text-gray-700 font-medium group-hover:text-sky-900 transition-colors">Make my donation anonymously</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- ==================== STEP 2 ==================== -->
                <div id="step-section-2" x-show="step === 2" x-transition.opacity.duration.300ms style="display: none;" class="p-6 md:p-10">
                    <h2 class="text-2xl font-bold text-sky-900 border-b border-sky-100 pb-4 mb-8">Your Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">First Name *</label>
                            <input type="text" name="first_name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Last Name *</label>
                            <input type="text" name="last_name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Business Name (Optional)</label>
                            <input type="text" name="business_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone (Optional)</label>
                            <input type="tel" name="phone" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address *</label>
                            <input type="email" name="email" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Street Address *</label>
                            <input type="text" name="address_1" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Country / Region *</label>
                            <select name="country" x-model="selectedCountry" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4 bg-white">
                                <option value="Kenya">Kenya</option>
                                <option value="USA">United States</option>
                                <option value="UK">United Kingdom</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">State / Region *</label>
                            <template x-if="availableStates.length > 0">
                                <select name="state" x-model="selectedState" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4 bg-white">
                                    <template x-for="state in availableStates" :key="state">
                                        <option :value="state" x-text="state"></option>
                                    </template>
                                </select>
                            </template>
                            <template x-if="availableStates.length === 0">
                                <input type="text" name="state" x-model="selectedState" required placeholder="Enter state/region" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                            </template>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">City *</label>
                            <input type="text" name="city" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Postal / Zip Code *</label>
                            <input type="text" name="zip" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                    </div>
                </div>

                <!-- ==================== STEP 3 ==================== -->
                <div id="step-section-3" x-show="step === 3" x-transition.opacity.duration.300ms style="display: none;" class="p-6 md:p-10">
                    <h2 class="text-2xl font-bold text-sky-900 border-b border-sky-100 pb-4 mb-8">Sponsorship Preferences</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Gender Preference</label>
                            <select name="child_gender_preference" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                                <option value="either">No Preference</option>
                                <option value="boy">Boy</option>
                                <option value="girl">Girl</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">No. of children</label>
                            <input type="number" name="number_of_children" value="1" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Specific Child Name</label>
                            <input type="text" name="child_name_1" placeholder="Optional" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4">
                        </div>
                        <div class="md:col-span-3 mt-2">
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Additional Notes or Prayers</label>
                            <textarea name="comments" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-sky-500 focus:ring-sky-500 py-3 px-4" placeholder="Let us know if you have any specific requests or prayers for the children..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- ==================== STEP 4 ==================== -->
                <div id="step-section-4" x-show="step === 4" x-transition.opacity.duration.300ms style="display: none;" class="p-6 md:p-10">
                    <div class="flex justify-between items-end border-b border-sky-100 pb-4 mb-8">
                        <h2 class="text-2xl font-bold text-sky-900">Secure Payment</h2>
                        <div class="flex space-x-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d6/Visa_2021.svg" class="h-6" alt="Visa">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6" alt="Mastercard">
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" x-model="sameAsContact" name="billing_same" value="1" class="form-checkbox h-5 w-5 text-sky-600 border-gray-300 rounded focus:ring-sky-500">
                            <span class="text-gray-800 font-bold">My billing address is the same as my contact address.</span>
                        </label>

                        <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                            <label class="block text-sm font-bold text-gray-800 mb-3">Credit or Debit Card Details</label>
                            <div id="card-element" class="p-4 border border-gray-300 rounded-lg bg-white shadow-inner focus-within:ring-2 focus-within:ring-sky-500 focus-within:border-sky-500 transition-all">
                                <!-- Stripe Element -->
                            </div>
                            <div id="card-errors" class="text-orange-600 text-sm mt-3 font-semibold" role="alert"></div>
                        </div>
                        
                        <div class="text-center p-4 bg-sky-50 text-sky-900 rounded-lg border border-sky-100">
                            You are about to donate <strong class="text-xl">$<span x-text="totalAmount.toFixed(2)"></span></strong> 
                            <span x-show="isRecurring">and it will recur <strong x-text="frequency"></strong>.</span>
                            <span x-show="!isRecurring">as a one-time gift.</span>
                        </div>
                    </div>
                </div>

                <!-- ==================== WIZARD CONTROLS ==================== -->
                <div class="px-6 md:px-10 py-6 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    <div>
                        <button type="button" x-show="step > 1" @click="prevStep()" class="text-sky-700 font-bold px-6 py-3 hover:text-sky-900 hover:bg-sky-100 rounded-lg transition-colors flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            Back
                        </button>
                    </div>

                    <div class="w-full sm:w-auto">
                        <!-- Next Button (Steps 1, 2, 3) -->
                        <button type="button" x-show="step < 4" @click="nextStep()" class="w-full sm:w-auto bg-sky-600 hover:bg-sky-700 text-white font-extrabold py-3 px-10 rounded-xl shadow-md text-lg transition-all transform hover:-translate-y-0.5 flex justify-center items-center">
                            Continue
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <!-- Final Submit Button (Step 4) -->
                        <input type="hidden" name="final_calculated_amount" x-bind:value="totalAmount">
                        <button id="submit-button" type="submit" x-show="step === 4" style="display:none;" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-4 px-12 rounded-xl shadow-lg text-xl transition-all transform hover:-translate-y-1 active:translate-y-0 active:scale-95 flex justify-center items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Complete Donation
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="mt-6 flex justify-center items-center text-sm text-gray-500 font-medium">
                <svg class="w-4 h-4 mr-1 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                Secured by Stripe 256-bit SSL Encryption
            </div>
        </div>
    </div>

    <!-- Stripe JS -->
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('pk_test_51TRCjuEh7S6ZJdC3yzIslKpa42XUA14R2woqXDfcgTwTKNG17vxQ1ZSEdlWeNmroHldIICwvyZyJrm44FiheIDgm00DUjwgApU');
        const elements = stripe.elements();

        const style = {
            base: {
                color: '#1f2937',
                fontFamily: '"Inter", "Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': { color: '#9ca3af' }
            },
            invalid: { color: '#ea580c', iconColor: '#ea580c' } // orange-600
        };

        const card = elements.create('card', {style: style, hidePostalCode: true});
        card.mount('#card-element');

        const form = document.getElementById('donation-form');
        const submitBtn = document.getElementById('submit-button');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;

            try {
                const {paymentMethod, error} = await stripe.createPaymentMethod('card', card);

                if (error) {
                    console.error(error); 
                    const errorElement = document.getElementById('card-errors');
                    errorElement.textContent = error.message;
                    
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `<svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg> Complete Donation`;
                } else {
                    let hiddenInput = document.getElementById('stripe_pm_id');
                    if(!hiddenInput) {
                        hiddenInput = document.createElement('input');
                        hiddenInput.setAttribute('type', 'hidden');
                        hiddenInput.setAttribute('id', 'stripe_pm_id');
                        hiddenInput.setAttribute('name', 'stripe_payment_method_id');
                        form.appendChild(hiddenInput);
                    }
                    hiddenInput.setAttribute('value', paymentMethod.id);

                    event.target.submit(); 
                }
            } catch (e) {
                console.error(e);
                submitBtn.disabled = false;
                submitBtn.innerHTML = "Error - Try Again";
            }
        });
    </script>
</x-public-layout>