<!-- Quick Cart Sidebar -->
<div id="cart-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden transition-opacity"></div>

<aside id="cart-sidebar" class="fixed top-0 right-0 h-full w-full sm:w-100 bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 flex flex-col">
    <!-- Cart Header -->
    <div class="flex items-center justify-between p-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Shopping Cart</h2>
        <button id="cart-close" class="p-2 text-gray-500 hover:text-gray-700 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
    
    <!-- Cart Items -->
    <div class="flex-1 overflow-y-auto p-4">
        <!-- Empty State -->
        <div id="cart-empty" class="flex flex-col items-center justify-center h-full text-center">
            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 -8 2a2 2 0 11-4 0 2 2 0 014000-4zm 0z"></path>
            </svg>
            <p class="text-gray-500 mb-4">Your cart is empty</p>
            <a href="{{ route('products.index') }}" class="px-6 py-2 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors">
                Continue Shopping
            </a>
        </div>
        
        <!-- Cart Items List -->
        <div id="cart-items" class="space-y-4 hidden">
            <!-- Dynamic cart items will be loaded here -->
        </div>
    </div>
    
    <!-- Cart Footer -->
    <div class="border-t border-gray-200 p-4 bg-gray-50">
        <!-- Subtotal -->
        <div class="flex items-center justify-between mb-4">
            <span class="text-gray-600">Subtotal</span>
            <span class="text-lg font-semibold" id="mini-cart-subtotal">₱0.00</span>
        </div>
        
        <!-- Shipping Notice -->
        <p class="text-sm text-gray-500 mb-4">
            <i class="fas fa-truck mr-1"></i>
            Free shipping on orders over ₱5,600
        </p>
        
        <!-- Actions -->
        <div class="space-y-2">
            <a href="{{ route('cart') }}" class="block w-full px-4 py-3 bg-primary text-white text-center rounded-lg font-medium hover:bg-gray-800 transition-colors">
                View Cart
            </a>
            <a href="{{ route('checkout.index') }}" class="block w-full px-4 py-3 bg-accent text-white text-center rounded-lg font-medium hover:bg-accent-hover transition-colors">
                Checkout
            </a>
        </div>
    </div>
</aside>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Load cart items when sidebar opens
    document.getElementById('cart-toggle')?.addEventListener('click', function() {
        loadMiniCart();
    });

    function loadMiniCart() {
        fetch('{{ route("cart.items") }}')
        .then(response => response.json())
        .then(data => {
            const cartItemsContainer = document.getElementById('cart-items');
            const cartEmpty = document.getElementById('cart-empty');
            const subtotalEl = document.getElementById('mini-cart-subtotal');
            
            if (data.success && data.items && Object.keys(data.items).length > 0) {
                // Show items
                cartEmpty.classList.add('hidden');
                cartItemsContainer.classList.remove('hidden');
                
                // Build items HTML
                let itemsHtml = '';
                Object.values(data.items).forEach(item => {
                    itemsHtml += `
                        <div class="flex gap-4 p-3 bg-gray-50 rounded-lg cart-item" data-product-id="${item.id}">
                            <div class="w-20 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                                ${item.image 
                                    ? `<img src="/storage/${item.image}" alt="${item.name}" class="w-full h-full object-cover">`
                                    : `<div class="w-full h-full flex items-center justify-center text-gray-400"><i class="fas fa-image text-2xl"></i></div>`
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
                subtotalEl.textContent = data.cart_total;
                
                // Add remove event listeners
                document.querySelectorAll('#cart-items .remove-item').forEach(button => {
                    button.addEventListener('click', function() {
                        const productId = this.dataset.productId;
                        removeFromMiniCart(productId);
                    });
                });
            } else {
                // Show empty state
                cartEmpty.classList.remove('hidden');
                cartItemsContainer.classList.add('hidden');
                subtotalEl.textContent = '$0.00';
            }
        })
        .catch(error => console.error('Error loading mini cart:', error));
    }

    function removeFromMiniCart(productId) {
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
                // Reload mini cart
                loadMiniCart();
                
                // Update navbar cart count
                updateNavbarCartCount();
                
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: data.message,
                    showConfirmButton: false,
                    timer: 2000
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

    // Cart close handlers
    document.getElementById('cart-close')?.addEventListener('click', function() {
        document.getElementById('cart-sidebar').classList.add('translate-x-full');
        document.getElementById('cart-overlay').classList.add('hidden');
    });
    
    document.getElementById('cart-overlay')?.addEventListener('click', function() {
        document.getElementById('cart-sidebar').classList.add('translate-x-full');
        this.classList.add('hidden');
    });
</script>
