@extends('layouts.app')

@section('title', 'My Wishlist - TrendyWear')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold mb-8">My Wishlist</h1>

        @auth
        @if($wishlistItems->isEmpty())
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Your wishlist is empty</h2>
            <p class="text-gray-500 mb-6">Save items you love by clicking the heart icon on any product.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-accent text-white px-8 py-3 rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                Start Shopping
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($wishlistItems as $item)
            @if($item->product)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden group" id="wishlist-item-{{ $item->product->id }}">
                <!-- Product Image -->
                <div class="relative aspect-[3/4] overflow-hidden">
                    @if($item->product->image)
                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    @endif
                    
                    <!-- Badges -->
                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                        @if($item->product->is_new)
                        <span class="bg-accent text-white text-xs font-bold px-2 py-1 rounded">NEW</span>
                        @endif
                        @if($item->product->is_sale)
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">SALE</span>
                        @endif
                    </div>

                    <!-- Remove Button -->
                    <button onclick="removeFromWishlist({{ $item->product->id }})" class="absolute top-3 right-3 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-red-50 hover:text-red-500 transition-colors" title="Remove from wishlist">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>

                    <!-- Quick Add Button -->
                    @if($item->product->isInStock())
                    <button onclick="addToCartFromWishlist({{ $item->product->id }})" class="absolute bottom-3 left-3 right-3 bg-white/90 backdrop-blur-sm text-gray-900 py-2 px-4 rounded-lg font-medium text-sm opacity-0 group-hover:opacity-100 transition-all transform translate-y-2 group-hover:translate-y-0 hover:bg-accent hover:text-white">
                        Add to Cart
                    </button>
                    @else
                    <div class="absolute bottom-3 left-3 right-3 bg-gray-900/80 text-white py-2 px-4 rounded-lg font-medium text-sm text-center">
                        Out of Stock
                    </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-4">
                    <a href="{{ route('products.show', $item->product->slug) }}" class="block">
                        <h3 class="font-medium text-gray-900 mb-1 hover:text-accent transition-colors line-clamp-2">{{ $item->product->name }}</h3>
                    </a>
                    <p class="text-sm text-gray-500 mb-2">{{ $item->product->category->name ?? 'General' }}</p>
                    
                    <!-- Rating -->
                    @if($item->product->average_rating > 0)
                    <div class="flex items-center gap-1 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= floor($item->product->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        @endfor
                        <span class="text-xs text-gray-500">({{ $item->product->reviews_count }})</span>
                    </div>
                    @endif

                    <!-- Price -->
                    <div class="flex items-center gap-2">
                        @if($item->product->isOnSale())
                        <span class="text-lg font-bold text-accent">${{ number_format($item->product->current_price, 2) }}</span>
                        <span class="text-sm text-gray-400 line-through">${{ number_format($item->product->price, 2) }}</span>
                        @else
                        <span class="text-lg font-bold text-gray-900">${{ number_format($item->product->price, 2) }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        <!-- Clear Wishlist -->
        <div class="mt-8 flex justify-end">
            <button onclick="clearWishlist()" class="text-red-600 hover:text-red-700 font-medium">
                Clear Wishlist
            </button>
        </div>
        @endif
        @else
        <!-- Guest User -->
        <div class="bg-white rounded-xl shadow-sm p-12 text-center">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Sign in to view your wishlist</h2>
            <p class="text-gray-500 mb-6">Save items you love by creating an account.</p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('login') }}" class="bg-accent text-white px-8 py-3 rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="border border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                    Register
                </a>
            </div>
        </div>
        @endauth
    </div>
</div>

@push('scripts')
<script>
function removeFromWishlist(productId) {
    fetch('{{ route("wishlist.remove", ["productId" => ":id"]) }}'.replace(':id', productId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('wishlist-item-' + productId).remove();
            updateWishlistCount(data.wishlist_count);
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: data.message,
                showConfirmButton: false,
                timer: 3000
            });

            // Check if wishlist is empty
            const items = document.querySelectorAll('[id^="wishlist-item-"]');
            if (items.length === 0) {
                location.reload();
            }
        }
    });
}

function addToCartFromWishlist(productId) {
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove from wishlist
            removeFromWishlist(productId);
            
            // Update cart count
            updateCartCount(data.cart_count);
            
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Added to cart!',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
}

function clearWishlist() {
    Swal.fire({
        title: 'Clear Wishlist',
        text: 'Are you sure you want to remove all items from your wishlist?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f43f5e',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, clear it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route("wishlist.clear") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    });
}

function updateWishlistCount(count) {
    document.querySelectorAll('.wishlist-count').forEach(el => {
        el.textContent = count;
    });
}

function updateCartCount(count) {
    document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = count;
    });
}
</script>
@endpush
@endsection
