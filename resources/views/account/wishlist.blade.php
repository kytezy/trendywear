@extends('layouts.app')

@section('title', 'My Wishlist - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">My Wishlist</h1>
        <p class="text-gray-600">Home / Wishlist</p>
    </div>
</div>

<!-- Wishlist Content -->
<div class="container mx-auto px-4 py-16">
    @if(count($wishlistItems ?? []) > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @component('components.product-card', [
            'name' => 'Classic White Shirt',
            'price' => 49.99,
            'rating' => 4.5,
            'reviews' => 128,
            'category' => 'Men',
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=500&fit=crop'
        ])
        @endcomponent
        
        @component('components.product-card', [
            'name' => 'Summer Floral Dress',
            'price' => 69.99,
            'isNew' => true,
            'rating' => 5,
            'reviews' => 45,
            'category' => 'Women',
            'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=500&fit=crop'
        ])
        @endcomponent
        
        @component('components.product-card', [
            'name' => 'Denim Jacket',
            'price' => 89.99,
            'rating' => 4.3,
            'reviews' => 89,
            'category' => 'Men',
            'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400&h=500&fit=crop'
        ])
        @endcomponent
    </div>
    @else
    <div class="text-center py-16">
        <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Your wishlist is empty</h2>
        <p class="text-gray-600 mb-8">Save your favorite items to your wishlist to purchase later.</p>
        <a href="{{ route('products.index') }}" class="inline-block px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
