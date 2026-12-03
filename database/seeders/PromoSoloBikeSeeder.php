<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoSoloBikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'name' => 'Promo Solo Bike',
            'code' => 'SOLO1C',
            'price' => 278.00,
            'stock' => 999,
        ];

        Product::updateOrCreate(['name' => $data['name']], $data);
    }
}
