@extends('layouts.app')

@section('title', 'Cookie Policy - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Cookie Policy</h1>
        <p class="text-gray-600">Home / Cookie Policy</p>
    </div>
</div>

<!-- Cookie Policy Content -->
<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <p class="text-gray-600 mb-8">Last updated: {{ date('F d, Y') }}</p>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">What Are Cookies</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600">
                Cookies are small text files that are placed on your computer or mobile device when you visit a website. 
                They are widely used to make websites work more efficiently and provide information to website owners.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">How We Use Cookies</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">We use cookies for the following purposes:</p>
            <ul class="list-disc list-inside space-y-2 text-gray-600">
                <li>To keep you logged in during your visit</li>
                <li>To remember your shopping cart items</li>
                <li>To understand how you use our website</li>
                <li>To improve our website's performance</li>
                <li>To personalize your shopping experience</li>
            </ul>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Types of Cookies We Use</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <ul class="space-y-4 text-gray-600">
                <li><strong class="text-gray-900">Essential Cookies:</strong> These cookies are necessary for the website to function properly. They enable basic features like page navigation and access to secure areas.</li>
                <li><strong class="text-gray-900">Analytics Cookies:</strong> These cookies help us understand how visitors interact with our website by collecting and reporting information anonymously.</li>
                <li><strong class="text-gray-900">Marketing Cookies:</strong> These cookies are used to track visitors across websites to display relevant advertisements.</li>
            </ul>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Managing Cookies</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 mb-12">
            <p class="text-gray-600 mb-4">
                Most web browsers allow you to control cookies through browser settings. 
                You can choose to block or delete cookies, but this may affect your experience on our website.
            </p>
            <p class="text-gray-600">
                To manage cookies, please check your browser's help section for instructions on how to block or delete cookies.
            </p>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Contact Us</h2>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-600">
                If you have any questions about our Cookie Policy, please contact us at 
                <a href="mailto:support@trendywear.com" class="text-accent hover:underline">support@trendywear.com</a>.
            </p>
        </div>
    </div>
</div>
@endsection
