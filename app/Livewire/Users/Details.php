<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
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

        session()->flash('cart_added', 'Added to your cart.');

        return redirect()->route('cart');
    }

    public function render()
    {
        $products = Product::limit(8)->get();
        return view('livewire.users.details',compact('products'))->layout('layouts.user');
    }
}
