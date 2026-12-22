<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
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
        return [
            'user_id' => User::factory(),
            'number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(fake()->unique()->bothify('?????')),
            'status' => OrderStatus::Pending,
            'total' => fake()->randomFloat(2, 10, 1000),
            'shipping_name' => fake()->name(),
            'shipping_phone' => '777123456',
            'shipping_address' => fake()->address(),
        ];
    }
}
