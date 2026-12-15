<?php

namespace Tests\Feature;

use App\Livewire\Admin\Brand\Index as BrandIndex;
use App\Livewire\Admin\Category\Index as CategoryIndex;
use App\Livewire\Admin\Coupon\Index as CouponIndex;
use App\Livewire\Admin\Product\Index as ProductIndex;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SweepAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $this->admin = User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->admin);

        $product = Product::first();
        $brand = Brand::first();
        $category = Category::first();
        $coupon = Coupon::first();
        $order = Order::first();

        $urls = [
            '/admin/dashboard', '/admin/orders', '/admin/products', '/admin/products/create',
            '/admin/products/edit/'.$product->id,
            '/admin/brands', '/admin/brands/create', '/admin/brands/edit/'.$brand->id,
            '/admin/categories', '/admin/categories/create', '/admin/categories/edit/'.$category->id,
            '/admin/coupons', '/admin/coupons/create', '/admin/coupons/edit/'.$coupon->id,
            '/admin/users', '/admin/users/settings',
        ];

        if ($order) {
            $urls[] = '/admin/orders/'.$order->id.'/details';
        }

        foreach ($urls as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_admin_creates_and_deletes_a_brand(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(BrandIndex::class)
            ->set('name', 'Sweep Brand')
            ->set('slug', 'sweep-brand')
            ->call('storeBrand')
            ->assertHasNoErrors();

        $brand = Brand::where('slug', 'sweep-brand')->first();
        $this->assertNotNull($brand, 'brand was not created');

        Livewire::test(BrandIndex::class)->call('deleteBrand', $brand->id);
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
    }

    public function test_admin_creates_and_deletes_a_category(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CategoryIndex::class)
            ->set('name', 'Sweep Category')
            ->set('slug', 'sweep-category')
            ->call('storeCategory')
            ->assertHasNoErrors();

        $category = Category::where('slug', 'sweep-category')->first();
        $this->assertNotNull($category, 'category was not created');

        Livewire::test(CategoryIndex::class)->call('deleteCategory', $category->id);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_creates_and_deletes_a_coupon(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(CouponIndex::class)
            ->set('code', 'SWEEPCODE')
            ->set('type', 'fixed')
            ->set('value', '5')
            ->set('cart_value', '10')
            ->set('expiry_date', now()->addMonth()->toDateString())
            ->call('storeCoupon')
            ->assertHasNoErrors();

        $coupon = Coupon::where('code', 'SWEEPCODE')->first();
        $this->assertNotNull($coupon, 'coupon was not created');

        Livewire::test(CouponIndex::class)->call('deleteCoupon', $coupon->id);
        $this->assertDatabaseMissing('coupons', ['id' => $coupon->id]);
    }

    public function test_admin_creates_and_deletes_a_product(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ProductIndex::class)
            ->set('name', 'Sweep Product')
            ->set('slug', 'sweep-product')
            ->set('price', '19.99')
            ->set('quantity', 7)
            ->set('stock', 'instock')
            ->set('category_id', (string) Category::first()->id)
            ->set('brand_id', (string) Brand::first()->id)
            ->call('storeProduct')
            ->assertHasNoErrors();

        $product = Product::where('slug', 'sweep-product')->first();
        $this->assertNotNull($product, 'product was not created');

        Livewire::test(ProductIndex::class)->call('deleteProduct', $product->id);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
