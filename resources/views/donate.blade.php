<x-public-layout>
    <!-- Alpine.js to handle all the dynamic calculations and toggles -->
    <div x-data="{ 
        isRecurring: true,
        frequency: 'monthly',
        duration: 'until_stopped',
        amount: 40,
        customAmount: '',
        coverFee: false,
        isAnonymous: false,
        sameAsContact: true,
        
        get baseAmount() { 
            return this.amount === 'custom' ? (parseFloat(this.customAmount) || 0) : this.amount; 
        },
        get processingFee() { 
            // Standard Stripe fee calculation (2.9% + $0.30) for simulation
            return this.baseAmount > 0 ? ((this.baseAmount * 0.029) + 0.30) : 0; 
        },
        get totalAmount() { 
            return this.coverFee ? (this.baseAmount + this.processingFee) : this.baseAmount; 
        }
    }" class="bg-gray-100 min-h-screen py-12 font-sans text-gray-800">

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Support a Child Today</h1>
                <p class="text-gray-600">Your sponsorship provides a child with education, food, and holistic care.</p>
            </div>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 shadow-sm" role="alert">
                    <p class="font-bold">Please correct the following errors:</p>
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 shadow-sm">
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
@if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8">
        {{ session('success') }}
    </div>
@endif
@if ($errors->any())
    <div class="bg-red-500 text-white p-4 mb-6 rounded-lg">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="{{ route('donate.process') }}" method="POST" id="donation-form" class="space-y-8">
                @csrf

                <!-- SECTION 1: Your Donation Amount -->
                <div class="bg-white border border-gray-200 rounded-sm shadow-sm">
                    <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-gray-800">Your Donation Amount</h2>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Recurring Checkbox -->
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" x-model="isRecurring" name="is_recurring" value="1" class="form-checkbox h-5 w-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-gray-700 font-medium">YES! I'd like to make my donation a recurring gift.</span>
                        </label>

                        <!-- Frequency Dropdowns -->
                        <div x-show="isRecurring" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Frequency of Donations</label>
                                <select x-model="frequency" name="frequency" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500 py-2 px-3">
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="yearly">Yearly</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Total # of Donations</label>
                                <select x-model="duration" name="duration" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500 py-2 px-3">
                                    <option value="until_stopped">Until Stopped</option>
                                    <option value="12_times">12 Times</option>
                                    <option value="24_times">24 Times</option>
                                </select>
                            </div>
                        </div>

                        <p x-show="isRecurring" class="text-gray-600 text-sm italic">Your first donation will occur <strong>today</strong>, and happen <strong x-text="frequency.charAt(0).toUpperCase() + frequency.slice(1)"></strong> on this day.</p>

                        <!-- Tiers -->
                        <div class="space-y-3 pt-4">
                            <div x-show="frequency === 'monthly' || !isRecurring">
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="40" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$40</strong> - Monthly sponsorship for one child</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="80" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$80</strong> - Monthly sponsorship for two children</span>
                                </label>
                            </div>

                            <div x-show="frequency === 'quarterly' && isRecurring">
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="120" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$120</strong> - Quarterly sponsorship for one child</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="240" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$240</strong> - Quarterly sponsorship for two children</span>
                                </label>
                            </div>

                            <div x-show="frequency === 'yearly' && isRecurring">
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="480" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$480</strong> - Yearly sponsorship of one child</span>
                                </label>
                                <label class="flex items-center space-x-3 cursor-pointer p-2 hover:bg-gray-50 rounded">
                                    <input type="radio" x-model="amount" value="960" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                    <span><strong>$960</strong> - Yearly sponsorship for two children</span>
                                </label>
                            </div>

                            <label class="flex items-center space-x-3 cursor-pointer p-2">
                                <input type="radio" x-model="amount" value="custom" class="h-4 w-4 text-red-600 focus:ring-red-500">
                                <span class="font-bold">Other</span>
                                <div class="relative flex items-center">
                                    <span class="absolute left-3 text-gray-500">$</span>
                                    <input type="number" x-model="customAmount" :disabled="amount !== 'custom'" class="pl-7 pr-3 py-1 border border-gray-300 rounded w-32 focus:border-red-500 focus:ring-red-500 disabled:bg-gray-100" placeholder="0.00">
                                </div>
                            </label>
                        </div>

                        <!-- Add-ons -->
                        <div class="space-y-3 pt-6 border-t border-gray-100">
                            <label class="flex items-start space-x-3 cursor-pointer">
                                <input type="checkbox" x-model="coverFee" name="cover_fee" class="mt-1 form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                <div>
                                    <span class="text-gray-700">Yes, I would like to include the additional processing fee <strong x-text="'$' + processingFee.toFixed(2)"></strong> with my donation.</span>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 cursor-pointer pt-2">
                                <input type="checkbox" x-model="isAnonymous" name="is_anonymous" class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                                <span class="text-gray-700">I would like to make my donation anonymously.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: Your Contact Information -->
                <div class="bg-white border border-gray-200 rounded-sm shadow-sm">
                    <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-gray-800">Your Contact Information</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">First Name *</label>
                            <input type="text" name="first_name" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Last Name *</label>
                            <input type="text" name="last_name" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Business Name</label>
                            <input type="text" name="business_name" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Email *</label>
                            <input type="email" name="email" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Phone</label>
                            <input type="tel" name="phone" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-600 mb-1">Address Line 1 *</label>
                            <input type="text" name="address_1" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Address Line 2</label>
                            <input type="text" name="address_2" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">City *</label>
                            <input type="text" name="city" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">State *</label>
                            <input type="text" name="state" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Zip *</label>
                            <input type="text" name="zip" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Country / Region</label>
                            <select name="country" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3">
                                <option value="USA">USA</option>
                                <option value="Kenya">Kenya</option>
                                <option value="UK">United Kingdom</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: Sponsored Child Information -->
                <div class="bg-white border border-gray-200 rounded-sm shadow-sm">
                    <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-gray-800">Sponsored Child Information</h2>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Gender Preference</label>
                            <select name="child_gender_preference" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                                <option value="either">Either</option>
                                <option value="boy">Boy</option>
                                <option value="girl">Girl</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">No. of children</label>
                            <input type="number" name="number_of_children" value="1" min="1" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Child Name 1</label>
                            <input type="text" name="child_name_1" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Child Name 2</label>
                            <input type="text" name="child_name_2" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Child Name 3</label>
                            <input type="text" name="child_name_3" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Child Name 4</label>
                            <input type="text" name="child_name_4" class="w-full border-gray-300 rounded-md shadow-sm py-2 px-3">
                        </div>
                    </div>
                </div>

                <!-- SECTION 4: Billing & Payment -->
                <div class="bg-white border border-gray-200 rounded-sm shadow-sm">
                    <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-gray-800">Your Billing Information</h2>
                    </div>
                    <div class="p-6 border-b border-gray-100">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" x-model="sameAsContact" name="billing_same" value="1" class="form-checkbox h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            <span class="text-gray-700">My billing information is the same as my contact information.</span>
                        </label>
                    </div>

                    <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-semibold text-gray-800">Your Payment Information</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <label class="block text-sm font-medium text-gray-700">Credit or Debit Card</label>
                        <div id="card-element" class="p-4 border border-gray-300 rounded-md bg-white shadow-sm focus-within:ring-2 focus-within:ring-red-500">
                            <!-- Stripe injected here -->
                        </div>
                        <div id="card-errors" class="text-red-600 text-xs mt-2 italic font-semibold" role="alert"></div>
                        
                        <div class="flex items-center space-x-4 pt-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d6/Visa_2021.svg" class="h-6 opacity-70" alt="Visa">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-6 opacity-70" alt="Mastercard">
                        </div>
                    </div>

                    <!-- Additional Comments -->
                    <div class="p-6 border-t border-gray-200 bg-gray-50">
                        <label class="block text-sm text-gray-600 mb-1 font-medium">Additional Comments</label>
                        <textarea name="comments" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 py-2 px-3" placeholder="Special requests..."></textarea>
                    </div>
                </div>

                <!-- Final Submission Block -->
                <div class="mt-8 flex flex-col items-end space-y-4">
                    <input type="hidden" name="final_calculated_amount" x-bind:value="totalAmount">
                    <div class="text-sm text-gray-500 italic">Secured by Stripe SSL Encryption</div>
                    <button id="submit-button" type="submit" class="bg-green-600 hover:bg-green-700 text-white font-black py-5 px-16 rounded-md shadow-lg text-xl transition-all transform hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        Complete Donation: $<span x-text="totalAmount.toFixed(2)"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('pk_test_51TRCjuEh7S6ZJdC3yzIslKpa42XUA14R2woqXDfcgTwTKNG17vxQ1ZSEdlWeNmroHldIICwvyZyJrm44FiheIDgm00DUjwgApU');
        const elements = stripe.elements();

        const style = {
            base: {
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSize: '16px',
                '::placeholder': { color: '#aab7c4' }
            },
            invalid: { color: '#fa755a', iconColor: '#fa755a' }
        };

        const card = elements.create('card', {style: style, hidePostalCode: true});
        card.mount('#card-element');

        const form = document.getElementById('donation-form');
        const submitBtn = document.getElementById('submit-button');

        form.addEventListener('submit', async (event) => {
    event.preventDefault();
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = "Communicating with Stripe...";

    try {
        const {paymentMethod, error} = await stripe.createPaymentMethod('card', card);

        if (error) {
            console.error(error); // This lets you see the error in the F12 console
            const errorElement = document.getElementById('card-errors');
            errorElement.textContent = error.message;
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = "Complete Donation";
        } else {
            // Append the token to the form
            let hiddenInput = document.getElementById('stripe_pm_id');
            if(!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('id', 'stripe_pm_id');
                hiddenInput.setAttribute('name', 'stripe_payment_method_id');
                form.appendChild(hiddenInput);
            }
            hiddenInput.setAttribute('value', paymentMethod.id);

            submitBtn.innerHTML = "Sending to Server...";
            // Use form.submit() directly on the element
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