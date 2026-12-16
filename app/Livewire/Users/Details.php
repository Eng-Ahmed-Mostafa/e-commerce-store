<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
use App\Interface\Http\User\Wishlists\WishlistInterface;
use App\Models\Product;
use Livewire\Component;

class Details extends Component
{
    public $product;
    public $name;
    public $slug;
    public $short_description;
    public $description;
    public $image;
    public $images;
    public $price;
    public $sale_price;
    public $SKU;
    public $feature;
    public $quantity;
    public $available;
    public $stock;



    public function mount($product) {
        $this->product = Product::with(['brand','category'])->findOrFail($product);
        // The form field is the quantity being ordered, not the stock on hand.
        $this->available = (int) $this->product->quantity;
        $this->quantity = 1;
    }

    /**
     * The +/- controls next to the quantity field. The theme's own handler only
     * rewrites the input's value in the DOM, so Livewire never saw the change
     * and the cart got 1 no matter what the field showed.
     */
    public function incrementQuantity()
    {
        $current = max(1, (int) $this->quantity);

        $this->quantity = min(max(1, $this->available), $current + 1);
    }

    public function decrementQuantity()
    {
        $this->quantity = max(1, (int) $this->quantity - 1);
    }

    /**
     * The product page form posts here. Before this it was a plain
     * <form method="post"> with no action and no handler, so Add to Cart did
     * nothing at all on the storefront.
     */
    public function addToCart(CartInterface $cartRepository)
    {
        $requested = max(1, (int) $this->quantity);
        $available = (int) $this->product->quantity;

        if ($requested > $available) {
            $this->addError('quantity', 'Only '.$available.' left in stock.');

            return;
        }

        $cart = $cartRepository->findCartBySession();

        if (! $cart) {
            $cart = $cartRepository->create();
        }

        $price = (float) ($this->product->sale_price ?: $this->product->price);
        $item = $cart->items()->where('product_id', $this->product->id)->first();

        if ($item) {
            $quantity = $item->quantity + $requested;

            if ($quantity > $available) {
                $this->addError('quantity', 'Only '.$available.' left in stock.');

                return;
            }

            $item->update(['quantity' => $quantity, 'price' => $price]);
        } else {
            $cart->items()->create([
                'product_id' => $this->product->id,
                'quantity' => $requested,
                'price' => $price,
            ]);
        }

        $coupon = $cart->coupon;
        $cartRepository->calculateTotalForCart($cart, $coupon?->type ?? 'fixed', $coupon?->value ?? 0);

        $this->dispatch('cart-updated', count: (int) $cart->items()->sum('quantity'));
        session()->flash('success', $this->product->name.' added to your cart.');

        return redirect()->route('cart');
    }

    public function toggleWishlist($productId, WishlistInterface $wishlist)
    {
        $saved = $wishlist->toggle((int) $productId);

        $this->dispatch('wishlist-updated', count: $wishlist->count());
        $this->dispatch('store-toast', message: $saved ? 'Saved to your favorites.' : 'Removed from your favorites.', type: $saved ? 'success' : 'info');
    }

    public function render()
    {
        $products = Product::limit(8)->get();
        $wishlistIds = app(WishlistInterface::class)->ids();

        return view('livewire.users.details',compact('products','wishlistIds'))->layout('layouts.user');
    }
}
