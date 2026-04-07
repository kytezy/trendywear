<!-- Payment Method Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Payment Method</h2>
    
    <form action="{{ route('checkout.payment') }}" method="POST">
        @csrf
        
        <!-- Payment Methods -->
        <div class="space-y-4 mb-8">
            <!-- Cash on Delivery -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? 'cod') === 'cod' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="cod" 
                        {{ ($checkoutData['payment_method'] ?? 'cod') === 'cod' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">Cash on Delivery (COD)</span>
                        <p class="text-sm text-gray-500">Pay when you receive your order</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </label>
            
            <!-- Credit/Debit Card -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? '') === 'card' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="card" 
                        {{ ($checkoutData['payment_method'] ?? '') === 'card' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">Credit / Debit Card</span>
                        <p class="text-sm text-gray-500">Visa, Mastercard, American Express</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </label>
            
            <!-- UPI -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? '') === 'upi' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="upi" 
                        {{ ($checkoutData['payment_method'] ?? '') === 'upi' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">UPI</span>
                        <p class="text-sm text-gray-500">Pay using UPI apps (Google Pay, PhonePe, Paytm)</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </label>
            
            <!-- Net Banking -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? '') === 'netbanking' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="netbanking" 
                        {{ ($checkoutData['payment_method'] ?? '') === 'netbanking' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">Net Banking</span>
                        <p class="text-sm text-gray-500">Direct bank transfer</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
            </label>
            
            <!-- Wallet -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? '') === 'wallet' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="wallet" 
                        {{ ($checkoutData['payment_method'] ?? '') === 'wallet' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">Digital Wallet</span>
                        <p class="text-sm text-gray-500">Paytm, Amazon Pay, etc.</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </label>
            
            <!-- GCash -->
            <label class="flex items-center justify-between border-2 rounded-lg p-4 cursor-pointer transition-colors {{ ($checkoutData['payment_method'] ?? '') === 'gcash' ? 'border-accent bg-accent bg-opacity-5' : 'border-gray-200 hover:border-gray-300' }}">
                <div class="flex items-center">
                    <input type="radio" name="payment_method" value="gcash" 
                        {{ ($checkoutData['payment_method'] ?? '') === 'gcash' ? 'checked' : '' }}
                        class="mr-4">
                    <div>
                        <span class="font-medium">GCash</span>
                        <p class="text-sm text-gray-500">Pay using GCash mobile wallet</p>
                    </div>
                </div>
                <svg class="w-8 h-8 text-blue-500" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                </svg>
            </label>
        </div>
        
        @error('payment_method')
            <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <!-- Card Details (shown when card is selected) -->
        <div id="card-details" class="{{ ($checkoutData['payment_method'] ?? '') === 'card' ? '' : 'hidden' }}">
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Card Number</label>
                    <input type="text" placeholder="1234 5678 9012 3456" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date</label>
                        <input type="text" placeholder="MM/YY" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">CVV</label>
                        <input type="text" placeholder="123" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Name on Card</label>
                    <input type="text" placeholder="John Doe" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-8 flex justify-between">
            <a href="{{ route('checkout.index', ['step' => 'shipping']) }}" 
                class="px-6 py-3 border-2 border-gray-300 rounded-lg font-medium text-gray-700 hover:border-gray-400 transition-colors">
                Back to Shipping
            </a>
            <button type="submit" class="px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                Continue to Review
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethodInputs = document.querySelectorAll('input[name="payment_method"]');
    const cardDetails = document.getElementById('card-details');
    
    paymentMethodInputs.forEach(input => {
        input.addEventListener('change', function() {
            // Update visual styling
            paymentMethodInputs.forEach(i => {
                const label = i.closest('label');
                if (i.value === 'card') {
                    if (i.checked) {
                        label.classList.add('border-accent', 'bg-accent', 'bg-opacity-5');
                        label.classList.remove('border-gray-200');
                    } else {
                        label.classList.remove('border-accent', 'bg-accent', 'bg-opacity-5');
                        label.classList.add('border-gray-200');
                    }
                }
            });
            
            // Show/hide card details
            if (this.value === 'card') {
                cardDetails.classList.remove('hidden');
            } else {
                cardDetails.classList.add('hidden');
            }
        });
    });
});
</script>
