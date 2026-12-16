<?php

namespace App\Livewire\Users;

use App\Interface\Http\User\Wishlists\WishlistInterface;
use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class Home extends Component
{
    public function toggleWishlist($productId, WishlistInterface $wishlist)
    {
        $saved = $wishlist->toggle((int) $productId);

        $this->dispatch('wishlist-updated', count: $wishlist->count());
        $this->dispatch('store-toast', message: $saved ? 'Saved to your favorites.' : 'Removed from your favorites.', type: $saved ? 'success' : 'info');
    }

    public function render()
    {
        $categories = Category::all();
        $products = Product::limit(8)->get();
        $wishlistIds = app(WishlistInterface::class)->ids();

        return view('livewire.users.home', compact('categories', 'products', 'wishlistIds'))->layout('layouts.user');
    }
}
