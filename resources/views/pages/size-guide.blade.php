@extends('layouts.app')

@section('title', 'Size Guide - TrendyWear')

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Size Guide</h1>
        <p class="text-gray-600">Home / Size Guide</p>
    </div>
</div>

<!-- Size Guide Content -->
<div class="container mx-auto px-4 py-16">
    <div class="max-w-4xl mx-auto">
        <!-- Women's Sizes -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Women's Clothing</h2>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bust (in)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waist (in)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hips (in)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">XS</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">32-33</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">24-25</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">34-35</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">S</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">34-35</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">26-27</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">36-37</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">M</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">36-37</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">28-29</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">38-39</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">L</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">38-39</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">30-32</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">40-42</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">XL</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">40-42</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">33-35</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">43-45</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Men's Sizes -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Men's Clothing</h2>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Chest (in)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waist (in)</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Neck (in)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">S</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">34-36</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">28-30</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">14-14.5</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">M</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">38-40</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">32-34</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">15-15.5</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">L</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">42-44</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">36-38</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">16-16.5</td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">XL</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">46-48</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">40-42</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">17-17.5</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- How to Measure -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">How to Measure</h2>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <ul class="space-y-4 text-gray-600">
                    <li><strong class="text-gray-900">Bust/Chest:</strong> Measure around the fullest part of your bust/chest, keeping the tape parallel to the floor.</li>
                    <li><strong class="text-gray-900">Waist:</strong> Measure around your natural waistline, which is the narrowest part of your torso.</li>
                    <li><strong class="text-gray-900">Hips:</strong> Measure around the fullest part of your hips, about 8 inches below your waistline.</li>
                    <li><strong class="text-gray-900">Neck:</strong> Measure around the base of your neck, just below your Adam's apple.</li>
                </ul>
                <p class="mt-6 text-gray-600">
                    <strong>Note:</strong> Measurements are in inches. If you're between sizes, we recommend sizing up for a more comfortable fit.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
