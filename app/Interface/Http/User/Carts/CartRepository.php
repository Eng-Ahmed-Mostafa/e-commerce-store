<?php

namespace App\Interface\Http\User\Carts;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CartRepository implements CartInterface
{
    private float $taxRate = 19; // Assuming a fixed tax rate of 19%

    // ! Cart methods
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
            $cart = Cart::where('user_id', Auth::id())
                ->with('items.product', 'coupon')
                ->first();

            return $cart ?? $this->adoptGuestCart();
        }

        $cart = $this->cartFromSessionKey();

        if ($cart) {
            return $cart;
        }

        return Cart::where('session_id', session()->id())
            ->with('items.product', 'coupon')
            ->first();
    }

    /**
     * The cart this browser built as a guest. It is remembered by id in the
     * session because Laravel issues a new session id when someone signs in,
     * which used to leave the cart behind and start the customer over with an
     * empty one.
     */
    private function cartFromSessionKey(): ?Cart
    {
        $id = session('cart_id');

        if (! $id) {
            return null;
        }

        return Cart::whereKey($id)
            ->whereNull('user_id')
            ->with('items.product', 'coupon')
            ->first();
    }

    /**
     * Attach the guest cart to the customer who just signed in.
     */
    private function adoptGuestCart(): ?Cart
    {
        $cart = $this->cartFromSessionKey();

        if (! $cart) {
            return null;
        }

        $cart->update(['user_id' => Auth::id()]);

        return $cart->fresh(['items.product', 'coupon']);
    }

    /**
     * Summary of create
     */
    public function create(float $total = 0): Cart
    {
        $cart = Cart::create([
            'user_id' => Auth::id(),
            'session_id' => session()->id(),
            'total' => $total,
        ]);

        session(['cart_id' => $cart->id]);

        return $cart;
    }

    /**
     * Summary of calculateTotalForCart
     */
    public function calculateTotalForCart(
        Cart $cart,
        string $discountType = 'fixed',
        float $discountValue = 0
    ): array {
        $cart->load('items.product');

        $subtotal = $cart->items->sum(function ($item) {
            $price = $item->product->sale_price ?? $item->product->price;

            return $price * $item->quantity;
        });

        $discount = $this->calcDiscount(
            $subtotal,
            $discountType,
            $discountValue
        );

        $afterDiscount = max(0, $subtotal - $discount);

        $tax = $this->calcTax(
            $afterDiscount,
            $this->taxRate
        );

        $total = $afterDiscount + $tax;

        $cart->update([
            'total' => $total,
            'discount_value' => $discount,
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
        // Money is stored with two decimals; do not carry float noise into the
        // order's tax and total columns.
        return round($amount * ($taxRate / 100), 2);
    }

    // ! CartItem methods
    /**
     * Summary of getItemById
     */
    public function getItemById(int $itemId): ?CartItem
    {
        return CartItem::find($itemId);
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

    // ! Coupon methods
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
     * null when it can be applied. Expiry, minimum cart value, the overall
     * usage limit and the one-use-per-customer rule all live on the model so
     * the web and API carts answer the same way.
     */
    public function couponError(Coupon $coupon, float $subtotal): ?string
    {
        return $coupon->usageError(Auth::id(), $subtotal);
    }
}
