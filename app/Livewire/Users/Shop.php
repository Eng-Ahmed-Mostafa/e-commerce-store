<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Shop extends Component
{
    use WithPagination;

    public $categories;

    public $brands;

    public function mount()
    {
        $this->categories = Category::get();
        $this->brands = Brand::with('products')->get();
    }

    /**
     * Add to cart from the product card. This used to look the cart up by
     * user_id only, so a signed-out visitor's click could land in another
     * visitor's cart; it now uses the same session cart as the product page.
     */
    public function addToCart($productId, CartInterface $cartRepository)
    {
        $product = Product::findOrFail($productId);

        if ((int) $product->quantity < 1) {
            session()->flash('error', 'This product is out of stock.');

            return;
        }

        $cart = $cartRepository->findCartBySession() ?? $cartRepository->create();

        $price = (float) ($product->sale_price ?: $product->price);
        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            if ($item->quantity + 1 > (int) $product->quantity) {
                session()->flash('error', 'You cannot add more of this product than the quantity in stock.');

                return;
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

        session()->flash('success', 'Product added to cart!');
    }

    public function render()
    {
        $products = Product::with('category')->paginate(9);

        return view('livewire.users.shop', compact('products'))->layout('layouts.user');
    }
}
