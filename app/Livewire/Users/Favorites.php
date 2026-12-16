<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Carts\CartInterface;
use App\Interface\Http\User\Wishlists\WishlistInterface;
use App\Livewire\Users\Concerns\AddsToCart;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Favorites extends Component
{
    use AddsToCart;
    use WithPagination;

    public function remove($productId, WishlistInterface $wishlist)
    {
        $wishlist->remove((int) $productId);

        $this->dispatch('wishlist-updated', count: $wishlist->count());
        $this->dispatch('store-toast', message: 'Removed from your favorites.', type: 'info');

        $this->resetPage();
    }

    public function addToCart($productId, CartInterface $cartRepository)
    {
        $this->addProductToCart(Product::findOrFail($productId), $cartRepository);
    }

    public function render()
    {
        $wishlist = app(WishlistInterface::class);
        $products = $wishlist->products(9);
        $wishlistIds = $wishlist->ids();

        return view('livewire.users.favorites', compact('products', 'wishlistIds'))->layout('layouts.user');
    }
}
