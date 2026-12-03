<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'SUB-'.fake()->unique()->numerify('######'),
            'user_id' => User::factory(),
            'enrollment_id' => 1,
            'enrollment_status' => 1,
            'bill_id' => 1,
            'bill_code' => 'BS-TEST',
            'bill_name' => 'Battery',
            'bill_description' => 'Monthly battery subscription',
            'bill_amount' => 99,
            'bill_frequency' => 'MONTH',
            'bill_interval' => '1',
            'bill_start_at' => now(),
            'expired_at' => now()->addMonth(),
            'status' => 1,
            'current_bill_cycle' => 0,
        ];
    }
}
