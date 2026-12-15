<?php

namespace App\Interface\Http\User\Carts;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;

interface CartInterface
{
    /**
     * Cart methods
     */
    public function getCarts(int $perPage = 10);

    public function findCartBySession(): ?Cart; // good

    public function create(float $total = 0): Cart; // good

    public function calculateTotalForCart(Cart $cart,string $discountType = 'fixed', float $discountValue = 0): array; // good

    public function calcDiscount(float $subtotal, string $discountType, float $discountValue): float; // good

    public function calcTax(float $amount, float $taxRate): float;

    public function removeItem(CartItem $item): void;

    /**
     * CartItem methods
     */
    public function getItemById(int $itemId): ?CartItem; // good

    public function updateItem(CartItem $item, int $quantity, float $price): void; // good

    /**
     * Coupon methods
     */
    public function getCouponByCode(string $code): ?Coupon; // good

    public function applyCoupon(Cart $cart, Coupon $coupon): void;

    public function couponError(Coupon $coupon, float $subtotal): ?string; // good
}
