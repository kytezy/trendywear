@extends('layouts.app')

@section('title', 'Returns & Exchanges - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Returns & Exchanges</h1>
        <p class="text-gray-600">Home / Returns & Exchanges</p>
    </div>
</div>

<!-- Returns Content -->
<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Our Return Policy</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">
                We want you to love your purchase. If you're not completely satisfied, you may return most items within 30 days of delivery for a full refund or exchange.
            </p>
            <p class="text-gray-600">
                Items must be unworn, unwashed, and in their original condition with all tags attached.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">How to Return</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <ol class="list-decimal list-inside space-y-4 text-gray-600">
                <li>Log into your account and go to Order History</li>
                <li>Select the order containing the item(s) you wish to return</li>
                <li>Click "Return Item" and follow the prompts</li>
                <li>Print the prepaid return label (for domestic orders)</li>
                <li>Package your item(s) securely and attach the label</li>
                <li>Drop off at your nearest shipping location</li>
            </ol>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Refund Timeline</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">
                Once we receive your return, please allow 5-7 business days for processing. 
                Refunds will be credited to your original payment method within 2-3 billing cycles.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Exchanges</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600">
                To exchange an item for a different size or color, simply return the original item and place a new order. 
                This ensures you get your desired item quickly without waiting for the exchange process.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Non-Returnable Items</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-600 mb-4">The following items cannot be returned:</p>
            <ul class="list-disc list-inside space-y-2 text-gray-600">
                <li>Intimate apparel and swimwear</li>
                <li>Sale items marked as "Final Sale"</li>
                <li>Personalized or custom-made items</li>
                <li>Gift cards</li>
            </ul>
        </div>
    </div>
</div>
@endsection
