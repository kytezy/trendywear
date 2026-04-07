@extends('layouts.app')

@section('title', 'My Account - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">My Account</h1>
        <p class="text-gray-600">Home / Account</p>
    </div>
</div>

<!-- Account Content -->
<div class="container mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-user text-2xl text-gray-400"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900">John Doe</h3>
                    <p class="text-gray-500 text-sm">john@example.com</p>
                </div>
                <nav class="space-y-2">
                    <a href="{{ route('account') }}" class="flex items-center px-4 py-3 bg-accent bg-opacity-10 text-accent rounded-lg">
                        <i class="fas fa-user mr-3"></i> Dashboard
                    </a>
                    <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-box mr-3"></i> Orders
                    </a>
                    <a href="{{ route('wishlist') }}" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-heart mr-3"></i> Wishlist
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-map-marker-alt mr-3"></i> Addresses
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-credit-card mr-3"></i> Payment Methods
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                        <i class="fas fa-cog mr-3"></i> Settings
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg">
                            <i class="fas fa-sign-out-alt mr-3"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Welcome Banner -->
            <div class="bg-gradient-to-r from-accent to-pink-600 rounded-xl p-8 text-white">
                <h2 class="text-2xl font-bold mb-2">Welcome back, John!</h2>
                <p class="opacity-90">From your account dashboard you can view your recent orders, manage your shipping addresses, and edit your password and account details.</p>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                            <i class="fas fa-shopping-bag text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">5</h3>
                    <p class="text-gray-500">Total Orders</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-red-600">
                            <i class="fas fa-heart text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">3</h3>
                    <p class="text-gray-500">Wishlist Items</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">2</h3>
                    <p class="text-gray-500">Saved Addresses</p>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Orders</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left py-3 text-gray-600 font-medium">Order</th>
                                <th class="text-left py-3 text-gray-600 font-medium">Date</th>
                                <th class="text-left py-3 text-gray-600 font-medium">Status</th>
                                <th class="text-left py-3 text-gray-600 font-medium">Total</th>
                                <th class="text-left py-3 text-gray-600 font-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-gray-50">
                                <td class="py-4 font-medium">#TW-2024-001</td>
                                <td class="py-4 text-gray-600">Jan 15, 2024</td>
                                <td class="py-4"><span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">Delivered</span></td>
                                <td class="py-4 font-medium">$141.17</td>
                                <td class="py-4"><a href="#" class="text-accent hover:text-accent-hover">View</a></td>
                            </tr>
                            <tr class="border-b border-gray-50">
                                <td class="py-4 font-medium">#TW-2024-002</td>
                                <td class="py-4 text-gray-600">Jan 10, 2024</td>
                                <td class="py-4"><span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm">Processing</span></td>
                                <td class="py-4 font-medium">$89.99</td>
                                <td class="py-4"><a href="#" class="text-accent hover:text-accent-hover">View</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
