<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the parent category (for nested categories).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Get the child categories.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * Get all products in this category.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    /**
     * Get all descendants (recursive).
     */
    public function allChildren(): HasMany
    {
        return $this->children()->with('allChildren');
    }

    /**
     * Get the full path of the category (e.g., "Men > Shirts").
     */
    public function getFullPathAttribute(): string
    {
        $path = $this->name;
        
        if ($this->parent) {
            $path = $this->parent->full_path . ' > ' . $path;
        }
        
        return $path;
    }

    /**
     * Check if this category is a root category.
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Get all root categories.
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    /**
     * Get all active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Default fallback image for categories when no image is set.
     */
    public const FALLBACK_IMAGE = 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&h=400&fit=crop';

    /**
     * Get the image URL (handles both local and external URLs).
     * Includes fallback to default placeholder image if no image is set.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return self::FALLBACK_IMAGE;
        }

        // If it's already a full URL (http/https), return as is
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        // Otherwise, assume it's a local storage path
        return asset('storage/' . $this->image);
    }

    /**
     * Get the image URL with custom fallback option.
     * 
     * @param string|null $customFallback Custom fallback image URL (optional)
     * @return string
     */
    public function getImageUrlWithFallback(?string $customFallback = null): string
    {
        $imageUrl = $this->image_url;
        return $imageUrl ?? $customFallback ?? self::FALLBACK_IMAGE;
    }
}
