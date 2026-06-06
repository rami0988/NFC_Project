<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // 4. Create Products for the Store
        $product1 = Product::create(['store_id' => 1, 'name' => 'shoes']);
        $product2 = Product::create(['store_id' => 1, 'name' => 'T-shirt']);

        
        $product3 = Product::create(['store_id' => 2, 'name' => 'hoodie']);
        $product4 = Product::create(['store_id' => 2, 'name' => 'socks']);


        $product5 = Product::create(['store_id' => 3, 'name' => 'chocolate']);
        $product6 = Product::create(['store_id' => 3, 'name' => 'milk']);


        $product7 = Product::create(['store_id' => 4, 'name' => 'shorts']);
        $product8 = Product::create(['store_id' => 4, 'name' => 'dress']);


        $product9 = Product::create(['store_id' => 5, 'name' => 'jeans']);
        $product10 = Product::create(['store_id' => 5, 'name' => 'jacket']);

    }
}
