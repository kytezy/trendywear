@extends('layouts.app')

@section('title', 'FAQ - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Frequently Asked Questions</h1>
        <p class="text-gray-600">Home / FAQ</p>
    </div>
</div>

<!-- FAQ Content -->
<div class="container mx-auto px-4 py-16">
    <div class="max-w-3xl mx-auto">
        <p class="text-gray-600 text-lg text-center mb-12">
            Find answers to the most commonly asked questions about our products, orders, and services.
        </p>
        
        <!-- FAQ Categories -->
        <div class="space-y-6">
            <!-- Orders & Shipping -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How do I track my order?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        You can track your order by visiting our <a href="{{ route('orders.track') }}" class="text-accent hover:underline">Order Tracking</a> page and entering your order number and email address. You can also track your order by logging into your account and visiting the Orders section.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How long does shipping take?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Standard shipping typically takes 5-7 business days. Express shipping takes 2-3 business days. International shipping takes 10-15 business days depending on the destination. You'll receive a confirmation email with tracking information once your order is shipped.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">What are the shipping costs?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Standard shipping is free for orders over $50. For orders under $50, standard shipping costs $5.99. Express shipping is available for $12.99. International shipping rates vary by destination.
                    </p>
                </div>
            </div>
            
            <!-- Returns & Refunds -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">What is your return policy?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        We offer a 30-day return policy for most items. Products must be unused, unwashed, and in original packaging with tags attached. To initiate a return, please contact our customer service team or go to your order history to request a return.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How do I get a refund?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Once we receive your returned item, we'll inspect it and process your refund within 5-7 business days. The refund will be credited to your original payment method. You'll receive an email confirmation once the refund is processed.
                    </p>
                </div>
            </div>
            
            <!-- Orders & Payment -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">What payment methods do you accept?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        We accept all major credit cards (Visa, MasterCard, American Express, Discover), PayPal, and Apple Pay. All transactions are securely encrypted for your protection.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Can I change or cancel my order after placing it?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        You can change or cancel your order within 1 hour of placing it, as long as it hasn't been processed yet. Please contact our customer service immediately with your order details, and we'll do our best to accommodate your request.
                    </p>
                </div>
            </div>
            
            <!-- Products & Sizing -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How do I find my correct size?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Each product page includes a detailed size chart. You can find your measurements and match them to our chart. If you're between sizes, we recommend sizing up for a more comfortable fit. You can also check product reviews for fit information from other customers.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">Are the colors of the products accurate to the pictures?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        We strive to display colors as accurately as possible. However, there may be slight variations due to differences in monitor displays and photography lighting. If you receive an item that doesn't match your expectations, our return policy allows you to send it back within 30 days.
                    </p>
                </div>
            </div>
            
            <!-- Account -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How do I create an account?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Click on the "Sign Up" or "Register" button at the top of the page. You'll need to provide your email address and create a password. Creating an account allows you to track orders, save your favorites, and enjoy a faster checkout experience.
                    </p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How do I reset my password?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        Click on "Login" at the top of the page, then select "Forgot Password". Enter your email address, and we'll send you a link to reset your password. The link expires after 60 minutes for security purposes.
                    </p>
                </div>
            </div>
            
            <!-- Contact -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <button class="faq-toggle w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none" onclick="toggleFaq(this)">
                    <span class="font-semibold text-gray-900">How can I contact customer support?</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="faq-content px-6 pb-4 hidden">
                    <p class="text-gray-600">
                        You can reach our customer support team via:
                    </p>
                    <ul class="text-gray-600 mt-2 list-disc list-inside">
                        <li>Email: support@trendywear.com</li>
                        <li>Phone: +1 (555) 123-4567</li>
                        <li>Live Chat: Available 24/7 on our website</li>
                        <li>Contact Form: Visit our <a href="{{ route('contact') }}" class="text-accent hover:underline">Contact page</a></li>
                    </ul>
                    <p class="text-gray-600 mt-2">
                        Our team is available Monday through Friday, 9 AM to 6 PM EST.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Still Have Questions -->
        <div class="mt-12 bg-gray-50 rounded-xl p-8 text-center">
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Still Have Questions?</h3>
            <p class="text-gray-600 mb-6">Can't find the answer you're looking for? Contact our customer support team.</p>
            <a href="{{ route('contact') }}" class="inline-block px-6 py-3 bg-accent text-white font-medium rounded-lg hover:bg-accent-hover transition-colors">
                Contact Us
            </a>
        </div>
    </div>
</div>

<script>
    function toggleFaq(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('svg');
        
        content.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection
