<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\RiceProduct;

class RiceProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Jasmine Rice',
                'price_per_kg' => 2.50,
                'stock_quantity' => 1000,
                'description' => 'Premium aromatic jasmine rice',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dinorado Rice',
                'price_per_kg' => 2.00,
                'stock_quantity' => 1000,
                'description' => 'Quality dinorado rice',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Regular Rice',
                'price_per_kg' => 1.50,
                'stock_quantity' => 1000,
                'description' => 'Standard regular rice',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Red Rice',
                'price_per_kg' => 3.00,
                'stock_quantity' => 1000,
                'description' => 'Premium red rice',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $product) {
            RiceProduct::create($product);
        }
    }
}