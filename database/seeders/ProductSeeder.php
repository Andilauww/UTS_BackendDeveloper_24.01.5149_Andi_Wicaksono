<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Sepatu 2',
            'price' => 250000,
            'stock' => 100,
            'image' => null,
        ]);
    }
}
