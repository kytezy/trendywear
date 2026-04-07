<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * The cart session key.
     */
    const CART_KEY = 'shopping_cart';

    /**
     * Get the cart from session.
     */
    public function getCart(): array
    {
        return Session::get(self::CART_KEY, []);
    }

    /**
     * Save the cart to session.
     */
    public function saveCart(array $cart): void
    {
        Session::put(self::CART_KEY, $cart);
    }

    /**
     * Add an item to the cart.
     */
    public function add(Product $product, int $quantity = 1, array $attributes = []): array
    {
        $cart = $this->getCart();
        $productId = $product->id;

        // Check if product already exists in cart
        if (isset($cart[$productId])) {
            // Update quantity
            $cart[$productId]['quantity'] += $quantity;
        } else {
            // Add new item
            $cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->current_price,
                'image' => $product->image,
                'quantity' => $quantity,
                'stock' => $product->stock_quantity,
                'attributes' => $attributes,
            ];
        }

        $this->saveCart($cart);
        
        return $cart;
    }

    /**
     * Update the quantity of an item in the cart.
     */
    public function update(int $productId, int $quantity): array
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            if ($quantity > 0) {
                // Check stock availability
                if ($quantity > $cart[$productId]['stock']) {
                    $quantity = $cart[$productId]['stock'];
                }
                $cart[$productId]['quantity'] = $quantity;
            } else {
                // Remove item if quantity is 0 or less
                unset($cart[$productId]);
            }
        }

        $this->saveCart($cart);
        
        return $cart;
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(int $productId): array
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        $this->saveCart($cart);
        
        return $cart;
    }

    /**
     * Clear the entire cart.
     */
    public function clear(): void
    {
        Session::forget(self::CART_KEY);
    }

    /**
     * Get the total item count in the cart.
     */
    public function count(): int
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    /**
     * Get the cart total amount.
     */
    public function total(): float
    {
        $cart = $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return round($total, 2);
    }

    /**
     * Get the cart subtotal (before tax and shipping).
     */
    public function subtotal(): float
    {
        return $this->total();
    }

    /**
     * Get formatted total.
     */
    public function formattedTotal(): string
    {
        return '₱' . number_format($this->total(), 2);
    }
    
    /**
     * Format price to PHP currency.
     */
    public function formatPrice(float $price): string
    {
        return '₱' . number_format($price, 2);
    }
    
    /**
     * Get currency symbol.
     */
    public function getCurrencySymbol(): string
    {
        return '₱';
    }
    
    /**
     * Get currency code.
     */
    public function getCurrencyCode(): string
    {
        return 'PHP';
    }

    /**
     * Get cart items with product details.
     */
    public function items(): array
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $productId => $item) {
            $items[$productId] = [
                'id' => $item['product_id'],
                'name' => $item['name'],
                'slug' => $item['slug'],
                'price' => $item['price'],
                'image' => $item['image'],
                'quantity' => $item['quantity'],
                'stock' => $item['stock'],
                'attributes' => $item['attributes'] ?? [],
                'total' => $item['price'] * $item['quantity'],
            ];
        }

        return $items;
    }

    /**
     * Check if cart is empty.
     */
    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }

    /**
     * Check if a product is in the cart.
     */
    public function has(int $productId): bool
    {
        $cart = $this->getCart();
        return isset($cart[$productId]);
    }

    /**
     * Get a specific cart item.
     */
    public function get(int $productId): ?array
    {
        $cart = $this->getCart();
        return $cart[$productId] ?? null;
    }
}
