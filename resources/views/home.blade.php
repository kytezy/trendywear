@extends('layouts.app')

@section('title', 'TrendyWear - Fashion for Everyone')

@section('content')
<!-- Hero Section -->
<section class="relative h-96 lg:h-screen overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1920&h=1080&fit=crop" alt="Hero" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="relative container mx-auto px-4 h-full flex items-center">
        <div class="max-w-2xl text-white">
            <span class="inline-block px-4 py-1 bg-accent text-white text-sm font-medium rounded-full mb-4">New Collection 2026</span>
            <h1 class="text-4xl lg:text-6xl font-bold mb-4 leading-tight">Discover Your Style</h1>
            <p class="text-lg lg:text-xl mb-8 text-gray-200">Explore our latest trends in fashion for men, women, and kids. Quality clothing at affordable prices.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('products.index') }}" class="px-8 py-4 bg-accent text-white text-center rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                    Shop Now
                </a>
                <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" class="px-8 py-4 bg-white text-primary text-center rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    New Arrivals
                </a>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Features Banner -->
<section class="bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent bg-opacity-10 rounded-full flex items-center justify-center text-accent">
                    <i class="fas fa-shipping-fast text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">Free Shipping</h4>
                    <p class="text-sm text-gray-600">On orders over $100</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent bg-opacity-10 rounded-full flex items-center justify-center text-accent">
                    <i class="fas fa-undo text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">Easy Returns</h4>
                    <p class="text-sm text-gray-600">30-day return policy</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent bg-opacity-10 rounded-full flex items-center justify-center text-accent">
                    <i class="fas fa-lock text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">Secure Payment</h4>
                    <p class="text-sm text-gray-600">100% secure checkout</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent bg-opacity-10 rounded-full flex items-center justify-center text-accent">
                    <i class="fas fa-headset text-xl"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900">24/7 Support</h4>
                    <p class="text-sm text-gray-600">Dedicated support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Cards -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Shop by Category</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Explore our wide range of categories to find exactly what you're looking for</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Men Category -->
            <a href="{{ route('products.index', ['category' => 'men']) }}" class="group relative h-80 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=400&h=400&fit=crop" alt="Men" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-40 transition-colors"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1">Men</h3>
                    <p class="text-white text-sm opacity-80">150+ Products</p>
                </div>
            </a>
            
            <!-- Women Category -->
            <a href="{{ route('products.index', ['category' => 'women']) }}" class="group relative h-80 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&h=400&fit=crop" alt="Women" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=400&h=400&fit=crop'">
                <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-40 transition-colors"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1">Women</h3>
                    <p class="text-white text-sm opacity-80">200+ Products</p>
                </div>
            </a>
            
            <!-- Kids Category -->
            <a href="{{ route('products.index', ['category' => 'kids']) }}" class="group relative h-80 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=400&h=400&fit=crop" alt="Kids" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-40 transition-colors"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1">Kids</h3>
                    <p class="text-white text-sm opacity-80">100+ Products</p>
                </div>
            </a>
            
            <!-- Sale Category -->
            <a href="{{ route('products.index', ['category' => 'sale']) }}" class="group relative h-80 rounded-lg overflow-hidden">
                <img src="https://images.unsplash.com/photo-1607082350899-7e105aa886ae?w=400&h=400&fit=crop" alt="Sale" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-red-600 bg-opacity-50 group-hover:bg-opacity-60 transition-colors"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <h3 class="text-2xl font-bold text-white mb-1">Sale</h3>
                    <p class="text-white text-sm opacity-80">Up to 70% Off</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- New Arrivals -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">New Arrivals</h2>
                <p class="text-gray-600">Check out our latest products</p>
            </div>
            <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" class="hidden sm:flex items-center text-accent hover:text-accent-hover font-medium">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @component('components.product-card', [
                'name' => 'Premium Cotton Shirt',
                'price' => 59.99,
                'isNew' => true,
                'rating' => 4.5,
                'reviews' => 28,
                'category' => 'Men',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Floral Summer Dress',
                'price' => 79.99,
                'isNew' => true,
                'rating' => 5,
                'reviews' => 15,
                'category' => 'Women',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Classic Denim Jacket',
                'price' => 89.99,
                'isNew' => true,
                'rating' => 4,
                'reviews' => 42,
                'category' => 'Men',
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Casual Hoodie',
                'price' => 49.99,
                'isNew' => true,
                'rating' => 4.5,
                'reviews' => 33,
                'category' => 'Unisex',
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=500&fit=crop'
            ])
            @endcomponent
        </div>
        
        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('products.index', ['category' => 'new-arrivals']) }}" class="inline-flex items-center text-accent hover:text-accent-hover font-medium">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Banner Section -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="relative rounded-2xl overflow-hidden">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1200&h=400&fit=crop" alt="Banner" class="w-full h-64 md:h-80 object-cover">
            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center">
                <div class="container mx-auto px-4">
                    <div class="max-w-lg">
                        <span class="inline-block px-3 py-1 bg-white text-primary text-sm font-medium rounded-full mb-4">Limited Time Offer</span>
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Get 30% Off On All Kids Clothing</h2>
                        <p class="text-gray-200 mb-6">Shop now and save big on our latest collection for kids. Quality meets affordability.</p>
                        <a href="{{ route('products.index', ['category' => 'kids']) }}" class="inline-block px-8 py-3 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                            Shop Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Products</h2>
                <p class="text-gray-600">Our most popular picks</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:flex items-center text-accent hover:text-accent-hover font-medium">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @component('components.product-card', [
                'name' => 'Classic White Sneakers',
                'price' => 129.99,
                'rating' => 4.8,
                'reviews' => 156,
                'category' => 'Shoes',
                'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Leather Belt',
                'price' => 39.99,
                'rating' => 4.3,
                'reviews' => 89,
                'category' => 'Accessories',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Wool Sweater',
                'price' => 69.99,
                'salePrice' => 49.99,
                'isSale' => true,
                'rating' => 4.6,
                'reviews' => 67,
                'category' => 'Women',
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Sunglasses',
                'price' => 24.99,
                'rating' => 4.2,
                'reviews' => 203,
                'category' => 'Accessories',
                'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400&h=500&fit=crop'
            ])
            @endcomponent
        </div>
    </div>
