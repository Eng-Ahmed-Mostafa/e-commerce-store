<?php

namespace App\Services;

use App\Exceptions\CouponNotUsableException;
use App\Models\Coupon;

class CouponService
{
    /**
     * Re-check the cart's coupon against its limits inside the order
     * transaction and record the use.
     *
     * The order is refused when the coupon stopped being usable between
     * applying it and placing the order, so the customer is never charged a
     * total different from the one they saw.
     *
     * @throws CouponNotUsableException
     */
    public function redeem(?int $couponId, ?int $userId, float $subtotal, int $orderId): void
    {
        if (! $couponId) {
            return;
        }

        // Lock the coupon row so two orders cannot both take the last use.
        $coupon = Coupon::whereKey($couponId)->lockForUpdate()->first();

        if (! $coupon) {
            // Deleted between applying and ordering; the cart no longer carries
            // a coupon, so there is nothing to redeem.
            return;
        }

        if ($error = $coupon->usageError($userId, $subtotal)) {
            throw new CouponNotUsableException(
                $error . ' Remove the coupon from your cart and place the order again.'
            );
        }

        $coupon->usages()->create([
            'user_id' => $userId,
            'order_id' => $orderId,
        ]);

        $coupon->increment('used_count');
    }
}
