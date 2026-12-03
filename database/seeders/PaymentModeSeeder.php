<?php

namespace Database\Seeders;

use App\Models\PaymentMode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payment_modes = [
            ['name' => 'Online Banking', 'code' => 'fpx', 'minimum_amount' => 1.00, 'description' => 'Minimum RM1', 'is_active' => 1, 'image' => 'img/fpx.png'],
            ['name' => 'Duitnow QR', 'code' => 'duitnow', 'minimum_amount' => 1.00, 'description' => 'Minimum RM1', 'is_active' => 1, 'image' => 'img/duitnow.png'],
            ['name' => 'e-Wallets', 'code' => 'revenue_monster', 'description' => 'TnG, Boost, Shopeepay', 'minimum_amount' => 0.00, 'is_active' => 1, 'image' => 'img/e-wallet.png'],
        ];

        foreach ($payment_modes as $key => $payment_mode) {
            $check = PaymentMode::where('code', $payment_mode['code'])->first();

            if (!$check) {
                PaymentMode::create($payment_mode);
            }
        }
    }
}
