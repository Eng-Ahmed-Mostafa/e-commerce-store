<?php

namespace Tests\Feature;

use App\Livewire\Admin\Brand\Index as AdminBrands;
use App\Livewire\Admin\Category\Index as AdminCategories;
use App\Livewire\Admin\Coupon\Index as AdminCoupons;
use App\Livewire\Admin\Order\Index as AdminOrders;
use App\Livewire\Admin\Product\Index as AdminProducts;
use App\Livewire\Admin\User\Index as AdminUsers;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Detail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{

    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);
    }
    public function test_admin_order_search_filters_by_customer_and_phone(): void
    {
        $this->actingAs($this->admin());

        $wanted = Order::factory()->create();
        Detail::create([
            'order_id' => $wanted->id,
            'full_name' => 'Zzz Wanted Buyer',
            'phone' => '01111111111',
            'pincode' => '11511',
            'state' => 'Cairo',
            'town' => 'Nasr City',
        ]);

        $other = Order::factory()->create();
        Detail::create([
            'order_id' => $other->id,
            'full_name' => 'Quiet Other Buyer',
            'phone' => '01222222222',
            'pincode' => '11512',
            'state' => 'Cairo',
            'town' => 'Heliopolis',
        ]);

        Livewire::test(AdminOrders::class)
            ->set('search', 'Zzz Wanted')
            ->assertSee('Zzz Wanted Buyer')
            ->assertDontSee('Quiet Other Buyer');

        Livewire::test(AdminOrders::class)
            ->set('search', '01222222222')
            ->assertSee('Quiet Other Buyer')
            ->assertDontSee('Zzz Wanted Buyer');

        Livewire::test(AdminOrders::class)
            ->set('search', 'no-such-customer')
            ->assertSee('No orders found matching');
    }
    public function test_admin_product_search_filters_by_name_and_sku(): void
    {
        $this->actingAs($this->admin());

        Product::factory()->create(['name' => 'Zzz Lantern', 'SKU' => 'SKU-LANT']);
        Product::factory()->create(['name' => 'Quiet Kettle', 'SKU' => 'SKU-KETL']);

        Livewire::test(AdminProducts::class)
            ->set('search', 'Zzz Lantern')
            ->assertSee('Zzz Lantern')
            ->assertDontSee('Quiet Kettle');

        Livewire::test(AdminProducts::class)
            ->set('search', 'SKU-KETL')
            ->assertSee('Quiet Kettle')
            ->assertDontSee('Zzz Lantern');

        Livewire::test(AdminProducts::class)
            ->set('search', 'nothing-here')
            ->assertSee('No products found matching');
    }
    public function test_admin_brand_category_coupon_and_user_search(): void
    {
        $this->actingAs($this->admin());

        Brand::factory()->create(['name' => 'Zzz Brandly']);
        Brand::factory()->create(['name' => 'Quiet Brandly']);
        Livewire::test(AdminBrands::class)->set('search', 'Zzz')
            ->assertSee('Zzz Brandly')->assertDontSee('Quiet Brandly');

        Category::factory()->create(['name' => 'Zzz Category']);
        Category::factory()->create(['name' => 'Quiet Category']);
        Livewire::test(AdminCategories::class)->set('search', 'Zzz')
            ->assertSee('Zzz Category')->assertDontSee('Quiet Category');

        Coupon::factory()->create(['code' => 'ZZZ-CODE']);
        Coupon::factory()->create(['code' => 'QUIET-CODE']);
        Livewire::test(AdminCoupons::class)->set('search', 'ZZZ')
            ->assertSee('ZZZ-CODE')->assertDontSee('QUIET-CODE');

        User::factory()->create(['name' => 'Zzz User', 'email' => 'zzz@example.com']);
        User::factory()->create(['name' => 'Quiet User', 'email' => 'quiet@example.com']);
        Livewire::test(AdminUsers::class)->set('search', 'zzz@example.com')
            ->assertSee('zzz@example.com')->assertDontSee('quiet@example.com');
    }
    public function test_admin_search_term_is_kept_in_the_query_string(): void
    {
        $this->actingAs($this->admin());

        Livewire::withQueryParams(['search' => 'kept-term'])
            ->test(AdminOrders::class)
            ->assertSet('search', 'kept-term');

        $this->get('/admin/orders?search=kept-term')
            ->assertStatus(200)
            ->assertSee('No orders found matching');
    }
}
