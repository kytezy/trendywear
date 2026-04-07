@extends('layouts.app')

@section('title', $product->meta_title ?? $product->name . ' - TrendyWear')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-100 py-4">
    <div class="container mx-auto px-4">
        <nav class="text-sm">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-accent">Home</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><a href="{{ route('products.index') }}" class="text-gray-600 hover:text-accent">Products</a></li>
                @if(isset($breadcrumbs))
                    @foreach($breadcrumbs as $breadcrumb)
                    <li><span class="text-gray-400">/</span></li>
                    <li><a href="{{ route('categories.show', $breadcrumb['slug']) }}" class="text-gray-600 hover:text-accent">{{ $breadcrumb['name'] }}</a></li>
                    @endforeach
                @endif
                <li><span class="text-gray-400">/</span></li>
                <li><span class="text-gray-900">{{ $product->name }}</span></li>
            </ol>
        </nav>
    </div>
</div>

<!-- Product Details -->
<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Images -->
        <div class="space-y-4">
            <!-- Main Image -->
            <div class="aspect-[3/4] rounded-xl overflow-hidden bg-gray-100">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" id="main-image">
                @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                @endif
            </div>
            
            <!-- Thumbnail Images -->
            @if($product->images && count($product->images) > 0)
            <div class="grid grid-cols-4 gap-4">
                <button class="aspect-square rounded-lg overflow-hidden border-2 border-accent" onclick="document.getElementById('main-image').src='{{ asset('storage/' . $product->image) }}'">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Thumbnail" class="w-full h-full object-cover">
                </button>
                @foreach($product->images as $image)
                <button class="aspect-square rounded-lg overflow-hidden border-2 border-gray-200 hover:border-accent" onclick="document.getElementById('main-image').src='{{ asset('storage/' . $image) }}'">
                    <img src="{{ asset('storage/' . $image) }}" alt="Thumbnail" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
            @elseif($product->image)
            <div class="grid grid-cols-4 gap-4">
                <button class="aspect-square rounded-lg overflow-hidden border-2 border-accent" onclick="document.getElementById('main-image').src='{{ asset('storage/' . $product->image) }}'">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Thumbnail" class="w-full h-full object-cover">
                </button>
            </div>
            @endif
        </div>
        
        <!-- Product Info -->
        <div>
            <!-- Category & Title -->
            <p class="text-sm text-gray-500 uppercase tracking-wider mb-2">
                @if($product->category)
                <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-accent">{{ $product->category->name }}</a>
                @else
                General
                @endif
            </p>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
            
            <!-- Rating -->
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= floor($product->average_rating))
                        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @else
                        <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endif
                    @endfor
                </div>
                <span class="text-gray-600">({{ $product->reviews_count }} reviews)</span>
            </div>
            
            <!-- Price -->
            <div class="flex items-center gap-4 mb-6">
                @if($product->isOnSale())
                <span class="text-3xl font-bold text-accent">${{ number_format($product->current_price, 2) }}</span>
                <span class="text-xl text-gray-400 line-through">${{ number_format($product->price, 2) }}</span>
                <span class="px-3 py-1 bg-red-500 text-white text-sm font-medium rounded">{{ $product->discount_percentage }}% OFF</span>
                @else
                <span class="text-3xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            
            <!-- Description -->
            <p class="text-gray-600 mb-8">{{ $product->short_description ?? $product->description }}</p>
            
            <!-- Stock Status -->
            <div class="mb-6">
                @if($product->isInStock())
                <span class="inline-flex items-center text-green-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    In Stock ({{ $product->stock_quantity }} available)
                </span>
                @else
                <span class="inline-flex items-center text-red-600">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    Out of Stock
                </span>
                @endif
            </div>
            
            <!-- SKU -->
            @if($product->sku)
            <div class="mb-6 text-sm text-gray-500">
                <span class="font-medium">SKU:</span> {{ $product->sku }}
            </div>
            @endif
            
            <!-- Quantity -->
            <div class="mb-8">
                <h3 class="font-semibold text-gray-900 mb-3">Quantity</h3>
                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-gray-300 rounded-lg">
                        <button class="px-4 py-3 text-gray-600 hover:text-accent" onclick="decreaseQuantity()">-</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-16 text-center border-x border-gray-300 py-3 focus:outline-none" id="quantity-input">
                        <button class="px-4 py-3 text-gray-600 hover:text-accent" onclick="increaseQuantity()">+</button>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 mb-8">
                @if($product->isInStock())
                <button onclick="addToCart({{ $product->id }})" id="add-to-cart-btn" class="flex-1 px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                @else
                <button disabled class="flex-1 px-8 py-4 bg-gray-300 text-gray-500 rounded-lg font-semibold cursor-not-allowed flex items-center justify-center gap-2">
                    <i class="fas fa-shopping-cart"></i> Out of Stock
                </button>
                @endif
                <button onclick="toggleWishlist({{ $product->id }})" class="px-6 py-4 border-2 border-gray-300 rounded-lg font-semibold hover:border-accent hover:text-accent transition-colors" id="wishlist-btn">
                    <i class="far fa-heart"></i>
                </button>
            </div>
            
            <!-- Product Features -->
            <div class="border-t border-gray-200 pt-6 space-y-4">
                <div class="flex items-center gap-3 text-gray-600">
                    <i class="fas fa-shipping-fast text-accent"></i>
                    <span>Free shipping on orders over $100</span>
                </div>
                <div class="flex items-center gap-3 text-gray-600">
                    <i class="fas fa-undo text-accent"></i>
                    <span>30-day return policy</span>
                </div>
                <div class="flex items-center gap-3 text-gray-600">
                    <i class="fas fa-shield-alt text-accent"></i>
                    <span>2-year warranty included</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Tabs -->
