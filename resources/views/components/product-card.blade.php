<!-- Product Card Component -->
@props(['product' => null, 'image' => null, 'name' => 'Product Name', 'price' => 0, 'salePrice' => null, 'rating' => 0, 'reviews' => 0, 'isNew' => false, 'isSale' => false, 'category' => 'general'])

<div class="group relative bg-white rounded-lg overflow-hidden hover:shadow-lg transition-all duration-300">
    <!-- Image Container -->
    <div class="relative aspect-3/4 overflow-hidden bg-gray-100">
        @if($image)
            <img src="{{ $image }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center text-gray-400">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        @endif
        
        <!-- Badges -->
        <div class="absolute top-3 left-3 flex flex-col gap-2">
            @if($isNew)
                <span class="bg-accent text-white text-xs font-medium px-2 py-1 rounded">New</span>
            @endif
            @if($isSale)
                <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded">Sale</span>
            @endif
        </div>
        
        <!-- Quick Actions -->
        <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <!-- Wishlist -->
            <button class="w-9 h-9 bg-white rounded-full shadow-md flex items-center justify-center text-gray-600 hover:text-accent hover:bg-accent hover:text-white transition-all" aria-label="Add to wishlist">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>
            <!-- Quick View -->
            <button class="w-9 h-9 bg-white rounded-full shadow-md flex items-center justify-center text-gray-600 hover:text-accent hover:bg-accent hover:text-white transition-all" aria-label="Quick view">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
            </button>
            <!-- Compare -->
            <button class="w-9 h-9 bg-white rounded-full shadow-md flex items-center justify-center text-gray-600 hover:text-accent hover:bg-accent hover:text-white transition-all" aria-label="Compare">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </button>
        </div>
        
        <!-- Add to Cart Button -->
        <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
            <button onclick="addToCart({{ $product ? $product->id : 'null' }})" class="w-full bg-primary text-white py-3 rounded-lg font-medium hover:bg-accent transition-colors flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Add to Cart
            </button>
        </div>
    </div>
    
    <!-- Product Info -->
    <div class="p-4">
        <!-- Category -->
        <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">{{ $category }}</p>
        
        <!-- Name -->
        <h3 class="font-medium text-gray-900 group-hover:text-accent transition-colors mb-2">
            <a href="{{ $product ? route('products.show', $product->slug) : '#' }}">{{ $name }}</a>
        </h3>
        
        <!-- Rating -->
        <div class="flex items-center gap-2 mb-2">
            <div class="flex items-center">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= floor($rating))
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    @elseif($i - 0.5 <= $rating)
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    @else
                        <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    @endif
                @endfor
            </div>
            <span class="text-xs text-gray-500">({{ $reviews }} reviews)</span>
        </div>
        
        <!-- Price -->
        <div class="flex items-center gap-2">
            @if($salePrice)
                <span class="text-lg font-bold text-accent">₱{{ number_format($salePrice, 2) }}</span>
                <span class="text-sm text-gray-400 line-through">₱{{ number_format($price, 2) }}</span>
            @else
                <span class="text-lg font-bold text-gray-900">₱{{ number_format($price, 2) }}</span>
            @endif
        </div>
        
        <!-- Color Options -->
        <div class="flex items-center gap-2 mt-3">
            <button class="w-5 h-5 rounded-full bg-black border-2 border-gray-300"></button>
            <button class="w-5 h-5 rounded-full bg-gray-500 border-2 border-gray-300"></button>
            <button class="w-5 h-5 rounded-full bg-red-500 border-2 border-gray-300"></button>
            <button class="w-5 h-5 rounded-full bg-blue-500 border-2 border-gray-300"></button>
        </div>
    </div>
</div>

