@extends('admin.layouts.app')

@section('page-title', 'User Details')

@section('content')
<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Profile Information</h3>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="text-accent hover:text-accent-hover">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                        <span class="text-2xl font-semibold text-gray-600">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h4 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h4>
                        <p class="text-gray-500">{{ $user->email }}</p>
                        <div class="mt-2">
                            @if($user->role === 'super_admin')
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Super Admin</span>
                            @elseif($user->is_admin)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Admin</span>
                            @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">User</span>
                            @endif
                            @if($user->email_verified_at)
                            <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Verified</span>
                            @else
                            <span class="ml-2 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Unverified</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Member Since</p>
                        <p class="font-medium text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email Verified</p>
                        <p class="font-medium text-gray-900">{{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y') : 'Not verified' }}</p>
                    </div>
                </div>
            </div>

            <!-- User Orders -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Orders</h3>
                
                @if($user->orders->count() > 0)
                <div class="space-y-3">
                    @foreach($user->orders as $order)
                    <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                        <div>
                            <p class="font-medium text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">{{ $order->ordered_at->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-900">${{ number_format($order->total, 2) }}</p>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($order->status === 'delivered') bg-green-100 text-green-800
                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-500 text-center py-4">No orders yet</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Stats -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Total Orders</span>
                        <span class="font-medium text-gray-900">{{ $userStats['totalOrders'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Completed</span>
                        <span class="font-medium text-gray-900">{{ $userStats['completedOrders'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Pending</span>
                        <span class="font-medium text-gray-900">{{ $userStats['pendingOrders'] }}</span>
                    </div>
                    <div class="flex justify-between pt-4 border-t border-gray-200">
                        <span class="text-gray-500">Total Spent</span>
                        <span class="font-semibold text-gray-900">${{ number_format($userStats['totalSpent'], 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-3">
                    @if($user->id !== auth()->id())
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="block w-full px-4 py-2 text-center border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Edit User
                    </a>
                    
                    <form action="{{ route('admin.users.toggle-admin', $user->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="block w-full px-4 py-2 text-center {{ $user->is_admin ? 'border border-red-300 rounded-lg text-red-600 hover:bg-red-50' : 'border border-blue-300 rounded-lg text-blue-600 hover:bg-blue-50' }} transition-colors">
                            {{ $user->is_admin ? 'Remove Admin Access' : 'Make Admin' }}
                        </button>
                    </form>

                    @if(!$user->email_verified_at)
                    <form action="{{ route('admin.users.verify-email', $user->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="block w-full px-4 py-2 text-center border border-green-300 rounded-lg text-green-600 hover:bg-green-50 transition-colors">
                            Verify Email
                        </button>
                    </form>
                    @endif
                    @else
                    <p class="text-gray-500 text-sm text-center">This is your account</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
