<?php

namespace Tests\Feature;

use App\Livewire\Users\Cart;
use App\Livewire\Users\Checkout;
use App\Livewire\Users\Details;
use App\Models\Cart as CartModel;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SweepFlowsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => 'user', 'password' => bcrypt('password')]);
    }

    public function test_storefront_pages_render(): void
    {
        $product = Product::first();

        foreach (['/', '/shop', '/cart', '/details/'.$product->id] as $url) {
            $this->get($url)->assertStatus(200);
        }

        $this->get('/details/999999')->assertStatus(404);
    }

    public function test_add_to_cart_from_product_page(): void
    {
        $product = Product::where('quantity', '>', 3)->first();

        Livewire::test(Details::class, ['product' => $product->id])
            ->set('quantity', 2)
            ->call('addToCart')
            ->assertRedirect(route('cart'));

        $cart = CartModel::first();
        $this->assertNotNull($cart, 'cart was not created');
        $this->assertDatabaseHas('cart_items', [
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->get('/cart')->assertStatus(200)->assertSee($product->name);
    }

    public function test_guest_cart_survives_sign_in(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Livewire::test(Details::class, ['product' => $product->id])
            ->set('quantity', 1)
            ->call('addToCart');

        $guestCartId = \App\Models\CartItem::firstOrFail()->cart_id;

        $user = $this->customer();
        $this->actingAs($user);

        Livewire::test(Cart::class)->assertSee($product->name);

        $this->assertSame((int) $user->id, (int) \App\Models\Cart::find($guestCartId)->user_id);
        $this->assertSame(1, \App\Models\Cart::where('user_id', $user->id)->count());
    }

    public function test_shop_card_add_to_cart_uses_the_session_cart(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        // A cart that belongs to nobody must not be picked up by a guest click.
        $stray = CartModel::create(['user_id' => null, 'session_id' => 'someone-else', 'total' => 0]);

        Livewire::test(\App\Livewire\Users\Shop::class)
            ->call('addToCart', $product->id)
            ->assertHasNoErrors();

        $this->assertSame(0, $stray->items()->count(), 'a guest click wrote into another cart');

        $item = \App\Models\CartItem::where('product_id', $product->id)->first();
        $this->assertNotNull($item);
        $this->assertNotSame($stray->id, $item->cart_id);
        $this->assertSame(1, (int) $item->quantity);
    }

    public function test_add_to_cart_respects_stock(): void
    {
        $product = Product::where('quantity', '>', 0)->first();
        $product->update(['quantity' => 1]);

        Livewire::test(Details::class, ['product' => $product->id])
            ->set('quantity', 5)
            ->call('addToCart')
            ->assertHasErrors('quantity');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_cart_quantity_controls(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        // Add through the product page so the cart is the one the session owns.
        Livewire::test(Details::class, ['product' => $product->id])
            ->set('quantity', 2)
            ->call('addToCart');

        $item = \App\Models\CartItem::where('product_id', $product->id)->firstOrFail();

        Livewire::test(Cart::class)->call('increment', $item->id);
        $this->assertSame(3, (int) $item->fresh()->quantity);

        Livewire::test(Cart::class)->call('decrement', $item->id);
        $this->assertSame(2, (int) $item->fresh()->quantity);

        Livewire::test(Cart::class)->call('removeItem', $item->id);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_coupon_applies_and_rejects_unknown_code(): void
    {
        $product = Product::where('quantity', '>', 5)->first();

        Livewire::test(Details::class, ['product' => $product->id])
            ->set('quantity', 2)
            ->call('addToCart');

        $cart = \App\Models\CartItem::firstOrFail()->cart;

        $coupon = Coupon::create([
            'code' => 'SWEEP10',
            'type' => 'fixed',
            'value' => 10,
            'cart_value' => 1,
            'expiry_date' => now()->addMonth()->toDateString(),
        ]);

        Livewire::test(Cart::class)
            ->set('coupon', 'NOPE-404')
            ->call('checkCoupon');

        $this->assertNull($cart->fresh()->coupon_id, 'an unknown code must not be applied');

        Livewire::test(Cart::class)
            ->set('coupon', $coupon->code)
            ->call('checkCoupon');

        $this->assertSame($coupon->id, (int) $cart->fresh()->coupon_id);
        $this->assertGreaterThan(0, (float) $cart->fresh()->discount_value);
    }

    public function test_checkout_places_order_and_empties_cart(): void
    {
        $user = $this->customer();
        $product = Product::where('quantity', '>', 5)->first();
        $stockBefore = (int) $product->quantity;

        $cart = CartModel::create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2, 'price' => $product->price]);

        $this->actingAs($user);

        Livewire::test(Checkout::class)
            ->set('full_name', 'Test Customer')
            ->set('phone', '01000000000')
            ->set('pincode', '12345')
            ->set('state', 'Cairo')
            ->set('town', 'Zagazig')
            ->call('save')
            ->assertRedirect(route('confirmation'));

        $order = Order::where('user_id', $user->id)->first();
        $this->assertNotNull($order, 'order was not created');
        $this->assertDatabaseHas('details', ['order_id' => $order->id, 'full_name' => 'Test Customer']);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertSame($stockBefore - 2, (int) $product->fresh()->quantity);
        $this->assertDatabaseCount('cart_items', 0);

        $this->get('/confirmation')->assertStatus(200)->assertSee((string) $order->id);
        $this->get('/orders')->assertStatus(200);
        $this->get('/addresses')->assertStatus(200)->assertSee('Test Customer');
    }

    public function test_checkout_validates_required_fields(): void
    {
        $user = $this->customer();
        $product = Product::where('quantity', '>', 5)->first();
        $cart = CartModel::create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 1, 'price' => $product->price]);

        $this->actingAs($user);

        Livewire::test(Checkout::class)
            ->call('save')
            ->assertHasErrors(['full_name', 'phone', 'pincode', 'state', 'town']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_with_empty_cart_returns_to_cart(): void
    {
        $user = $this->customer();
        CartModel::create(['user_id' => $user->id]);

        $this->actingAs($user);

        Livewire::test(Checkout::class)->assertRedirect(route('cart'));
    }

    public function test_account_pages_without_orders(): void
    {
        $user = $this->customer();
        $this->actingAs($user);

        $this->get('/orders')->assertStatus(200)->assertSee('You have not placed any order yet');
        $this->get('/addresses')->assertStatus(200)->assertSee('no saved shipping address');
        $this->get('/confirmation')->assertStatus(200)->assertSee('No order to show yet');
        $this->get('/dashboard')->assertStatus(200);
    }

    public function test_order_without_details_row_renders(): void
    {
        $user = $this->customer();
        $order = Order::create([
            'tax' => 5, 'discount' => 0, 'total' => 50, 'total_amount' => 55,
            'status' => 'delivered', 'ordered_date' => now(), 'user_id' => $user->id,
        ]);
        $this->actingAs($user);

        $this->get('/addresses')->assertStatus(200);
        $this->get('/orders')->assertStatus(200);
    }

    public function test_empty_catalogue_states(): void
    {
        \App\Models\OrderItem::query()->delete();
        Order::query()->delete();
        Product::query()->delete();

        $this->get('/')->assertStatus(200);
        $this->get('/shop')->assertStatus(200);

        $admin = User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);
        $this->actingAs($admin);
        $this->get('/admin/dashboard')->assertStatus(200);
        $this->get('/admin/orders')->assertStatus(200);
        $this->get('/admin/products')->assertStatus(200);
    }
}
