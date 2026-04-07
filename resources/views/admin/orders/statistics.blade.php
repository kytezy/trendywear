@extends('admin.layouts.app')

@section('page-title', 'Order Statistics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Order Statistics</h2>
            <p class="text-gray-500">Overview of order performance</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Today's Orders</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['todayOrders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Today's Revenue</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">${{ number_format($stats['todayRevenue'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">This Month Orders</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['monthOrders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">This Month Revenue</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">${{ number_format($stats['monthRevenue'], 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">This Week</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Orders</span>
                    <span class="font-semibold text-gray-900">{{ $stats['weekOrders'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Revenue</span>
                    <span class="font-semibold text-gray-900">${{ number_format($stats['weekRevenue'], 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">All Time</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Total Orders</span>
                    <span class="font-semibold text-gray-900">{{ $stats['totalOrders'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Total Revenue</span>
                    <span class="font-semibold text-gray-900">${{ number_format($stats['totalRevenue'], 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pending Orders</h3>
        
        @if($pendingOrders->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($pendingOrders as $order)
                    <tr>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900">{{ $order->order_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-900">{{ $order->user->name ?? 'Guest' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900">${{ number_format($order->total, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-500">{{ $order->ordered_at->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-accent hover:text-accent-hover">
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500 text-center py-8">No pending orders</p>
        @endif
    </div>
</div>
@endsection
