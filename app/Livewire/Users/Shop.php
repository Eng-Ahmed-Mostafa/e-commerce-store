<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
use App\Interface\Http\User\Wishlists\WishlistInterface;
use App\Livewire\Users\Concerns\AddsToCart;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Shop extends Component
{
    use AddsToCart;
    use WithPagination;

    public $categories;

    public $brands;

    public function mount()
    {
        $this->categories = Category::get();
        $this->brands = Brand::with('products')->get();
    }

    /**
     * Add to cart from the product card. The cart used to be looked up by
     * user_id only, so a signed-out visitor's click could land in another
     * visitor's cart; it now uses the same session cart as the product page.
     */
    public function addToCart($productId, CartInterface $cartRepository)
    {
        $this->addProductToCart(Product::findOrFail($productId), $cartRepository);
    }

    public function toggleWishlist($productId, WishlistInterface $wishlist)
    {
        $saved = $wishlist->toggle((int) $productId);

        $this->dispatch('wishlist-updated', count: $wishlist->count());
        $this->toast($saved ? 'Saved to your favorites.' : 'Removed from your favorites.', $saved ? 'success' : 'info');
    }

    private function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('store-toast', message: $message, type: $type);
    }

    public function render()
    {
        $products = Product::with('category')->paginate(9);

        $wishlistIds = app(WishlistInterface::class)->ids();

        return view('livewire.users.shop', compact('products', 'wishlistIds'))->layout('layouts.user');
    }
}
