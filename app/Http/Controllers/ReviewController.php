<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * The review service instance.
     */
    protected ReviewService $reviewService;

    /**
     * Create a new controller instance.
     */
    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Display reviews for a product.
     */
    public function index(Request $request, int $productId): View
    {
        $product = Product::findOrFail($productId);
        $reviews = $this->reviewService->getProductReviews($productId, $request->get('sort', 'newest'));
        
        return view('reviews.index', compact('product', 'reviews'));
    }

    /**
     * Store a new review.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string|min:10',
        ]);

        try {
            $review = $this->reviewService->createReview(
                $request->user(),
                $request->product_id,
                $request->only(['rating', 'title', 'comment'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully! It will be visible after approval.',
                'review' => $review,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update a review.
     */
    public function update(Request $request, Review $review): JsonResponse
    {
        // Ensure user owns the review
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own reviews.',
            ], 403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'comment' => 'required|string|min:10',
        ]);

        try {
            $this->reviewService->updateReview(
                $review,
                $request->only(['rating', 'title', 'comment'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Review updated successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete a review.
     */
    public function destroy(Request $request, Review $review): JsonResponse
    {
        // Ensure user owns the review or is admin
        if ($review->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own reviews.',
            ], 403);
        }

        try {
            $this->reviewService->deleteReview($review);

            return response()->json([
                'success' => true,
                'message' => 'Review deleted successfully!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Mark review as helpful.
     */
    public function helpful(Request $request, Review $review): JsonResponse
    {
        try {
            $this->reviewService->markHelpful($review, $request->user());

            return response()->json([
                'success' => true,
                'message' => 'Thanks for your feedback!',
                'helpful_count' => $review->fresh()->helpful_count,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Report a review as inappropriate.
     */
    public function report(Request $request, Review $review): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        try {
            $this->reviewService->reportReview($review, $request->reason);

            return response()->json([
                'success' => true,
                'message' => 'Report submitted. Thank you!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get user's reviews.
     */
    public function userReviews(Request $request): View
    {
        $reviews = $this->reviewService->getUserReviews($request->user());

        return view('reviews.user-reviews', compact('reviews'));
    }
}
