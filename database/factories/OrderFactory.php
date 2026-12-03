<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_phone_no' => fake()->phoneNumber(),
            'customer_nric' => fake()->numerify('############'),
            'order_number' => 'BERP-'.fake()->unique()->numerify('######'),
            'has_marii_cas_rebate' => 0,
            'marii_cas_rebate_amount' => 0,
            'discount_value' => 0,
            'total_discount' => 0,
            'tax_rate' => 0,
            'surcharge_value' => 0,
            'surcharge_amount_wo_tax' => 0,
            'surcharge_amount_w_tax' => 0,
            'total_wo_tax' => 100,
            'total_tax' => 0,
            'total_w_tax' => 100,
            'status' => 0,
        ];
    }
}
