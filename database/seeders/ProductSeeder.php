<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = $this->catalog();
        $seedStart = Carbon::now()->subDays(75);
        $counter = 1;

        foreach ($catalog as $group) {
            $categoryId = $this->findSubcategoryId($group['parent'], $group['subcategory']);

            if (!$categoryId) {
                $this->command?->warn("Skipping {$group['parent']} > {$group['subcategory']} (category not found).");
                continue;
            }

            foreach ($group['products'] as $item) {
                $slug = Str::slug($item['name']);
                $description = $item['description'];
                $createdAt = $seedStart->copy()->addHours($counter * 6);
                $isSale = isset($item['sale_price']) && (float) $item['sale_price'] < (float) $item['price'];

                $product = Product::firstOrNew(['slug' => $slug]);

                if (!$product->exists) {
                    $product->created_at = $createdAt;
                }

                $product->fill([
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'description' => $description,
                    'short_description' => Str::limit($description, 120),
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'] ?? null,
                    'sku' => $item['sku'] ?? $this->generateSku($group['parent'], $group['subcategory'], $counter),
                    'stock_quantity' => $item['stock_quantity'],
                    'is_sale' => $isSale,
                    'is_new' => $item['is_new'] ?? false,
                    'is_active' => true,
                    'image' => $item['image_url'] ?? $group['image_url'],
                    'meta_title' => $item['name'] . ' | TrendyWear',
                    'meta_description' => Str::limit($description, 155),
                ]);

                $product->updated_at = $createdAt;
                $product->save();

                $counter++;
            }
        }

        $this->command?->info('ProductSeeder completed.');
    }

    /**
     * Resolve subcategory ID by parent category + child category names.
     */
    private function findSubcategoryId(string $parentName, string $subcategoryName): ?int
    {
        return Category::query()
            ->where('name', $subcategoryName)
            ->whereHas('parent', function ($query) use ($parentName) {
                $query->where('name', $parentName);
            })
            ->value('id');
    }

    private function generateSku(string $parent, string $subcategory, int $counter): string
    {
        $prefix = strtoupper(Str::substr($parent, 0, 1) . Str::substr($subcategory, 0, 2));
        return $prefix . '-' . str_pad((string) $counter, 4, '0', STR_PAD_LEFT);
    }

    private function catalog(): array
    {
        // Exchange rate: 1 USD = 56 PHP
        $usdToPhp = 56;
        
        return [
            [
                'parent' => 'Men',
                'subcategory' => 'Shirts',
                'image_url' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Classic White Oxford Shirt', 'description' => 'A timeless white oxford shirt in breathable cotton with a sharp tailored fit for office and smart casual looks.', 'price' => 69.90 * $usdToPhp, 'sale_price' => 54.90 * $usdToPhp, 'stock_quantity' => 42],
                    ['name' => 'Slim Fit Casual Denim Shirt', 'description' => 'Soft-wash denim shirt with a slim silhouette and easy layering comfort for daily wear.', 'price' => 59.90 * $usdToPhp, 'stock_quantity' => 36, 'is_new' => true],
                    ['name' => 'Formal Business Pinstripe Shirt', 'description' => 'Professional pinstripe shirt with crisp structure and wrinkle-resistant finish for long workdays.', 'price' => 79.90 * $usdToPhp, 'sale_price' => 64.90 * $usdToPhp, 'stock_quantity' => 28],
                ],
            ],
            [
                'parent' => 'Men',
                'subcategory' => 'Pants',
                'image_url' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Tailored Chino Trousers', 'description' => 'Refined chinos in stretch twill with a modern tapered leg for polished everyday style.', 'price' => 74.90 * $usdToPhp, 'stock_quantity' => 31],
                    ['name' => 'Stretch Slim Fit Jeans', 'description' => 'Classic slim denim jeans with flexible stretch and a rich indigo finish.', 'price' => 84.90 * $usdToPhp, 'sale_price' => 69.90 * $usdToPhp, 'stock_quantity' => 44],
                    ['name' => 'Relaxed Linen Drawstring Pants', 'description' => 'Lightweight linen-blend drawstring pants made for comfort in warm weather.', 'price' => 64.90 * $usdToPhp, 'stock_quantity' => 26, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Men',
                'subcategory' => 'Jackets',
                'image_url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Lightweight Bomber Jacket', 'description' => 'Urban bomber jacket with ribbed trims and lightweight shell for versatile layering.', 'price' => 119.90 * $usdToPhp, 'sale_price' => 99.90 * $usdToPhp, 'stock_quantity' => 22],
                    ['name' => 'Water-Resistant Field Jacket', 'description' => 'Utility field jacket with multiple pockets and water-resistant finish for everyday wear.', 'price' => 139.90 * $usdToPhp, 'stock_quantity' => 18],
                    ['name' => 'Wool Blend Winter Coat', 'description' => 'Premium wool blend coat with warm lining and structured cut for elevated cold-weather style.', 'price' => 189.90 * $usdToPhp, 'sale_price' => 159.90 * $usdToPhp, 'stock_quantity' => 12],
                ],
            ],
            [
                'parent' => 'Men',
                'subcategory' => 'Suits',
                'image_url' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Modern Fit Two-Piece Suit', 'description' => 'A polished two-piece suit with modern tailoring for weddings, meetings, and formal events.', 'price' => 249.90 * $usdToPhp, 'stock_quantity' => 14],
                    ['name' => 'Charcoal Executive Suit', 'description' => 'Executive charcoal suit crafted with wrinkle-resistant fabric for boardroom-ready style.', 'price' => 289.90 * $usdToPhp, 'sale_price' => 249.90 * $usdToPhp, 'stock_quantity' => 9],
                    ['name' => 'Navy Wedding Suit Set', 'description' => 'Refined navy suit set with premium construction and elegant drape for special occasions.', 'price' => 319.90 * $usdToPhp, 'stock_quantity' => 7, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Women',
                'subcategory' => 'Dresses',
                'image_url' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Floral Summer Dress', 'description' => 'Flowy floral dress with lightweight feel and flattering waistline for warm-weather days.', 'price' => 89.90 * $usdToPhp, 'sale_price' => 69.90 * $usdToPhp, 'stock_quantity' => 38],
                    ['name' => 'Elegant Evening Dress', 'description' => 'Evening dress with refined drape and statement silhouette for formal occasions.', 'price' => 179.90 * $usdToPhp, 'stock_quantity' => 16],
                    ['name' => 'Casual Cotton Midi Dress', 'description' => 'Soft cotton midi dress with relaxed fit and breathable comfort for daily wear.', 'price' => 99.90 * $usdToPhp, 'stock_quantity' => 27, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Women',
                'subcategory' => 'Tops',
                'image_url' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Ribbed Knit Crop Top', 'description' => 'Soft ribbed knit crop top with comfortable stretch and modern silhouette.', 'price' => 49.90 * $usdToPhp, 'stock_quantity' => 52],
                    ['name' => 'Satin Wrap Blouse', 'description' => 'Silky satin wrap blouse with elegant drape from office styling to evening looks.', 'price' => 69.90 * $usdToPhp, 'sale_price' => 54.90 * $usdToPhp, 'stock_quantity' => 34],
                    ['name' => 'Oversized Graphic Tee', 'description' => 'Relaxed oversized graphic tee in premium cotton jersey for casual streetwear outfits.', 'price' => 39.90 * $usdToPhp, 'stock_quantity' => 47, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Women',
                'subcategory' => 'Skirts',
                'image_url' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'High-Waist Pleated Skirt', 'description' => 'High-waist pleated skirt with elegant flow and flattering movement for day-to-night wear.', 'price' => 79.90 * $usdToPhp, 'stock_quantity' => 29],
                    ['name' => 'A-Line Denim Skirt', 'description' => 'Classic A-line denim skirt with structured fit and easy everyday versatility.', 'price' => 69.90 * $usdToPhp, 'sale_price' => 54.90 * $usdToPhp, 'stock_quantity' => 33],
                    ['name' => 'Satin Slip Skirt', 'description' => 'Minimal satin slip skirt with smooth drape for refined modern styling.', 'price' => 89.90 * $usdToPhp, 'stock_quantity' => 21, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Women',
                'subcategory' => 'Shoes',
                'image_url' => 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Pointed Toe Heels', 'description' => 'Elegant pointed-toe heels with cushioned insole for events and evening styling.', 'price' => 129.90 * $usdToPhp, 'sale_price' => 99.90 * $usdToPhp, 'stock_quantity' => 19],
                    ['name' => 'Everyday White Sneakers', 'description' => 'Clean white sneakers with lightweight sole and soft lining for daily comfort.', 'price' => 109.90 * $usdToPhp, 'stock_quantity' => 24],
                    ['name' => 'Block Heel Ankle Boots', 'description' => 'Chic ankle boots with stable block heel and easy side-zip closure.', 'price' => 149.90 * $usdToPhp, 'stock_quantity' => 15, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Kids',
                'subcategory' => 'Boys',
                'image_url' => 'https://images.unsplash.com/photo-1519235106638-35e35556b40d?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Boys Graphic Hoodie', 'description' => 'Cozy boys hoodie with playful print and soft fleece lining for everyday activity.', 'price' => 44.90 * $usdToPhp, 'stock_quantity' => 40],
                    ['name' => 'Boys Slim Jogger Pants', 'description' => 'Stretch jogger pants with tapered fit and elastic waist for active comfort.', 'price' => 34.90 * $usdToPhp, 'sale_price' => 27.90 * $usdToPhp, 'stock_quantity' => 46],
                    ['name' => 'Boys School Polo Shirt', 'description' => 'School-ready polo shirt in breathable cotton blend with durable stitching.', 'price' => 24.90 * $usdToPhp, 'stock_quantity' => 55, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Kids',
                'subcategory' => 'Girls',
                'image_url' => 'https://images.unsplash.com/photo-1519457431-44ccd64a579b?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Girls Ruffle Sleeve Dress', 'description' => 'Charming ruffle sleeve dress for girls with soft fabric and playful movement.', 'price' => 39.90 * $usdToPhp, 'stock_quantity' => 42],
                    ['name' => 'Girls Printed Leggings Set', 'description' => 'Two-piece leggings set with colorful print and stretch comfort for active play.', 'price' => 32.90 * $usdToPhp, 'sale_price' => 25.90 * $usdToPhp, 'stock_quantity' => 48],
                    ['name' => 'Girls Denim Jacket', 'description' => 'Classic denim jacket with soft lining for lightweight layering in cooler weather.', 'price' => 49.90 * $usdToPhp, 'stock_quantity' => 30, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Kids',
                'subcategory' => 'Baby',
                'image_url' => 'https://images.unsplash.com/photo-1522771753035-0a1524aaad94?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Baby Cotton Romper Set', 'description' => 'Soft cotton romper set with easy snap buttons for gentle daily comfort.', 'price' => 29.90 * $usdToPhp, 'stock_quantity' => 60],
                    ['name' => 'Baby Knit Cardigan', 'description' => 'Warm baby knit cardigan with button front and soft-touch yarn.', 'price' => 34.90 * $usdToPhp, 'sale_price' => 27.90 * $usdToPhp, 'stock_quantity' => 35],
                    ['name' => 'Baby Soft Sole Shoes', 'description' => 'Lightweight baby soft sole shoes designed for comfort during first steps.', 'price' => 24.90 * $usdToPhp, 'stock_quantity' => 50, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Accessories',
                'subcategory' => 'Bags',
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Leather Tote Bag', 'description' => 'Spacious leather tote with durable handles and organized interior for daily essentials.', 'price' => 119.90 * $usdToPhp, 'sale_price' => 94.90 * $usdToPhp, 'stock_quantity' => 20],
                    ['name' => 'Mini Crossbody Bag', 'description' => 'Compact crossbody bag with adjustable strap and secure zip pockets.', 'price' => 79.90 * $usdToPhp, 'stock_quantity' => 26],
                    ['name' => 'Travel Backpack', 'description' => 'Versatile backpack with padded straps and laptop sleeve for travel and commuting.', 'price' => 99.90 * $usdToPhp, 'stock_quantity' => 24, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Accessories',
                'subcategory' => 'Watches',
                'image_url' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Stainless Steel Chronograph Watch', 'description' => 'Classic chronograph watch with stainless steel case and refined details.', 'price' => 199.90 * $usdToPhp, 'sale_price' => 169.90 * $usdToPhp, 'stock_quantity' => 14],
                    ['name' => 'Minimal Mesh Strap Watch', 'description' => 'Sleek minimalist watch with mesh strap and elegant slim profile.', 'price' => 149.90 * $usdToPhp, 'stock_quantity' => 18],
                    ['name' => 'Sport Digital Watch', 'description' => 'Water-resistant digital watch with durable strap for active lifestyles.', 'price' => 89.90 * $usdToPhp, 'stock_quantity' => 32, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Accessories',
                'subcategory' => 'Jewelry',
                'image_url' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Gold Plated Hoop Earrings', 'description' => 'Lightweight gold plated hoop earrings for polished everyday accessorizing.', 'price' => 59.90 * $usdToPhp, 'stock_quantity' => 45],
                    ['name' => 'Layered Pendant Necklace', 'description' => 'Layered pendant necklace set designed for effortless casual and evening styling.', 'price' => 69.90 * $usdToPhp, 'sale_price' => 54.90 * $usdToPhp, 'stock_quantity' => 37],
                    ['name' => 'Sterling Silver Charm Bracelet', 'description' => 'Sterling silver charm bracelet with secure clasp and timeless elegance.', 'price' => 79.90 * $usdToPhp, 'stock_quantity' => 29, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Shoes',
                'subcategory' => 'Sneakers',
                'image_url' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Urban Street Sneakers', 'description' => 'Street-style sneakers with cushioned sole and breathable upper.', 'price' => 129.90 * $usdToPhp, 'stock_quantity' => 28],
                    ['name' => 'Running Performance Sneakers', 'description' => 'Performance sneakers with responsive cushioning and lightweight support.', 'price' => 139.90 * $usdToPhp, 'sale_price' => 114.90 * $usdToPhp, 'stock_quantity' => 22],
                    ['name' => 'Retro Low-Top Sneakers', 'description' => 'Retro-inspired low-top sneakers with durable sole and classic panel design.', 'price' => 119.90 * $usdToPhp, 'stock_quantity' => 25, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Shoes',
                'subcategory' => 'Boots',
                'image_url' => 'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Leather Chelsea Boots', 'description' => 'Premium leather Chelsea boots with elastic side panels and sturdy sole.', 'price' => 179.90 * $usdToPhp, 'stock_quantity' => 17],
                    ['name' => 'Lace-Up Combat Boots', 'description' => 'Bold lace-up combat boots with rugged outsole for statement styling.', 'price' => 189.90 * $usdToPhp, 'sale_price' => 159.90 * $usdToPhp, 'stock_quantity' => 13],
                    ['name' => 'Suede Desert Boots', 'description' => 'Classic suede desert boots with cushioned footbed and lightweight comfort.', 'price' => 159.90 * $usdToPhp, 'stock_quantity' => 16, 'is_new' => true],
                ],
            ],
            [
                'parent' => 'Shoes',
                'subcategory' => 'Sandals',
                'image_url' => 'https://images.unsplash.com/photo-1603487742131-4160ec999306?w=800&h=1000&fit=crop',
                'products' => [
                    ['name' => 'Strappy Flat Sandals', 'description' => 'Minimal strappy flat sandals with soft insole for warm-weather comfort.', 'price' => 69.90 * $usdToPhp, 'stock_quantity' => 41],
                    ['name' => 'Platform Slide Sandals', 'description' => 'Comfortable platform slide sandals with cushioned base and modern shape.', 'price' => 79.90 * $usdToPhp, 'sale_price' => 62.90 * $usdToPhp, 'stock_quantity' => 36],
                    ['name' => 'Comfort Sport Sandals', 'description' => 'Sport sandals with adjustable straps, grip outsole, and ergonomic footbed.', 'price' => 89.90 * $usdToPhp, 'stock_quantity' => 33, 'is_new' => true],
                ],
            ],
        ];
    }
}