<div class="container mx-auto px-4 py-12">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8">
            <button class="border-b-2 border-accent py-4 text-accent font-semibold" onclick="showTab('description')">Description</button>
            <button class="border-b-2 border-transparent py-4 text-gray-600 hover:text-gray-900" onclick="showTab('reviews')">Reviews ({{ $product->reviews_count }})</button>
            <button class="border-b-2 border-transparent py-4 text-gray-600 hover:text-gray-900" onclick="showTab('shipping')">Shipping</button>
            <button class="border-b-2 border-transparent py-4 text-gray-600 hover:text-gray-900" onclick="showTab('returns')">Returns</button>
        </nav>
    </div>
    
    <div class="py-8" id="tab-content">
        <!-- Description Content -->
        <div id="description-tab" class="prose max-w-none">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Product Description</h3>
            <div class="text-gray-600">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
        
        <!-- Reviews Content -->
        <div id="reviews-tab" class="hidden">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Customer Reviews</h3>
            @if($product->reviews && $product->reviews->count() > 0)
            <div class="space-y-6">
                @foreach($product->reviews as $review)
                <div class="border-b border-gray-200 pb-6">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="font-medium text-gray-900">{{ $review->user->name ?? 'Anonymous' }}</span>
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                    </div>
                    <p class="text-gray-600">{{ $review->content }}</p>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500">No reviews yet. Be the first to review this product!</p>
            @endif
        </div>
        
        <!-- Shipping Content -->
        <div id="shipping-tab" class="hidden">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Shipping Information</h3>
            <div class="text-gray-600 space-y-2">
                <p>We offer free shipping on all orders over $100. For orders under $100, a flat shipping fee of $9.99 applies.</p>
                <p>Standard delivery takes 3-5 business days. Express delivery (2-3 business days) is available for $19.99.</p>
                <p>International shipping is available to select countries. Delivery times vary by location.</p>
            </div>
        </div>
        
        <!-- Returns Content -->
        <div id="returns-tab" class="hidden">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Return Policy</h3>
            <div class="text-gray-600 space-y-2">
                <p>We offer a 30-day return policy for all unused items in their original condition.</p>
                <p>To initiate a return, please contact our customer service team.</p>
                <p>Refunds are processed within 5-7 business days after we receive the returned item.</p>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
@if($relatedProducts && $relatedProducts->count() > 0)
<section class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-900 mb-8">You May Also Like</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            @component('components.product-card', [
                'product' => $related,
                'name' => $related->name,
                'price' => $related->price,
                'salePrice' => $related->isOnSale() ? $related->sale_price : null,
                'rating' => $related->average_rating,
                'reviews' => $related->reviews_count,
                'isNew' => $related->is_new,
                'isSale' => $related->is_sale,
                'category' => $related->category->name ?? 'General',
                'image' => $related->image
            ])
            @endcomponent
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    function increaseQuantity() {
        const input = document.getElementById('quantity-input');
        const max = parseInt(input.max);
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }
    
    function decreaseQuantity() {
        const input = document.getElementById('quantity-input');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
    
    function showTab(tabName) {
        // Hide all tabs
        document.getElementById('description-tab').classList.add('hidden');
        document.getElementById('reviews-tab').classList.add('hidden');
        document.getElementById('shipping-tab').classList.add('hidden');
        document.getElementById('returns-tab').classList.add('hidden');
        
        // Show selected tab
        document.getElementById(tabName + '-tab').classList.remove('hidden');
        
        // Update tab buttons
        const buttons = document.querySelectorAll('nav button');
        buttons.forEach(btn => {
            btn.classList.remove('border-accent', 'text-accent');
            btn.classList.add('border-transparent', 'text-gray-600');
        });
        event.target.classList.remove('border-transparent', 'text-gray-600');
        event.target.classList.add('border-accent', 'text-accent');
    }
    
    function addToCart(productId, quantity = null) {
        // Get quantity from input if not provided
        const quantityInput = document.getElementById('quantity-input');
        const qty = quantity !== null ? quantity : (quantityInput ? quantityInput.value : 1);
        
        const btn = document.getElementById('add-to-cart-btn');
        
        // Disable button during request if it exists
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
        }
        
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: parseInt(qty)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update navbar cart count
                const cartCountElements = document.querySelectorAll('.cart-count');
                cartCountElements.forEach(el => {
                    el.textContent = data.cart_count;
                });
                
                // Open mini cart
                document.getElementById('cart-sidebar').classList.remove('translate-x-full');
                document.getElementById('cart-overlay').classList.remove('hidden');
                
                // Load mini cart
                if (typeof loadMiniCart === 'function') {
                    loadMiniCart();
                }
                
                // Show success message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                } else {
                    alert(data.message);
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to add product to cart'
                    });
                } else {
                    alert(data.message || 'Failed to add product to cart');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Something went wrong. Please try again.'
                });
            } else {
                alert('Something went wrong. Please try again.');
            }
        })
        .finally(() => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-shopping-cart"></i> Add to Cart';
            }
        });
    }
    
    function toggleWishlist(productId) {
        // Add your wishlist logic here
        console.log('Toggle wishlist:', productId);
    }
</script>
@endsection
