@extends('layouts.app')

@section('title', 'Blog - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Blog</h1>
        <p class="text-gray-600">Home / Blog</p>
    </div>
</div>

<!-- Blog Content -->
<div class="container mx-auto px-4 py-16">
    <!-- Featured Post -->
    <div class="mb-16">
        <article class="bg-white rounded-xl overflow-hidden shadow-md">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="aspect-video lg:aspect-auto">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=500&fit=crop" alt="Featured" class="w-full h-full object-cover">
                </div>
                <div class="p-8 flex flex-col justify-center">
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <span class="mr-4"><i class="far fa-calendar mr-1"></i> Jan 20, 2024</span>
                        <span><i class="far fa-comment mr-1"></i> 15 Comments</span>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">10 Fashion Trends for 2024 You Need to Know</h2>
                    <p class="text-gray-600 mb-6">Discover the top fashion trends that will dominate this year. From sustainable fashion to bold colors, we've got you covered.</p>
                    <a href="#" class="text-accent font-medium hover:text-accent-hover">Read More</a>
                </div>
            </div>
        </article>
    </div>
    
    <!-- Blog Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @for($i = 1; $i <= 6; $i++)
        <article class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow">
            <div class="aspect-video overflow-hidden">
                <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=250&fit=crop" alt="Blog" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3">
                    <span class="mr-4"><i class="far fa-calendar mr-1"></i> Jan {{ 20 - $i }}, 2024</span>
                    <span><i class="far fa-comment mr-1"></i> {{ rand(5, 20) }} Comments</span>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2 hover:text-accent transition-colors">
                    <a href="#">Blog Post Title {{ $i }}</a>
                </h3>
                <p class="text-gray-600 text-sm mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt.</p>
                <a href="#" class="text-accent font-medium hover:text-accent-hover">Read More</a>
            </div>
        </article>
        @endfor
    </div>
    
    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
        <nav class="flex items-center gap-2">
            <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                <i class="fas fa-chevron-left"></i>
            </a>
            <a href="#" class="px-4 py-2 bg-accent text-white rounded-lg">1</a>
            <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">2</a>
            <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">3</a>
            <a href="#" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                <i class="fas fa-chevron-right"></i>
            </a>
        </nav>
    </div>
</div>
@endsection
