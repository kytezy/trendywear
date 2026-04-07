<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Collection;

class WishlistService
{
    /**
     * Add a product to the user's wishlist.
     */
    public function addToWishlist(User $user, int $productId): Wishlist
    {
        // Check if product exists
        $product = Product::findOrFail($productId);
        
        // Check if already in wishlist
        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            return $existing;
        }

        return Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);
    }

    /**
     * Remove a product from the user's wishlist.
     */
    public function removeFromWishlist(User $user, int $productId): bool
    {
        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($wishlistItem) {
            return $wishlistItem->delete();
        }

        return false;
    }

    /**
     * Toggle a product in the user's wishlist.
     * Returns true if added, false if removed.
     */
    public function toggle(User $user, int $productId): bool
    {
        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existing) {
            $existing->delete();
            return false;
        } else {
            $this->addToWishlist($user, $productId);
            return true;
        }
    }

    /**
     * Check if a product is in the user's wishlist.
     */
    public function isInWishlist(User $user, int $productId): bool
    {
        return Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Get all products in the user's wishlist.
     */
    public function getUserWishlist(User $user): Collection
    {
        return Wishlist::where('user_id', $user->id)
            ->with(['product.category', 'product.reviews'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                if ($item->product && $item->product->is_active) {
                    return $item;
                }
                return null;
            })
            ->filter()
            ->values();
    }

    /**
     * Get wishlist count.
     */
    public function getWishlistCount(User $user): int
    {
        return Wishlist::where('user_id', $user->id)->count();
    }

    /**
     * Clear all items from the user's wishlist.
     */
    public function clearWishlist(User $user): bool
    {
        return Wishlist::where('user_id', $user->id)->delete() > 0;
    }

    /**
     * Get wishlist items as product IDs.
     */
    public function getWishlistProductIds(User $user): array
    {
        return Wishlist::where('user_id', $user->id)
            ->pluck('product_id')
            ->toArray();
    }

    /**
     * Move product from wishlist to cart and remove from wishlist.
     */
    public function moveToCart(User $user, int $productId, CartService $cartService): bool
    {
        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        $product = $wishlistItem?->product;

        if ($wishlistItem && $product instanceof Product && $product->isInStock()) {
            $cartService->add($product, 1);
            $wishlistItem->delete();
            return true;
        }

        return false;
    }
}
