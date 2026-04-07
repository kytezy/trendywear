@extends('layouts.app')

@section('title', 'Checkout - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
        <p class="text-gray-600">Home / Cart / Checkout</p>
    </div>
</div>

<!-- Checkout Progress -->
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-center space-x-4">
            <!-- Step 1: Shipping -->
            <div class="flex items-center {{ in_array($step, ['shipping', 'payment', 'summary']) ? 'text-accent' : ($step === 'success' ? 'text-green-500' : 'text-gray-400') }}">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold {{ $step === 'shipping' ? 'bg-accent text-white' : ($step === 'success' ? 'bg-green-500 text-white' : 'bg-gray-200') }}">1</span>
                <span class="ml-2 text-sm font-medium">Shipping</span>
            </div>
            <div class="w-12 h-0.5 {{ in_array($step, ['payment', 'summary']) ? 'bg-accent' : ($step === 'success' ? 'bg-green-500' : 'bg-gray-200') }}"></div>
            
            <!-- Step 2: Payment -->
            <div class="flex items-center {{ in_array($step, ['payment', 'summary']) ? 'text-accent' : ($step === 'success' ? 'text-green-500' : 'text-gray-400') }}">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold {{ $step === 'payment' ? 'bg-accent text-white' : ($step === 'success' ? 'bg-green-500 text-white' : 'bg-gray-200') }}">2</span>
                <span class="ml-2 text-sm font-medium">Payment</span>
            </div>
            <div class="w-12 h-0.5 {{ $step === 'summary' ? 'bg-accent' : ($step === 'success' ? 'bg-green-500' : 'bg-gray-200') }}"></div>
            
            <!-- Step 3: Review -->
            <div class="flex items-center {{ $step === 'summary' ? 'text-accent' : ($step === 'success' ? 'text-green-500' : 'text-gray-400') }}">
                <span class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold {{ $step === 'summary' ? 'bg-accent text-white' : ($step === 'success' ? 'bg-green-500 text-white' : 'bg-gray-200') }}">3</span>
                <span class="ml-2 text-sm font-medium">Review</span>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Content -->
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Form Area -->
        <div class="flex-1">
            @if($step === 'shipping')
                @include('checkout.partials.shipping-form')
            @elseif($step === 'payment')
                @include('checkout.partials.payment-form')
            @elseif($step === 'summary')
                @include('checkout.partials.summary-form')
            @endif
        </div>

        <!-- Order Summary Sidebar -->
        <div class="w-full lg:w-96">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-4">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <!-- Cart Items -->
                <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                    @forelse($cartItems as $item)
                        <div class="flex gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded overflow-hidden shrink-0">
                                @if($item['image'])
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-sm truncate">{{ $item['name'] }}</h4>
                                <p class="text-xs text-gray-500">Qty: {{ $item['quantity'] }}</p>
                            </div>
                            <div class="text-sm font-medium">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">No items in cart</p>
                    @endforelse
                </div>

                <!-- Coupon Code -->
                <div class="mb-6">
                    <form action="{{ route('checkout.apply-coupon') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Coupon code" 
                            value="{{ $checkoutData['coupon_code'] ?? '' }}"
                            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-accent">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700">
                            Apply
                        </button>
                    </form>
                </div>

                <!-- Totals -->
                <div class="space-y-3 border-t pt-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal ({{ $summary['item_count'] }} items)</span>
                        <span class="font-medium">${{ number_format($summary['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-medium {{ $summary['free_shipping'] ? 'text-green-600' : '' }}">
                            {{ $summary['free_shipping'] ? 'Free' : '$' . number_format($summary['shipping'], 2) }}
                        </span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium">${{ number_format($summary['tax'], 2) }}</span>
                    </div>
                    @if($summary['discount'] > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-medium text-green-600">-${{ number_format($summary['discount'], 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="font-bold text-xl text-gray-900">${{ number_format($summary['total'], 2) }}</span>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="mt-6 space-y-2 text-xs text-gray-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Secure SSL Encryption</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>100% Buyer Protection</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
