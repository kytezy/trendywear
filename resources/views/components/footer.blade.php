<!-- Footer -->
<footer class="bg-primary text-white pt-16 pb-8">
    <div class="container mx-auto px-4">
        <!-- Newsletter Section -->
        <div class="border-b border-gray-700 pb-12 mb-12">
            <div class="max-w-2xl mx-auto text-center">
                <h3 class="text-2xl font-bold mb-4">Subscribe to Our Newsletter</h3>
                <p class="text-gray-400 mb-6">Get the latest updates on new products and upcoming sales</p>
                <form class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto">
                    <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-lg bg-gray-800 border border-gray-600 text-white placeholder-gray-400 focus:outline-none focus:border-accent">
                    <button type="submit" class="px-6 py-3 bg-accent text-white rounded-lg hover:bg-accent-hover transition-colors font-medium">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <!-- Company Info -->
            <div>
                <h4 class="text-xl font-bold mb-6">TrendyWear</h4>
                <p class="text-gray-400 mb-6">Your destination for trendy fashion. We offer a wide range of clothing for men, women, and kids at affordable prices.</p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white hover:bg-accent transition-colors">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white hover:bg-accent transition-colors">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white hover:bg-accent transition-colors">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white hover:bg-accent transition-colors">
                        <i class="fab fa-pinterest"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-accent transition-colors">Home</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-accent transition-colors">Shop</a></li>
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-accent transition-colors">About Us</a></li>
                    <li><a href="{{ route('blog') }}" class="text-gray-400 hover:text-accent transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-accent transition-colors">Contact</a></li>
                </ul>
            </div>
            
            <!-- Customer Service -->
            <div>
                <h4 class="text-lg font-semibold mb-6">Customer Service</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('faq') }}" class="text-gray-400 hover:text-accent transition-colors">FAQ</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-gray-400 hover:text-accent transition-colors">Shipping Info</a></li>
                    <li><a href="{{ route('returns') }}" class="text-gray-400 hover:text-accent transition-colors">Returns & Exchanges</a></li>
                    <li><a href="{{ route('orders.track') }}" class="text-gray-400 hover:text-accent transition-colors">Track Order</a></li>
                    <li><a href="{{ route('size-guide') }}" class="text-gray-400 hover:text-accent transition-colors">Size Guide</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-6">Contact Us</h4>
                <ul class="space-y-3 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-3 text-accent"></i>
                        <span>123 Fashion Street<br>New York, NY 10001</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone-alt mr-3 text-accent"></i>
                        <span>+1 (555) 123-4567</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope mr-3 text-accent"></i>
                        <span>support@trendywear.com</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-clock mr-3 text-accent"></i>
                        <span>Mon - Fri: 9AM - 6PM</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Footer -->
        <div class="border-t border-gray-700 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">
                    &copy; {{ date('Y') }} TrendyWear. All rights reserved.
                </p>
                <div class="flex space-x-6 text-sm">
                    <a href="{{ route('privacy') }}" class="text-gray-400 hover:text-accent transition-colors">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="text-gray-400 hover:text-accent transition-colors">Terms & Conditions</a>
                    <a href="{{ route('cookies') }}" class="text-gray-400 hover:text-accent transition-colors">Cookie Policy</a>
                </div>
                <!-- Payment Methods -->
                <div class="flex items-center space-x-2 mt-4 md:mt-0">
                    <i class="fab fa-cc-visa text-2xl text-gray-400"></i>
                    <i class="fab fa-cc-mastercard text-2xl text-gray-400"></i>
                    <i class="fab fa-cc-amex text-2xl text-gray-400"></i>
                    <i class="fab fa-cc-paypal text-2xl text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>
</footer>
