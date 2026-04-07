@extends('layouts.app')

@section('title', 'Order Confirmed - TrendyWear')

@section('content')
<!-- Success Section -->
<div class="min-h-[60vh] flex items-center justify-center py-16">
    <div class="container mx-auto px-4 text-center">
        <!-- Success Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Thank You for Your Order!</h1>
        <p class="text-gray-600 text-lg mb-2">Your order has been placed successfully.</p>
        <p class="text-gray-500 mb-8">Order Number: <span class="font-semibold text-gray-900">{{ $order->order_number }}</span></p>
        
        <p class="text-gray-600 max-w-2xl mx-auto mb-8">
            We've sent a confirmation email to your inbox with all the details of your order. 
            You can track your order status in your account dashboard.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('orders.show', $order->id) }}" class="px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                View Order Details
            </a>
            <a href="{{ route('products.index') }}" class="px-8 py-4 border-2 border-gray-300 rounded-lg font-semibold hover:border-accent hover:text-accent transition-colors">
                Continue Shopping
            </a>
        </div>
    </div>
</div>

<!-- Order Details Card -->
<div class="container mx-auto px-4 pb-16">
    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Shipping Address -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Shipping Address</h2>
                @if($order->shippingAddress)
                <p class="text-gray-600">
                    <strong>{{ $order->shippingAddress->name }}</strong><br>
                    {{ $order->shippingAddress->address_line1 }}<br>
                    @if($order->shippingAddress->address_line2)
                        {{ $order->shippingAddress->address_line2 }}<br>
                    @endif
                    {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}<br>
                    {{ $order->shippingAddress->country }}
                </p>
                @else
                <p class="text-gray-500">No shipping address provided</p>
                @endif
            </div>

            <!-- Order Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Order Information</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order Status</span>
                        <span @class([
                            'px-2 py-1 rounded-full text-xs font-medium',
                            'bg-yellow-100 text-yellow-800' => $order->status === 'pending',
                            'bg-blue-100 text-blue-800' => $order->status === 'processing',
                            'bg-purple-100 text-purple-800' => $order->status === 'shipped',
                            'bg-green-100 text-green-800' => $order->status === 'delivered',
                            'bg-red-100 text-red-800' => $order->status === 'cancelled',
                            'bg-gray-100 text-gray-800' => !in_array($order->status, ['pending', 'processing', 'shipped', 'delivered', 'cancelled']),
                        ])>
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Method</span>
                        <span class="font-medium">{{ ucfirst($order->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Status</span>
                        <span @class([
                            'px-2 py-1 rounded-full text-xs font-medium',
                            'bg-green-100 text-green-800' => $order->payment_status === 'paid',
                            'bg-yellow-100 text-yellow-800' => $order->payment_status === 'pending',
                            'bg-red-100 text-red-800' => $order->payment_status === 'failed',
                            'bg-gray-100 text-gray-800' => $order->payment_status === 'refunded' || !in_array($order->payment_status, ['paid', 'pending', 'failed', 'refunded']),
                        ])>
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order Date</span>
                        <span class="font-medium">{{ $order->ordered_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Order Items</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex gap-4 py-4 border-b border-gray-100 last:border-0">
                    <div class="w-20 h-24 bg-gray-100 rounded overflow-hidden shrink-0">
                        @if($item->product_image)
                        <img src="{{ $item->product_image }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="font-medium">{{ $item->product_name }}</h4>
                        @if($item->product_sku)
                        <p class="text-sm text-gray-500">SKU: {{ $item->product_sku }}</p>
                        @endif
                        <p class="text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-medium">${{ number_format($item->subtotal, 2) }}</p>
                        <p class="text-sm text-gray-500">${{ number_format($item->price, 2) }} each</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Order Totals -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-8">
            <div class="max-w-sm ml-auto">
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-medium {{ $order->shipping_cost == 0 ? 'text-green-600' : '' }}">
                            {{ $order->shipping_cost == 0 ? 'Free' : '$' . number_format($order->shipping_cost, 2) }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-medium">${{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-medium text-green-600">-${{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between pt-3 border-t border-gray-200 mt-3">
                        <span class="font-bold text-lg">Total</span>
                        <span class="font-bold text-xl text-gray-900">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
