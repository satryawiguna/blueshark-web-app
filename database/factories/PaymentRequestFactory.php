<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentRequest>
 */
class PaymentRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => User::factory(),
            'order_id' => Order::factory(),
            'type' => 'PAYMENT',
            'payment_reference' => 'REF-'.fake()->unique()->numerify('########'),
            'amount' => 100,
            'status' => 0,
        ];
    }
}
