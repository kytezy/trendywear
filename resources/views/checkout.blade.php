@extends('layouts.app')

@section('title', 'Checkout - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Checkout</h1>
        <p class="text-gray-600">Home / Cart / Checkout</p>
    </div>
</div>

<!-- Checkout Content -->
<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Checkout Form -->
        <div class="flex-1">
            <form action="#" method="POST">
                @csrf
                
                <!-- Shipping Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-accent text-white rounded-full flex items-center justify-center text-sm mr-3">1</span>
                        Shipping Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent" placeholder="Street address">
                        </div>
                        <div class="md:col-span-2">
                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent" placeholder="Apartment, suite, unit, etc. (optional)">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State/Province *</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                                <option value="">Select State</option>
                                <option value="NY">New York</option>
                                <option value="CA">California</option>
                                <option value="TX">Texas</option>
                                <option value="FL">Florida</option>
                                <option value="IL">Illinois</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">ZIP/Postal Code *</label>
                            <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="UK">United Kingdom</option>
                                <option value="AU">Australia</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Information -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-accent text-white rounded-full flex items-center justify-center text-sm mr-3">2</span>
                        Payment Information
                    </h2>
                    
                    <!-- Payment Methods -->
                    <div class="flex gap-4 mb-6">
                        <label class="flex-1 border-2 border-accent rounded-lg p-4 cursor-pointer bg-accent bg-opacity-5">
                            <input type="radio" name="payment_method" value="card" checked class="mr-2">
                            <i class="fas fa-credit-card mr-2"></i> Credit Card
                        </label>
                        <label class="flex-1 border-2 border-gray-200 rounded-lg p-4 cursor-pointer hover:border-gray-300">
                            <input type="radio" name="payment_method" value="paypal" class="mr-2">
                            <i class="fab fa-paypal mr-2"></i> PayPal
                        </label>
                    </div>
                    
                    <!-- Credit Card Form -->
                    <div id="card-payment">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Card Number *</label>
                            <input type="text" placeholder="1234 5678 9012 3456" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Expiry Date *</label>
                                <input type="text" placeholder="MM/YY" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">CVV *</label>
                                <input type="text" placeholder="123" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Name on Card *</label>
                            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-accent">
                        </div>
                    </div>
                </div>
                
                <!-- Order Review -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <span class="w-8 h-8 bg-accent text-white rounded-full flex items-center justify-center text-sm mr-3">3</span>
                        Order Review
                    </h2>
                    
                    <!-- Order Items -->
                    <div class="space-y-4 mb-6">
                        <div class="flex gap-4 pb-4 border-b border-gray-100">
                            <div class="w-16 h-20 bg-gray-100 rounded overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=100&h=100&fit=crop" alt="Product" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-medium">Classic Denim Jacket</h4>
                                <p class="text-sm text-gray-500">Size: M | Color: Blue</p>
                            </div>
                            <div class="text-right">
                                <span class="font-medium">$89.99</span>
                                <p class="text-sm text-gray-500">Qty: 1</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-16 h-20 bg-gray-100 rounded overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=100&h=100&fit=crop" alt="Product" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-medium">Cotton T-Shirt</h4>
                                <p class="text-sm text-gray-500">Size: L | Color: White</p>
                            </div>
                            <div class="text-right">
                                <span class="font-medium">$49.98</span>
                                <p class="text-sm text-gray-500">Qty: 2</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Save Information -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" class="mr-2 rounded text-accent focus:ring-accent">
                            <span class="text-gray-600">Save this information for next time</span>
                        </label>
                    </div>
                    
                    <!-- Place Order Button -->
                    <button type="submit" class="w-full px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                        Place Order - $141.17
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div class="w-full lg:w-96">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal (3 items)</span>
                        <span class="font-semibold">$139.97</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold text-green-600">Free</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold">$11.20</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-semibold text-green-600">-$10.00</span>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-lg font-bold text-gray-900">$141.17</span>
                    </div>
                </div>
                
                <!-- Trust Badges -->
                <div class="space-y-3 text-center text-sm text-gray-500">
                    <div class="flex items-center justify-center gap-2">
                        <i class="fas fa-lock text-green-600"></i>
                        <span>Secure SSL Encryption</span>
                    </div>
                    <div class="flex items-center justify-center gap-2">
                        <i class="fas fa-shield-alt text-green-600"></i>
                        <span>100% Buyer Protection</span>
                    </div>
                    <div class="flex items-center justify-center gap-2">
                        <i class="fas fa-undo text-green-600"></i>
                        <span>Easy Returns</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
