@extends('layouts.app')

@section('title', 'About Us - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">About Us</h1>
        <p class="text-gray-600">Home / About Us</p>
    </div>
</div>

<!-- About Content -->
<div class="container mx-auto px-4 py-16">
    <!-- Story Section -->
    <div class="max-w-4xl mx-auto text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Story</h2>
        <p class="text-gray-600 text-lg leading-relaxed">
            TrendyWear was founded in 2020 with a simple mission: to make fashion accessible, affordable, and sustainable for everyone. 
            What started as a small online boutique has grown into a trusted destination for quality fashion across the globe.
        </p>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
        <div class="text-center">
            <div class="text-4xl font-bold text-accent mb-2">500+</div>
            <div class="text-gray-600">Products</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-accent mb-2">50K+</div>
            <div class="text-gray-600">Customers</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-accent mb-2">100+</div>
            <div class="text-gray-600">Brands</div>
        </div>
        <div class="text-center">
            <div class="text-4xl font-bold text-accent mb-2">24/7</div>
            <div class="text-gray-600">Support</div>
        </div>
    </div>
    
    <!-- Values -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-accent bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-gem text-2xl text-accent"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Quality First</h3>
            <p class="text-gray-600">We prioritize quality in every product we offer, ensuring long-lasting value for our customers.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-accent bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-leaf text-2xl text-accent"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Sustainability</h3>
            <p class="text-gray-600">We're committed to sustainable fashion practices and reducing our environmental impact.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 bg-accent bg-opacity-10 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-heart text-2xl text-accent"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Customer Love</h3>
            <p class="text-gray-600">Our customers are at the heart of everything we do. Your satisfaction is our priority.</p>
        </div>
    </div>
</div>

<!-- Team Section -->
<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Our Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <img src="{{ asset('images/cade.jpg') }}" alt="Cade Clouds" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-lg">
                <h3 class="font-semibold text-gray-900">Cade Clouds</h3>
                <p class="text-gray-500">Developer</p>
            </div>
            <div class="text-center">
                <img src="{{ asset('images/elyn.jpg') }}" alt="Elyn Batalon" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-lg">
                <h3 class="font-semibold text-gray-900">Elyn Batalon</h3>
                <p class="text-gray-500">Designer</p>
            </div>
            <div class="text-center">
                <img src="https://ui-avatars.com/api/?name=Rica+Cataylo&size=128&background=10b981&color=fff&bold=true" alt="Rica Cataylo" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover shadow-lg">
                <h3 class="font-semibold text-gray-900">Rica Cataylo</h3>
                <p class="text-gray-500">Documentation</p>
            </div>
        </div>
    </div>
</section>
@endsection
