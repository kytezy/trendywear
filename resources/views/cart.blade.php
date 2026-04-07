@extends('layouts.app')

@section('title', 'Shopping Cart - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
        <p class="text-gray-600">Home / Cart</p>
    </div>
</div>

<!-- Cart Content -->
<div class="container mx-auto px-4 py-12">
    @if(count($cartItems ?? []) > 0)
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Cart Items -->
        <div class="flex-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Table Header -->
                <div class="hidden md:grid grid-cols-12 gap-4 p-4 bg-gray-50 border-b border-gray-100 font-medium text-gray-600">
                    <div class="col-span-5">Product</div>
                    <div class="col-span-2 text-center">Price</div>
                    <div class="col-span-2 text-center">Quantity</div>
                    <div class="col-span-2 text-center">Total</div>
                    <div class="col-span-1 text-center">Remove</div>
                </div>
                
                <!-- Cart Items -->
                <div class="divide-y divide-gray-100" id="cart-items-container">
                    @foreach($cartItems as $productId => $item)
                    <div class="p-4 md:grid grid-cols-12 gap-4 items-center cart-item" data-product-id="{{ $productId }}">
                        <div class="col-span-5 flex gap-4 mb-4 md:mb-0">
                            <div class="w-24 h-32 bg-gray-100 rounded-lg overflow-hidden shrink-0">
                                @if($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image text-2xl"></i>
                                </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">
                                    <a href="{{ route('products.show', $item['slug']) }}" class="hover:text-accent">{{ $item['name'] }}</a>
                                </h3>
                                <p class="text-sm text-gray-500 mb-2">In Stock: {{ $item['stock'] }}</p>
                                <a href="{{ route('products.show', $item['slug']) }}" class="text-sm text-accent hover:text-accent-hover">Edit</a>
                            </div>
                        </div>
                        <div class="col-span-2 text-center mb-4 md:mb-0">
                            <span class="md:hidden font-medium text-gray-500 mr-2">Price:</span>
                            <span class="font-semibold">₱{{ number_format($item['price'], 2) }}</span>
                        </div>
                        <div class="col-span-2 flex justify-center mb-4 md:mb-0">
                            <div class="flex items-center border border-gray-300 rounded">
                                <button class="px-3 py-2 text-gray-600 hover:text-accent update-quantity" data-action="decrease" data-product-id="{{ $productId }}">-</button>
                                <input type="number" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" 
                                    class="quantity-input w-16 text-center border-x border-gray-300 py-2 focus:outline-none" 
                                    data-product-id="{{ $productId }}">
                                <button class="px-3 py-2 text-gray-600 hover:text-accent update-quantity" data-action="increase" data-product-id="{{ $productId }}">+</button>
                            </div>
                        </div>
                        <div class="col-span-2 text-center mb-4 md:mb-0">
                            <span class="md:hidden font-medium text-gray-500 mr-2">Total:</span>
                            <span class="font-semibold text-lg item-total" data-product-id="{{ $productId }}">₱{{ number_format($item['total'], 2) }}</span>
                        </div>
                        <div class="col-span-1 text-center">
                            <button class="text-gray-400 hover:text-red-500 transition-colors remove-item" data-product-id="{{ $productId }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Continue Shopping -->
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center text-accent hover:text-accent-hover font-medium">
                    <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                </a>
            </div>
        </div>
        
        <!-- Cart Summary -->
        <div class="w-full lg:w-96">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal ({{ $cartCount }} items)</span>
                        <span class="font-semibold cart-subtotal">₱{{ number_format($cartTotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold text-green-600">Free</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold">₱0.00</span>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-lg font-bold text-gray-900 cart-total">₱{{ number_format($cartTotal, 2) }}</span>
                    </div>
                </div>
                
                <!-- Checkout Button -->
                <a href="{{ route('checkout') }}" class="block w-full px-6 py-4 bg-accent text-white text-center rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                    Proceed to Checkout
                </a>
                
                <!-- Trust Badges -->
                <div class="mt-6 flex items-center justify-center gap-4 text-gray-400">
                    <i class="fas fa-lock"></i>
                    <span class="text-sm">Secure Checkout</span>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="text-center py-16">
        <svg class="w-24 h-24 text-gray-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
        <p class="text-gray-600 mb-8">Looks like you haven't added anything to your cart yet.</p>
        <a href="{{ route('products.index') }}" class="inline-block px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
            Start Shopping
        </a>
    </div>
    @endif
</div>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Update cart quantity
    document.querySelectorAll('.update-quantity').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const action = this.dataset.action;
            const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
            let quantity = parseInt(input.value);
            
            if (action === 'increase') {
                quantity++;
            } else if (action === 'decrease' && quantity > 1) {
                quantity--;
            }
            
            updateCartQuantity(productId, quantity);
        });
    });

    // Quantity input change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            let quantity = parseInt(this.value);
            
            if (quantity < 1) quantity = 1;
            
            updateCartQuantity(productId, quantity);
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            
            Swal.fire({
                title: 'Remove Item',
                text: 'Are you sure you want to remove this item from your cart?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f43f5e',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    removeFromCart(productId);
                }
            });
        });
    });

    function updateCartQuantity(productId, quantity) {
        fetch('{{ route("cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
                if (input) input.value = quantity;
                
                // Update item total
                fetchCartData();
                
                // Show success message
                if (data.message) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to update quantity'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong. Please try again.'
            });
        });
    }

    function removeFromCart(productId) {
        fetch('{{ route("cart.remove") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove item from DOM
                const item = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
                if (item) {
                    item.remove();
                }
                
                // Check if cart is empty
                const remainingItems = document.querySelectorAll('.cart-item');
                if (remainingItems.length === 0) {
                    location.reload();
                } else {
                    fetchCartData();
                }
                
                // Update cart count in navbar
                updateNavbarCartCount();
                
                // Update mini cart
                loadMiniCart();
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2000
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Failed to remove item'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong. Please try again.'
            });
        });
    }

    function fetchCartData() {
        fetch('{{ route("cart.items") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update totals
                document.querySelector('.cart-subtotal').textContent = data.cart_total;
                document.querySelector('.cart-total').textContent = data.cart_total;
                
                // Update item totals
                Object.keys(data.items).forEach(productId => {
                    const item = data.items[productId];
                    const itemTotalEl = document.querySelector(`.item-total[data-product-id="${productId}"]`);
                    if (itemTotalEl) {
                        itemTotalEl.textContent = '$' + item.total.toFixed(2);
                    }
                });
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function updateNavbarCartCount() {
        fetch('{{ route("cart.count") }}')
        .then(response => response.json())
        .then(data => {
            const cartCountElements = document.querySelectorAll('.cart-count');
            cartCountElements.forEach(el => {
                el.textContent = data.cart_count;
            });
        })
        .catch(error => console.error('Error:', error));
    }

    function loadMiniCart() {
        fetch('{{ route("cart.items") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.items) {
                const cartItemsContainer = document.getElementById('cart-items');
                const cartEmpty = document.getElementById('cart-empty');
                const cartFooter = document.querySelector('#cart-sidebar .border-t');
                
                if (Object.keys(data.items).length === 0) {
                    // Show empty state
                    cartItemsContainer.classList.add('hidden');
                    cartEmpty.classList.remove('hidden');
                    cartFooter.classList.add('hidden');
                } else {
                    // Show items
                    cartEmpty.classList.add('hidden');
                    cartItemsContainer.classList.remove('hidden');
                    cartFooter.classList.remove('hidden');
                    
                    // Build items HTML
                    let itemsHtml = '';
                    Object.values(data.items).forEach(item => {
                        itemsHtml += `
                            <div class="flex gap-4 p-3 bg-gray-50 rounded-lg">
                                <div class="w-20 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                    ${item.image 
                                        ? `<img src="/storage/${item.image}" alt="${item.name}" class="w-full h-full object-cover">`
                                        : `<div class="w-full h-full flex items-center justify-center text-gray-400"><i class="fas fa-image"></i></div>`
                                    }
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-medium text-gray-900">${item.name}</h3>
                                    <p class="text-sm text-gray-500">$${item.price.toFixed(2)} x ${item.quantity}</p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="font-semibold">$${item.total.toFixed(2)}</span>
                                    </div>
                                </div>
                                <button class="text-gray-400 hover:text-red-500 transition-colors remove-item" data-product-id="${item.id}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        `;
                    });
                    
                    cartItemsContainer.innerHTML = itemsHtml;
                    
                    // Update subtotal
                    const subtotalEl = document.querySelector('#cart-sidebar .text-lg.font-semibold');
                    if (subtotalEl) {
                        subtotalEl.textContent = data.cart_total;
                    }
                    
                    // Add remove event listeners to mini cart items
                    document.querySelectorAll('#cart-items .remove-item').forEach(button => {
                        button.addEventListener('click', function() {
                            const productId = this.dataset.productId;
                            removeFromCart(productId);
                        });
                    });
                }
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endpush
