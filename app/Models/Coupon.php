<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'usage_per_user',
        'valid_from',
        'valid_until',
        'discount_type',
        'is_active',
        'description',
        'applicable_categories',
        'applicable_products',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'usage_per_user' => 'integer',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'is_active' => 'boolean',
        'applicable_categories' => 'array',
        'applicable_products' => 'array',
    ];

    /**
     * Get the discount amount for a given order total.
     */
    public function getDiscountAmount(float $orderTotal): float
    {
        $discount = 0;

        switch ($this->type) {
            case 'percentage':
                $discount = ($orderTotal * $this->value) / 100;
                break;
            case 'fixed':
                $discount = $this->value;
                break;
            case 'free_shipping':
                // This is handled differently in the order calculation
                return 0;
        }

        // Apply max discount cap if set
        if ($this->max_discount_amount && $discount > $this->max_discount_amount) {
            $discount = $this->max_discount_amount;
        }

        return min($discount, $orderTotal);
    }

    /**
     * Check if coupon is valid.
     */
    public function isValid(?float $orderTotal = null): bool
    {
        // Check if active
        if (!$this->is_active) {
            return false;
        }

        // Check usage limit
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return false;
        }

        // Check valid from date
        if ($this->valid_from && now()->lt($this->valid_from)) {
            return false;
        }

        // Check valid until date
        if ($this->valid_until && now()->gt($this->valid_until)) {
            return false;
        }

        // Check min order amount
        if ($this->min_order_amount && $orderTotal !== null && $orderTotal < $this->min_order_amount) {
            return false;
        }

        return true;
    }

    /**
     * Check if coupon is valid for a specific user.
     */
    public function isValidForUser(int $userId): bool
    {
        // Check usage per user - would need to check orders table
        return true;
    }

    /**
     * Check if coupon applies to a specific product.
     */
    public function appliesToProduct(int $productId): bool
    {
        // If no specific products are set, applies to all
        if (empty($this->applicable_products)) {
            return true;
        }

        return in_array($productId, $this->applicable_products);
    }

    /**
     * Check if coupon applies to a specific category.
     */
    public function appliesToCategory(int $categoryId): bool
    {
        // If no specific categories are set, applies to all
        if (empty($this->applicable_categories)) {
            return true;
        }

        return in_array($categoryId, $this->applicable_categories);
    }

    /**
     * Increment usage count.
     */
    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }

    /**
     * Scope for active coupons.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for valid coupons (not expired).
     */
    public function scopeValid($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('valid_until')
                ->orWhere('valid_until', '>', now());
        });
    }

    /**
     * Scope for available coupons (not reached usage limit).
     */
    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('usage_limit')
                ->orWhereRaw('used_count < usage_limit');
        });
    }

    /**
     * Find coupon by code (case insensitive).
     */
    public static function findByCode(string $code): ?Coupon
    {
        return static::where('code', strtoupper($code))->first();
    }
}
