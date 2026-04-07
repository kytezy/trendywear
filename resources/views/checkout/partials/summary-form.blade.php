<!-- Order Summary & Confirmation Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Review Your Order</h2>
    
    <!-- Shipping Information Summary -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Shipping Address</h3>
            <a href="{{ route('checkout.index', ['step' => 'shipping']) }}" class="text-sm text-accent hover:underline">Edit</a>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            @if(!empty($checkoutData['shipping']))
                @php
                    $countryAliases = [
                        'US' => 'United States',
                        'USA' => 'United States',
                        'CA' => 'Canada',
                        'UK' => 'United Kingdom',
                        'GB' => 'United Kingdom',
                        'AU' => 'Australia',
                    ];
                    $shippingCountry = trim((string) ($checkoutData['shipping']['country'] ?? ''));
                    $shippingCountryDisplay = $countryAliases[strtoupper($shippingCountry)] ?? $shippingCountry;
                @endphp
                <p class="font-medium">{{ $checkoutData['shipping']['first_name'] ?? '' }} {{ $checkoutData['shipping']['last_name'] ?? '' }}</p>
                <p class="text-gray-600">{{ $checkoutData['shipping']['address'] ?? '' }}</p>
                @if(!empty($checkoutData['shipping']['address_line2']))
                    <p class="text-gray-600">{{ $checkoutData['shipping']['address_line2'] }}</p>
                @endif
                <p class="text-gray-600">
                    {{ $checkoutData['shipping']['city'] ?? '' }}, 
                    {{ $checkoutData['shipping']['state'] ?? '' }} 
                    {{ $checkoutData['shipping']['postal_code'] ?? '' }}
                </p>
                <p class="text-gray-600">{{ $shippingCountryDisplay }}</p>
                <p class="text-gray-600 mt-2">{{ $checkoutData['shipping']['phone'] ?? '' }}</p>
            @else
                <p class="text-gray-500">No shipping address provided</p>
            @endif
        </div>
    </div>
    
    <!-- Payment Method Summary -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Payment Method</h3>
            <a href="{{ route('checkout.index', ['step' => 'payment']) }}" class="text-sm text-accent hover:underline">Edit</a>
        </div>
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="font-medium">
                @switch($checkoutData['payment_method'] ?? 'cod')
                    @case('cod')
                        Cash on Delivery (COD)
                        @break
                    @case('card')
                        Credit / Debit Card
                        @break
                    @case('gcash')
                        GCash
                        @break
                    @case('upi')
                        UPI
                        @break
                    @case('netbanking')
                        Net Banking
                        @break
                    @case('wallet')
                        Digital Wallet
                        @break
                    @default
                        Cash on Delivery (COD)
                @endswitch
            </p>
        </div>
    </div>
    
    <!-- Order Items -->
    <div class="mb-8">
        <h3 class="font-semibold text-gray-900 mb-4">Order Items</h3>
        <div class="space-y-4">
            @forelse($cartItems as $item)
                <div class="flex gap-4 py-4 border-b border-gray-100 last:border-0">
                    <div class="w-20 h-24 bg-gray-100 rounded overflow-hidden shrink-0">
                        @if($item['image'])
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium">{{ $item['name'] }}</h4>
                        <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                        <p class="text-sm text-gray-500">₱{{ number_format($item['price'], 2) }} each</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No items in cart</p>
            @endforelse
        </div>
    </div>
    
    <!-- Order Totals -->
    <div class="mb-8">
        <h3 class="font-semibold text-gray-900 mb-4">Order Summary</h3>
        <div class="bg-gray-50 rounded-lg p-4">
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-medium">₱{{ number_format($summary['subtotal'], 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping</span>
                    <span class="font-medium {{ $summary['free_shipping'] ? 'text-green-600' : '' }}">
                        {{ $summary['free_shipping'] ? 'Free' : '₱' . number_format($summary['shipping'], 2) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax (8%)</span>
                    <span class="font-medium">₱{{ number_format($summary['tax'], 2) }}</span>
                </div>
                @if($summary['discount'] > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">Discount</span>
                    <span class="font-medium text-green-600">-₱{{ number_format($summary['discount'], 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between pt-3 border-t border-gray-200 mt-3">
                    <span class="font-bold text-lg">Total</span>
                    <span class="font-bold text-lg">₱{{ number_format($summary['total'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Notes -->
    <div class="mb-8">
        <label class="block text-sm font-medium text-gray-700 mb-2">Order Notes (Optional)</label>
        <textarea name="notes" rows="3" 
            placeholder="Special instructions for delivery..."
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">{{ $checkoutData['notes'] ?? '' }}</textarea>
    </div>
    
    <!-- Terms and Conditions -->
    <form action="{{ route('checkout.summary') }}" method="POST" id="checkout-form">
        @csrf
        <input type="hidden" name="payment_method" value="{{ $checkoutData['payment_method'] ?? 'cod' }}">
        
        <div class="mb-6">
            <label class="flex items-start">
                <input type="checkbox" name="agree_terms" value="1" required
                    class="mt-1 rounded text-accent focus:ring-accent">
                <span class="ml-2 text-sm text-gray-600">
                    I agree to the <a href="{{ route('terms') }}" class="text-accent hover:underline">Terms of Service</a> 
                    and <a href="{{ route('privacy') }}" class="text-accent hover:underline">Privacy Policy</a>
                </span>
            </label>
            @error('agree_terms')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Navigation Buttons -->
        <div class="flex flex-col sm:flex-row justify-between gap-4">
            <a href="{{ route('checkout.index', ['step' => 'payment']) }}" 
                class="px-6 py-3 border-2 border-gray-300 rounded-lg font-medium text-gray-700 hover:border-gray-400 transition-colors text-center">
                Back to Payment
            </a>
            <button type="submit" class="flex-1 px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                Place Order - ₱{{ number_format($summary['total'], 2) }}
            </button>
        </div>
    </form>
</div>
