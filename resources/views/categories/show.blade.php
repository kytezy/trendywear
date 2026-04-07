@extends('layouts.app')

@section('title', $category->name . ' - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
        <p class="text-gray-600">
            Home 
            @if(isset($breadcrumbs))
                @foreach($breadcrumbs as $breadcrumb)
                / <a href="{{ route('categories.show', $breadcrumb['slug']) }}" class="hover:text-accent">{{ $breadcrumb['name'] }}</a>
                @endforeach
            @endif
            / {{ $category->name }}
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
                <!-- Subcategories -->
                @if($category->children && $category->children->count() > 0)
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Subcategories</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('categories.show', $category->slug) }}" 
                               class="text-gray-600 hover:text-accent {{ !request('subcategory') ? 'text-accent font-medium' : '' }}">
                                All ({{ $category->name }})
                            </a>
                        </li>
                        @foreach($category->children as $child)
                        <li>
                            <a href="{{ route('categories.show', $child->slug) }}" 
                               class="text-gray-600 hover:text-accent {{ request('subcategory') == $child->slug ? 'text-accent font-medium' : '' }}">
                                {{ $child->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                <!-- Categories -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Categories</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-accent {{ !request('category') ? 'text-accent font-medium' : '' }}">
                                All Products
                            </a>
                        </li>
                        @foreach($allCategories as $cat)
                        <li>
                            <a href="{{ route('categories.show', $cat->slug) }}" 
                               class="text-gray-600 hover:text-accent {{ $cat->id == $category->id ? 'text-accent font-medium' : '' }}">
                                {{ $cat->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <!-- Price Range -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Price Range</h3>
                    <form action="{{ route('categories.show', $category->slug) }}" method="GET">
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
                        <button type="submit" class="w-full mt-4 px-4 py-2 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors">
                            Apply
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Category Description -->
            @if($category->description)
            <div class="mb-8">
                <p class="text-gray-600">{{ $category->description }}</p>
            </div>
            @endif
            
            <!-- Sort & View Options -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <p class="text-gray-600">Showing <span class="font-semibold">{{ $products->count() }}</span> of <span class="font-semibold">{{ $products->total() }}</span> products</p>
                <div class="flex items-center gap-4">
                    <form action="{{ route('categories.show', $category->slug) }}" method="GET">
                        @if(request('price_range'))
                        <input type="hidden" name="price_range" value="{{ request('price_range') }}">
                        @endif
                        <select name="sort" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-accent" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name: A-Z</option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name: Z-A</option>
                        </select>
                    </form>
                </div>
            </div>
            
            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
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
                <p class="text-gray-500 mb-4">There are no products in this category yet.</p>
                <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors">
                    Browse All Products
                </a>
            </div>
            @endif
            
            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-12 flex justify-center">
                <nav class="flex items-center gap-2">
                    @if($products->onFirstPage())
                    <span class="px-4 py-2 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                    @else
                    <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    @endif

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
