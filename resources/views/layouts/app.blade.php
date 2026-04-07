<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TrendyWear - Your destination for trendy fashion">
    <title>{{ config('app.name', 'TrendyWear') }}@yield('title', ' - Fashion for Everyone')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a1a',
                        secondary: '#6b7280',
                        accent: '#f43f5e',
                        'accent-hover': '#e11d48',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        .mega-dropdown {
            left: 50%;
            width: min(92vw, 70rem);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(-50%, 0.75rem);
            transition: opacity 0.2s ease-in-out, transform 0.2s ease-in-out, visibility 0.2s ease-in-out;
        }
        .group:hover > .mega-dropdown,
        .group:focus-within > .mega-dropdown {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(-50%, 0);
        }
        .mega-menu-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.75rem;
        }
        @media (max-width: 1280px) {
            .mega-dropdown {
                width: min(95vw, 58rem);
            }
            .mega-menu-grid {
                gap: 1.5rem;
            }
        }
        @media (max-width: 1023px) {
            .mega-dropdown {
                width: min(96vw, 42rem);
            }
            .mega-menu-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans text-gray-900">
    <!-- Navbar -->
    @include('components.navbar')
    
    <!-- Search Modal -->
    <div id="search-modal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50">
        <div class="absolute top-0 left-0 right-0 bg-white p-4 shadow-lg">
            <div class="container mx-auto">
                <form action="{{ route('products.search') }}" method="GET" class="flex items-center">
                    <input type="text" name="q" placeholder="Search for products..." class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:outline-none focus:border-accent">
                    <button type="submit" class="px-6 py-3 bg-accent text-white rounded-r-lg hover:bg-accent-hover transition-colors">
                        Search
                    </button>
                    <button type="button" id="search-close" class="ml-4 p-2 text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('components.footer')
    
    <!-- Quick Cart Sidebar -->
    @include('components.quick-cart')
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Search toggle
        document.getElementById('search-toggle')?.addEventListener('click', function() {
            const searchModal = document.getElementById('search-modal');
            searchModal.classList.toggle('hidden');
        });
        
        // Cart toggle
        document.getElementById('cart-toggle')?.addEventListener('click', function() {
            const cartSidebar = document.getElementById('cart-sidebar');
            cartSidebar.classList.toggle('translate-x-full');
        });
        
        // Close cart on overlay click
        document.getElementById('cart-overlay')?.addEventListener('click', function() {
            document.getElementById('cart-sidebar').classList.add('translate-x-full');
        });
        
        // Load cart count on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateNavbarCartCount();
        });
        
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

        function getCartImageUrl(image) {
            if (!image) {
                return null;
            }

            if (image.startsWith('http://') || image.startsWith('https://') || image.startsWith('//')) {
                return image;
            }

            return '/storage/' + image.replace(/^\/+/, '');
        }

        // Global fallback for product cards/pages that don't define their own addToCart handler.
        if (typeof window.addToCart !== 'function') {
            window.addToCart = function(productId, quantity = 1) {
                if (!productId) {
                    return;
                }

                fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: Number(quantity) > 0 ? Number(quantity) : 1
                    })
                })
                .then(async response => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Failed to add product to cart.');
                    }
                    return data;
                })
                .then(data => {
                    const cartCountElements = document.querySelectorAll('.cart-count');
                    cartCountElements.forEach(el => {
                        el.textContent = data.cart_count ?? 0;
                    });

                    const miniSubtotal = document.getElementById('mini-cart-subtotal');
                    if (miniSubtotal && data.cart_total) {
                        miniSubtotal.textContent = data.cart_total;
                    }

                    document.getElementById('cart-sidebar')?.classList.remove('translate-x-full');
                    document.getElementById('cart-overlay')?.classList.remove('hidden');

                    if (typeof loadMiniCart === 'function') {
                        loadMiniCart();
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: data.message || 'Added to cart',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                })
                .catch(error => {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: error.message || 'Something went wrong while adding the product.'
                        });
                    } else {
                        alert(error.message || 'Something went wrong while adding the product.');
                    }
                });
            };
        }
        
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
                                        ? `<img src="${getCartImageUrl(item.image)}" alt="${item.name}" class="w-full h-full object-cover">`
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
                    loadMiniCart();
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
    </script>
    
    @stack('scripts')
</body>
</html>
