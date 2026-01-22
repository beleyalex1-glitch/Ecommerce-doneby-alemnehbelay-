<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation.',
                'price' => 99.99,
                'image' => 'images/products/headphones.jpg', // Updated path
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Feature-rich smartwatch with health monitoring.',
                'price' => 199.99,
                'image' => 'images/products/smartwatch.jpg', // Updated path
            ],
            [
                'name' => 'Laptop Backpack',
                'description' => 'Durable laptop backpack with USB charging port.',
                'price' => 49.99,
                'image' => 'images/products/backpack.jpg', // Updated path
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable Bluetooth speaker with amazing sound quality.',
                'price' => 79.99,
                'image' => 'images/products/speaker.jpg', // Updated path
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}