<?php

namespace Tests\Feature;

use App\Livewire\Users\Details;
use App\Livewire\Users\Favorites;
use App\Livewire\Users\Shop;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontFeedbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    public function test_quantity_stepper_reaches_the_cart(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Livewire::test(Details::class, ['product' => $product->id])
            ->assertSet('quantity', 1)
            ->call('incrementQuantity')
            ->call('incrementQuantity')
            ->assertSet('quantity', 3)
            ->call('addToCart')
            ->assertRedirect(route('cart'));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);
    }

    public function test_quantity_stepper_stays_inside_the_stock(): void
    {
        $product = Product::where('quantity', '>', 0)->first();
        $product->update(['quantity' => 2]);

        Livewire::test(Details::class, ['product' => $product->id])
            ->call('incrementQuantity')
            ->call('incrementQuantity')
            ->call('incrementQuantity')
            ->assertSet('quantity', 2)
            ->call('decrementQuantity')
            ->assertSet('quantity', 1);
    }

    public function test_shop_add_to_cart_tells_the_shopper_and_the_header(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Livewire::test(Shop::class)
            ->call('addToCart', $product->id)
            ->assertDispatched('store-toast')
            ->assertDispatched('cart-updated', count: 1);
    }

    public function test_favorites_toggle_on_and_off_and_persist(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Livewire::test(Shop::class)
            ->call('toggleWishlist', $product->id)
            ->assertDispatched('wishlist-updated', count: 1);

        $this->assertDatabaseHas('wishlists', [
            'product_id' => $product->id,
            'session_id' => session()->getId(),
        ]);

        // A fresh component on the same session still sees it saved.
        Livewire::test(Shop::class)->assertSee('Remove from favorites');

        Livewire::test(Details::class, ['product' => $product->id])
            ->call('toggleWishlist', $product->id)
            ->assertDispatched('wishlist-updated', count: 0);

        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_favorites_page_lists_and_removes(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Wishlist::create(['session_id' => session()->getId(), 'product_id' => $product->id]);

        Livewire::test(Favorites::class)
            ->assertSee($product->name)
            ->call('remove', $product->id)
            ->assertDispatched('wishlist-updated', count: 0);

        $this->assertDatabaseCount('wishlists', 0);
        Livewire::test(Favorites::class)->assertSee('No favorites yet');
    }

    public function test_favorites_page_add_to_cart_uses_the_same_cart_rule(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Wishlist::create(['session_id' => session()->getId(), 'product_id' => $product->id]);

        Livewire::test(Favorites::class)
            ->call('addToCart', $product->id)
            ->assertDispatched('store-toast')
            ->assertDispatched('cart-updated', count: 1);

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // The product stays in the favorites after it goes to the cart.
        $this->assertDatabaseHas('wishlists', ['product_id' => $product->id]);
    }

    public function test_favorites_page_renders_for_a_visitor_with_none(): void
    {
        $this->get('/favorites')->assertStatus(200)->assertSee('No favorites yet');
    }
}
