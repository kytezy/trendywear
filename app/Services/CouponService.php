<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\User;

class CouponService
{
    /**
     * Validate and apply a coupon code.
     */
    public function applyCoupon(string $code, float $orderTotal, ?User $user = null): array
    {
        $coupon = Coupon::findByCode($code);

        if (!$coupon) {
            return [
                'success' => false,
                'message' => 'Invalid coupon code',
            ];
        }

        // Check if coupon is valid
        if (!$coupon->isValid($orderTotal)) {
            if ($coupon->valid_until && now()->gt($coupon->valid_until)) {
                return [
                    'success' => false,
                    'message' => 'This coupon has expired',
                ];
            }
            if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                return [
                    'success' => false,
                    'message' => 'This coupon has reached its usage limit',
                ];
            }
            if ($coupon->min_order_amount && $orderTotal < $coupon->min_order_amount) {
                return [
                    'success' => false,
                    'message' => 'Minimum order amount of $' . number_format((float) $coupon->min_order_amount, 2) . ' required',
                ];
            }
            return [
                'success' => false,
                'message' => 'This coupon is not valid',
            ];
        }

        // Check user usage limit
        if ($user && $coupon->usage_per_user) {
            $userUsageCount = Order::where('user_id', $user->id)
                ->where('coupon_code', $coupon->code)
                ->count();

            if ($userUsageCount >= $coupon->usage_per_user) {
                return [
                    'success' => false,
                    'message' => 'You have already used this coupon',
                ];
            }
        }

        // Calculate discount
        $discountAmount = $coupon->getDiscountAmount($orderTotal);

        return [
            'success' => true,
            'message' => 'Coupon applied successfully',
            'coupon' => $coupon,
            'discount_amount' => $discountAmount,
            'new_total' => max($orderTotal - $discountAmount, 0),
        ];
    }

    /**
     * Remove a coupon from the order.
     */
    public function removeCoupon(string $code, float $orderTotal): array
    {
        $coupon = Coupon::findByCode($code);

        if (!$coupon) {
            return [
                'success' => false,
                'message' => 'Coupon not found',
            ];
        }

        // Calculate what the total would be without the coupon
        return [
            'success' => true,
            'message' => 'Coupon removed',
            'original_total' => $orderTotal,
        ];
    }

    /**
     * Get all available coupons.
     */
    public function getAvailableCoupons(): array
    {
        return Coupon::active()
            ->valid()
            ->available()
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Record coupon usage after order completion.
     */
    public function recordUsage(Coupon $coupon): void
    {
        $coupon->incrementUsage();
    }

    /**
     * Get coupon by code.
     */
    public function getCouponByCode(string $code): ?Coupon
    {
        return Coupon::findByCode($code);
    }
}
