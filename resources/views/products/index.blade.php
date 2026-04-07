@extends('layouts.app')

@section('title', 'Products - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
            @if(isset($currentCategory))
                {{ $currentCategory->name }}
            @elseif(isset($search))
                Search Results for "{{ $search }}"
            @else
                Shop
            @endif
        </h1>
        <p class="text-gray-600">
            Home 
            @if(isset($currentCategory))
                / <a href="{{ route('products.index') }}" class="hover:text-accent">Products</a> 
                @foreach($currentCategory->ancestors ?? [] as $ancestor)
                    / <a href="{{ route('categories.show', $ancestor->slug) }}" class="hover:text-accent">{{ $ancestor->name }}</a>
                @endforeach
                / {{ $currentCategory->name }}
            @else
                / Products
            @endif
        </p>
    </div>
</div>

<!-- Main Content -->
<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 flex-shrink-0">
            <!-- Mobile Filter Toggle -->
            <button id="filter-toggle" class="lg:hidden w-full px-4 py-3 bg-primary text-white rounded-lg mb-4 flex items-center justify-center gap-2">
                <i class="fas fa-filter"></i> Filters
            </button>
            
            <!-- Filters -->
            <div id="filters" class="space-y-6">
                <!-- Categories -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Categories</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-accent {{ !request('category') ? 'text-accent font-medium' : '' }}">
                                All Products
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                               class="text-gray-600 hover:text-accent {{ request('category') == $category->slug ? 'text-accent font-medium' : '' }}">
                                {{ $category->name }}
                            </a>
                            @if($category->children && $category->children->count() > 0)
                            <ul class="ml-4 mt-2 space-y-2">
                                @foreach($category->children as $child)
                                <li>
                                    <a href="{{ route('products.index', ['category' => $child->slug]) }}" 
                                       class="text-gray-500 hover:text-accent text-sm {{ request('category') == $child->slug ? 'text-accent font-medium' : '' }}">
                                        {{ $child->name }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </li>
                        @endforeach
                        <li>
                            <a href="{{ route('products.index', ['category' => 'sale']) }}" 
                               class="text-gray-600 hover:text-accent {{ request('category') == 'sale' ? 'text-accent font-medium' : '' }}">
                                Sale
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" 
                               class="text-gray-600 hover:text-accent {{ request('category') == 'new-arrivals' ? 'text-accent font-medium' : '' }}">
                                New Arrivals
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Price Range -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Price Range</h3>
                    <form action="{{ route('products.index') }}" method="GET" id="price-filter-form">
                        @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('on_sale'))
                        <input type="hidden" name="on_sale" value="{{ request('on_sale') }}">
                        @endif
                        @if(request('is_new'))
                        <input type="hidden" name="is_new" value="{{ request('is_new') }}">
                        @endif
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="" class="mr-2 rounded text-accent focus:ring-accent" {{ !request('price_range') ? 'checked' : '' }}>
                                <span class="text-gray-600">All Prices</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="0-25" class="mr-2 rounded text-accent focus:ring-accent" {{ request('price_range') == '0-25' ? 'checked' : '' }}>
                                <span class="text-gray-600">Under $25</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="25-50" class="mr-2 rounded text-accent focus:ring-accent" {{ request('price_range') == '25-50' ? 'checked' : '' }}>
                                <span class="text-gray-600">$25 - $50</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="50-100" class="mr-2 rounded text-accent focus:ring-accent" {{ request('price_range') == '50-100' ? 'checked' : '' }}>
                                <span class="text-gray-600">$50 - $100</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="100-200" class="mr-2 rounded text-accent focus:ring-accent" {{ request('price_range') == '100-200' ? 'checked' : '' }}>
                                <span class="text-gray-600">$100 - $200</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="200+" class="mr-2 rounded text-accent focus:ring-accent" {{ request('price_range') == '200+' ? 'checked' : '' }}>
                                <span class="text-gray-600">Over $200</span>
                            </label>
                        </div>
                    </form>
                </div>
                
                <!-- Filter Options -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Filter Options</h3>
                    <form action="{{ route('products.index') }}" method="GET" id="filter-options-form">
                        @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="on_sale" value="1" class="mr-2 rounded text-accent focus:ring-accent" {{ request('on_sale') == '1' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="text-gray-600">On Sale</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_new" value="1" class="mr-2 rounded text-accent focus:ring-accent" {{ request('is_new') == '1' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="text-gray-600">New Arrivals</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="in_stock" value="1" class="mr-2 rounded text-accent focus:ring-accent" {{ request('in_stock') == '1' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="text-gray-600">In Stock</span>
                            </label>
                        </div>
                    </form>
                </div>
                
                <!-- Apply Filters -->
                <button type="submit" form="price-filter-form" class="w-full px-4 py-3 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors">
                    Apply Filters
                </button>
            </div>
        </aside>
        
        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Sort & View Options -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <p class="text-gray-600">Showing <span class="font-semibold">{{ $products->count() }}</span> of <span class="font-semibold">{{ $products->total() }}</span> products</p>
                <div class="flex items-center gap-4">
                    <!-- Sort -->
                    <form action="{{ route('products.index') }}" method="GET" id="sort-form">
                        @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('on_sale'))
                        <input type="hidden" name="on_sale" value="{{ request('on_sale') }}">
                        @endif
                        @if(request('is_new'))
                        <input type="hidden" name="is_new" value="{{ request('is_new') }}">
                        @endif
                        @if(request('in_stock'))
                        <input type="hidden" name="in_stock" value="{{ request('in_stock') }}">
                        @endif
                        @if(request('price_range'))
                        <input type="hidden" name="price_range" value="{{ request('price_range') }}">
                        @endif
                        <select name="sort" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-accent" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price Low → High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price High → Low</option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                            <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>Most Popular</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
                        </select>
                    </form>
                    
                    <!-- View Toggle -->
                    <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                        <button class="p-2 bg-accent text-white">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button class="p-2 bg-white text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Active Filters -->
            @if(request('category') || request('on_sale') || request('is_new') || request('in_stock') || request('price_range'))
            <div class="mb-6 flex flex-wrap gap-2">
                @if(request('category'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-accent text-white">
                    Category: {{ request('category') }}
                    <a href="{{ route('products.index', array_merge(request()->except('category'))) }}" class="ml-2 hover:text-gray-200">&times;</a>
                </span>
                @endif
                @if(request('on_sale'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-red-500 text-white">
                    On Sale
                    <a href="{{ route('products.index', array_merge(request()->except('on_sale'))) }}" class="ml-2 hover:text-gray-200">&times;</a>
                </span>
                @endif
                @if(request('is_new'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-green-500 text-white">
                    New Arrivals
                    <a href="{{ route('products.index', array_merge(request()->except('is_new'))) }}" class="ml-2 hover:text-gray-200">&times;</a>
                </span>
                @endif
                @if(request('in_stock'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-500 text-white">
                    In Stock
                    <a href="{{ route('products.index', array_merge(request()->except('in_stock'))) }}" class="ml-2 hover:text-gray-200">&times;</a>
                </span>
                @endif
                @if(request('price_range'))
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gray-500 text-white">
                    Price: {{ request('price_range') }}
                    <a href="{{ route('products.index', array_merge(request()->except('price_range'))) }}" class="ml-2 hover:text-gray-200">&times;</a>
                </span>
                @endif
                <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-accent underline">Clear All</a>
            </div>
            @endif
            
            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                @component('components.product-card', [
                    'product' => $product,
                    'name' => $product->name,
                    'price' => $product->price,
                    'salePrice' => $product->isOnSale() ? $product->sale_price : null,
                    'rating' => $product->average_rating,
                    'reviews' => $product->reviews_count,
                    'isNew' => $product->is_new,
                    'isSale' => $product->is_sale,
                    'category' => $product->category->name ?? 'General',
                    'image' => $product->image
                ])
                @endcomponent
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                <p class="text-gray-500 mb-4">Try adjusting your filters or search terms</p>
                <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors">
                    Clear Filters
                </a>
            </div>
            @endif
            
            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-12 flex justify-center">
                <nav class="flex items-center gap-2">
                    {{-- Previous Page Link --}}
                    @if($products->onFirstPage())
                    <span class="px-4 py-2 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                    @else
                    <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @for($i = 1; $i <= $products->lastPage(); $i++)
                        @if($i == 1 || $i == $products->lastPage() || ($i >= $products->currentPage() - 2 && $i <= $products->currentPage() + 2))
                            @if($i == $products->currentPage())
                            <span class="px-4 py-2 bg-accent text-white rounded-lg">{{ $i }}</span>
                            @else
                            <a href="{{ $products->url($i) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">{{ $i }}</a>
                            @endif
                        @elseif($i == $products->currentPage() - 3 || $i == $products->currentPage() + 3)
                        <span class="px-2 text-gray-400">...</span>
                        @endif
                    @endfor

                    {{-- Next Page Link --}}
                    @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    @else
                    <span class="px-4 py-2 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                    @endif
                </nav>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.getElementById('filter-toggle')?.addEventListener('click', function() {
        document.getElementById('filters').classList.toggle('hidden');
    });
</script>
@endsection
