<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main Categories with Unsplash images
        $categories = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'description' => 'Discover the latest trends in men\'s fashion',
                'image' => 'https://images.unsplash.com/photo-1490578474895-699cd4e2cf59?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 1,
                'children' => [
                    ['name' => 'Shirts', 'slug' => 'shirts', 'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400&h=400&fit=crop', 'sort_order' => 1],
                    ['name' => 'Pants', 'slug' => 'pants', 'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400&h=400&fit=crop', 'sort_order' => 2],
                    ['name' => 'Jackets', 'slug' => 'jackets', 'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400&h=400&fit=crop', 'sort_order' => 3],
                    ['name' => 'Suits', 'slug' => 'suits', 'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=400&h=400&fit=crop', 'sort_order' => 4],
                ]
            ],
            [
                'name' => 'Women',
                'slug' => 'women',
                'description' => 'Explore stylish options for women',
                'image' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 2,
                'children' => [
                    ['name' => 'Dresses', 'slug' => 'dresses', 'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400&h=400&fit=crop', 'sort_order' => 1],
                    ['name' => 'Tops', 'slug' => 'tops', 'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=400&h=400&fit=crop', 'sort_order' => 2],
                    ['name' => 'Skirts', 'slug' => 'skirts', 'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=400&h=400&fit=crop', 'sort_order' => 3],
                    ['name' => 'Shoes', 'slug' => 'women-shoes', 'image' => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=400&h=400&fit=crop', 'sort_order' => 4],
                ]
            ],
            [
                'name' => 'Kids',
                'slug' => 'kids',
                'description' => 'Fun and comfortable clothing for kids',
                'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 3,
                'children' => [
                    ['name' => 'Boys', 'slug' => 'boys', 'image' => 'https://images.unsplash.com/photo-1519235106638-35e35556b40d?w=400&h=400&fit=crop', 'sort_order' => 1],
                    ['name' => 'Girls', 'slug' => 'girls', 'image' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=400&h=400&fit=crop', 'sort_order' => 2],
                    ['name' => 'Baby', 'slug' => 'baby', 'image' => 'https://images.unsplash.com/photo-1522771753035-0a1524aaad94?w=400&h=400&fit=crop', 'sort_order' => 3],
                ]
            ],
            [
                'name' => 'Sale',
                'slug' => 'sale',
                'description' => 'Great deals on selected items',
                'image' => 'https://images.unsplash.com/photo-1607082350899-7e105aa886ae?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 4,
                'children' => []
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'description' => 'Complete your look with our accessories',
                'image' => 'https://images.unsplash.com/photo-1523293188086-b431e93f9afb?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 5,
                'children' => [
                    ['name' => 'Bags', 'slug' => 'bags', 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop', 'sort_order' => 1],
                    ['name' => 'Watches', 'slug' => 'watches', 'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=400&fit=crop', 'sort_order' => 2],
                    ['name' => 'Jewelry', 'slug' => 'jewelry', 'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=400&fit=crop', 'sort_order' => 3],
                ]
            ],
            [
                'name' => 'Shoes',
                'slug' => 'shoes',
                'description' => 'Step in style with our shoe collection',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&h=600&fit=crop',
                'is_active' => true,
                'sort_order' => 6,
                'children' => [
                    ['name' => 'Sneakers', 'slug' => 'sneakers', 'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=400&fit=crop', 'sort_order' => 1],
                    ['name' => 'Boots', 'slug' => 'boots', 'image' => 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=400&h=400&fit=crop', 'sort_order' => 2],
                    ['name' => 'Sandals', 'slug' => 'sandals', 'image' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=400&h=400&fit=crop', 'sort_order' => 3],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $category = Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'parent_id' => null,
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'] ?? '',
                    'image' => $categoryData['image'] ?? null,
                    'is_active' => $categoryData['is_active'] ?? true,
                    'sort_order' => $categoryData['sort_order'] ?? 0,
                ]
            );

            // Create children categories
            foreach ($children as $childData) {
                Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    [
                        'parent_id' => $category->id,
                        'name' => $childData['name'],
                        'description' => '',
                        'image' => $childData['image'] ?? null,
                        'is_active' => true,
                        'sort_order' => $childData['sort_order'] ?? 0,
                    ]
                );
            }
        }
    }
}
