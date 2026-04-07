<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ReviewService
{
    /**
     * Create a new review for a product.
     */
    public function createReview(User $user, int $productId, array $data): Review
    {
        // Check if user already reviewed this product
        $existingReview = Review::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existingReview) {
            throw new \Exception('You have already reviewed this product.');
        }

        // Check if user purchased this product (for verified badge)
        $hasPurchased = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->whereHas('items', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->exists();

        $review = Review::create([
            'user_id' => $user->id,
            'product_id' => $productId,
            'rating' => $data['rating'],
            'title' => $data['title'],
            'comment' => $data['comment'],
            'is_verified' => $hasPurchased,
            'is_approved' => true, // Auto-approve for now, can be changed to false for moderation
        ]);

        return $review;
    }

    /**
     * Update an existing review.
     */
    public function updateReview(Review $review, array $data): Review
    {
        $review->update($data);
        return $review->fresh();
    }

    /**
     * Delete a review.
     */
    public function deleteReview(Review $review): bool
    {
        return $review->delete();
    }

    /**
     * Get approved reviews for a product.
     */
    public function getProductReviews(int $productId, string $sort = 'newest'): Collection
    {
        $query = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->with(['user']);

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'highest':
                $query->orderBy('rating', 'desc');
                break;
            case 'lowest':
                $query->orderBy('rating', 'asc');
                break;
            case 'helpful':
                $query->orderBy('helpful_count', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
        }

        return $query->get();
    }

    /**
     * Get all reviews by a user.
     */
    public function getUserReviews(User $user): Collection
    {
        return Review::where('user_id', $user->id)
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Mark a review as helpful.
     */
    public function markHelpful(Review $review, User $user): void
    {
        // Check if user already marked this review as helpful
        $review->increment('helpful_count');
    }

    /**
     * Report a review as inappropriate.
     */
    public function reportReview(Review $review, string $reason): void
    {
        $review->update([
            'report_reason' => $reason,
            'reported_at' => now(),
        ]);
    }

    /**
     * Get rating distribution for a product.
     */
    public function getRatingDistribution(int $productId): array
    {
        $reviews = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->get();

        $distribution = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        foreach ($reviews as $review) {
            if (isset($distribution[$review->rating])) {
                $distribution[$review->rating]++;
            }
        }

        return $distribution;
    }

    /**
     * Get average rating for a product.
     */
    public function getAverageRating(int $productId): float
    {
        return Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->avg('rating') ?? 0;
    }

    /**
     * Get total reviews count for a product.
     */
    public function getReviewsCount(int $productId): int
    {
        return Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->count();
    }

    /**
     * Check if user can review a product.
     */
    public function canReview(User $user, int $productId): bool
    {
        // Check if user already reviewed
        if (Review::where('user_id', $user->id)->where('product_id', $productId)->exists()) {
            return false;
        }

        // Check if user purchased the product
        return Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->whereHas('items', function ($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->exists();
    }
}
