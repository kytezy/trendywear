<!-- Navbar -->
<nav class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
    <!-- Top Bar -->
    <div class="hidden lg:block bg-primary text-white text-xs py-2">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span><i class="fas fa-phone-alt mr-2"></i>+1 (555) 123-4567</span>
                <span><i class="fas fa-envelope mr-2"></i>support@trendywear.com</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('about') }}" class="hover:text-gray-300">About Us</a>
                <a href="{{ route('contact') }}" class="hover:text-gray-300">Contact</a>
                <a href="{{ route('faq') }}" class="hover:text-gray-300">FAQ</a>
            </div>
        </div>
    </div>
    
    <!-- Main Nav -->
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center">
                <span class="text-2xl font-bold text-primary">Trendy<span class="text-accent">Wear</span></span>
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="font-medium hover:text-accent transition-colors {{ request()->routeIs('home') ? 'text-accent' : 'text-gray-700' }}">Home</a>
                
                <!-- Mega Dropdown -->
                <div class="relative group">
                    <button class="flex items-center font-medium text-gray-700 hover:text-accent transition-colors py-6">
                        Shop
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Mega Dropdown Menu -->
                    <div class="mega-dropdown absolute top-full z-40 border border-gray-100 bg-white shadow-xl">
                        <div class="p-6">
                            @php
                                $shopMegaMenu = [
                                    [
                                        'title' => 'Men',
                                        'items' => [
                                            ['label' => 'Shirts', 'category' => 'men-shirts'],
                                            ['label' => 'Pants', 'category' => 'men-pants'],
                                            ['label' => 'Jackets', 'category' => 'men-jackets'],
                                            ['label' => 'Suits', 'category' => 'men-suits'],
                                        ],
                                    ],
                                    [
                                        'title' => 'Women',
                                        'items' => [
                                            ['label' => 'Dresses', 'category' => 'women-dresses'],
                                            ['label' => 'Tops', 'category' => 'women-tops'],
                                            ['label' => 'Skirts', 'category' => 'women-skirts'],
                                            ['label' => 'Shoes', 'category' => 'women-shoes'],
                                        ],
                                    ],
                                    [
                                        'title' => 'Kids',
                                        'items' => [
                                            ['label' => 'Boys', 'category' => 'kids-boys'],
                                            ['label' => 'Girls', 'category' => 'kids-girls'],
                                            ['label' => 'Baby', 'category' => 'kids-baby'],
                                            ['label' => 'Shoes', 'category' => 'kids-shoes'],
                                        ],
                                    ],
                                    [
                                        'title' => 'Accessories',
                                        'items' => [
                                            ['label' => 'Bags', 'category' => 'accessories-bags'],
                                            ['label' => 'Watches', 'category' => 'accessories-watches'],
                                            ['label' => 'Jewelry', 'category' => 'accessories-jewelry'],
                                        ],
                                    ],
                                ];
                            @endphp
                            <div class="mega-menu-grid">
                                @foreach($shopMegaMenu as $column)
                                    <div class="min-w-0">
                                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-900">{{ $column['title'] }}</h3>
                                        <ul class="space-y-2">
                                            @foreach($column['items'] as $item)
                                                <li>
                                                    <a href="{{ route('products.index', ['category' => $item['category']]) }}" class="block text-sm text-gray-600 transition-colors hover:text-accent">
                                                        {{ $item['label'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Featured Banner -->
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <div class="grid grid-cols-2 gap-4">
                                    <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" class="relative rounded-lg overflow-hidden group">
                                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=150&fit=crop" alt="New Arrivals" class="w-full h-32 object-cover group-hover:scale-105 transition-transform">
                                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                                            <span class="text-white font-semibold">New Arrivals</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('products.index', ['category' => 'sale']) }}" class="relative rounded-lg overflow-hidden group">
                                        <img src="https://images.unsplash.com/photo-1607082350899-7e105aa886ae?w=400&h=150&fit=crop" alt="Sale" class="w-full h-32 object-cover group-hover:scale-105 transition-transform">
                                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                                            <span class="text-white font-semibold">Sale</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('products.index') }}" class="font-medium hover:text-accent transition-colors {{ request()->routeIs('products.*') ? 'text-accent' : 'text-gray-700' }}">Products</a>
                <a href="{{ route('blog') }}" class="font-medium hover:text-accent transition-colors {{ request()->routeIs('blog') ? 'text-accent' : 'text-gray-700' }}">Blog</a>
                <a href="{{ route('about') }}" class="font-medium hover:text-accent transition-colors {{ request()->routeIs('about') ? 'text-accent' : 'text-gray-700' }}">About</a>
                <a href="{{ route('contact') }}" class="font-medium hover:text-accent transition-colors {{ request()->routeIs('contact') ? 'text-accent' : 'text-gray-700' }}">Contact</a>
            </div>
            
            <!-- Right Icons -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <button id="search-toggle" class="p-2 text-gray-600 hover:text-accent transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
                
                <!-- Account -->
                <a href="{{ route('login') }}" class="p-2 text-gray-600 hover:text-accent transition-colors hidden sm:block" aria-label="Account">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
                
                <!-- Wishlist -->
                <a href="{{ route('wishlist') }}" class="p-2 text-gray-600 hover:text-accent transition-colors relative" aria-label="Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </a>
                
                <!-- Cart -->
                <button id="cart-toggle" class="p-2 text-gray-600 hover:text-accent transition-colors relative" aria-label="Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-accent text-white text-xs w-5 h-5 rounded-full flex items-center justify-center cart-count" id="navbar-cart-count">0</span>
                </button>
                
                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-btn" class="p-2 text-gray-600 hover:text-accent transition-colors lg:hidden" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-200">
        <div class="container mx-auto px-4 py-4">
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-accent">Home</a>
                <div class="py-2">
                    <button class="flex items-center justify-between w-full text-gray-700 hover:text-accent" onclick="document.getElementById('mobile-categories').classList.toggle('hidden')">
                        <span>Shop</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="mobile-categories" class="hidden mt-2 ml-4 space-y-2">
                        @if(isset($menuCategories) && $menuCategories->count() > 0)
                            @foreach($menuCategories as $category)
                            <a href="{{ route('categories.show', $category->slug) }}" class="block py-1 text-gray-600">{{ $category->name }}</a>
                            @endforeach
                        @else
                        <a href="{{ route('products.index', ['category' => 'men']) }}" class="block py-1 text-gray-600">Men</a>
                        <a href="{{ route('products.index', ['category' => 'women']) }}" class="block py-1 text-gray-600">Women</a>
                        <a href="{{ route('products.index', ['category' => 'kids']) }}" class="block py-1 text-gray-600">Kids</a>
                        <a href="{{ route('products.index', ['category' => 'accessories']) }}" class="block py-1 text-gray-600">Accessories</a>
                        @endif
                        <a href="{{ route('products.index', ['category' => 'sale']) }}" class="block py-1 text-accent">Sale</a>
                        <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" class="block py-1 text-gray-600">New Arrivals</a>
                    </div>
                </div>
                <a href="{{ route('products.index') }}" class="block py-2 text-gray-700 hover:text-accent">Products</a>
                <a href="{{ route('blog') }}" class="block py-2 text-gray-700 hover:text-accent">Blog</a>
                <a href="{{ route('about') }}" class="block py-2 text-gray-700 hover:text-accent">About</a>
                <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-accent">Contact</a>
            </div>
        </div>
    </div>
</nav>

<script>
    // Toggle search modal
    document.getElementById('search-toggle')?.addEventListener('click', function() {
        const searchModal = document.getElementById('search-modal');
        searchModal.classList.toggle('hidden');
        if (!searchModal.classList.contains('hidden')) {
            document.querySelector('#search-modal input[name="q"]')?.focus();
        }
    });
    
    document.getElementById('search-close')?.addEventListener('click', function() {
        document.getElementById('search-modal').classList.add('hidden');
    });
    
    // Close search modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('search-modal')?.classList.add('hidden');
        }
    });
    
    // Close search modal when clicking outside
    document.getElementById('search-modal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
    
    // Toggle mobile menu
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
