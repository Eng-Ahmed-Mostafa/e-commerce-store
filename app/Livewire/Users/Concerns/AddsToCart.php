<?php

namespace App\Livewire\Users\Concerns;

use App\Interface\Http\User\Carts\CartInterface;
use App\Models\Product;

/**
 * One place for the "add one of this product to the session cart" rule, so a
 * card button anywhere in the storefront behaves the same: stock-aware, it
 * keeps the running total right, and it tells the shopper it worked.
 */
trait AddsToCart
{
    protected function addProductToCart(Product $product, CartInterface $cartRepository): bool
    {
        if ((int) $product->quantity < 1) {
            $this->dispatch('store-toast', message: 'This product is out of stock.', type: 'error');

            return false;
        }

        $cart = $cartRepository->findCartBySession() ?? $cartRepository->create();

        $price = (float) ($product->sale_price ?: $product->price);
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            if ($item->quantity + 1 > (int) $product->quantity) {
                $this->dispatch(
                    'store-toast',
                    message: 'You cannot add more of this product than the quantity in stock.',
                    type: 'error'
                );

                return false;
            }

            $item->update(['quantity' => $item->quantity + 1, 'price' => $price]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $price,
            ]);
        }

        $coupon = $cart->coupon;
        $cartRepository->calculateTotalForCart($cart, $coupon?->type ?? 'fixed', $coupon?->value ?? 0);

        $this->dispatch('store-toast', message: $product->name.' added to your cart.');
        $this->dispatch('cart-updated', count: (int) $cart->items()->sum('quantity'));

        return true;
    }
}
