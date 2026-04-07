@extends('layouts.app')

@section('title', 'Shipping Information - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Shipping Information</h1>
        <p class="text-gray-600">Home / Shipping Information</p>
    </div>
</div>

<!-- Shipping Content -->
<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Delivery Options</h2>
        
        <!-- Shipping Methods -->
        <div class="space-y-6 mb-12">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">Standard Shipping</h3>
                    <span class="text-accent font-bold">Free</span>
                </div>
                <p class="text-gray-600">5-7 business days</p>
                <p class="text-gray-500 text-sm mt-2">Free on orders over $50</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">Express Shipping</h3>
                    <span class="text-accent font-bold">$9.99</span>
                </div>
                <p class="text-gray-600">2-3 business days</p>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">Next Day Delivery</h3>
                    <span class="text-accent font-bold">$19.99</span>
                </div>
                <p class="text-gray-600">Next business day (orders before 2 PM)</p>
            </div>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Shipping Destinations</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">We currently ship to the following locations:</p>
            <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 text-gray-600">
                <li>• United States</li>
                <li>• Canada</li>
                <li>• United Kingdom</li>
                <li>• Australia</li>
                <li>• European Union</li>
                <li>• Japan</li>
            </ul>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Tracking Your Order</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">
                Once your order ships, you'll receive an email with a tracking number. 
                You can also track your order by visiting our 
                <a href="{{ route('orders.track') }}" class="text-accent hover:underline">Order Tracking</a> page.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">International Shipping</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-600 mb-4">
                International orders may be subject to customs duties and taxes, which are the responsibility of the recipient.
                These charges vary by country and will be collected upon delivery.
            </p>
        </div>
    </div>
</div>
@endsection
