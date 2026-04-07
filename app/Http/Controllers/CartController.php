<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display the shopping cart page.
     */
    public function index()
    {
        $cartItems = $this->cartService->items();
        $cartTotal = $this->cartService->total();
        $cartCount = $this->cartService->count();

        return view('cart', compact('cartItems', 'cartTotal', 'cartCount'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if product is in stock
        if (!$product->isInStock()) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, this product is out of stock.',
            ], 400);
        }

        // Check available stock
        if ($request->quantity > $product->stock_quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, we don\'t have enough stock. Available: ' . $product->stock_quantity,
            ], 400);
        }

        $this->cartService->add($product, $request->quantity);

        return response()->json([
            'success' => true,
            'message' => $product->name . ' added to cart successfully!',
            'cart_count' => $this->cartService->count(),
            'cart_total' => $this->cartService->formattedTotal(),
        ]);
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0',
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Check if product exists in cart
        $item = $this->cartService->get($productId);
        
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart.',
            ], 404);
        }

        // Check stock
        if ($quantity > $item['stock']) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, we don\'t have enough stock. Available: ' . $item['stock'],
            ], 400);
        }

        if ($quantity === 0) {
            $this->cartService->remove($productId);
            $message = 'Product removed from cart.';
        } else {
            $this->cartService->update($productId, $quantity);
            $message = 'Quantity updated successfully.';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'cart_count' => $this->cartService->count(),
            'cart_total' => $this->cartService->formattedTotal(),
            'item_total' => '₱' . number_format(($this->cartService->get($productId)['price'] ?? 0) * $quantity, 2),
        ]);
    }

    /**
     * Remove a product from the cart.
     */
    public function remove(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $productId = $request->product_id;

        // Check if product exists in cart
        $item = $this->cartService->get($productId);
        
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart.',
            ], 404);
        }

        $this->cartService->remove($productId);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart.',
            'cart_count' => $this->cartService->count(),
            'cart_total' => $this->cartService->formattedTotal(),
        ]);
    }

    /**
     * Clear the entire cart.
     */
    public function clear(): JsonResponse
    {
        $this->cartService->clear();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
            'cart_count' => 0,
            'cart_total' => '₱0.00',
        ]);
    }

    /**
     * Get cart count (for AJAX updates).
     */
    public function count(): JsonResponse
    {
        return response()->json([
            'cart_count' => $this->cartService->count(),
            'cart_total' => $this->cartService->formattedTotal(),
        ]);
    }

    /**
     * Get cart items (for mini cart).
     */
    public function items(): JsonResponse
    {
        $items = $this->cartService->items();
        
        return response()->json([
            'success' => true,
            'items' => $items,
            'cart_count' => $this->cartService->count(),
            'cart_total' => $this->cartService->formattedTotal(),
        ]);
    }
}
