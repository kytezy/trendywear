<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'sale_price',
        'sku',
        'stock_quantity',
        'is_sale',
        'is_new',
        'is_active',
        'image',
        'images',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'is_sale' => 'boolean',
        'is_new' => 'boolean',
        'is_active' => 'boolean',
        'stock_quantity' => 'integer',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'images' => 'array',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the order items for this product.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the reviews for this product.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    /**
     * Get the users who wishlisted this product.
     */
    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    /**
     * Get the current price (sale price if on sale, otherwise regular price).
     */
    public function getCurrentPriceAttribute(): float
    {
        if ($this->is_sale && $this->sale_price) {
            return (float) $this->sale_price;
        }
        return (float) $this->price;
    }
    
    /**
     * Format price to PHP currency.
     */
    public function formattedPrice(?float $price = null): string
    {
        $price = $price ?? (float) $this->current_price;
        return '₱' . number_format($price, 2);
    }
    
    /**
     * Get formatted current price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₱' . number_format($this->current_price, 2);
    }
    
    /**
     * Get formatted regular price (even if on sale).
     */
    public function getFormattedRegularPriceAttribute(): string
    {
        return '₱' . number_format((float) $this->price, 2);
    }
    
    /**
     * Get formatted sale price.
     */
    public function getFormattedSalePriceAttribute(): ?string
    {
        if ($this->sale_price) {
            return '₱' . number_format((float) $this->sale_price, 2);
        }
        return null;
    }

    /**
     * Check if the product is in stock.
     */
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    /**
     * Check if the product is on sale.
     */
    public function isOnSale(): bool
    {
        return $this->is_sale && $this->sale_price && $this->sale_price < $this->price;
    }

    /**
     * Calculate discount percentage.
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->isOnSale()) {
            return null;
        }
        
        $discount = (($this->price - $this->sale_price) / $this->price) * 100;
        return round($discount);
    }

    /**
     * Get average rating.
     */
    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get total reviews count.
     */
    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for products on sale.
     */
    public function scopeOnSale($query)
    {
        return $query->where('is_sale', true);
    }

    /**
     * Scope for new products.
     */
    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }

    /**
     * Scope for in stock products.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    /**
     * Scope for new arrival products (products marked as new).
     */
    public function scopeNewArrivals($query)
    {
        return $query->where('is_new', true);
    }

    /**
     * Scope to filter by category.
     */
    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope to filter by multiple categories.
     */
    public function scopeByCategories($query, array $categoryIds)
    {
        return $query->whereIn('category_id', $categoryIds);
    }

    /**
     * Scope to search products.
     */
    public function scopeSearch($query, string $searchTerm)
    {
        return $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('description', 'like', "%{$searchTerm}%")
                ->orWhere('short_description', 'like', "%{$searchTerm}%")
                ->orWhere('sku', 'like', "%{$searchTerm}%");
        });
    }

    /**
     * Scope to filter by price range.
     */
    public function scopePriceRange($query, ?float $minPrice = null, ?float $maxPrice = null)
    {
        return $query->where(function ($q) use ($minPrice, $maxPrice) {
            if ($minPrice !== null) {
                $q->where('price', '>=', $minPrice)
                    ->orWhere('sale_price', '>=', $minPrice);
            }
            if ($maxPrice !== null) {
                $q->where('price', '<=', $maxPrice)
                    ->orWhere('sale_price', '<=', $maxPrice);
            }
        });
    }

    /**
     * Scope to sort products.
     */
    public function scopeSort($query, string $sortBy = 'newest')
    {
        switch ($sortBy) {
            case 'price_asc':
                return $query->orderByRaw('COALESCE(sale_price, price) ASC');
            case 'price_desc':
                return $query->orderByRaw('COALESCE(sale_price, price) DESC');
            case 'newest':
                return $query->orderBy('created_at', 'desc');
            case 'oldest':
                return $query->orderBy('created_at', 'asc');
            case 'name_asc':
                return $query->orderBy('name', 'asc');
            case 'name_desc':
                return $query->orderBy('name', 'desc');
            default:
                return $query->orderBy('created_at', 'desc');
        }
    }
}
