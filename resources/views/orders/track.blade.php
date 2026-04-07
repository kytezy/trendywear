@extends('layouts.app')

@section('title', 'Track Your Order - TrendyWear')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-center mb-8">Track Your Order</h1>
            
            <!-- Search Form -->
            <div class="bg-white rounded-xl shadow-sm p-8 mb-8">
                <form action="{{ route('orders.track.post') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="order_number" class="block text-sm font-medium text-gray-700 mb-2">Order Number</label>
                        <input type="text" name="order_number" id="order_number" value="{{ $orderNumber ?? old('order_number') }}" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent"
                            placeholder="e.g., TW20240101123456" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent"
                            placeholder="Enter your email address" required>
                    </div>
                    <button type="submit" class="w-full bg-accent text-white py-3 px-6 rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                        Track Order
                    </button>
                </form>
            </div>

            @if(isset($error))
            <div class="bg-red-50 border border-red-200 text-red-700 px-6-lg mb py-4 rounded-8">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ $error }}
                </div>
            </div>
            @endif

            <!-- Order Details -->
            @if($order)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <!-- Order Header -->
                <div class="bg-gray-900 text-white px-8 py-6">
                    <div class="flex flex-wrap justify-between items-center gap-4">
                        <div>
                            <p class="text-sm text-gray-400">Order Number</p>
                            <p class="text-xl font-bold">{{ $order->order_number }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-400">Order Date</p>
                            <p class="font-medium">{{ $order->ordered_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Status Timeline -->
                <div class="px-8 py-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-6">Order Status</h3>
                    <div class="flex items-center justify-between">
                        @php
                        $statuses = [
                            'pending' => ['Pending', 'pending'],
                            'processing' => ['Processing', 'pending'],
                            'shipped' => ['Shipped', 'pending'],
                            'delivered' => ['Delivered', 'pending']
                        ];
                        $currentStatus = $order->status;
                        $statusOrder = ['pending', 'processing', 'shipped', 'delivered'];
                        $currentIndex = array_search($currentStatus, $statusOrder);
                        @endphp

                        @foreach($statusOrder as $index => $status)
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center 
                                {{ $index <= $currentIndex ? 'bg-accent text-white' : 'bg-gray-200 text-gray-400' }}">
                                @if($index < $currentIndex)
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                @else
                                <span class="text-sm font-bold">{{ $index + 1 }}</span>
                                @endif
                            </div>
                            <p class="text-xs mt-2 {{ $index <= $currentIndex ? 'text-gray-900 font-medium' : 'text-gray-400' }}">
                                {{ ucfirst($status) }}
                            </p>
                        </div>
                        @if($index < count($statusOrder) - 1)
                        <div class="flex-1 h-1 mx-2 {{ $index < $currentIndex ? 'bg-accent' : 'bg-gray-200' }}"></div>
                        @endif
                        @endforeach
                    </div>
                </div>

                <!-- Order Items -->
                <div class="px-8 py-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Order Items</h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $item->product_name }}</h4>
                                <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                            </div>
                            <div class="font-semibold">${{ number_format($item->quantity * $item->price, 2) }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="px-8 py-6 bg-gray-50">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span>${{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Discount</span>
                            <span class="text-green-600">-${{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span>{{ $order->shipping_cost > 0 ? '$' . number_format($order->shipping_cost, 2) : 'Free' }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span>${{ number_format($order->tax_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                            <span>Total</span>
                            <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                @if($order->shippingAddress)
                <div class="px-8 py-6">
                    <h3 class="text-lg font-semibold mb-4">Shipping Address</h3>
                    <div class="text-gray-600">
                        <p>{{ $order->shippingAddress->name }}</p>
                        <p>{{ $order->shippingAddress->address_line1 }}</p>
                        @if($order->shippingAddress->address_line2)
                        <p>{{ $order->shippingAddress->address_line2 }}</p>
                        @endif
                        <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}</p>
                        <p>{{ $order->shippingAddress->country }}</p>
                        <p class="mt-2">Phone: {{ $order->shippingAddress->phone }}</p>
                    </div>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