</section>

<!-- Sale Section -->
<section class="py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="inline-block px-4 py-1 bg-accent text-white text-sm font-medium rounded-full mb-4">Mega Sale</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Clearance Sale</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Up to 70% off on selected items. Don't miss out on these amazing deals!</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @component('components.product-card', [
                'name' => 'Winter Jacket',
                'price' => 199.99,
                'salePrice' => 99.99,
                'isSale' => true,
                'rating' => 4.7,
                'reviews' => 45,
                'category' => 'Men',
                'image' => 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Summer Dress',
                'price' => 89.99,
                'salePrice' => 39.99,
                'isSale' => true,
                'rating' => 4.4,
                'reviews' => 78,
                'category' => 'Women',
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Kids Play Set',
                'price' => 49.99,
                'salePrice' => 24.99,
                'isSale' => true,
                'rating' => 4.5,
                'reviews' => 34,
                'category' => 'Kids',
                'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=400&h=500&fit=crop'
            ])
            @endcomponent
            
            @component('components.product-card', [
                'name' => 'Canvas Backpack',
                'price' => 59.99,
                'salePrice' => 29.99,
                'isSale' => true,
                'rating' => 4.6,
                'reviews' => 112,
                'category' => 'Accessories',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=500&fit=crop'
            ])
            @endcomponent
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.index', ['category' => 'sale']) }}" class="inline-block px-8 py-4 bg-accent text-white rounded-lg font-semibold hover:bg-accent-hover transition-colors">
                View All Sale Items
            </a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">What Our Customers Say</h2>
            <p class="text-gray-600">Join thousands of satisfied customers</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-lg font-bold text-gray-600">JD</div>
                    <div class="ml-4">
                        <h4 class="font-semibold">John Doe</h4>
                        <div class="flex text-yellow-400 text-sm">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"Great quality products and fast shipping. The clothes fit perfectly and the customer service was excellent!"</p>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-lg font-bold text-gray-600">SW</div>
                    <div class="ml-4">
                        <h4 class="font-semibold">Sarah Wilson</h4>
                        <div class="flex text-yellow-400 text-sm">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"I love shopping at TrendyWear! The styles are always on trend and the prices are very affordable."</p>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-lg font-bold text-gray-600">MB</div>
                    <div class="ml-4">
                        <h4 class="font-semibold">Mike Brown</h4>
                        <div class="flex text-yellow-400 text-sm">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p class="text-gray-600">"Excellent shopping experience. The website is easy to navigate and the checkout process was smooth."</p>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest from Our Blog</h2>
            <p class="text-gray-600">Fashion tips, trends, and more</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Blog Post 1 -->
            <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                <div class="aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=250&fit=crop" alt="Blog" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <span class="mr-4"><i class="far fa-calendar mr-1"></i> Jan 15, 2024</span>
                        <span><i class="far fa-comment mr-1"></i> 12 Comments</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 hover:text-accent transition-colors">
                        <a href="#">10 Fashion Trends for 2024</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">Discover the top fashion trends that will dominate this year.</p>
                    <a href="#" class="text-accent font-medium hover:text-accent-hover">Read More</a>
                </div>
            </article>
            
            <!-- Blog Post 2 -->
            <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                <div class="aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=250&fit=crop" alt="Blog" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <span class="mr-4"><i class="far fa-calendar mr-1"></i> Jan 10, 2024</span>
                        <span><i class="far fa-comment mr-1"></i> 8 Comments</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 hover:text-accent transition-colors">
                        <a href="#">How to Build a Capsule Wardrobe</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">Learn how to create a versatile wardrobe with essential pieces.</p>
                    <a href="#" class="text-accent font-medium hover:text-accent-hover">Read More</a>
                </div>
            </article>
            
            <!-- Blog Post 3 -->
            <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                <div class="aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?w=400&h=250&fit=crop" alt="Blog" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 mb-3">
                        <span class="mr-4"><i class="far fa-calendar mr-1"></i> Jan 5, 2024</span>
                        <span><i class="far fa-comment mr-1"></i> 15 Comments</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 hover:text-accent transition-colors">
                        <a href="#">Sustainable Fashion: A Complete Guide</a>
                    </h3>
                    <p class="text-gray-600 text-sm mb-4">Everything you need to know about sustainable fashion.</p>
                    <a href="#" class="text-accent font-medium hover:text-accent-hover">Read More</a>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-accent">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Subscribe to Our Newsletter</h2>
        <p class="text-white text-opacity-80 mb-8 max-w-2xl mx-auto">Get exclusive offers and updates straight to your inbox</p>
        <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
            <input type="email" placeholder="Enter your email" class="flex-1 px-6 py-4 rounded-lg bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white">
            <button type="submit" class="px-8 py-4 bg-primary text-white rounded-lg font-semibold hover:bg-gray-800 transition-colors">
                Subscribe
            </button>
        </form>
    </div>
</section>
@endsection
