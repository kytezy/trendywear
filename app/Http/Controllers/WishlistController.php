<?php

namespace App\Http\Controllers;

use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * The wishlist service instance.
     */
    protected WishlistService $wishlistService;

    /**
     * Create a new controller instance.
     */
    public function __construct(WishlistService $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    /**
     * Display the user's wishlist.
     */
    public function index(Request $request): View
    {
        $wishlistItems = $this->wishlistService->getUserWishlist($request->user());
        
        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Add a product to the wishlist.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        try {
            $this->wishlistService->addToWishlist(
                $request->user(),
                $request->product_id
            );

            return response()->json([
                'success' => true,
                'message' => 'Product added to wishlist',
                'wishlist_count' => $this->wishlistService->getWishlistCount($request->user()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove a product from the wishlist.
     */
    public function destroy(Request $request, int $productId): JsonResponse
    {
        try {
            $this->wishlistService->removeFromWishlist(
                $request->user(),
                $productId
            );

            return response()->json([
                'success' => true,
                'message' => 'Product removed from wishlist',
                'wishlist_count' => $this->wishlistService->getWishlistCount($request->user()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Toggle product in wishlist.
     */
    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        try {
            $isInWishlist = $this->wishlistService->toggle(
                $request->user(),
                $request->product_id
            );

            return response()->json([
                'success' => true,
                'message' => $isInWishlist 
                    ? 'Product added to wishlist' 
                    : 'Product removed from wishlist',
                'in_wishlist' => $isInWishlist,
                'wishlist_count' => $this->wishlistService->getWishlistCount($request->user()),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Check if product is in wishlist.
     */
    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $isInWishlist = $this->wishlistService->isInWishlist(
            $request->user(),
            $request->product_id
        );

        return response()->json([
            'success' => true,
            'in_wishlist' => $isInWishlist,
        ]);
    }

    /**
     * Clear all items from wishlist.
     */
    public function clear(Request $request): JsonResponse
    {
        try {
            $this->wishlistService->clearWishlist($request->user());

            return response()->json([
                'success' => true,
                'message' => 'Wishlist cleared',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get wishlist count.
     */
    public function count(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'wishlist_count' => $this->wishlistService->getWishlistCount($request->user()),
        ]);
    }
}
