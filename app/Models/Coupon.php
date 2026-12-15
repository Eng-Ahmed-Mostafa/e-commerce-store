<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Coupon extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'type',
        'value',
        'cart_value',
        'expiry_date',
        'max_uses',
        'used_count',
        'one_per_customer',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'max_uses' => 'integer',
        'used_count' => 'integer',
        'one_per_customer' => 'boolean',
    ];

    public function carts() {
        return $this->hasMany(Cart::class);
    }

    /**
     * One row per order that redeemed this coupon.
     */
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    /**
     * Explain why this coupon cannot be used on a cart worth $subtotal by the
     * given customer, or return null when it can be used.
     */
    public function usageError(?int $userId, float $subtotal): ?string
    {
        if ($this->expiry_date && $this->expiry_date->lt(now()->startOfDay())) {
            return 'This coupon has expired.';
        }

        if ($this->cart_value !== null && $subtotal < (float) $this->cart_value) {
            return 'This coupon needs a cart total of at least ' . number_format((float) $this->cart_value, 2) . '.';
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'This coupon has reached its usage limit.';
        }

        // Guests have no identity to count uses against; the order itself is
        // always placed by a signed-in customer, where this check applies.
        if ($this->one_per_customer && $userId !== null
            && $this->usages()->where('user_id', $userId)->exists()) {
            return 'You have already used this coupon.';
        }

        return null;
    }
}
