@extends('layouts.app')

@section('title', 'Categories - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Shop by Category</h1>
        <p class="text-gray-600">Home / Categories</p>
    </div>
</div>

<!-- Categories Grid -->
<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
        <a href="{{ route('categories.show', $category->slug) }}" class="group relative rounded-xl overflow-hidden bg-gray-100">
            @if($category->image_url)
            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
            @else
            <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <span class="text-4xl font-bold text-gray-400">{{ substr($category->name, 0, 1) }}</span>
            </div>
            @endif
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-white group-hover:text-accent transition-colors">{{ $category->name }}</h3>
                    @if($category->children && $category->children->count() > 0)
                    <p class="text-white text-sm mt-2">{{ $category->children->count() }} subcategories</p>
                    @endif
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full text-center py-12">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No categories found</h3>
            <p class="text-gray-500">Categories will appear here once added.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
