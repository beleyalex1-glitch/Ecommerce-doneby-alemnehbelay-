<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
      // Create Admin User
User::create([
    'name' => 'Admin User',
    'email' => 'alemayehu@gmail.com',
    'password' => Hash::make('alemayehu00890089'),
    'user_type' => 'admin',    
    'status' => 'active',      
    'email_verified_at' => now(),
]);

User::create([
    'name' => 'Vendor User',
    'email' => 'vendor@example.com',
    'password' => Hash::make('vendor123'),
    'user_type' => 'vendor',   
    'status' => 'active',
    'is_approved' => false,    
    'email_verified_at' => now(),
]);



        // Create more test users
        User::factory(10)->create();

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true],
            ['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'is_active' => true],
            ['name' => 'Sports', 'slug' => 'sports', 'is_active' => true],
            ['name' => 'Books', 'slug' => 'books', 'is_active' => true],
            ['name' => 'Beauty', 'slug' => 'beauty', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            [
                'name' => 'iPhone 14 Pro',
                'slug' => 'iphone-14-pro',
                'description' => 'Latest Apple iPhone with advanced camera system',
                'price' => 999.99,
                'category_id' => 1,
                'stock' => 50,
                'image' => 'products/iphone.jpg',
                'featured' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Samsung Galaxy S23',
                'slug' => 'samsung-galaxy-s23',
                'description' => 'Powerful Android smartphone with excellent camera',
                'price' => 849.99,
                'category_id' => 1,
                'stock' => 75,
                'image' => 'products/samsung.jpg',
                'featured' => true,
                'status' => 'active'
            ],
            [
                'name' => 'MacBook Pro',
                'slug' => 'macbook-pro',
                'description' => 'Professional laptop for work and creativity',
                'price' => 1999.99,
                'category_id' => 1,
                'stock' => 25,
                'image' => 'products/macbook.jpg',
                'featured' => true,
                'status' => 'active'
            ],
            [
                'name' => 'Nike Air Max',
                'slug' => 'nike-air-max',
                'description' => 'Comfortable running shoes with air cushioning',
                'price' => 129.99,
                'category_id' => 2,
                'stock' => 100,
                'image' => 'products/nike.jpg',
                'featured' => false,
                'status' => 'active'
            ],
            [
                'name' => 'Adidas Ultraboost',
                'slug' => 'adidas-ultraboost',
                'description' => 'Premium running shoes with boost technology',
                'price' => 179.99,
                'category_id' => 2,
                'stock' => 80,
                'image' => 'products/adidas.jpg',
                'featured' => true,
                'status' => 'active'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample orders
        $order = Order::create([
            'order_number' => 'ORD-' . time(),
            'user_id' => 2, // Test user
            'subtotal' => 1129.98,
            'tax' => 135.60,
            'shipping' => 15.00,
            'total' => 1280.58,
            'status' => 'completed',
            'payment_status' => 'paid',
            'shipping_address' => json_encode([
                'street' => '123 Main St',
                'city' => 'New York',
                'state' => 'NY',
                'zip' => '10001',
                'country' => 'USA'
            ]),
            'billing_address' => json_encode([
                'street' => '123 Main St',
                'city' => 'New York', 
                'state' => 'NY',
                'zip' => '10001',
                'country' => 'USA'
            ])
        ]);

        // Create order items
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 1,
            'quantity' => 1,
            'price' => 999.99
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => 4,
            'quantity' => 1,
            'price' => 129.99
        ]);

        // Create cart for test user
        $cart = Cart::create([
            'user_id' => 2,
            'total_amount' => 0
        ]);

        echo "Database seeded successfully!\n";
        echo "Admin: admin@example.com / password123\n";
        echo "User: user@example.com / password123\n";
    }
}