<?php

namespace App\Interface\Api\User\Carts;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CartRepository implements CartInterface
{
    private float $taxRate = 19; // Assuming a fixed tax rate of 19%

    //! Cart methods
    /**
     * Summary of getCarts
     */
    public function getCarts(int $perPage = 10)
    {
        return Cart::paginate($perPage);
    }

    /**
     * Summary of findCartBySession
     */
    public function findCartBySession(): ?Cart
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->with('items.product', 'coupon')
                ->first();
        }

        return Cart::where('session_id', session()->id())
            ->with('items.product', 'coupon')
            ->first();
    }

    /**
     * Summary of findOrCreate
     */
    public function findOrCreate(): Cart
    {
        $cart = $this->findCartBySession();

        if (!$cart) {
            $cart = $this->create();
        }

        return $cart;
    }

    /**
     * Summary of create
     */
    public function create(float $total = 0,float $discountValue = 0): Cart
    {
        return Cart::create([
            'user_id' => Auth::id(),
            'session_id' => session()->id(),
            'total' => $total,
            'discount_value' => $discountValue,
        ]);
    }

    /**
     * Summary of calculateTotalForCart
     */
    public function calculateTotalForCart(Cart $cart, string $discountType = 'fixed', float $discountValue = 0): array
    {
        $cart->load('items.product');

        $subtotal = $cart->items->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;

            return $price * $item->quantity;
        });

        $discount = $this->calcDiscount($subtotal, $discountType, $discountValue);

        $afterDiscount = max(0, $subtotal - $discount);

        $tax = $this->calcTax($afterDiscount, $this->taxRate);

        $total = $afterDiscount + $tax;

        $cart->update([
            'total' => $total,
        ]);

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
        ];
    }

    /**
     * Summary of calcDiscount
     */
    public function calcDiscount(float $subtotal, string $discountType, float $discountValue): float
    {
        $discount = match ($discountType) {
            'percentage' => ($discountValue / 100) * $subtotal,
            'fixed' => $discountValue,
            default => 0,
        };

        return min($discount, $subtotal);
    }

    /**
     * Summary of calcTax
     */
    public function calcTax(float $amount, float $taxRate): float
    {
        return $amount * ($taxRate / 100);
    }

    //! CartItem methods
    /**
     * Summary of getItemById
     */
    public function getItemById(int $itemId): ?CartItem
    {
        return CartItem::find($itemId);
    }

    public function getItemByCartAndProduct(int $cartId, int $productId): ?CartItem
    {
        return CartItem::where('cart_id', $cartId)
            ->where('product_id', $productId)
            ->first();
    }

    public function createItem(int $cartId, int $productId, int $quantity, float $price): CartItem
    {
        return CartItem::create([
            'cart_id' => $cartId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $price,
        ]);
    }
    /**
     * Summary of updateItem
     */
    public function updateItem(CartItem $item, int $quantity, float $price): void
    {
        $item->update(['quantity' => $quantity, 'price' => $price]);
    }

    /**
     * Summary of removeItem
     */
    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    //! Coupon methods
    /**
     * Summary of getCouponByCode
     */
    public function getCouponByCode(string $code): ?Coupon
    {
        return Coupon::where('code', $code)->first();
    }

    /**
     * Summary of applyCoupon
     */
    public function applyCoupon(Cart $cart, Coupon $coupon): void
    {
        $cart->update(['coupon_id' => $coupon->id]);
    }

    /**
     * Explain why a coupon cannot be used on a cart worth $subtotal, or return
     * null when it can be applied.
     */
    public function couponError(Coupon $coupon, float $subtotal): ?string
    {
        if ($coupon->expiry_date && $coupon->expiry_date->lt(now()->startOfDay())) {
            return 'This coupon has expired.';
        }

        if ($coupon->cart_value !== null && $subtotal < (float) $coupon->cart_value) {
            return 'This coupon needs a cart total of at least ' . number_format((float) $coupon->cart_value, 2) . '.';
        }

        return null;
    }
}
