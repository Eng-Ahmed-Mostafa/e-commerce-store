<?php

namespace Tests\Feature;

use App\Models\Detail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderDetailTest extends TestCase
{
    use RefreshDatabase;
    public function test_customer_sees_only_their_own_order_details(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $intruder = User::factory()->create(['role' => 'user']);

        $order = Order::factory()->create(['user_id' => $owner->id]);
        Detail::create([
            'order_id' => $order->id,
            'full_name' => 'Owner Name',
            'phone' => '01000000000',
            'pincode' => '11511',
            'state' => 'Cairo',
            'town' => 'Nasr City',
            'city' => 'Cairo',
        ]);

        $this->actingAs($owner)
            ->get(route('orders.detail', $order->id))
            ->assertStatus(200)
            ->assertSee('Owner Name')
            ->assertSee('Order summary');

        $this->actingAs($intruder)
            ->get(route('orders.detail', $order->id))
            ->assertStatus(404);

        $this->actingAs($owner)
            ->get(route('orders'))
            ->assertStatus(200)
            ->assertSee(route('orders.detail', $order->id));
    }
    public function test_order_details_survive_an_order_without_a_details_row(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->get(route('orders.detail', $order->id))
            ->assertStatus(200)
            ->assertSee('No delivery details were saved with this order.');
    }
}
