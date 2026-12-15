<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Matches the current orders schema: `total` is the items subtotal,
        // `total_amount` what the customer owes, and the address lives in
        // `details`, not on the order row.
        $subtotal = $this->faker->randomFloat(2, 30, 550);
        $discount = $this->faker->randomFloat(2, 0, 30);
        $tax = round(($subtotal - $discount) * 0.14, 2);

        return [
            'discount' => $discount,
            'tax' => $tax,
            'total' => $subtotal,
            'total_amount' => round($subtotal - $discount + $tax, 2),
            'status' => $this->faker->randomElement(['pending', 'ordered', 'shipped', 'delivered', 'cancelled']),
            'ordered_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'delivered_date' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
            'user_id' => \App\Models\User::factory(),
        ];
    }
}
